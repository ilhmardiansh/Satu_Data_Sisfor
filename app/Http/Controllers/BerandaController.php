<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Category;
use App\Models\Course;
use App\Models\DataLink;
use App\Models\Dataset;
use App\Models\Lecturer;
use App\Models\NewsArticle;
use App\Models\ProgramProfile;
use App\Models\Visualization;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        $profil = ProgramProfile::query()->first();
        $berita = NewsArticle::query()
            ->orderByDesc('created_at')
            ->orderBy('id')
            ->limit(6)
            ->get();
        $totalBerita = NewsArticle::query()->count();
        $prestasi = Achievement::query()
            ->orderByDesc('tahun')
            ->orderBy('id')
            ->get();
        $dosen = Lecturer::query()
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();
        $kurikulum = Course::query()
            ->orderByDesc('tahun')
            ->orderBy('semester')
            ->orderBy('kode_mk')
            ->get();
        $categories = Category::query()
            ->orderBy('id')
            ->get(['id', 'code', 'nama_kategori', 'deskripsi']);

        $datasetCountsByCat = Dataset::published()
            ->selectRaw('id_kategori, COUNT(*) as cnt')
            ->groupBy('id_kategori')
            ->pluck('cnt', 'id_kategori');

        $archiveCountsByCat = DataLink::query()
            ->whereNotNull('id_kategori')
            ->selectRaw('id_kategori, COUNT(*) as cnt')
            ->groupBy('id_kategori')
            ->pluck('cnt', 'id_kategori');

        $categoryDataCounts = [];
        foreach ($categories as $cat) {
            $categoryDataCounts[$cat->id] = (int) ($datasetCountsByCat[$cat->id] ?? 0) + (int) ($archiveCountsByCat[$cat->id] ?? 0);
        }

        $shownVisualizationsCount = Visualization::datasetCharts()
            ->with('dataset')
            ->get()
            ->filter(fn (Visualization $v): bool => $v->show && ($v->dataset?->isPublished() ?? false) && $v->dataset?->tipe_akses === 'public')
            ->count();

        $heroStats = [
            'datasets' => Dataset::published()->count(),
            'archives' => DataLink::query()->count(),
            'dashboards' => $shownVisualizationsCount,
            'categories' => $categories->count(),
        ];

        return view('pages.beranda', compact(
            'profil',
            'berita',
            'totalBerita',
            'prestasi',
            'dosen',
            'kurikulum',
            'categories',
            'categoryDataCounts',
            'heroStats'
        ));
    }
}
