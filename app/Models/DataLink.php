<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataLink extends Model
{
    protected $table = 'tautan_data';

    /**
     * @var array<string, string>
     */
    public const PERIOD_CATEGORIES = [
        'tahunan' => 'Tahunan',
        'semester' => 'Setiap Semester',
        'bulanan' => 'Bulanan',
        'triwulan' => 'Triwulan',
    ];

    /**
     * @var array<string, string>
     */
    public const ACCESS_LEVELS = [
        'publik' => 'Publik',
        'terbatas' => 'Terbatas',
        'private' => 'Private',
    ];

    /**
     * @var array<int, string>
     */
    public const SEMESTER_OPTIONS = [
        'Semester Ganjil',
        'Semester Genap',
    ];

    /**
     * @var array<int, string>
     */
    public const QUARTER_OPTIONS = [
        'Triwulan I (Jan–Mar)',
        'Triwulan II (Apr–Jun)',
        'Triwulan III (Jul–Sep)',
        'Triwulan IV (Okt–Des)',
    ];

    /**
     * @var array<int, string>
     */
    public const MONTH_OPTIONS = [
        'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember',
    ];

    protected $fillable = [
        'code',
        'id_kategori',
        'judul',
        'deskripsi',
        'kategori_periode',
        'tahun',
        'label_periode',
        'tautan_url',
        'nama_platform',
        'jalur_berkas',
        'nama_berkas',
        'ukuran_berkas',
        'mime_berkas',
        'tipe_akses',
        'catatan_akses',
        'dibuat_oleh',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'ukuran_berkas' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_kategori');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function periodCategoryLabel(): string
    {
        return self::PERIOD_CATEGORIES[$this->kategori_periode] ?? ucfirst((string) $this->kategori_periode);
    }

    public function accessLabel(): string
    {
        return self::ACCESS_LEVELS[$this->tipe_akses] ?? ucfirst((string) $this->tipe_akses);
    }

    public function hasLink(): bool
    {
        return trim((string) $this->tautan_url) !== '';
    }

    public function hasFile(): bool
    {
        return trim((string) $this->jalur_berkas) !== '';
    }

    public function formattedFileSize(): ?string
    {
        $bytes = $this->ukuran_berkas;
        if ($bytes === null || $bytes <= 0) {
            return null;
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.').' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1, ',', '.').' KB';
        }

        return $bytes.' B';
    }

    public function isAccessibleBy(?User $user): bool
    {
        return match ($this->tipe_akses) {
            'publik' => true,
            'terbatas' => $user !== null,
            default => $user !== null && $user->isStaff(),
        };
    }

    public static function detectPlatform(?string $url): ?string
    {
        $clean = trim((string) $url);
        if ($clean === '') {
            return null;
        }

        $host = strtolower((string) parse_url($clean, PHP_URL_HOST));
        $path = strtolower((string) parse_url($clean, PHP_URL_PATH));

        if ($host === '') {
            return 'Tautan Eksternal';
        }

        if (str_contains($host, 'docs.google.com')) {
            if (str_contains($path, '/spreadsheets')) {
                return 'Google Sheets';
            }
            if (str_contains($path, '/presentation')) {
                return 'Google Slides';
            }
            if (str_contains($path, '/forms')) {
                return 'Google Forms';
            }

            return 'Google Docs';
        }

        if (str_contains($host, 'drive.google.com')) {
            return 'Google Drive';
        }

        if (str_contains($host, 'onedrive.live.com') || str_contains($host, '1drv.ms')) {
            return 'OneDrive';
        }

        if (str_contains($host, 'sharepoint.com')) {
            return 'SharePoint';
        }

        if (str_contains($host, 'dropbox.com')) {
            return 'Dropbox';
        }

        if (str_contains($host, 'github.com')) {
            return 'GitHub';
        }

        if (str_contains($host, 'notion.so') || str_contains($host, 'notion.site')) {
            return 'Notion';
        }

        return preg_replace('/^www\./', '', $host) ?: 'Tautan Eksternal';
    }
}
