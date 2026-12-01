<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataRequest extends Model
{
    protected $table = 'permohonan_data';

    public const PURPOSES = [
        'Penelitian / tugas akhir',
        'Akreditasi & penjaminan mutu',
        'Pelaporan instansi',
        'Publikasi / jurnalistik',
        'Perencanaan program',
        'Lainnya',
    ];

    public const REQUESTER_TYPES = [
        'Mahasiswa',
        'Dosen / Peneliti',
        'Tenaga Kependidikan',
        'Instansi / Eksternal',
    ];

    protected $fillable = [
        'code',
        'id_dataset',
        'diajukan_oleh',
        'session_token',
        'nama_pemohon',
        'email_pemohon',
        'hp_pemohon',
        'nim_pemohon',
        'instansi_pemohon',
        'status_pemohon',
        'tujuan',
        'alasan',
        'surat_permohonan_path',
        'surat_permohonan_nama',
        'surat_permohonan_size',
        'status',
        'catatan_konfirmasi',
        'dikonfirmasi_oleh',
        'waktu_pengajuan',
        'waktu_konfirmasi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'waktu_pengajuan' => 'datetime',
            'waktu_konfirmasi' => 'datetime',
        ];
    }

    protected function datasetId(): Attribute
    {
        return Attribute::make(get: fn (): int => (int) $this->id_dataset);
    }

    protected function userId(): Attribute
    {
        return Attribute::make(get: fn (): ?int => $this->diajukan_oleh !== null ? (int) $this->diajukan_oleh : null);
    }

    protected function nama(): Attribute
    {
        return Attribute::make(get: fn (): string => (string) $this->nama_pemohon);
    }

    protected function email(): Attribute
    {
        return Attribute::make(get: fn (): string => (string) $this->email_pemohon);
    }

    protected function hp(): Attribute
    {
        return Attribute::make(get: fn (): string => (string) $this->hp_pemohon);
    }

    protected function nim(): Attribute
    {
        return Attribute::make(get: fn (): string => (string) $this->nim_pemohon);
    }

    protected function deskripsi(): Attribute
    {
        return Attribute::make(get: fn (): string => (string) $this->alasan);
    }

    protected function note(): Attribute
    {
        return Attribute::make(get: fn (): ?string => $this->catatan_konfirmasi);
    }

    protected function decidedBy(): Attribute
    {
        return Attribute::make(get: fn (): ?int => $this->dikonfirmasi_oleh !== null ? (int) $this->dikonfirmasi_oleh : null);
    }

    protected function requestedAt(): Attribute
    {
        return Attribute::make(get: fn () => $this->waktu_pengajuan);
    }

    protected function decidedAt(): Attribute
    {
        return Attribute::make(get: fn () => $this->waktu_konfirmasi);
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class, 'id_dataset');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diajukan_oleh');
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }

    public function hasLetter(): bool
    {
        return filled($this->surat_permohonan_path);
    }

    public function letterExtension(): string
    {
        $source = (string) ($this->surat_permohonan_nama ?: $this->surat_permohonan_path);

        return strtoupper(pathinfo($source, PATHINFO_EXTENSION) ?: 'FILE');
    }

    public function letterPreviewable(): bool
    {
        return in_array(strtolower($this->letterExtension()), ['pdf', 'jpg', 'jpeg', 'png'], true);
    }

    public function letterSizeFormatted(): string
    {
        $bytes = (int) ($this->surat_permohonan_size ?? 0);
        if ($bytes <= 0) {
            return '';
        }
        if ($bytes < 1024) {
            return $bytes.' B';
        }
        if ($bytes < 1024 * 1024) {
            return number_format($bytes / 1024, 1, ',', '.').' KB';
        }

        return number_format($bytes / (1024 * 1024), 2, ',', '.').' MB';
    }

    /**
     * Confirm approval or rejection per DPPL konfirmasiPermohonan().
     */
    public function konfirmasiPermohonan(string $status, ?string $catatan, int $deciderId): void
    {
        $cleanNote = trim((string) ($catatan ?? ''));

        $this->update([
            'status' => $status,
            'catatan_konfirmasi' => $cleanNote !== '' ? $cleanNote : null,
            'dikonfirmasi_oleh' => $deciderId,
            'waktu_konfirmasi' => now(),
        ]);
    }
}
