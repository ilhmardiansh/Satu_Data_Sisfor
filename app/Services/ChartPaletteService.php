<?php

namespace App\Services;

class ChartPaletteService
{
    /**
     * @var array<string, array<int, string>>
     */
    public const PALETTES = [
        'sky' => ['#0069a8', '#00a6f4', '#74d4ff', '#182654', '#0284c7', '#64748b'],
        'blue' => ['#182654', '#1e3575', '#0069a8', '#00a6f4', '#74d4ff', '#64748b'],
        'indigo' => ['#4f46e5', '#818cf8', '#a5b4fc', '#312e81', '#c7d2fe', '#94a3b8'],
        'cyan' => ['#0891b2', '#22d3ee', '#67e8f9', '#164e63', '#a5f3fc', '#94a3b8'],
        'teal' => ['#0d9488', '#2dd4bf', '#5eead4', '#134e4a', '#99f6e4', '#94a3b8'],
        'violet' => ['#7c3aed', '#a78bfa', '#c4b5fd', '#4c1d95', '#ddd6fe', '#94a3b8'],
    ];

    /**
     * @var array<string, string>
     */
    public const KINDS = [
        'number' => 'Angka',
        'donut' => 'Donat',
        'pie' => 'Pai',
        'bar' => 'Batang',
        'hbar' => 'Horizontal',
        'line' => 'Garis',
        'area' => 'Area',
        'radar' => 'Radar',
    ];

    /**
     * @var array<string, string>
     */
    public const AGGREGATIONS = [
        'auto' => 'Otomatis',
        'count' => 'Hitung Jumlah Data (Frekuensi)',
        'sum' => 'Total Nilai (SUM)',
        'avg' => 'Rata-rata (AVG)',
        'none' => 'Tanpa Agregasi (Per Baris)',
    ];

    /**
     * @return array<int, string>
     */
    public static function palette(string $color): array
    {
        return self::PALETTES[$color] ?? self::PALETTES['sky'];
    }

    public static function isNaLike(mixed $value): bool
    {
        if ($value === null) {
            return true;
        }

        $clean = strtolower(trim((string) $value));
        if ($clean === '' || in_array($clean, ['-', 'n/a', 'na', 'null', 'tidak berlaku (n/a)', 'kosong (missing)'], true)) {
            return true;
        }

        return str_starts_with($clean, 'n/a') || str_starts_with($clean, 'tidak berlaku');
    }

    /**
     * Detect identifier columns such as NIM, NIP, NRP, NIK, Kode, ID, or phone numbers
     * that should never be plotted as continuous metric values.
     *
     * @param  array<int, array<int, mixed>>  $rows
     */
    public static function isIdentifierColumn(string $colName, array $rows = [], int $colIdx = -1): bool
    {
        $clean = trim($colName);
        if ($clean === '') {
            return false;
        }

        $lower = strtolower($clean);
        if (in_array($lower, ['no', 'no.', '#'], true)) {
            return true;
        }

        if (preg_match('/\b(nim|nip|nrp|nik|nisn|nidn|nuptk|npm|kode|id|telepon|telp|handphone|whatsapp|wa)\b/i', $clean) === 1) {
            return true;
        }

        if (preg_match('/\bno\.?\s*(hp|telp|telepon|wa|whatsapp|induk|identitas|registrasi|ktp|peserta|mahasiswa|dosen|urut)\b/i', $clean) === 1) {
            return true;
        }

        $isMetricHeader = preg_match('/\b(jumlah|total|nilai|skor|ipk|biaya|dana|rupiah|rp|anggaran|pendapatan|gaji|kuota|kapasitas|durasi|persen|rata|luas|berat|tinggi|poin|publikasi|mahasiswa|dosen|lulusan|mitra|produk|indeks|rasio|tahun)\b/i', $clean) === 1;

        if ($colIdx >= 0 && count($rows) >= 3 && ! $isMetricHeader) {
            $nonEmpty = [];
            foreach ($rows as $row) {
                $val = $row[$colIdx] ?? null;
                if (! self::isNaLike($val)) {
                    $nonEmpty[] = trim((string) $val);
                }
            }

            if (count($nonEmpty) >= 3) {
                $allLongDigits = true;
                foreach ($nonEmpty as $item) {
                    if (preg_match('/^\d{8,}$/', $item) !== 1) {
                        $allLongDigits = false;
                        break;
                    }
                }

                if ($allLongDigits) {
                    $uniqueRatio = count(array_unique($nonEmpty)) / count($nonEmpty);
                    if ($uniqueRatio >= 0.7) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    public static function parseNumeric(mixed $value): ?float
    {
        if (is_int($value) || is_float($value)) {
            return is_finite((float) $value) ? (float) $value : null;
        }

        $text = preg_replace('/rp|\s|%/i', '', (string) $value) ?? '';
        if ($text === '' || preg_match('/^-?[\d.,]+$/', $text) !== 1) {
            return null;
        }

        if (preg_match('/,\d{1,2}$/', $text) === 1) {
            $normalized = str_replace(',', '.', str_replace('.', '', $text));
        } elseif (preg_match('/^-?[\d,]*\.\d{1,2}$/', $text) === 1) {
            $normalized = str_replace(',', '', $text);
        } else {
            $normalized = str_replace(['.', ','], '', $text);
        }

        return is_numeric($normalized) ? (float) $normalized : null;
    }

    /**
     * Return column indexes whose values are numeric metrics (excluding identifier columns by default).
     *
     * @param  array<int, string>  $cols
     * @param  array<int, array<int, string|int|float>>  $rows
     * @return array<int, string>
     */
    public static function numericColumns(array $cols, array $rows, bool $excludeIdentifiers = true): array
    {
        if (empty($rows) || empty($cols)) {
            return [];
        }

        $numeric = [];
        foreach ($cols as $idx => $colName) {
            if ($excludeIdentifiers && self::isIdentifierColumn((string) $colName, $rows, (int) $idx)) {
                continue;
            }

            $allNumeric = true;
            $validCount = 0;
            foreach ($rows as $row) {
                if (! array_key_exists($idx, $row)) {
                    $allNumeric = false;
                    break;
                }
                if (self::isNaLike($row[$idx])) {
                    continue;
                }
                if (self::parseNumeric($row[$idx]) === null) {
                    $allNumeric = false;
                    break;
                }
                $validCount++;
            }

            if ($allNumeric && $validCount > 0) {
                $numeric[(int) $idx] = (string) $colName;
            }
        }

        return $numeric;
    }

    /**
     * Compute clean visualization series data from dataset columns and rows.
     *
     * @param  array<int, string>  $cols
     * @param  array<int, array<int, mixed>>  $rows
     * @return array<int, array{n: string, v: float|int}>
     */
    public static function resolveSeries(
        array $cols,
        array $rows,
        int $labelCol,
        int $valueCol,
        string $aggregation = 'auto',
        bool $excludeNa = true
    ): array {
        if (empty($rows)) {
            return [];
        }

        if ($valueCol < 0 || $aggregation === 'count') {
            $counts = [];
            foreach ($rows as $row) {
                $rawLabel = $row[$labelCol] ?? '';
                if (self::isNaLike($rawLabel)) {
                    if ($excludeNa) {
                        continue;
                    }
                    $label = 'Tidak diisi / N/A';
                } else {
                    $label = trim((string) $rawLabel);
                }

                $counts[$label] = ($counts[$label] ?? 0) + 1;
            }

            if (empty($counts)) {
                return [];
            }

            // Sort descending by frequency while keeping original encounter order on ties.
            $indexed = [];
            $order = 0;
            foreach ($counts as $name => $count) {
                $indexed[] = ['n' => (string) $name, 'v' => $count, 'order' => $order++];
            }

            usort($indexed, static function (array $a, array $b): int {
                if ($a['v'] === $b['v']) {
                    return $a['order'] <=> $b['order'];
                }

                return $b['v'] <=> $a['v'];
            });

            return array_map(
                static fn (array $item): array => ['n' => $item['n'], 'v' => $item['v']],
                $indexed
            );
        }

        $pairs = [];
        foreach ($rows as $row) {
            $rawLabel = $row[$labelCol] ?? '';
            $rawVal = $row[$valueCol] ?? null;

            if ($excludeNa && (self::isNaLike($rawLabel) || self::isNaLike($rawVal))) {
                continue;
            }

            $label = self::isNaLike($rawLabel) ? 'Tidak diisi / N/A' : trim((string) $rawLabel);
            $num = self::parseNumeric($rawVal);
            if ($num === null) {
                if ($excludeNa) {
                    continue;
                }
                $num = 0.0;
            }

            $pairs[] = ['n' => $label, 'v' => $num];
        }

        if (empty($pairs)) {
            return [];
        }

        $effectiveAgg = $aggregation;
        if ($effectiveAgg === 'auto') {
            $labels = array_column($pairs, 'n');
            $effectiveAgg = count(array_unique($labels)) < count($labels) ? 'sum' : 'none';
        }

        if ($effectiveAgg === 'none') {
            return array_map(
                static fn (array $item): array => [
                    'n' => $item['n'],
                    'v' => self::cleanNumeric($item['v']),
                ],
                $pairs
            );
        }

        $grouped = [];
        foreach ($pairs as $pair) {
            $key = $pair['n'];
            if (! isset($grouped[$key])) {
                $grouped[$key] = ['sum' => 0.0, 'count' => 0];
            }
            $grouped[$key]['sum'] += $pair['v'];
            $grouped[$key]['count']++;
        }

        $out = [];
        foreach ($grouped as $label => $stat) {
            $val = $effectiveAgg === 'avg'
                ? round($stat['sum'] / max(1, $stat['count']), 2)
                : $stat['sum'];
            $out[] = ['n' => (string) $label, 'v' => self::cleanNumeric($val)];
        }

        return $out;
    }

    /**
     * @param  array<int, string>  $cols
     * @param  array<int, array<int, mixed>>  $rows
     * @return array<int, array{
     *     index: int,
     *     name: string,
     *     uniqueCount: int,
     *     nonEmptyCount: int,
     *     naCount: int,
     *     isIdentifier: bool,
     *     isNumeric: bool,
     *     isTimeLike: bool,
     *     isIdealLabel: bool
     * }>
     */
    public static function columnMeta(array $cols, array $rows): array
    {
        $numericCols = self::numericColumns($cols, $rows);
        $meta = [];

        foreach ($cols as $idx => $colName) {
            $colStr = (string) $colName;
            $unique = [];
            $nonEmptyCount = 0;
            $naCount = 0;

            foreach ($rows as $row) {
                $val = $row[$idx] ?? null;
                if (self::isNaLike($val)) {
                    $naCount++;
                } else {
                    $nonEmptyCount++;
                    $unique[trim((string) $val)] = true;
                }
            }

            $uniqueCount = count($unique);
            $isIdentifier = self::isIdentifierColumn($colStr, $rows, (int) $idx);
            $isNumeric = array_key_exists((int) $idx, $numericCols);
            $isTimeLike = preg_match('/\b(tahun|semester|bulan|periode|tanggal|angkatan|triwulan|kuartal)\b/i', $colStr) === 1;
            $isIdealLabel = ! $isIdentifier && ! $isNumeric && $uniqueCount >= 2 && $uniqueCount <= 12;

            $meta[] = [
                'index' => (int) $idx,
                'name' => $colStr,
                'uniqueCount' => $uniqueCount,
                'nonEmptyCount' => $nonEmptyCount,
                'naCount' => $naCount,
                'isIdentifier' => $isIdentifier,
                'isNumeric' => $isNumeric,
                'isTimeLike' => $isTimeLike,
                'isIdealLabel' => $isIdealLabel,
            ];
        }

        return $meta;
    }

    /**
     * Suggest an accurate default axis, metric, aggregation, and diagram type for a dataset.
     *
     * @param  array<int, string>  $cols
     * @param  array<int, array<int, mixed>>  $rows
     * @return array{label_col: int, value_col: int, aggregation: string, kind: string}
     */
    public static function recommendConfig(array $cols, array $rows): array
    {
        if (empty($cols)) {
            return [
                'label_col' => 0,
                'value_col' => -1,
                'aggregation' => 'count',
                'kind' => 'bar',
            ];
        }

        $meta = self::columnMeta($cols, $rows);
        $numericCols = self::numericColumns($cols, $rows);
        $rowCount = count($rows);

        $labelCol = null;

        // If this is already a summary/rekap table with a clean first column (non-ID, unique labels), prefer col 0.
        $first = $meta[0] ?? null;
        if (
            ! empty($numericCols)
            && $first !== null
            && ! $first['isIdentifier']
            && (! $first['isNumeric'] || $first['isTimeLike'])
            && $first['uniqueCount'] >= 2
            && $first['uniqueCount'] === $first['nonEmptyCount']
            && $rowCount <= 20
        ) {
            $labelCol = 0;
        }

        if ($labelCol === null) {
            $bestScore = -1;
            foreach ($meta as $col) {
                if ($col['isIdentifier'] || $col['isNumeric'] || $col['uniqueCount'] < 2) {
                    continue;
                }

                $score = 0;
                if ($col['uniqueCount'] <= 6) {
                    $score += 60;
                } elseif ($col['uniqueCount'] <= 12) {
                    $score += 40;
                } elseif ($col['uniqueCount'] < $rowCount) {
                    $score += 15;
                }

                if ($col['naCount'] === 0) {
                    $score += 25;
                } else {
                    $score -= min(20, $col['naCount'] * 4);
                }

                if ($col['isTimeLike']) {
                    $score += 10;
                }

                // Slight penalty for free-text / person-name columns with uniqueness == total rows.
                if ($rowCount > 4 && $col['uniqueCount'] >= $rowCount) {
                    $score -= 10;
                }

                if ($score > $bestScore) {
                    $bestScore = $score;
                    $labelCol = $col['index'];
                }
            }
        }

        if ($labelCol === null) {
            foreach ($meta as $col) {
                if (! $col['isIdentifier']) {
                    $labelCol = $col['index'];
                    break;
                }
            }
        }

        $labelCol = $labelCol ?? 0;

        $valueCol = -1;
        $aggregation = 'count';
        foreach (array_keys($numericCols) as $numIdx) {
            if ((int) $numIdx !== $labelCol) {
                $valueCol = (int) $numIdx;
                $aggregation = 'auto';
                break;
            }
        }

        $previewSeries = self::resolveSeries($cols, $rows, $labelCol, $valueCol, $aggregation, true);
        $pointCount = count($previewSeries);
        $labelMeta = $meta[$labelCol] ?? null;

        if ($labelMeta && $labelMeta['isTimeLike'] && $pointCount >= 3) {
            $kind = 'line';
        } elseif ($valueCol === -1 && $pointCount >= 2 && $pointCount <= 4) {
            $kind = 'donut';
        } elseif ($pointCount >= 8) {
            $kind = 'hbar';
        } else {
            $kind = 'bar';
        }

        return [
            'label_col' => $labelCol,
            'value_col' => $valueCol,
            'aggregation' => $aggregation,
            'kind' => $kind,
        ];
    }

    private static function cleanNumeric(float $val): float|int
    {
        if (abs($val - round($val)) < 0.00001) {
            return (int) round($val);
        }

        return round($val, 2);
    }
}
