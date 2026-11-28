<?php

namespace App\Services;

use App\Models\DataForm;
use App\Models\FormField;
use App\Models\FormSubmission;
use App\Models\SubmissionValue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DataPreprocessingService
{
    public function __construct(
        protected DataQualityService $quality
    ) {}

    /**
     * Profile submission statuses and per-column completeness/validity metrics for pre-processing workspace.
     *
     * @param  Collection<int, FormSubmission>  $submissions
     * @param  array<int, array<int, string>>  $issuesMap
     * @return array<string, mixed>
     */
    public function profileForm(DataForm $form, Collection $submissions, array $issuesMap): array
    {
        $total = $submissions->count();
        $mentah = $submissions->where('status_validasi', 'mentah')->count();
        $valid = $submissions->where('status_validasi', 'valid')->count();
        $ditolak = $submissions->where('status_validasi', 'ditolak')->count();
        $activeSubs = $submissions->where('status_validasi', '!=', 'ditolak')->values();
        $activeCount = $activeSubs->count();

        $issueRows = 0;
        $duplicateRows = 0;
        foreach ($activeSubs as $sub) {
            $issues = $issuesMap[$sub->id] ?? [];
            if (! empty($issues)) {
                $issueRows++;
                if (collect($issues)->contains(fn (string $msg): bool => str_starts_with($msg, 'Data ganda'))) {
                    $duplicateRows++;
                }
            }
        }

        $formItems = $form->items ?? [];
        $activeFieldsBySub = [];
        foreach ($submissions as $sub) {
            $activeFieldsBySub[$sub->id] = $this->quality->resolveActiveFieldIds($formItems, $sub->values ?? []);
        }

        $droppedSet = array_flip($form->droppedColumns());
        $flaggedSet = array_flip($form->flaggedMissingColumns());

        $columns = [];
        $missingCells = 0;
        $blockingMissingCells = 0;
        $notApplicableCells = 0;
        $notApplicableUnlabeledCells = 0;
        $invalidCells = 0;
        $nonUniformCells = 0;
        $outlierCells = 0;

        foreach ($form->fields ?? [] as $field) {
            $fid = (string) ($field['id'] ?? '');
            $type = (string) ($field['type'] ?? 'text');
            $filled = 0;
            $filledApplicable = 0;
            $applicableCount = 0;
            $notApplicable = 0;
            $notApplicableUnlabeled = 0;
            $missing = 0;
            $invalid = 0;
            $nonUniform = 0;
            $distinct = [];
            $valueCounts = [];
            $canonicalValues = [];
            $numericSamples = [];

            foreach ($activeSubs as $sub) {
                $val = (string) ($sub->values[$fid] ?? '');
                $trimmed = trim($val);
                $isActiveForSub = isset($activeFieldsBySub[$sub->id][$fid]);
                $isNaMarker = $trimmed !== '' && $this->quality->isNotApplicableMarker($trimmed);

                if (! $isActiveForSub && ($trimmed === '' || $isNaMarker)) {
                    $notApplicable++;
                    if ($trimmed === '') {
                        $notApplicableUnlabeled++;
                    }
                    continue;
                }

                if ($isActiveForSub) {
                    $applicableCount++;
                }

                if ($trimmed === '') {
                    $missing++;
                } else {
                    $filled++;
                    if ($isActiveForSub) {
                        $filledApplicable++;
                    }
                    $distinct[mb_strtolower($trimmed)] = true;
                    $normVal = $this->quality->normalizeValue($field, $val);
                    $canonVal = $normVal !== '' ? $normVal : $trimmed;
                    $ck = mb_strtolower($canonVal);
                    $valueCounts[$ck] = ($valueCounts[$ck] ?? 0) + 1;
                    $canonicalValues[$ck] = $canonicalValues[$ck] ?? $canonVal;
                }

                $fieldErr = $this->quality->fieldError($field, $val);
                if ($fieldErr !== null) {
                    $invalid++;
                } elseif (in_array($type, ['number', 'linear_scale', 'rating'], true) && $trimmed !== '') {
                    $parsedNum = ChartPaletteService::parseNumeric($trimmed);
                    if ($parsedNum !== null) {
                        $numericSamples[] = ['sub_code' => $sub->code, 'value' => $parsedNum];
                    }
                }

                if ($val !== '' && $this->quality->normalizeValue($field, $val) !== $val) {
                    $nonUniform++;
                }
            }

            $completeness = $applicableCount > 0
                ? round(($filledApplicable / $applicableCount) * 100, 1)
                : 100.0;
            $missingPct = $applicableCount > 0 ? round(($missing / $applicableCount) * 100, 1) : 0.0;
            $notApplicablePct = $activeCount > 0 ? round(($notApplicable / $activeCount) * 100, 1) : 0.0;
            $uniqueCount = count($distinct);
            $numericStats = $this->computeNumericStats($numericSamples);
            [$dataKind, $dataKindLabel] = $this->classifyDataKind($type, $uniqueCount);

            $modeVal = null;
            $modeCount = 0;
            if (! empty($valueCounts)) {
                arsort($valueCounts);
                $topKey = (string) array_key_first($valueCounts);
                $modeVal = $canonicalValues[$topKey] ?? null;
                $modeCount = (int) ($valueCounts[$topKey] ?? 0);
            }

            $isDropped = isset($droppedSet[$fid]);
            $isMissingFlagged = isset($flaggedSet[$fid]);

            $missingPattern = $this->classifyMissingPattern($missing, $notApplicable);
            $missingRecommendation = $this->recommendMissingSolution(
                $missingPattern,
                $dataKind,
                (int) $numericStats['outlier_count'],
                $missing,
                $missingPct,
                $notApplicableUnlabeled,
                $isDropped,
                $isMissingFlagged
            );

            if (! $isDropped) {
                $missingCells += $missing;
                if (! $isMissingFlagged) {
                    $blockingMissingCells += $missing;
                }
                $notApplicableCells += $notApplicable;
                $notApplicableUnlabeledCells += $notApplicableUnlabeled;
                $invalidCells += $invalid;
                $nonUniformCells += $nonUniform;
                $outlierCells += $numericStats['outlier_count'];
            }

            $columns[] = [
                'id' => $fid,
                'label' => (string) ($field['label'] ?? $fid),
                'type' => $type,
                'data_kind' => $dataKind,
                'data_kind_label' => $dataKindLabel,
                'required' => (bool) ($field['required'] ?? false),
                'is_dropped' => $isDropped,
                'is_missing_flagged' => $isMissingFlagged,
                'applicable_count' => $applicableCount,
                'filled' => $filled,
                'missing' => $missing,
                'missing_pct' => $missingPct,
                'not_applicable' => $notApplicable,
                'not_applicable_unlabeled' => $notApplicableUnlabeled,
                'not_applicable_pct' => $notApplicablePct,
                'missing_pattern' => $missingPattern,
                'missing_recommendation' => $missingRecommendation,
                'completeness_pct' => $completeness,
                'invalid' => $invalid,
                'non_uniform' => $nonUniform,
                'unique_count' => $uniqueCount,
                'mode' => $modeVal,
                'mode_count' => $modeCount,
                'numeric_stats' => $numericStats,
                'viz_suitability' => $this->classifyVisualizationSuitability($type, $activeCount, $uniqueCount, $filled, $invalid),
            ];
        }

        $activeColumns = collect($columns)->where('is_dropped', false);
        $completenessAvg = $activeColumns->isNotEmpty()
            ? round((float) $activeColumns->avg('completeness_pct'), 1)
            : 100.0;

        $standardStages = $this->buildStandardStages(
            $form,
            $activeCount,
            $valid,
            $issueRows,
            $duplicateRows,
            $blockingMissingCells,
            $invalidCells,
            $nonUniformCells
        );

        $transformationPreview = $this->buildTransformationPreview($form, $activeSubs, $columns, $activeFieldsBySub);

        return [
            'total' => $total,
            'mentah' => $mentah,
            'valid' => $valid,
            'ditolak' => $ditolak,
            'active_count' => $activeCount,
            'issue_rows' => $issueRows,
            'duplicate_rows' => $duplicateRows,
            'clean_active_rows' => max(0, $activeCount - $issueRows),
            'missing_cells' => $missingCells,
            'blocking_missing_cells' => $blockingMissingCells,
            'not_applicable_cells' => $notApplicableCells,
            'not_applicable_unlabeled_cells' => $notApplicableUnlabeledCells,
            'invalid_cells' => $invalidCells,
            'non_uniform_cells' => $nonUniformCells,
            'outlier_cells' => $outlierCells,
            'completeness_avg' => $completenessAvg,
            'standard_stages' => $standardStages,
            'columns' => $columns,
            'dropped_columns' => $form->droppedColumns(),
            'flagged_missing_columns' => $form->flaggedMissingColumns(),
            'active_fields_by_sub' => $activeFieldsBySub,
            'transformation_preview' => $transformationPreview,
        ];
    }

    /**
     * Execute safe automated steps of the Satu Data standard pipeline (Normalization -> Deduplication).
     *
     * @return array{
     *     changed_cells: int,
     *     changed_rows: int,
     *     dedup_handled: int,
     *     remaining_issues: int,
     *     active_count: int
     * }
     */
    public function runStandardPipeline(
        DataForm $form,
        int $actorId,
        string $textCase = 'none',
        string $scope = 'same_values'
    ): array {
        $normRes = $this->normalizeForm($form, $actorId, [
            'normalize_numbers' => true,
            'text_case' => $textCase,
        ]);

        $dedupRes = $this->deduplicateForm($form, $actorId, $scope, 'reject');

        $form->loadMissing('kolomFormulir');
        $allSubs = $form->submissions()
            ->with(['user', 'dataIsian.kolomFormulir'])
            ->get();
        $issuesMap = $this->quality->inspectSubmissions($form, $allSubs);
        $activeSubs = $allSubs->where('status_validasi', '!=', 'ditolak')->values();
        $remainingIssues = $activeSubs->filter(fn (FormSubmission $s): bool => ! empty($issuesMap[$s->id]))->count();

        return [
            'changed_cells' => $normRes['changed_cells'],
            'changed_rows' => $normRes['changed_rows'],
            'dedup_handled' => $dedupRes['handled'],
            'remaining_issues' => $remainingIssues,
            'active_count' => $activeSubs->count(),
        ];
    }

    /**
     * Compute descriptive statistics (Mean, Median, Std Dev, IQR, Distribution) and outlier detection.
     *
     * @param  array<int, array{sub_code: string, value: float}>  $samples
     * @return array{
     *     count: int,
     *     min: float|null,
     *     mean: float|null,
     *     median: float|null,
     *     max: float|null,
     *     std_dev: float|null,
     *     q1: float|null,
     *     q3: float|null,
     *     iqr_low: float|null,
     *     iqr_high: float|null,
     *     distribution: string|null,
     *     outlier_count: int,
     *     outlier_codes: array<int, string>
     * }
     */
    protected function computeNumericStats(array $samples): array
    {
        $count = count($samples);
        if ($count === 0) {
            return [
                'count' => 0,
                'min' => null,
                'mean' => null,
                'median' => null,
                'max' => null,
                'std_dev' => null,
                'q1' => null,
                'q3' => null,
                'iqr_low' => null,
                'iqr_high' => null,
                'distribution' => null,
                'outlier_count' => 0,
                'outlier_codes' => [],
            ];
        }

        $vals = array_map(fn (array $s): float => $s['value'], $samples);
        sort($vals);

        $mean = round(array_sum($vals) / $count, 2);
        $mid = intdiv($count, 2);
        $median = $count % 2 === 1
            ? $vals[$mid]
            : round(($vals[$mid - 1] + $vals[$mid]) / 2, 2);

        $variance = array_sum(array_map(fn (float $v): float => ($v - $mean) ** 2, $vals)) / $count;
        $stdDev = round(sqrt($variance), 2);

        $q1 = null;
        $q3 = null;
        $iqrLow = null;
        $iqrHigh = null;
        $outlierCodes = [];
        if ($count >= 4) {
            $q1 = round($this->percentile($vals, 0.25), 2);
            $q3 = round($this->percentile($vals, 0.75), 2);
            $iqr = $q3 - $q1;
            if ($iqr > 0) {
                $iqrLow = round($q1 - 1.5 * $iqr, 2);
                $iqrHigh = round($q3 + 1.5 * $iqr, 2);
                foreach ($samples as $sample) {
                    if ($sample['value'] < $iqrLow || $sample['value'] > $iqrHigh) {
                        $outlierCodes[] = $sample['sub_code'];
                    }
                }
            }
        }

        if ($count < 3) {
            $distribution = 'Sedikit Data';
        } elseif ($vals[0] === $vals[$count - 1]) {
            $distribution = 'Konstan';
        } else {
            $diff = $mean - $median;
            if (abs($diff) <= 0.2 * max(1e-9, $stdDev)) {
                $distribution = 'Simetris';
            } elseif ($diff > 0) {
                $distribution = 'Miring Kanan';
            } else {
                $distribution = 'Miring Kiri';
            }
        }

        return [
            'count' => $count,
            'min' => $vals[0],
            'mean' => $mean,
            'median' => $median,
            'max' => $vals[$count - 1],
            'std_dev' => $stdDev,
            'q1' => $q1,
            'q3' => $q3,
            'iqr_low' => $iqrLow,
            'iqr_high' => $iqrHigh,
            'distribution' => $distribution,
            'outlier_count' => count($outlierCodes),
            'outlier_codes' => array_slice($outlierCodes, 0, 5),
        ];
    }

    /**
     * Classify column data scale per Data Mining taxonomy (Numerik, Nominal, Ordinal, Temporal, Teks).
     *
     * @return array{0: string, 1: string}
     */
    protected function classifyDataKind(string $type, int $uniqueCount): array
    {
        return match ($type) {
            'number' => ['numeric', 'Numerik'],
            'linear_scale', 'rating' => ['ordinal', 'Kategorikal · Ordinal'],
            'radio', 'select', 'checkbox', 'mc_grid', 'checkbox_grid' => ['nominal', 'Kategorikal · Nominal'],
            'date', 'time' => ['temporal', 'Time Series / Temporal'],
            'file' => ['file', 'Berkas Lampiran'],
            default => ($uniqueCount >= 2 && $uniqueCount <= 12)
                ? ['nominal', 'Kategorikal · Nominal']
                : ['text', 'Teks Bebas'],
        };
    }

    protected function classifyMissingPattern(int $missing, int $notApplicable): string
    {
        if ($missing > 0 && $notApplicable > 0) {
            return 'mixed';
        }
        if ($missing > 0) {
            return 'active_missing';
        }
        if ($notApplicable > 0) {
            return 'structural';
        }

        return 'none';
    }

    protected function recommendMissingSolution(
        string $pattern,
        string $dataKind,
        int $outlierCount,
        int $missing,
        float $missingPct,
        int $notApplicableUnlabeled,
        bool $isDropped = false,
        bool $isMissingFlagged = false
    ): string {
        if ($isDropped) {
            return 'Kolom dihapus dari analisis & dataset (dapat dipulihkan kapan saja).';
        }

        if ($isMissingFlagged) {
            return 'Dibiarkan kosong dengan penanda indikator [Is_Missing] (siap ekspor & finalisasi).';
        }

        if ($pattern === 'structural') {
            return $notApplicableUnlabeled > 0
                ? 'Kosong struktural (cabang lain) — biarkan dengan penanda N/A atau tandai "Tidak Berlaku (N/A)". Jangan isi 0/rata-rata/modus.'
                : 'Seluruh sel aktif lengkap; sel cabang lain bertanda N/A Struktural.';
        }

        if ($missing === 0) {
            return 'Lengkap (0 missing value).';
        }

        if ($missingPct >= 50.0) {
            $strategyHint = "Kosong {$missingPct}% (tinggi) — pertimbangkan Hapus Kolom atau Biarkan Kosong + Penanda. Jangan isi 0 sembarangan.";
        } elseif ($missingPct <= 5.0) {
            $strategyHint = "Kosong {$missingPct}% (kecil) — aman untuk Hapus Baris, Forward Fill, atau imputasi sesuai tipe data.";
        } else {
            $strategyHint = match ($dataKind) {
                'temporal' => "Kosong {$missingPct}% — gunakan Forward Fill (nilai sebelumnya) atau Biarkan Kosong + Penanda.",
                'numeric' => $outlierCount > 0
                    ? "Kosong {$missingPct}% & ada outlier — gunakan Median, Forward Fill, atau Biarkan Kosong + Penanda. Hindari isi 0 sembarangan."
                    : "Kosong {$missingPct}% — gunakan Rata-rata (Mean), Median, Forward Fill, atau Biarkan Kosong + Penanda. Hindari isi 0 sembarangan.",
                'ordinal' => "Kosong {$missingPct}% — gunakan Median, Modus, Forward Fill, atau Biarkan Kosong + Penanda.",
                'nominal' => "Kosong {$missingPct}% — gunakan Modus, Forward Fill, atau Biarkan Kosong + Penanda.",
                default => "Kosong {$missingPct}% — pilih Hapus Baris, Forward Fill, atau Biarkan Kosong + Penanda.",
            };
        }

        if ($pattern === 'mixed') {
            return "{$missing} missing aktif ({$strategyHint}) · sel cabang lain tetap N/A.";
        }

        return $strategyHint;
    }

    /**
     * Build Data Transformation preview (Label/Ordinal Encoding + Min-Max & Z-Score scaling) per Data Mining slides.
     *
     * @param  Collection<int, FormSubmission>  $activeSubs
     * @param  array<int, array<string, mixed>>  $columns
     * @param  array<int, array<string, bool>>  $activeFieldsBySub
     * @return array{encodings: array<int, array<string, mixed>>, scalings: array<int, array<string, mixed>>}
     */
    protected function buildTransformationPreview(
        DataForm $form,
        Collection $activeSubs,
        array $columns,
        array $activeFieldsBySub
    ): array {
        $encodings = [];
        $scalings = [];
        $colStatsById = collect($columns)->keyBy('id');

        foreach ($form->fields ?? [] as $field) {
            $fid = (string) ($field['id'] ?? '');
            $type = (string) ($field['type'] ?? 'text');
            $colStat = $colStatsById->get($fid, []);
            if (! empty($colStat['is_dropped'])) {
                continue;
            }
            $dataKind = (string) ($colStat['data_kind'] ?? 'text');
            $uniqueCount = (int) ($colStat['unique_count'] ?? 0);

            if (in_array($dataKind, ['nominal', 'ordinal'], true) && $uniqueCount >= 1 && $uniqueCount <= 20) {
                $mapping = [];
                if ($type === 'linear_scale' || $type === 'rating') {
                    $min = $type === 'rating' ? 1 : (int) ($field['config']['scale_min'] ?? 1);
                    $max = (int) ($field['config'][$type === 'rating' ? 'rating_max' : 'scale_max'] ?? 5);
                    for ($v = $min; $v <= $max; $v++) {
                        $mapping[(string) $v] = $v;
                    }
                } else {
                    $idx = 1;
                    foreach ($field['options'] ?? [] as $opt) {
                        $optStr = trim((string) $opt);
                        if ($optStr !== '' && ! isset($mapping[$optStr])) {
                            $mapping[$optStr] = $idx++;
                        }
                    }
                    foreach ($activeSubs as $sub) {
                        if (! isset($activeFieldsBySub[$sub->id][$fid])) {
                            continue;
                        }
                        $val = trim((string) ($sub->values[$fid] ?? ''));
                        if ($val === '' || $this->quality->isNotApplicableMarker($val)) {
                            continue;
                        }
                        $norm = $this->quality->normalizeValue($field, $val);
                        $label = $norm !== '' ? $norm : $val;
                        if (! isset($mapping[$label])) {
                            $mapping[$label] = $idx++;
                        }
                    }
                }

                if (! empty($mapping)) {
                    $encodings[] = [
                        'field_id' => $fid,
                        'label' => (string) ($field['label'] ?? $fid),
                        'is_ordinal' => $dataKind === 'ordinal',
                        'mapping' => $mapping,
                        'note' => $dataKind === 'ordinal'
                            ? 'Ordinal: urutan angka bermakna.'
                            : 'Nominal: angka hanya identitas (tidak boleh dirata-rata).',
                    ];
                }
            }

            $numStats = $colStat['numeric_stats'] ?? [];
            $numCount = (int) ($numStats['count'] ?? 0);
            $min = $numStats['min'] ?? null;
            $max = $numStats['max'] ?? null;
            $mean = $numStats['mean'] ?? null;
            $stdDev = $numStats['std_dev'] ?? null;

            if (
                in_array($type, ['number', 'linear_scale', 'rating'], true)
                && $numCount >= 2
                && $min !== null
                && $max !== null
                && $max > $min
                && $mean !== null
                && $stdDev !== null
            ) {
                $samples = [];
                foreach ($activeSubs as $sub) {
                    if (! isset($activeFieldsBySub[$sub->id][$fid])) {
                        continue;
                    }
                    $raw = trim((string) ($sub->values[$fid] ?? ''));
                    $num = $raw !== '' ? ChartPaletteService::parseNumeric($raw) : null;
                    if ($num === null) {
                        continue;
                    }
                    $minMax = round(($num - (float) $min) / ((float) $max - (float) $min), 4);
                    $zScore = (float) $stdDev > 0.0 ? round(($num - (float) $mean) / (float) $stdDev, 4) : 0.0;
                    $samples[] = [
                        'sub_code' => $sub->code,
                        'raw' => $num,
                        'min_max' => $minMax,
                        'z_score' => $zScore,
                    ];
                    if (count($samples) >= 5) {
                        break;
                    }
                }

                if (! empty($samples)) {
                    $scalings[] = [
                        'field_id' => $fid,
                        'label' => (string) ($field['label'] ?? $fid),
                        'min' => $min,
                        'max' => $max,
                        'mean' => $mean,
                        'std_dev' => $stdDev,
                        'samples' => $samples,
                    ];
                }
            }
        }

        return [
            'encodings' => $encodings,
            'scalings' => $scalings,
        ];
    }

    /**
     * Linear-interpolated percentile over a sorted float array.
     *
     * @param  array<int, float>  $sorted
     */
    protected function percentile(array $sorted, float $p): float
    {
        $n = count($sorted);
        if ($n === 0) {
            return 0.0;
        }
        $pos = ($n - 1) * $p;
        $lo = (int) floor($pos);
        $hi = (int) ceil($pos);
        if ($lo === $hi) {
            return $sorted[$lo];
        }

        return $sorted[$lo] + ($sorted[$hi] - $sorted[$lo]) * ($pos - $lo);
    }

    protected function classifyVisualizationSuitability(
        string $type,
        int $activeCount,
        int $uniqueCount,
        int $filled,
        int $invalid
    ): string {
        if ($activeCount === 0 || $filled === 0) {
            return 'empty';
        }
        if (in_array($type, ['number', 'linear_scale', 'rating'], true)) {
            return $invalid === 0 ? 'metric_ideal' : 'needs_fix';
        }
        if (in_array($type, ['radio', 'select', 'checkbox'], true) && $uniqueCount >= 2 && $uniqueCount <= 12) {
            return 'group_ideal';
        }
        if ($type === 'text' && $uniqueCount >= 2 && $uniqueCount <= 12) {
            return 'group_ideal';
        }
        if ($activeCount >= 3 && $uniqueCount <= 1) {
            return 'low_variance';
        }

        return 'detail_only';
    }

    /**
     * Build the canonical 5-stage Satu Data processing compliance checklist.
     *
     * @return array<int, array{step: int, key: string, title: string, desc: string, done: bool, status_label: string}>
     */
    protected function buildStandardStages(
        DataForm $form,
        int $activeCount,
        int $validCount,
        int $issueRows,
        int $duplicateRows,
        int $missingCells,
        int $invalidCells,
        int $nonUniformCells
    ): array {
        $normDone = $activeCount > 0 && $nonUniformCells === 0 && $invalidCells === 0;
        $dedupDone = $activeCount > 0 && $duplicateRows === 0;
        $missingDone = $activeCount > 0 && $missingCells === 0 && $invalidCells === 0;
        $finalDone = $form->isPreprocessed() && $issueRows === 0 && $validCount > 0;

        return [
            [
                'step' => 1,
                'key' => 'lock',
                'title' => 'Tutup & Kunci Sumber',
                'desc' => 'Instrumen ditutup agar snapshot respons stabil selama pembersihan.',
                'done' => $form->isClosed(),
                'status_label' => $form->isClosed() ? 'Terkunci' : 'Terbuka',
            ],
            [
                'step' => 2,
                'key' => 'normalize',
                'title' => 'Normalisasi Format',
                'desc' => 'Seragamkan spasi, kapitalisasi, pilihan, tanggal ISO, dan angka murni.',
                'done' => $normDone,
                'status_label' => $normDone ? 'Seragam' : ($activeCount === 0 ? 'Menunggu' : "{$nonUniformCells} sel"),
            ],
            [
                'step' => 3,
                'key' => 'dedup',
                'title' => 'Deduplikasi Ganda',
                'desc' => 'Deteksi dan sisihkan baris identik agar frekuensi grafik tidak membengkak.',
                'done' => $dedupDone,
                'status_label' => $dedupDone ? 'Bersih' : ($activeCount === 0 ? 'Menunggu' : "{$duplicateRows} ganda"),
            ],
            [
                'step' => 4,
                'key' => 'missing',
                'title' => 'Missing Value & Validasi',
                'desc' => 'Isi sel kosong (modus/mean/median) atau tolak baris tidak layak.',
                'done' => $missingDone,
                'status_label' => $missingDone ? 'Lengkap' : ($activeCount === 0 ? 'Menunggu' : ($missingCells + $invalidCells).' sel'),
            ],
            [
                'step' => 5,
                'key' => 'finalize',
                'title' => 'Quality Gate & Valid',
                'desc' => 'Finalisasi 0 masalah kualitas dan pertahankan jejak audit nilai mentah.',
                'done' => $finalDone,
                'status_label' => $finalDone ? 'Siap Visualisasi' : ($issueRows > 0 ? "{$issueRows} bermasalah" : 'Klik Finalisasi'),
            ],
        ];
    }

    /**
     * Batch-normalize active submission values while preserving original nilai_mentah.
     *
     * @param  array{normalize_numbers?: bool, text_case?: string}  $opts
     * @return array{changed_cells: int, changed_rows: int}
     */
    public function normalizeForm(DataForm $form, int $actorId, array $opts = []): array
    {
        $form->loadMissing('kolomFormulir');
        $fieldsById = $form->kolomFormulir
            ->filter(fn (FormField $col): bool => $col->isInputField())
            ->keyBy('id');
        $activeSubs = $form->submissions()
            ->with(['dataIsian.kolomFormulir'])
            ->where('status_validasi', '!=', 'ditolak')
            ->get();

        $changedCells = 0;
        $changedRows = 0;

        DB::transaction(function () use ($form, $fieldsById, $activeSubs, $actorId, $opts, &$changedCells, &$changedRows): void {
            $now = now();
            $formItems = $form->items ?? [];

            foreach ($activeSubs as $sub) {
                $rowTouched = false;
                $existingByColId = $sub->dataIsian->keyBy('id_kolom');
                $activeFieldIds = $this->quality->resolveActiveFieldIds($formItems, $sub->values ?? []);

                foreach ($fieldsById as $colId => $col) {
                    /** @var FormField $col */
                    $fieldDef = $col->toFieldArray();
                    /** @var SubmissionValue|null $sv */
                    $sv = $existingByColId->get($colId);
                    $currentVal = (string) ($sv?->nilai ?? '');
                    $isSkippedBranch = ! isset($activeFieldIds[$col->kode_kolom]);
                    if ($isSkippedBranch && ($currentVal === '' || $this->quality->isNotApplicableMarker($currentVal))) {
                        $norm = $currentVal;
                        $isClean = true;
                    } else {
                        $norm = $this->quality->normalizeValue($fieldDef, $currentVal, $opts);
                        $isClean = $this->quality->fieldError($fieldDef, $norm) === null;
                    }

                    if ($sv === null) {
                        SubmissionValue::create([
                            'id_pengisian' => $sub->id,
                            'id_kolom' => $colId,
                            'nilai' => $norm,
                            'nilai_mentah' => $currentVal,
                            'status_bersih' => $isClean,
                        ]);
                        if ($norm !== $currentVal) {
                            $changedCells++;
                            $rowTouched = true;
                        }
                        continue;
                    }

                    $updates = [];
                    if ($sv->nilai_mentah === null) {
                        $updates['nilai_mentah'] = $currentVal;
                    }
                    if ($norm !== $currentVal) {
                        $updates['nilai'] = $norm;
                        $changedCells++;
                        $rowTouched = true;
                    }
                    if ((bool) $sv->status_bersih !== $isClean) {
                        $updates['status_bersih'] = $isClean;
                    }

                    if (! empty($updates)) {
                        $sv->update($updates);
                    }
                }

                if ($rowTouched) {
                    $changedRows++;
                    $sub->update([
                        'dibersihkan_oleh' => $actorId,
                        'waktu_dibersihkan' => $now,
                        'status_validasi' => 'mentah',
                    ]);
                }
            }

            $detail = $changedCells > 0
                ? "Normalisasi batch memperbarui {$changedCells} sel pada {$changedRows} baris"
                : 'Normalisasi batch dijalankan (seluruh nilai sudah seragam)';

            $this->persistFormLog($form, 'Normalisasi', $detail, $actorId, $activeSubs->isNotEmpty() ? 'proses' : 'belum');
        });

        return [
            'changed_cells' => $changedCells,
            'changed_rows' => $changedRows,
        ];
    }

    /**
     * Deduplicate active submissions by normalized field values (or per user+values), keeping the newest submission.
     *
     * @return array{handled: int}
     */
    public function deduplicateForm(DataForm $form, int $actorId, string $scope = 'same_values', string $action = 'reject'): array
    {
        $form->loadMissing('kolomFormulir');
        $fields = $form->fields ?? [];
        $activeSubs = $form->submissions()
            ->with(['dataIsian.kolomFormulir'])
            ->where('status_validasi', '!=', 'ditolak')
            ->orderByDesc('waktu_pengisian')
            ->orderByDesc('id')
            ->get();

        $seen = [];
        $duplicates = [];

        foreach ($activeSubs as $sub) {
            $values = $sub->values ?? [];
            $parts = $scope === 'same_user_and_values' ? [$sub->diisi_oleh] : [];
            foreach ($fields as $field) {
                $fid = (string) ($field['id'] ?? '');
                $parts[] = mb_strtolower($this->quality->normalizeValue($field, (string) ($values[$fid] ?? ''), ['normalize_numbers' => true]));
            }
            $signature = json_encode($parts) ?: (string) $sub->id;

            if (isset($seen[$signature])) {
                $duplicates[] = $sub;
            } else {
                $seen[$signature] = $sub->id;
            }
        }

        $handled = count($duplicates);

        DB::transaction(function () use ($form, $duplicates, $actorId, $scope, $action, $handled): void {
            $now = now();
            foreach ($duplicates as $dup) {
                if ($action === 'delete') {
                    foreach ($dup->attachments ?? [] as $path) {
                        if (is_string($path) && $path !== '' && Storage::disk('local')->exists($path)) {
                            Storage::disk('local')->delete($path);
                        }
                    }
                    $dup->delete();
                } else {
                    $dup->update([
                        'status_validasi' => 'ditolak',
                        'catatan_validasi' => 'Duplikat otomatis ditandai pada fase pre-processing.',
                        'dibersihkan_oleh' => $actorId,
                        'waktu_dibersihkan' => $now,
                    ]);
                }
            }

            $scopeLabel = $scope === 'same_user_and_values' ? 'pengirim & isi sama' : 'isi identik';
            $actionLabel = $action === 'delete' ? 'dihapus permanen' : 'ditandai ditolak';
            $detail = $handled > 0
                ? "Deduplikasi ({$scopeLabel}): {$handled} baris ganda {$actionLabel}"
                : "Deduplikasi ({$scopeLabel}): tidak ditemukan baris ganda baru";

            $remaining = $form->submissions()->count();
            $this->persistFormLog($form, 'Deduplikasi', $detail, $actorId, $remaining > 0 ? 'proses' : 'belum');
        });

        return ['handled' => $handled];
    }

    /**
     * Handle missing values on a target column via mean, median, mode, constant value, structural N/A marking, or row rejection.
     * Branch-aware: statistical imputation and rejection only touch active-branch cells so skipped branches stay intact.
     *
     * @return array{ok: bool, affected: int, message: string}
     */
    public function imputeColumn(
        DataForm $form,
        int $actorId,
        string $fieldCode,
        string $strategy,
        ?string $customValue = null,
        bool $includeNotApplicable = false
    ): array {
        $form->loadMissing('kolomFormulir');
        /** @var FormField|null $col */
        $col = $form->kolomFormulir->firstWhere('kode_kolom', $fieldCode);
        if (! $col) {
            return ['ok' => false, 'affected' => 0, 'message' => 'Kolom formulir tidak ditemukan.'];
        }

        $fieldDef = $col->toFieldArray();
        $activeSubs = $form->submissions()
            ->with(['dataIsian.kolomFormulir'])
            ->where('status_validasi', '!=', 'ditolak')
            ->get();

        $formItems = $form->items ?? [];
        $activeFieldsBySub = [];
        foreach ($activeSubs as $sub) {
            $activeFieldsBySub[$sub->id] = $this->quality->resolveActiveFieldIds($formItems, $sub->values ?? []);
        }

        if (in_array($strategy, ['mean', 'median'], true) && ! in_array($col->tipe_kolom, ['number', 'linear_scale', 'rating'], true)) {
            $hasNumericSample = $activeSubs->contains(function (FormSubmission $sub) use ($activeFieldsBySub, $fieldCode): bool {
                if (! isset($activeFieldsBySub[$sub->id][$fieldCode])) {
                    return false;
                }
                $v = trim((string) ($sub->values[$fieldCode] ?? ''));

                return $v !== '' && ChartPaletteService::parseNumeric($v) !== null;
            });

            if (! $hasNumericSample) {
                return [
                    'ok' => false,
                    'affected' => 0,
                    'message' => "Strategi Rata-rata (Mean) / Median hanya dapat digunakan pada kolom angka (numerik). Kolom \"{$col->label}\" berisi teks sehingga tidak bisa dirata-ratakan — pilih Modus, Forward Fill, Nilai Tetap, atau Tandai N/A.",
                ];
            }
        }

        if ($strategy === 'drop_column') {
            $remainingActiveCols = $form->kolomFormulir
                ->filter(fn (FormField $c): bool => $c->isInputField() && $c->kode_kolom !== $fieldCode && ! in_array($c->kode_kolom, $form->droppedColumns(), true))
                ->count();

            if ($remainingActiveCols < 1) {
                return ['ok' => false, 'affected' => 0, 'message' => 'Minimal harus tersisa 1 kolom aktif pada formulir.'];
            }

            $dropped = $form->droppedColumns();
            if (in_array($fieldCode, $dropped, true)) {
                return ['ok' => true, 'affected' => 0, 'message' => "Kolom {$col->label} sudah dihapus dari analisis."];
            }

            $dropped[] = $fieldCode;
            $this->persistColumnMeta($form, 'dropped_columns', $dropped, 'Hapus Kolom (Missing Value)', "Menghapus kolom {$col->label} dari analisis & dataset (jejak mentah tetap terjaga)", $actorId);

            return ['ok' => true, 'affected' => 1, 'message' => "Kolom {$col->label} dihapus dari analisis & ekspor (dapat dipulihkan kapan saja)."];
        }

        if ($strategy === 'mark_na') {
            $naTargetSubs = $activeSubs->filter(
                fn (FormSubmission $sub): bool => ! isset($activeFieldsBySub[$sub->id][$fieldCode])
                    && trim((string) ($sub->values[$fieldCode] ?? '')) === ''
            )->values();

            if ($naTargetSubs->isEmpty()) {
                return [
                    'ok' => true,
                    'affected' => 0,
                    'message' => "Kolom {$col->label} tidak memiliki sel kosong dari percabangan lain (N/A) yang belum ditandai.",
                ];
            }

            $naLabel = trim((string) ($customValue ?? '')) !== '' ? trim((string) $customValue) : 'Tidak Berlaku (N/A)';
            $affected = $naTargetSubs->count();

            DB::transaction(function () use ($form, $col, $naTargetSubs, $naLabel, $actorId, $affected): void {
                $now = now();
                foreach ($naTargetSubs as $sub) {
                    $sv = $sub->dataIsian->firstWhere('id_kolom', $col->id);
                    if ($sv) {
                        $updates = [
                            'nilai' => $naLabel,
                            'status_bersih' => true,
                        ];
                        if ($sv->nilai_mentah === null) {
                            $updates['nilai_mentah'] = (string) ($sv->nilai ?? '');
                        }
                        $sv->update($updates);
                    } else {
                        SubmissionValue::create([
                            'id_pengisian' => $sub->id,
                            'id_kolom' => $col->id,
                            'nilai' => $naLabel,
                            'nilai_mentah' => '',
                            'status_bersih' => true,
                        ]);
                    }
                    $sub->update([
                        'dibersihkan_oleh' => $actorId,
                        'waktu_dibersihkan' => $now,
                        'status_validasi' => 'mentah',
                    ]);
                }

                $this->persistFormLog(
                    $form,
                    'Missing Value (N/A Struktural)',
                    "Menandai {$affected} sel cabang lain pada {$col->label} sebagai \"{$naLabel}\"",
                    $actorId,
                    'proses'
                );
            });

            return [
                'ok' => true,
                'affected' => $affected,
                'message' => "{$affected} sel percabangan lain pada kolom {$col->label} ditandai sebagai \"{$naLabel}\".",
            ];
        }

        $activeMissingSubs = $activeSubs->filter(
            fn (FormSubmission $sub): bool => isset($activeFieldsBySub[$sub->id][$fieldCode])
                && trim((string) ($sub->values[$fieldCode] ?? '')) === ''
        )->values();

        if ($strategy === 'flag_missing') {
            if ($activeMissingSubs->isEmpty()) {
                $naCount = $activeSubs->filter(
                    fn (FormSubmission $sub): bool => ! isset($activeFieldsBySub[$sub->id][$fieldCode])
                )->count();

                if ($naCount > 0) {
                    return [
                        'ok' => true,
                        'affected' => 0,
                        'message' => "Kolom {$col->label} memiliki 0 missing value aktif; {$naCount} sel cabang lain sudah otomatis ditandai \"N/A · Cabang Lain\" (dan dapat diekspor dengan kolom indikator [Is_NA]).",
                    ];
                }

                return ['ok' => true, 'affected' => 0, 'message' => "Kolom {$col->label} tidak memiliki nilai kosong untuk ditandai."];
            }

            $flagged = $form->flaggedMissingColumns();
            if (! in_array($fieldCode, $flagged, true)) {
                $flagged[] = $fieldCode;
            }
            $affected = $activeMissingSubs->count();
            $this->persistColumnMeta($form, 'flagged_missing_columns', $flagged, 'Missing Value (Biarkan + Penanda)', "Membiarkan {$affected} sel kosong pada {$col->label} dengan penanda indikator [Is_Missing]", $actorId);

            return [
                'ok' => true,
                'affected' => $affected,
                'message' => "{$affected} sel kosong pada kolom {$col->label} dibiarkan kosong dengan penanda [Is_Missing] dan diizinkan untuk finalisasi.",
            ];
        }

        $missingSubs = $includeNotApplicable
            ? $activeSubs->filter(function (FormSubmission $sub) use ($activeFieldsBySub, $fieldCode): bool {
                $val = trim((string) ($sub->values[$fieldCode] ?? ''));
                if (isset($activeFieldsBySub[$sub->id][$fieldCode])) {
                    return $val === '';
                }

                return $val === '' || $this->quality->isNotApplicableMarker($val);
            })->values()
            : $activeMissingSubs;

        if ($missingSubs->isEmpty()) {
            $naCount = $activeSubs->filter(
                fn (FormSubmission $sub): bool => ! isset($activeFieldsBySub[$sub->id][$fieldCode])
            )->count();

            if ($naCount > 0 && ! $includeNotApplicable) {
                return [
                    'ok' => true,
                    'affected' => 0,
                    'message' => "Kolom {$col->label} tidak memiliki missing value aktif. {$naCount} sel kosong berasal dari cabang lain (N/A · Cabang Lain) sehingga dilindungi secara default. Centang \"Terapkan juga ke sel N/A · Cabang Lain\" jika Wali Data memang ingin menggantinya, atau pilih \"Tandai N/A · Cabang Lain\".",
                ];
            }

            return ['ok' => true, 'affected' => 0, 'message' => "Kolom {$col->label} tidak memiliki nilai kosong pada baris aktif."];
        }

        if ($strategy === 'drop_rows') {
            $affected = $missingSubs->count();
            DB::transaction(function () use ($form, $col, $missingSubs, $actorId, $affected): void {
                foreach ($missingSubs as $sub) {
                    foreach ($sub->attachments ?? [] as $path) {
                        if (is_string($path) && $path !== '' && Storage::disk('local')->exists($path)) {
                            Storage::disk('local')->delete($path);
                        }
                    }
                    $sub->delete();
                }

                $remaining = $form->submissions()->count();
                $this->persistFormLog(
                    $form,
                    'Hapus Baris Kosong',
                    "Menghapus permanen {$affected} baris dengan {$col->label} kosong",
                    $actorId,
                    $remaining > 0 ? 'proses' : 'belum'
                );
            });

            return [
                'ok' => true,
                'affected' => $affected,
                'message' => "{$affected} baris yang kosong pada kolom {$col->label} berhasil dihapus permanen.",
            ];
        }

        if ($strategy === 'ffill') {
            $orderedSubs = $activeSubs->sortBy([
                ['waktu_pengisian', 'asc'],
                ['id', 'asc'],
            ])->values();

            $lastValid = null;
            $ffillTargets = [];
            $skippedLeading = 0;

            foreach ($orderedSubs as $sub) {
                $isActive = isset($activeFieldsBySub[$sub->id][$fieldCode]);
                $raw = trim((string) ($sub->values[$fieldCode] ?? ''));
                $isNaTarget = ! $isActive && ($raw === '' || $this->quality->isNotApplicableMarker($raw));

                if ($isActive && $raw !== '' && ! $this->quality->isNotApplicableMarker($raw)) {
                    $norm = $this->quality->normalizeValue($fieldDef, $raw, ['normalize_numbers' => true]);
                    if ($this->quality->fieldError($fieldDef, $norm) === null) {
                        $lastValid = $norm !== '' ? $norm : $raw;
                    }
                } elseif (($isActive && $raw === '') || ($includeNotApplicable && $isNaTarget)) {
                    if ($lastValid !== null) {
                        $ffillTargets[] = ['sub' => $sub, 'val' => $lastValid];
                    } else {
                        $skippedLeading++;
                    }
                }
            }

            $affected = count($ffillTargets);
            if ($affected === 0) {
                return [
                    'ok' => false,
                    'affected' => 0,
                    'message' => "Forward Fill tidak dapat mengisi baris kosong awal pada kolom {$col->label} karena belum ada nilai valid sebelumnya.",
                ];
            }

            DB::transaction(function () use ($form, $col, $ffillTargets, $actorId, $affected): void {
                $now = now();
                foreach ($ffillTargets as $item) {
                    /** @var FormSubmission $sub */
                    $sub = $item['sub'];
                    $sv = $sub->dataIsian->firstWhere('id_kolom', $col->id);
                    if ($sv) {
                        $updates = [
                            'nilai' => (string) $item['val'],
                            'status_bersih' => true,
                        ];
                        if ($sv->nilai_mentah === null) {
                            $updates['nilai_mentah'] = (string) ($sv->nilai ?? '');
                        }
                        $sv->update($updates);
                    } else {
                        SubmissionValue::create([
                            'id_pengisian' => $sub->id,
                            'id_kolom' => $col->id,
                            'nilai' => (string) $item['val'],
                            'nilai_mentah' => '',
                            'status_bersih' => true,
                        ]);
                    }
                    $sub->update([
                        'dibersihkan_oleh' => $actorId,
                        'waktu_dibersihkan' => $now,
                        'status_validasi' => 'mentah',
                    ]);
                }

                $this->persistFormLog(
                    $form,
                    'Missing Value (Forward Fill)',
                    "Mengisi {$affected} sel kosong pada {$col->label} memakai nilai valid sebelumnya",
                    $actorId,
                    'proses'
                );
            });

            $extra = $skippedLeading > 0 ? " ({$skippedLeading} baris paling awal tetap kosong karena belum ada nilai sebelumnya)" : '';

            return [
                'ok' => true,
                'affected' => $affected,
                'message' => "{$affected} sel kosong pada kolom {$col->label} diisi dengan nilai sebelumnya (Forward Fill){$extra}.",
            ];
        }

        $fillValue = null;
        if ($strategy !== 'reject_missing') {
            $nonEmptyValues = $activeSubs
                ->filter(fn (FormSubmission $sub): bool => isset($activeFieldsBySub[$sub->id][$fieldCode]))
                ->map(fn (FormSubmission $sub): string => trim((string) ($sub->values[$fieldCode] ?? '')))
                ->filter(fn (string $v): bool => $v !== '' && ! $this->quality->isNotApplicableMarker($v))
                ->values();

            if ($strategy === 'constant') {
                $fillValue = $this->quality->normalizeValue($fieldDef, (string) ($customValue ?? ''), ['normalize_numbers' => true]);
                if ($fillValue === '') {
                    return ['ok' => false, 'affected' => 0, 'message' => 'Masukkan nilai tetap untuk mengisi sel kosong.'];
                }
                $err = $this->quality->fieldError($fieldDef, $fillValue);
                if ($err !== null) {
                    return ['ok' => false, 'affected' => 0, 'message' => "Nilai tetap tidak valid: {$err}"];
                }
            } elseif ($strategy === 'mean' || $strategy === 'median') {
                $nums = $nonEmptyValues
                    ->map(fn (string $v): ?float => ChartPaletteService::parseNumeric($v))
                    ->filter(fn (?float $n): bool => $n !== null)
                    ->map(fn (?float $n): float => (float) $n)
                    ->values()
                    ->all();

                if (empty($nums)) {
                    return ['ok' => false, 'affected' => 0, 'message' => "Tidak ada nilai angka valid pada kolom {$col->label}."];
                }

                if ($strategy === 'mean') {
                    $calc = round(array_sum($nums) / count($nums), 2);
                } else {
                    sort($nums);
                    $mid = intdiv(count($nums), 2);
                    $calc = count($nums) % 2 === 1
                        ? $nums[$mid]
                        : round(($nums[$mid - 1] + $nums[$mid]) / 2, 2);
                }
                $fillValue = fmod($calc, 1.0) === 0.0 ? (string) (int) $calc : (string) $calc;
            } elseif ($strategy === 'mode') {
                $freq = [];
                $canonical = [];
                foreach ($nonEmptyValues as $rawVal) {
                    $norm = $this->quality->normalizeValue($fieldDef, $rawVal);
                    if ($this->quality->fieldError($fieldDef, $norm) !== null) {
                        continue;
                    }
                    $k = mb_strtolower($norm);
                    $freq[$k] = ($freq[$k] ?? 0) + 1;
                    $canonical[$k] = $norm;
                }

                if (empty($freq)) {
                    return ['ok' => false, 'affected' => 0, 'message' => "Tidak ada nilai dominan yang valid pada kolom {$col->label}."];
                }
                arsort($freq);
                $topKey = (string) array_key_first($freq);
                $fillValue = $canonical[$topKey];
            } else {
                return ['ok' => false, 'affected' => 0, 'message' => 'Strategi penanganan missing value tidak dikenali.'];
            }
        }

        $affected = $missingSubs->count();

        DB::transaction(function () use ($form, $col, $missingSubs, $strategy, $fillValue, $actorId, $affected): void {
            $now = now();
            foreach ($missingSubs as $sub) {
                if ($strategy === 'reject_missing') {
                    $sub->update([
                        'status_validasi' => 'ditolak',
                        'catatan_validasi' => "Nilai kolom {$col->label} kosong (ditandai saat pre-processing).",
                        'dibersihkan_oleh' => $actorId,
                        'waktu_dibersihkan' => $now,
                    ]);
                } else {
                    $sv = $sub->dataIsian->firstWhere('id_kolom', $col->id);
                    if ($sv) {
                        $updates = [
                            'nilai' => (string) $fillValue,
                            'status_bersih' => true,
                        ];
                        if ($sv->nilai_mentah === null) {
                            $updates['nilai_mentah'] = (string) ($sv->nilai ?? '');
                        }
                        $sv->update($updates);
                    } else {
                        SubmissionValue::create([
                            'id_pengisian' => $sub->id,
                            'id_kolom' => $col->id,
                            'nilai' => (string) $fillValue,
                            'nilai_mentah' => '',
                            'status_bersih' => true,
                        ]);
                    }
                    $sub->update([
                        'dibersihkan_oleh' => $actorId,
                        'waktu_dibersihkan' => $now,
                        'status_validasi' => 'mentah',
                    ]);
                }
            }

            $detail = $strategy === 'reject_missing'
                ? "Menolak {$affected} baris dengan {$col->label} kosong"
                : "Imputasi {$col->label} ({$strategy} -> {$fillValue}) pada {$affected} baris";

            $this->persistFormLog($form, 'Missing Value', $detail, $actorId, 'proses');
        });

        $msg = $strategy === 'reject_missing'
            ? "{$affected} baris kosong pada kolom {$col->label} ditandai ditolak."
            : "{$affected} sel kosong pada kolom {$col->label} diisi dengan \"{$fillValue}\".";

        if ($strategy === 'constant' && (string) $fillValue === '0') {
            $msg .= ' Catatan: pastikan angka 0 memang bermakna nyata pada konteks kolom ini.';
        }

        return ['ok' => true, 'affected' => $affected, 'message' => $msg];
    }

    /**
     * Restore a dropped column or clear a missing-value flag from formulir.ringkasan_preprocessing.
     *
     * @return array{ok: bool, message: string}
     */
    public function restoreColumnState(DataForm $form, int $actorId, string $fieldCode, string $kind): array
    {
        $form->loadMissing('kolomFormulir');
        /** @var FormField|null $col */
        $col = $form->kolomFormulir->firstWhere('kode_kolom', $fieldCode);
        if (! $col) {
            return ['ok' => false, 'message' => 'Kolom formulir tidak ditemukan.'];
        }

        if ($kind === 'dropped') {
            $list = array_values(array_filter($form->droppedColumns(), fn (string $c): bool => $c !== $fieldCode));
            $this->persistColumnMeta($form, 'dropped_columns', $list, 'Pulihkan Kolom', "Mengembalikan kolom {$col->label} ke analisis & dataset", $actorId);

            return ['ok' => true, 'message' => "Kolom {$col->label} berhasil dipulihkan ke analisis."];
        }

        $list = array_values(array_filter($form->flaggedMissingColumns(), fn (string $c): bool => $c !== $fieldCode));
        $this->persistColumnMeta($form, 'flagged_missing_columns', $list, 'Hapus Penanda Missing', "Menghapus status penanda kosong pada kolom {$col->label}", $actorId);

        return ['ok' => true, 'message' => "Penanda missing pada kolom {$col->label} dihapus."];
    }

    /**
     * @param  array<int, string>  $values
     */
    protected function persistColumnMeta(
        DataForm $form,
        string $key,
        array $values,
        string $action,
        string $detail,
        int $actorId
    ): void {
        $form->refresh();
        $summary = is_array($form->ringkasan_preprocessing) ? $form->ringkasan_preprocessing : [];
        if (empty($values)) {
            unset($summary[$key]);
        } else {
            $summary[$key] = array_values(array_unique($values));
        }

        $logs = is_array($summary['logs'] ?? null) ? $summary['logs'] : [];
        $logs[] = [
            'action' => $action,
            'detail' => $detail,
            'actor_id' => $actorId,
            'at' => now()->toIso8601String(),
            'at_label' => now()->locale('id')->translatedFormat('j M Y, H.i'),
        ];
        $summary['logs'] = array_slice($logs, -25);

        $form->update([
            'status_preprocessing' => 'proses',
            'ringkasan_preprocessing' => $summary,
            'diproses_oleh' => $actorId,
            'waktu_diproses' => now(),
        ]);
    }

    /**
     * Standardize inconsistent spelling/categories on a column while preserving original nilai_mentah.
     *
     * @return array{ok: bool, affected: int, message: string}
     */
    public function replaceColumnValue(
        DataForm $form,
        int $actorId,
        string $fieldCode,
        string $fromValue,
        string $toValue
    ): array {
        $form->loadMissing('kolomFormulir');
        /** @var FormField|null $col */
        $col = $form->kolomFormulir->firstWhere('kode_kolom', $fieldCode);
        if (! $col) {
            return ['ok' => false, 'affected' => 0, 'message' => 'Kolom formulir tidak ditemukan.'];
        }

        $fromTrim = trim($fromValue);
        $fieldDef = $col->toFieldArray();
        $normTo = $this->quality->normalizeValue($fieldDef, $toValue, ['normalize_numbers' => true]);

        if ($fromTrim === '' || trim($normTo) === '') {
            return ['ok' => false, 'affected' => 0, 'message' => 'Isi nilai lama dan nilai standar baru terlebih dahulu.'];
        }

        $err = $this->quality->fieldError($fieldDef, $normTo);
        if ($err !== null) {
            return ['ok' => false, 'affected' => 0, 'message' => "Nilai standar baru tidak valid: {$err}"];
        }

        $activeSubs = $form->submissions()
            ->with(['dataIsian.kolomFormulir'])
            ->where('status_validasi', '!=', 'ditolak')
            ->get();

        $fromKey = mb_strtolower($fromTrim);
        $targets = [];
        $formItems = $form->items ?? [];

        foreach ($activeSubs as $sub) {
            $activeFieldIds = $this->quality->resolveActiveFieldIds($formItems, $sub->values ?? []);
            if (! isset($activeFieldIds[$fieldCode])) {
                continue;
            }
            $cur = trim((string) ($sub->values[$fieldCode] ?? ''));
            if ($cur !== '' && mb_strtolower($cur) === $fromKey && $cur !== $normTo) {
                $targets[] = $sub;
            }
        }

        $affected = count($targets);
        if ($affected === 0) {
            return [
                'ok' => true,
                'affected' => 0,
                'message' => "Tidak ditemukan nilai \"{$fromTrim}\" pada baris aktif kolom {$col->label}.",
            ];
        }

        DB::transaction(function () use ($form, $col, $targets, $fromTrim, $normTo, $actorId, $affected): void {
            $now = now();
            foreach ($targets as $sub) {
                $sv = $sub->dataIsian->firstWhere('id_kolom', $col->id);
                if ($sv) {
                    $updates = [
                        'nilai' => $normTo,
                        'status_bersih' => true,
                    ];
                    if ($sv->nilai_mentah === null) {
                        $updates['nilai_mentah'] = (string) ($sv->nilai ?? '');
                    }
                    $sv->update($updates);
                }
                $sub->update([
                    'dibersihkan_oleh' => $actorId,
                    'waktu_dibersihkan' => $now,
                    'status_validasi' => 'mentah',
                ]);
            }

            $this->persistFormLog(
                $form,
                'Standarisasi Nilai',
                "Mengubah \"{$fromTrim}\" -> \"{$normTo}\" pada {$affected} baris kolom {$col->label}",
                $actorId,
                'proses'
            );
        });

        return [
            'ok' => true,
            'affected' => $affected,
            'message' => "{$affected} sel \"{$fromTrim}\" pada kolom {$col->label} diseragamkan menjadi \"{$normTo}\".",
        ];
    }

    /**
     * Cap extreme numeric outliers to the IQR fence (Q1 - 1.5*IQR .. Q3 + 1.5*IQR) via Winsorization.
     *
     * @return array{ok: bool, affected: int, message: string}
     */
    public function winsorizeColumn(DataForm $form, int $actorId, string $fieldCode): array
    {
        $form->loadMissing('kolomFormulir');
        /** @var FormField|null $col */
        $col = $form->kolomFormulir->firstWhere('kode_kolom', $fieldCode);
        if (! $col) {
            return ['ok' => false, 'affected' => 0, 'message' => 'Kolom formulir tidak ditemukan.'];
        }

        if (! in_array($col->tipe_kolom, ['number', 'linear_scale', 'rating'], true)) {
            return ['ok' => false, 'affected' => 0, 'message' => 'Winsorization hanya berlaku untuk kolom numerik atau skala.'];
        }

        $activeSubs = $form->submissions()
            ->with(['dataIsian.kolomFormulir'])
            ->where('status_validasi', '!=', 'ditolak')
            ->get();

        $formItems = $form->items ?? [];
        $samples = [];
        foreach ($activeSubs as $sub) {
            $activeFieldIds = $this->quality->resolveActiveFieldIds($formItems, $sub->values ?? []);
            if (! isset($activeFieldIds[$fieldCode])) {
                continue;
            }
            $raw = trim((string) ($sub->values[$fieldCode] ?? ''));
            $num = $raw !== '' ? ChartPaletteService::parseNumeric($raw) : null;
            if ($num !== null) {
                $samples[] = ['sub' => $sub, 'value' => $num];
            }
        }

        if (count($samples) < 4) {
            return ['ok' => true, 'affected' => 0, 'message' => "Winsorization membutuhkan minimal 4 nilai numerik aktif pada kolom {$col->label}."];
        }

        $vals = array_map(fn (array $s): float => $s['value'], $samples);
        sort($vals);
        $q1 = $this->percentile($vals, 0.25);
        $q3 = $this->percentile($vals, 0.75);
        $iqr = $q3 - $q1;
        if ($iqr <= 0.0) {
            return ['ok' => true, 'affected' => 0, 'message' => "Tidak ditemukan rentang outlier IQR pada kolom {$col->label}."];
        }

        $low = $q1 - 1.5 * $iqr;
        $high = $q3 + 1.5 * $iqr;

        $cappedTargets = [];
        foreach ($samples as $sample) {
            $v = $sample['value'];
            if ($v < $low || $v > $high) {
                $capped = round(max($low, min($high, $v)), 2);
                $strVal = fmod($capped, 1.0) === 0.0 ? (string) (int) $capped : (string) $capped;
                $cappedTargets[] = ['sub' => $sample['sub'], 'new' => $strVal];
            }
        }

        $affected = count($cappedTargets);
        if ($affected === 0) {
            return ['ok' => true, 'affected' => 0, 'message' => "Tidak ditemukan outlier pada kolom {$col->label}."];
        }

        DB::transaction(function () use ($form, $col, $cappedTargets, $low, $high, $actorId, $affected): void {
            $now = now();
            foreach ($cappedTargets as $item) {
                /** @var FormSubmission $sub */
                $sub = $item['sub'];
                $sv = $sub->dataIsian->firstWhere('id_kolom', $col->id);
                if ($sv) {
                    $updates = [
                        'nilai' => $item['new'],
                        'status_bersih' => true,
                    ];
                    if ($sv->nilai_mentah === null) {
                        $updates['nilai_mentah'] = (string) ($sv->nilai ?? '');
                    }
                    $sv->update($updates);
                }
                $sub->update([
                    'dibersihkan_oleh' => $actorId,
                    'waktu_dibersihkan' => $now,
                    'status_validasi' => 'mentah',
                ]);
            }

            $lowStr = round($low, 2);
            $highStr = round($high, 2);
            $this->persistFormLog(
                $form,
                'Winsorization Outlier',
                "Membatasi {$affected} outlier pada {$col->label} ke batas IQR [{$lowStr} .. {$highStr}]",
                $actorId,
                'proses'
            );
        });

        return [
            'ok' => true,
            'affected' => $affected,
            'message' => "{$affected} nilai outlier pada kolom {$col->label} berhasil di-winsorize ke batas IQR.",
        ];
    }

    /**
     * Build Data-Mining-ready CSV columns and rows (cleaned + N/A indicator + Label Encoding + Min-Max/Z-Score).
     *
     * @param  Collection<int, FormSubmission>  $activeSubs
     * @return array{cols: array<int, string>, rows: array<int, array<int, string|int|float>>}
     */
    public function buildTransformedExport(DataForm $form, Collection $activeSubs): array
    {
        $form->loadMissing('kolomFormulir');
        $issuesMap = $this->quality->inspectSubmissions($form, $activeSubs);
        $profile = $this->profileForm($form, $activeSubs, $issuesMap);
        $activeFieldsBySub = $profile['active_fields_by_sub'] ?? [];
        $columnsMeta = collect($profile['columns'] ?? [])->keyBy('id');
        $encodings = collect($profile['transformation_preview']['encodings'] ?? [])->keyBy('field_id');
        $scalings = collect($profile['transformation_preview']['scalings'] ?? [])->keyBy('field_id');

        $cols = ['Kode', 'Responden', 'NIM', 'Waktu Pengisian'];
        $droppedSet = array_flip($form->droppedColumns());
        $fields = array_values(array_filter(
            $form->fields ?? [],
            fn (array $f): bool => ! isset($droppedSet[(string) ($f['id'] ?? '')])
        ));

        foreach ($fields as $field) {
            $fid = (string) ($field['id'] ?? '');
            $label = (string) ($field['label'] ?? $fid);
            $meta = $columnsMeta->get($fid, []);

            $cols[] = $label;
            if ((int) ($meta['not_applicable'] ?? 0) > 0) {
                $cols[] = "{$label} [Is_NA]";
            }
            if (! empty($meta['is_missing_flagged']) || (int) ($meta['missing'] ?? 0) > 0) {
                $cols[] = "{$label} [Is_Missing]";
            }
            if ($encodings->has($fid)) {
                $cols[] = "{$label} [Label_Encoded]";
            }
            if ($scalings->has($fid)) {
                $cols[] = "{$label} [MinMax_0_1]";
                $cols[] = "{$label} [ZScore]";
            }
        }

        $rows = [];
        foreach ($activeSubs as $sub) {
            $row = [
                $sub->code,
                $sub->user?->name ?? '-',
                $sub->user?->nim ?? '-',
                $sub->submittedFormatted(),
            ];

            foreach ($fields as $field) {
                $fid = (string) ($field['id'] ?? '');
                $meta = $columnsMeta->get($fid, []);
                $isActive = isset($activeFieldsBySub[$sub->id][$fid]);
                $raw = trim((string) ($sub->values[$fid] ?? ''));
                $isNa = ! $isActive && ($raw === '' || $this->quality->isNotApplicableMarker($raw));
                $isMissing = $isActive && $raw === '';
                $displayVal = $isNa ? ($raw !== '' ? $raw : 'Tidak Berlaku (N/A)') : (string) ($sub->values[$fid] ?? '');

                $row[] = $displayVal;

                if ((int) ($meta['not_applicable'] ?? 0) > 0) {
                    $row[] = $isNa ? 1 : 0;
                }

                if (! empty($meta['is_missing_flagged']) || (int) ($meta['missing'] ?? 0) > 0) {
                    $row[] = $isMissing ? 1 : 0;
                }

                if ($encodings->has($fid)) {
                    if ($isNa || $raw === '') {
                        $row[] = '';
                    } else {
                        $map = $encodings->get($fid)['mapping'] ?? [];
                        $norm = $this->quality->normalizeValue($field, $raw);
                        $key = $norm !== '' ? $norm : $raw;
                        $row[] = $map[$key] ?? ($map[$raw] ?? '');
                    }
                }

                if ($scalings->has($fid)) {
                    $scaleMeta = $scalings->get($fid);
                    $num = (! $isNa && $raw !== '') ? ChartPaletteService::parseNumeric($raw) : null;
                    if ($num === null) {
                        $row[] = '';
                        $row[] = '';
                    } else {
                        $min = (float) $scaleMeta['min'];
                        $max = (float) $scaleMeta['max'];
                        $mean = (float) $scaleMeta['mean'];
                        $std = (float) $scaleMeta['std_dev'];
                        $row[] = $max > $min ? round(($num - $min) / ($max - $min), 4) : 0.0;
                        $row[] = $std > 0.0 ? round(($num - $mean) / $std, 4) : 0.0;
                    }
                }
            }

            $rows[] = $row;
        }

        return [
            'cols' => $cols,
            'rows' => $rows,
        ];
    }

    /**
     * Validate cleanliness gate and mark active submissions valid so the form is ready for dataset creation.
     *
     * @return array{ok: bool, message: string, valid_count?: int, rejected_count?: int}
     */
    public function finalizeForm(DataForm $form, int $actorId): array
    {
        $form->loadMissing('kolomFormulir');
        $allSubs = $form->submissions()
            ->with(['user', 'dataIsian.kolomFormulir'])
            ->get();

        $activeSubs = $allSubs->where('status_validasi', '!=', 'ditolak')->values();
        if ($activeSubs->isEmpty()) {
            return [
                'ok' => false,
                'message' => 'Tidak ada baris aktif untuk difinalisasi. Impor atau tunggu pengisian minimal 1 baris valid.',
            ];
        }

        $issuesMap = $this->quality->inspectSubmissions($form, $allSubs);
        $dirtyRows = $activeSubs->filter(fn (FormSubmission $s): bool => ! empty($issuesMap[$s->id]))->count();
        if ($dirtyRows > 0) {
            return [
                'ok' => false,
                'message' => "Masih terdapat {$dirtyRows} baris aktif dengan masalah kualitas data. Jalankan normalisasi, deduplikasi, imputasi, atau perbaikan sel terlebih dahulu.",
            ];
        }

        $profile = $this->profileForm($form, $allSubs, $issuesMap);
        $rejectedCount = $allSubs->where('status_validasi', 'ditolak')->count();
        $validCount = $activeSubs->count();

        DB::transaction(function () use ($form, $activeSubs, $actorId, $profile, $validCount, $rejectedCount): void {
            $now = now();
            foreach ($activeSubs as $sub) {
                $sub->update([
                    'status_validasi' => 'valid',
                    'catatan_validasi' => null,
                    'dibersihkan_oleh' => $sub->dibersihkan_oleh ?? $actorId,
                    'waktu_dibersihkan' => $sub->waktu_dibersihkan ?? $now,
                ]);
                $sub->dataIsian()->update(['status_bersih' => true]);
            }

            $this->persistFormLog(
                $form,
                'Finalisasi Pre-processing',
                "Lulus verifikasi kualitas: {$validCount} baris valid siap dikemas menjadi dataset ({$rejectedCount} baris ditolak)",
                $actorId,
                'siap',
                [
                    'valid_count' => $validCount,
                    'rejected_count' => $rejectedCount,
                    'total_count' => $validCount + $rejectedCount,
                    'completeness_avg' => collect($profile['columns'])->avg('completeness_pct') ?? 100.0,
                ]
            );
        });

        return [
            'ok' => true,
            'message' => "Pre-processing selesai: {$validCount} baris dinyatakan valid dan siap dikemas menjadi dataset.",
            'valid_count' => $validCount,
            'rejected_count' => $rejectedCount,
        ];
    }

    public function markFormNeedsPreprocessing(DataForm $form): void
    {
        $total = $form->submissions()->count();
        $form->update([
            'status_preprocessing' => $total > 0 ? 'proses' : 'belum',
        ]);
    }

    /**
     * Append a structured log entry onto formulir.ringkasan_preprocessing.
     *
     * @param  array<string, mixed>|null  $snapshot
     */
    protected function persistFormLog(
        DataForm $form,
        string $action,
        string $detail,
        int $actorId,
        string $nextStatus,
        ?array $snapshot = null
    ): void {
        $form->refresh();
        $summary = is_array($form->ringkasan_preprocessing) ? $form->ringkasan_preprocessing : [];
        $logs = is_array($summary['logs'] ?? null) ? $summary['logs'] : [];
        $logs[] = [
            'action' => $action,
            'detail' => $detail,
            'actor_id' => $actorId,
            'at' => now()->toIso8601String(),
            'at_label' => now()->locale('id')->translatedFormat('j M Y, H.i'),
        ];
        $summary['logs'] = array_slice($logs, -25);
        if ($snapshot !== null) {
            $summary['snapshot'] = $snapshot;
        }

        $form->update([
            'status_preprocessing' => $nextStatus,
            'ringkasan_preprocessing' => $summary,
            'diproses_oleh' => $actorId,
            'waktu_diproses' => now(),
        ]);
    }
}
