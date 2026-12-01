<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DatasetController;
use App\Http\Controllers\Panel\CategoryController;
use App\Http\Controllers\Panel\CollectedDataController;
use App\Http\Controllers\Panel\ContentController;
use App\Http\Controllers\Panel\DataFormController;
use App\Http\Controllers\Panel\DataLinkController;
use App\Http\Controllers\Panel\DataRequestController;
use App\Http\Controllers\Panel\FormSubmissionController;
use App\Http\Controllers\Panel\ManageDatasetController;
use App\Http\Controllers\Panel\RingkasanController;
use App\Http\Controllers\Panel\UserController;
use App\Http\Controllers\Panel\VisualizationController;
use App\Http\Controllers\PengisianDataController;
use App\Http\Controllers\TentangController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Language switcher (ID / EN)
Route::post('/lang/{locale}', function (string $locale): RedirectResponse {
    session(['lang' => in_array($locale, ['id', 'en'], true) ? $locale : 'id']);

    return back();
})->name('lang.switch');

// Public pages
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dataset', [DatasetController::class, 'index'])->name('dataset');
Route::get('/dataset/{dataset:code}/pratinjau', [DatasetController::class, 'showPreviewPage'])->name('dataset.pratinjau');
Route::get('/dataset/{dataset:code}/ajukan', [DatasetController::class, 'showRequestPage'])->name('dataset.ajukan');
Route::get('/dataset/{dataset:code}/preview', [DatasetController::class, 'preview'])->name('dataset.preview');
Route::get('/dataset/{dataset:code}/download/{format}', [DatasetController::class, 'download'])->name('dataset.download');
Route::post('/dataset/{dataset:code}/request', [DatasetController::class, 'storeRequest'])->name('dataset.request');
Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
Route::get('/berita/{code}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/pengisian-data', [PengisianDataController::class, 'index'])->name('pengisian-data');
Route::get('/formulir-media/{path}', [DataFormController::class, 'serveMedia'])->where('path', '.*')->name('formulir.media');
Route::get('/formulir/{dataForm:code}', [FormSubmissionController::class, 'showPublicForm'])->name('formulir.show');
Route::get('/arsip-data/{dataLink:code}/buka', [DataLinkController::class, 'open'])->name('arsip-data.open');
Route::get('/tentang-kami', [TentangController::class, 'index'])->name('tentang-kami');

// Authentication
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Internal Panel (RBAC)
Route::prefix('panel')->name('panel.')->middleware('auth')->group(function (): void {
    Route::get('/', fn (): RedirectResponse => redirect()->route('panel.ringkasan'));
    Route::get('/ringkasan', [RingkasanController::class, 'index'])->name('ringkasan');

    // Riwayat & File attachment download (all authenticated roles)
    Route::get('/riwayat', [FormSubmissionController::class, 'history'])->name('riwayat');
    Route::get('/submissions/{submission:code}/file/{fieldId}', [FormSubmissionController::class, 'downloadFile'])->name('submissions.file');

    // Pengisian Formulir: Produsen Data & Admin (Wali Data 403)
    Route::middleware('role:produsen,admin')->group(function (): void {
        Route::get('/isi', [FormSubmissionController::class, 'index'])->name('isi');
        Route::post('/isi/{dataForm:code}/upload-chunk', [FormSubmissionController::class, 'uploadChunk'])->name('isi.upload-chunk');
        Route::post('/isi/{dataForm:code}', [FormSubmissionController::class, 'store'])->name('isi.submit');
    });

    // Staff: Wali Data & Admin
    Route::middleware('role:wali,admin')->group(function (): void {
        Route::get('/formulir', [DataFormController::class, 'index'])->name('formulir');
        Route::get('/formulir/buat', [DataFormController::class, 'create'])->name('formulir.create');
        Route::post('/formulir/media', [DataFormController::class, 'uploadMedia'])->name('formulir.media.upload');
        Route::post('/formulir', [DataFormController::class, 'store'])->name('formulir.store');
        Route::get('/formulir/{dataForm:code}/ubah', [DataFormController::class, 'edit'])->name('formulir.edit');
        Route::post('/formulir/{dataForm:code}/duplikat', [DataFormController::class, 'duplicate'])->name('formulir.duplicate');
        Route::put('/formulir/{dataForm:code}', [DataFormController::class, 'update'])->name('formulir.update');
        Route::patch('/formulir/{dataForm:code}/toggle', [DataFormController::class, 'toggleActive'])->name('formulir.toggle');
        Route::delete('/formulir/{dataForm:code}', [DataFormController::class, 'destroy'])
            ->middleware('role:admin')
            ->name('formulir.destroy');

        // Fase Pre-processing Data (kanonis /panel/preprocessing + alias /panel/data)
        Route::get('/preprocessing', [CollectedDataController::class, 'index'])->name('preprocessing');
        Route::get('/data', fn (Request $request): RedirectResponse => redirect()->route('panel.preprocessing', $request->query()))->name('data');

        Route::get('/preprocessing/{dataForm:code}/csv', [CollectedDataController::class, 'exportCsv'])->name('preprocessing.csv');
        Route::get('/preprocessing/{dataForm:code}/csv-transformed', [CollectedDataController::class, 'exportTransformedCsv'])->name('preprocessing.csv-transformed');
        Route::get('/data/{dataForm:code}/csv', [CollectedDataController::class, 'exportCsv'])->name('data.csv');
        Route::post('/preprocessing/{dataForm:code}/import', [CollectedDataController::class, 'importResponses'])->name('preprocessing.import');
        Route::post('/data/{dataForm:code}/import', [CollectedDataController::class, 'importResponses'])->name('data.import');

        Route::post('/preprocessing/{dataForm:code}/normalize', [CollectedDataController::class, 'normalizeBatch'])->name('preprocessing.normalize');
        Route::post('/preprocessing/{dataForm:code}/replace-value', [CollectedDataController::class, 'replaceValueBatch'])->name('preprocessing.replace-value');
        Route::post('/preprocessing/{dataForm:code}/winsorize', [CollectedDataController::class, 'winsorizeBatch'])->name('preprocessing.winsorize');
        Route::post('/preprocessing/{dataForm:code}/deduplicate', [CollectedDataController::class, 'deduplicateBatch'])->name('preprocessing.deduplicate');
        Route::post('/preprocessing/{dataForm:code}/impute', [CollectedDataController::class, 'imputeBatch'])->name('preprocessing.impute');
        Route::post('/preprocessing/{dataForm:code}/restore-column', [CollectedDataController::class, 'restoreColumnBatch'])->name('preprocessing.restore-column');
        Route::post('/preprocessing/{dataForm:code}/standard-clean', [CollectedDataController::class, 'runStandardBatch'])->name('preprocessing.standard');
        Route::post('/preprocessing/{dataForm:code}/finalize', [CollectedDataController::class, 'finalizePreprocessing'])->name('preprocessing.finalize');

        Route::get('/preprocessing/submissions/{submission:code}/perbaiki', [CollectedDataController::class, 'editSubmission'])->name('preprocessing.submissions.edit');
        Route::post('/preprocessing/submissions/{submission:code}/upload-chunk', [CollectedDataController::class, 'uploadSubmissionChunk'])->name('preprocessing.submissions.upload-chunk');
        Route::put('/preprocessing/submissions/{submission:code}', [CollectedDataController::class, 'updateSubmission'])->name('data.submissions.update');
        Route::patch('/preprocessing/submissions/{submission:code}/status', [CollectedDataController::class, 'updateSubmissionStatus'])->name('preprocessing.submissions.status');
        Route::delete('/preprocessing/submissions/{submission:code}', [CollectedDataController::class, 'destroySubmission'])->name('data.submissions.destroy');
        Route::get('/preprocessing/{dataForm:code}', [CollectedDataController::class, 'show'])->name('preprocessing.show');

        Route::get('/kategori', [CategoryController::class, 'index'])->name('kategori');
        Route::post('/kategori', [CategoryController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])
            ->middleware('role:admin')
            ->name('kategori.destroy');

        Route::get('/dataset', [ManageDatasetController::class, 'index'])->name('dataset');
        Route::get('/dataset/buat', [ManageDatasetController::class, 'create'])->name('dataset.create');
        Route::post('/dataset/from-form', [ManageDatasetController::class, 'storeFromForm'])->name('dataset.from-form');
        Route::get('/dataset/{dataset:code}', [ManageDatasetController::class, 'show'])->name('dataset.show');
        Route::get('/dataset/{dataset:code}/ubah', [ManageDatasetController::class, 'edit'])->name('dataset.edit');
        Route::patch('/dataset/{dataset:code}/access', [ManageDatasetController::class, 'toggleAccess'])->name('dataset.access');
        Route::patch('/dataset/{dataset:code}/publish', [ManageDatasetController::class, 'togglePublish'])->name('dataset.publish');
        Route::post('/dataset/{dataset:code}/sync', [ManageDatasetController::class, 'syncFromForm'])->name('dataset.sync');
        Route::put('/dataset/{dataset:code}', [ManageDatasetController::class, 'update'])->name('dataset.update');
        Route::delete('/dataset/{dataset:code}', [ManageDatasetController::class, 'destroy'])->name('dataset.destroy');

        Route::get('/tautan-data', [DataLinkController::class, 'index'])->name('tautan');
        Route::get('/tautan-data/buat', [DataLinkController::class, 'create'])->name('tautan.create');
        Route::post('/tautan-data', [DataLinkController::class, 'store'])->name('tautan.store');
        Route::get('/tautan-data/{dataLink:code}/ubah', [DataLinkController::class, 'edit'])->name('tautan.edit');
        Route::put('/tautan-data/{dataLink:code}', [DataLinkController::class, 'update'])->name('tautan.update');
        Route::patch('/tautan-data/{dataLink:code}/akses', [DataLinkController::class, 'updateAccess'])->name('tautan.access');
        Route::delete('/tautan-data/{dataLink:code}', [DataLinkController::class, 'destroy'])->name('tautan.destroy');

        Route::get('/visualisasi', [VisualizationController::class, 'index'])->name('visualisasi');
        Route::get('/visualisasi/buat', [VisualizationController::class, 'create'])->name('visualisasi.create');
        Route::get('/visualisasi/{visualization:code}/ubah', [VisualizationController::class, 'edit'])->name('visualisasi.edit');
        Route::post('/visualisasi', [VisualizationController::class, 'store'])->name('visualisasi.store');
        Route::post('/visualisasi/muat-contoh', [VisualizationController::class, 'seedSample'])->name('visualisasi.seed-sample');
        Route::put('/visualisasi/{visualization:code}', [VisualizationController::class, 'update'])->name('visualisasi.update');
        Route::patch('/visualisasi/{visualization:code}/toggle', [VisualizationController::class, 'toggle'])->name('visualisasi.toggle');
        Route::patch('/visualisasi/{visualization:code}/kind', [VisualizationController::class, 'updateKind'])->name('visualisasi.kind');
        Route::delete('/visualisasi/{visualization:code}', [VisualizationController::class, 'destroy'])->name('visualisasi.destroy');

        Route::get('/permohonan', [DataRequestController::class, 'index'])->name('permohonan');
        Route::get('/permohonan/{dataRequest:code}/surat', [DataRequestController::class, 'downloadLetter'])->name('permohonan.letter');
        Route::post('/permohonan/{dataRequest:code}/decide', [DataRequestController::class, 'decide'])->name('permohonan.decide');
    });

    // Admin only
    Route::middleware('role:admin')->group(function (): void {
        Route::post('/reset-demo', [RingkasanController::class, 'resetDemo'])->name('reset-demo');

        Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna');
        Route::post('/pengguna', [UserController::class, 'store'])->name('pengguna.store');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('pengguna.update');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('pengguna.destroy');

        Route::get('/konten', [ContentController::class, 'index'])->name('konten');
        Route::put('/konten/profil', [ContentController::class, 'updateProfil'])->name('konten.profil.update');

        Route::post('/konten/dosen', [ContentController::class, 'storeLecturer'])->name('konten.dosen.store');
        Route::put('/konten/dosen/{lecturer}', [ContentController::class, 'updateLecturer'])->name('konten.dosen.update');
        Route::delete('/konten/dosen/{lecturer}', [ContentController::class, 'destroyLecturer'])->name('konten.dosen.destroy');

        Route::post('/konten/prestasi', [ContentController::class, 'storeAchievement'])->name('konten.prestasi.store');
        Route::put('/konten/prestasi/{achievement}', [ContentController::class, 'updateAchievement'])->name('konten.prestasi.update');
        Route::delete('/konten/prestasi/{achievement}', [ContentController::class, 'destroyAchievement'])->name('konten.prestasi.destroy');

        Route::post('/konten/berita', [ContentController::class, 'storeNews'])->name('konten.berita.store');
        Route::put('/konten/berita/{newsArticle}', [ContentController::class, 'updateNews'])->name('konten.berita.update');
        Route::delete('/konten/berita/{newsArticle}', [ContentController::class, 'destroyNews'])->name('konten.berita.destroy');

        Route::post('/konten/kurikulum', [ContentController::class, 'storeCourse'])->name('konten.kurikulum.store');
        Route::put('/konten/kurikulum/{course}', [ContentController::class, 'updateCourse'])->name('konten.kurikulum.update');
        Route::delete('/konten/kurikulum/{course}', [ContentController::class, 'destroyCourse'])->name('konten.kurikulum.destroy');

        Route::prefix('tentang')->name('tentang.')->group(function (): void {
            Route::get('/sejarah', [ContentController::class, 'sejarah'])->name('sejarah');
            Route::put('/sejarah', [ContentController::class, 'updateSejarah'])->name('sejarah.update');

            Route::get('/visi-misi', [ContentController::class, 'visiMisi'])->name('visi-misi');
            Route::put('/visi-misi', [ContentController::class, 'updateVisiMisi'])->name('visi-misi.update');

            Route::get('/dosen', [ContentController::class, 'dosen'])->name('dosen');

            Route::get('/detail', [ContentController::class, 'detail'])->name('detail');
            Route::put('/detail', [ContentController::class, 'updateDetail'])->name('detail.update');
        });
    });
});
