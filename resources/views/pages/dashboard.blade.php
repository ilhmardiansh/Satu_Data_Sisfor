@extends('layouts.app')

@section('title', 'Dashboard Sistem Informasi - Satu Data UNUSA')

@section('content')
@php
    $allMetricCards = [];
    foreach ($metrics['akademik1'] as $idx => $m) {
        $allMetricCards['ak1_'.$idx] = $m;
    }
    foreach ($metrics['akademik2'] as $idx => $m) {
        $allMetricCards['ak2_'.$idx] = $m;
    }
    foreach ($metrics['nonakademik1'] as $idx => $m) {
        $allMetricCards['nak1_'.$idx] = $m;
    }
    foreach ($metrics['nonakademik2'] as $idx => $m) {
        $allMetricCards['nak2_'.$idx] = $m;
    }
@endphp

<main>
    <!-- Header Arsitektural Dashboard (UNUSA Royal Blue + Three.js Waves) -->
    <section class="sd-royal-hero {{ ! empty($vizList) ? 'sd-royal-hero-fade-sky' : 'sd-royal-hero-fade' }} relative isolate overflow-hidden text-white">
        <div data-scene="waves"
             aria-hidden="true"
             class="pointer-events-none absolute inset-0 opacity-65"
             style="mask-image: radial-gradient(ellipse at top right, #000 48%, transparent 94%); -webkit-mask-image: radial-gradient(ellipse at top right, #000 48%, transparent 94%);"></div>

        <div class="relative z-10 w-full px-4 pt-24 pb-20 sm:px-6 sm:pt-28 sm:pb-24 lg:px-10 xl:px-12">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="max-w-3xl">
                    <nav aria-label="Breadcrumb" class="text-xs text-sky-100/80 sm:text-sm">
                        <a href="{{ route('beranda') }}" class="sd-focus-dark transition hover:text-white">{{ $t('Beranda', 'Home') }}</a>
                        <span class="mx-1.5 text-white/40">/</span>
                        <span class="font-semibold text-[#7DD3FC]">Dashboard</span>
                    </nav>
                    <h1 class="mt-2 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-3xl lg:text-[34px]">
                        Dashboard <span class="sd-royal-accent-text">Sistem Informasi</span>
                    </h1>
                    <p class="mt-2 max-w-2xl text-xs leading-relaxed text-sky-100/85 sm:text-sm">
                        {{ $t(
                            'Indikator kinerja tridharma, sumber daya, dan mutu Program Studi Sistem Informasi UNUSA. Ubah parameter maupun tipe grafik langsung di setiap kartu.',
                            'Tridharma performance indicators, resources, and quality assurance for UNUSA Information Systems. Switch parameters or chart types directly on each card.'
                        ) }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('dataset') }}" class="sd-btn-glass sd-focus-dark text-xs sm:text-sm">
                        <i data-lucide="database" class="h-4 w-4 text-[#7DD3FC]" aria-hidden="true"></i>
                        {{ $t('Buka Katalog Dataset', 'Open Dataset Catalog') }}
                    </a>
                </div>
            </div>

            <!-- 4 Kartu KPI Glassmorphic + Navigasi Seksi Cepat -->
            <div class="mt-7 grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">
                <div class="sd-royal-glass rounded-2xl p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-wider text-sky-100/85 uppercase">{{ $t('Indikator Inti', 'Core Indicators') }}</span>
                        <span class="grid h-8 w-8 place-items-center rounded-xl bg-sky-400/20 text-[#7DD3FC]">
                            <i data-lucide="gauge" class="h-4 w-4" aria-hidden="true"></i>
                        </span>
                    </div>
                    <p class="mt-2 text-2xl font-extrabold tracking-tight tabular-nums text-white sm:text-3xl">{{ $summaryStats['metricCards'] }}</p>
                    <p class="mt-0.5 text-[11px] text-sky-100/75">{{ $t('Akademik & Non-Akademik', 'Academic & Non-Academic') }}</p>
                </div>

                <div class="sd-royal-glass rounded-2xl p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-wider text-sky-100/85 uppercase">{{ $t('Visualisasi Pilihan', 'Featured Charts') }}</span>
                        <span class="grid h-8 w-8 place-items-center rounded-xl bg-indigo-400/20 text-indigo-200">
                            <i data-lucide="bar-chart-3" class="h-4 w-4" aria-hidden="true"></i>
                        </span>
                    </div>
                    <p class="mt-2 text-2xl font-extrabold tracking-tight tabular-nums text-white sm:text-3xl">{{ $summaryStats['featuredCharts'] }}</p>
                    <p class="mt-0.5 text-[11px] text-sky-100/75">{{ $t('Grafik interaktif tayang', 'Live interactive charts') }}</p>
                </div>

                <div class="sd-royal-glass rounded-2xl p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-wider text-sky-100/85 uppercase">{{ $t('Dataset Publik', 'Public Datasets') }}</span>
                        <span class="grid h-8 w-8 place-items-center rounded-xl bg-emerald-400/20 text-emerald-300">
                            <i data-lucide="table-2" class="h-4 w-4" aria-hidden="true"></i>
                        </span>
                    </div>
                    <p class="mt-2 text-2xl font-extrabold tracking-tight tabular-nums text-white sm:text-3xl">{{ $summaryStats['publicDatasets'] }}</p>
                    <p class="mt-0.5 text-[11px] text-sky-100/75">{{ $t('Terbuka untuk diunduh', 'Open for download') }}</p>
                </div>

                <div class="sd-royal-glass rounded-2xl p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-wider text-sky-100/85 uppercase">{{ $t('Kategori Data', 'Data Categories') }}</span>
                        <span class="grid h-8 w-8 place-items-center rounded-xl bg-amber-400/20 text-amber-200">
                            <i data-lucide="layers" class="h-4 w-4" aria-hidden="true"></i>
                        </span>
                    </div>
                    <p class="mt-2 text-2xl font-extrabold tracking-tight tabular-nums text-white sm:text-3xl">{{ $summaryStats['categories'] }}</p>
                    <p class="mt-0.5 text-[11px] text-sky-100/75">{{ $t('Domain data aktif', 'Active data domains') }}</p>
                </div>
            </div>

            @if(! empty($vizList) || $summaryStats['metricCards'] > 0)
                <nav aria-label="{{ $t('Loncat ke seksi', 'Jump to section') }}" class="mt-5 flex flex-wrap items-center gap-2">
                    <span class="mr-1 text-[11px] font-bold tracking-wider text-sky-100/75 uppercase">{{ $t('Lompat cepat:', 'Quick jump:') }}</span>
                    @if(! empty($vizList))
                        <a href="#visualisasi-pilihan" class="sd-focus-dark inline-flex min-h-[34px] items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3.5 py-1 text-xs font-semibold text-white transition hover:border-sky-300/60 hover:bg-white/18">
                            <i data-lucide="bar-chart-3" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                            {{ $t('Visualisasi Prodi', 'Featured Charts') }}
                        </a>
                    @endif
                    @if($summaryStats['metricCards'] > 0)
                        <a href="#seksi-akademik" class="sd-focus-dark inline-flex min-h-[34px] items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3.5 py-1 text-xs font-semibold text-white transition hover:border-sky-300/60 hover:bg-white/18">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#7DD3FC]" aria-hidden="true"></span>
                            {{ $t('A. Akademik', 'A. Academic') }}
                        </a>
                        <a href="#seksi-non-akademik" class="sd-focus-dark inline-flex min-h-[34px] items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3.5 py-1 text-xs font-semibold text-white transition hover:border-sky-300/60 hover:bg-white/18">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-300" aria-hidden="true"></span>
                            {{ $t('N. Non-Akademik', 'N. Non-Academic') }}
                        </a>
                    @endif
                </nav>
            @endif
        </div>
    </section>

    <!-- Visualisasi Pilihan Prodi (Galeri Asimetris Terbuka) -->
    @if(! empty($vizList))
        <section id="visualisasi-pilihan" class="scroll-mt-20 bg-gradient-to-b from-[#F4F8FD] via-[#F8FBFF] to-white py-10 sm:py-12">
            <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-12">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#182654] text-[#74D4FF]">
                            <i data-lucide="bar-chart-3" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                                {{ $t('Visualisasi pilihan prodi', 'Featured visualizations') }}
                            </h2>
                            <p class="mt-0.5 text-sm text-[#475569]">
                                {{ $t('Disusun Wali Data langsung dari dataset publik dan hasil pengumpulan instrumen resmi prodi', 'Curated by the Data Steward directly from published study program datasets') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                        <select id="vizFilterCat"
                                onchange="filterVizCards()"
                                aria-label="{{ $t('Kategori', 'Category') }}"
                                class="min-h-[42px] min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium text-slate-800 outline-none transition-colors hover:border-[#0069a8] focus:border-[#0069a8] sm:flex-none">
                            <option value="all">{{ $t('Semua kategori', 'All categories') }}</option>
                            @foreach($cats as $c)
                                <option value="{{ $c['code'] }}" {{ $selectedCat === $c['code'] ? 'selected' : '' }}>
                                    {{ $c['name'] }}
                                </option>
                            @endforeach
                        </select>

                        <select id="vizFilterYear"
                                onchange="filterVizCards()"
                                aria-label="{{ $t('Tahun', 'Year') }}"
                                class="min-h-[42px] min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium text-slate-800 outline-none transition-colors hover:border-[#0069a8] focus:border-[#0069a8] sm:flex-none">
                            <option value="all">{{ $t('Semua tahun', 'All years') }}</option>
                            @foreach($years as $y)
                                <option value="{{ $y }}" {{ $selectedYear === (string) $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endforeach
                        </select>

                        <button type="button"
                                id="vizResetBtn"
                                onclick="resetVizFilters()"
                                class="hidden min-h-[42px] items-center justify-center rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-semibold text-[#0069a8] transition-colors hover:border-[#0069a8] hover:bg-[#f0f9ff]">
                            Reset
                        </button>
                    </div>
                </div>

                <div id="vizCardsGrid" class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    @foreach($vizList as $vIdx => $v)
                        @php $isLead = ($vIdx === 0 && count($vizList) > 1); @endphp
                        <article id="vizCardArt_{{ $vIdx }}"
                                 data-cat="{{ $v['kategori'] }}"
                                 data-year="{{ $v['tahun'] }}"
                                 data-donut-card
                                 class="viz-card-item sd-card sd-card-hover flex flex-col p-5 sm:p-6 {{ $isLead ? 'lg:col-span-2' : '' }}">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <span class="rounded-md bg-[#f0f9ff] px-2 py-0.5 font-semibold tabular-nums text-[#0069a8]">{{ $v['id'] }}</span>
                                        <span class="font-semibold text-[#475569]">{{ $v['kategoriName'] }}</span>
                                        <span class="text-slate-400">·</span>
                                        <span class="font-medium tabular-nums text-[#475569]">{{ $v['tahun'] }}</span>
                                    </div>
                                    <h3 class="mt-2 text-lg font-extrabold tracking-tight text-slate-900">{{ $v['title'] }}</h3>
                                    <p class="mt-1 truncate text-xs font-medium text-[#475569]" title="{{ $v['datasetTitle'] }}">
                                        Sumber: {{ $v['datasetTitle'] }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <button type="button"
                                            onclick="openVizDetail({{ $vIdx }})"
                                            class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 transition-colors hover:border-[#0069a8] hover:text-[#0069a8]">
                                        <i data-lucide="table-2" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        {{ $t('Lihat Data', 'View Data') }}
                                    </button>
                                    <a href="{{ $v['datasetUrl'] }}"
                                       class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border border-slate-200 bg-[#f6f9fc] px-3 py-1.5 text-xs font-bold text-[#0069a8] transition-colors hover:border-[#0069a8] hover:bg-[#f0f9ff]">
                                        <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        {{ $t('Lihat dataset', 'View dataset') }}
                                    </a>
                                </div>
                            </div>

                            <div class="mt-4 space-y-3">
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <label class="block">
                                        <span class="mb-1 block text-[11px] font-semibold tracking-wide text-[#475569] uppercase">Parameter Nilai</span>
                                        <select id="vizCol_{{ $vIdx }}"
                                                onchange="updateVizCard({{ $vIdx }})"
                                                aria-label="Parameter nilai {{ $v['title'] }}"
                                                class="min-h-[40px] w-full rounded-xl border border-slate-200 bg-[#f6f9fc] px-3 py-1.5 text-xs font-semibold text-slate-800 outline-none transition-colors hover:border-[#0069a8] focus:border-[#0069a8]">
                                            @foreach(($v['metricOptions'] ?? $v['numericCols']) as $cIdx => $cName)
                                                <option value="{{ $cIdx }}" {{ (int) $cIdx === (int) $v['valueCol'] ? 'selected' : '' }}>
                                                    {{ $cName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </label>

                                    <div>
                                        <span class="mb-1 block text-[11px] font-semibold tracking-wide text-[#475569] uppercase">Tampilan</span>
                                        <div class="grid grid-cols-2 gap-1 rounded-xl border border-slate-200 bg-[#f6f9fc] p-1 text-xs font-bold">
                                            <button type="button"
                                                    id="vizViewChartBtn_{{ $vIdx }}"
                                                    onclick="setVizView({{ $vIdx }}, 'chart')"
                                                    class="min-h-[32px] rounded-lg bg-[#0069a8] px-3 py-1 text-white transition-colors">
                                                Grafik
                                            </button>
                                            <button type="button"
                                                    id="vizViewDataBtn_{{ $vIdx }}"
                                                    onclick="setVizView({{ $vIdx }}, 'data')"
                                                    class="min-h-[32px] rounded-lg px-3 py-1 text-slate-700 transition-colors hover:text-slate-900">
                                                Data ({{ count($v['rows']) }})
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <div class="mb-1.5 flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-semibold tracking-wide text-[#475569] uppercase">Pilih Bentuk Diagram</span>
                                        <select id="vizKind_{{ $vIdx }}"
                                                onchange="updateVizCard({{ $vIdx }})"
                                                aria-label="Jenis grafik {{ $v['title'] }}"
                                                class="sr-only">
                                            @foreach($chartKinds as $kKey => $kLabel)
                                                <option value="{{ $kKey }}" {{ $v['kind'] === $kKey ? 'selected' : '' }}>{{ $kLabel }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div id="vizKindPills_{{ $vIdx }}" class="flex flex-wrap gap-1.5" role="group" aria-label="Pilih bentuk diagram {{ $v['title'] }}">
                                        @foreach($chartKinds as $kKey => $kLabel)
                                            <button type="button"
                                                    data-viz-kind="{{ $kKey }}"
                                                    onclick="selectVizKind({{ $vIdx }}, '{{ $kKey }}')"
                                                    class="min-h-[32px] rounded-lg border px-2.5 py-1 text-xs font-semibold transition-colors {{ $v['kind'] === $kKey ? 'border-[#0069a8] bg-[#0069a8] text-white' : 'border-slate-200 bg-[#f6f9fc] text-slate-700 hover:border-[#0069a8] hover:text-[#0069a8]' }}">
                                                {{ $kLabel }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div id="vizChartWrap_{{ $vIdx }}" class="mt-5 {{ $isLead ? 'grid grid-cols-1 items-center gap-6 lg:grid-cols-[1.25fr_0.9fr]' : '' }}">
                                <div class="relative {{ $isLead ? 'h-56' : 'h-48' }} w-full">
                                    <div id="vizRenderSlot_{{ $vIdx }}" class="h-full w-full"></div>
                                    <div id="vizDonutCenter_{{ $vIdx }}" class="pointer-events-none absolute inset-0 grid place-items-center text-center {{ $v['kind'] === 'donut' ? '' : 'hidden' }}">
                                        <div class="max-w-[125px] px-1">
                                            <p id="vizDonutTotal_{{ $vIdx }}" data-donut-total class="text-2xl font-extrabold leading-none tracking-tight tabular-nums text-slate-900"></p>
                                            <p id="vizDonutColName_{{ $vIdx }}" data-donut-sub class="mt-1 truncate text-[11px] font-semibold text-[#475569]"></p>
                                        </div>
                                    </div>
                                </div>

                                <ul id="vizLegend_{{ $vIdx }}" class="{{ $isLead ? 'space-y-2.5' : 'mt-4 space-y-2' }} text-[13px] tabular-nums"></ul>
                            </div>

                            <div id="vizTableWrap_{{ $vIdx }}" class="mt-5 hidden max-h-64 overflow-auto rounded-xl border border-slate-200 bg-white"></div>
                        </article>
                    @endforeach
                </div>

                <div id="vizEmptyNotice" class="hidden rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                    <p class="font-bold text-slate-900">{{ $t('Tidak ada visualisasi untuk kategori dan tahun yang dipilih.', 'No visualizations match the selected category and year.') }}</p>
                    <p class="mt-1 text-sm text-[#475569]">{{ $t('Ubah pilihan filter atau tampilkan kembali seluruh visualisasi prodi.', 'Adjust filter choices or reset to view all featured charts.') }}</p>
                    <button type="button" onclick="resetVizFilters()" class="sd-btn-primary mt-4 min-h-[42px] px-5 py-2 text-sm">
                        {{ $t('Reset filter', 'Reset filter') }}
                    </button>
                </div>
            </div>
        </section>
    @endif

    @if(empty($vizList) && $summaryStats['metricCards'] === 0)
        <section id="dashboard-empty-state" class="w-full px-4 py-12 sm:px-6 lg:px-10 xl:px-12">
            <div class="rounded-3xl border border-slate-200 bg-[#F6F9FC] p-6 sm:p-10">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200/80 pb-6">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center rounded-md bg-[#F0F9FF] px-2.5 py-1 text-xs font-bold text-[#0069A8]">
                            {{ $t('Satu Data Prodi', 'Satu Data Flow') }}
                        </span>
                        <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900">
                            {{ $t('Belum ada visualisasi dashboard yang diterbitkan', 'No published dashboard visualizations yet') }}
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-[#475569]">
                            {{ $t(
                                'Seluruh indikator dan grafik di portal ini bersumber langsung dari instrumen pengumpulan data resmi yang telah melewati fase Pre-processing dan pengemasan Dataset.',
                                'All indicators and charts on this portal are derived from official collection forms verified through Pre-processing and published Datasets.'
                            ) }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2.5">
                        <a href="{{ route('pengisian-data') }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-xl bg-[#0069A8] px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#182654]">
                            {{ $t('Portal Pengisian Data', 'Data Collection Portal') }}
                        </a>
                        @auth
                            @if(auth()->user()->isStaff())
                                <a href="{{ route('panel.formulir') }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-800 transition-colors hover:border-[#0069A8] hover:text-[#0069A8]">
                                    {{ $t('Kelola di Panel', 'Manage in Panel') }}
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <ol class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <li class="rounded-2xl border border-slate-200/80 bg-white p-4">
                        <p class="text-xs font-bold text-[#0069A8]">Formulir GForm</p>
                        <p class="mt-1.5 text-sm font-bold text-slate-900">Rancang Instrumen</p>
                        <p class="mt-1 text-xs leading-relaxed text-[#475569]">Wali Data atau Admin menyusun formulir pertanyaan dan sasaran responden.</p>
                    </li>
                    <li class="rounded-2xl border border-slate-200/80 bg-white p-4">
                        <p class="text-xs font-bold text-[#0069A8]">Pengumpulan</p>
                        <p class="mt-1.5 text-sm font-bold text-slate-900">Isi Formulir / Impor</p>
                        <p class="mt-1 text-xs leading-relaxed text-[#475569]">Produsen Data mengisi tautan GForm atau Wali Data mengimpor respons Excel/CSV.</p>
                    </li>
                    <li class="rounded-2xl border border-slate-200/80 bg-white p-4">
                        <p class="text-xs font-bold text-[#92400E]">Pre-processing</p>
                        <p class="mt-1.5 text-sm font-bold text-slate-900">Pembersihan &amp; Validasi</p>
                        <p class="mt-1 text-xs leading-relaxed text-[#475569]">Normalisasi format, deduplikasi, penanganan missing value, dan finalisasi status valid.</p>
                    </li>
                    <li class="rounded-2xl border border-slate-200/80 bg-white p-4">
                        <p class="text-xs font-bold text-[#047857]">Dataset &amp; Grafik</p>
                        <p class="mt-1.5 text-sm font-bold text-slate-900">Publikasi Visualisasi</p>
                        <p class="mt-1 text-xs leading-relaxed text-[#475569]">Dataset bernumerik yang terbit dapat divisualisasikan langsung ke Dashboard ini.</p>
                    </li>
                </ol>
            </div>
        </section>
    @endif

    @if($summaryStats['metricCards'] > 0)
    <div class="w-full px-4 py-12 sm:px-6 lg:px-10 xl:px-12">
        <!-- Seksi A -->
        <section id="seksi-akademik" class="scroll-mt-20">
            <div class="flex flex-wrap items-end justify-between gap-3 pb-4">
                <h2 class="flex items-center gap-3 text-2xl font-extrabold tracking-tight text-slate-900">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#0069a8] text-sm font-extrabold text-white">A</span>
                    Akademik
                </h2>
                <p class="text-sm font-medium text-[#475569]">
                    Tridharma: pendidikan, penelitian, dan pengabdian beserta luarannya
                </p>
            </div>
            <div class="sd-grad-line" aria-hidden="true"></div>

            <!-- Group A.1 (Kartu terbelah horizontal 2 kolom agar lega dibaca) -->
            <div class="mt-8">
                <div class="mb-5 flex items-center gap-3 text-sm">
                    <span class="inline-flex items-center rounded-md bg-[#f0f9ff] px-2.5 py-0.5 text-xs font-bold tabular-nums text-[#0069a8]">A.1</span>
                    <h3 class="font-bold text-slate-900">Pendidikan dan mahasiswa</h3>
                    <span class="h-px min-w-4 flex-1 bg-slate-200"></span>
                    <span class="shrink-0 text-xs font-semibold tabular-nums text-[#475569]">{{ count($metrics['akademik1']) }} indikator</span>
                </div>
                <div class="reveal-stagger grid grid-cols-1 gap-6 lg:grid-cols-2">
                    @foreach($metrics['akademik1'] as $idx => $m)
                        @include('pages.partials.metric-card', ['m' => $m, 'cardId' => 'ak1_'.$idx, 'layout' => 'split'])
                    @endforeach
                </div>
            </div>

            <!-- Group A.2 -->
            <div class="mt-10">
                <div class="mb-5 flex items-center gap-3 text-sm">
                    <span class="inline-flex items-center rounded-md bg-[#f0f9ff] px-2.5 py-0.5 text-xs font-bold tabular-nums text-[#0069a8]">A.2</span>
                    <h3 class="font-bold text-slate-900">Penelitian, prestasi, dan luaran</h3>
                    <span class="h-px min-w-4 flex-1 bg-slate-200"></span>
                    <span class="shrink-0 text-xs font-semibold tabular-nums text-[#475569]">{{ count($metrics['akademik2']) }} indikator</span>
                </div>
                <div class="reveal-stagger grid grid-cols-1 gap-6 lg:grid-cols-2">
                    @foreach($metrics['akademik2'] as $idx => $m)
                        @include('pages.partials.metric-card', ['m' => $m, 'cardId' => 'ak2_'.$idx, 'layout' => 'split'])
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Seksi N -->
        <section id="seksi-non-akademik" class="mt-16 scroll-mt-20">
            <div class="flex flex-wrap items-end justify-between gap-3 pb-4">
                <h2 class="flex items-center gap-3 text-2xl font-extrabold tracking-tight text-slate-900">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#182654] text-sm font-extrabold text-white">N</span>
                    Non-Akademik
                </h2>
                <p class="text-sm font-medium text-[#475569]">
                    Sumber daya dan tata kelola yang menopang tridharma
                </p>
            </div>
            <div class="sd-grad-line" aria-hidden="true"></div>

            <!-- Group N.1 (3 kolom vertikal) -->
            <div class="mt-8">
                <div class="mb-5 flex items-center gap-3 text-sm">
                    <span class="inline-flex items-center rounded-md bg-[#f0f9ff] px-2.5 py-0.5 text-xs font-bold tabular-nums text-[#0069a8]">N.1</span>
                    <h3 class="font-bold text-slate-900">Sumber daya manusia</h3>
                    <span class="h-px min-w-4 flex-1 bg-slate-200"></span>
                    <span class="shrink-0 text-xs font-semibold tabular-nums text-[#475569]">{{ count($metrics['nonakademik1']) }} indikator</span>
                </div>
                <div class="reveal-stagger grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($metrics['nonakademik1'] as $idx => $m)
                        @include('pages.partials.metric-card', ['m' => $m, 'cardId' => 'nak1_'.$idx, 'layout' => 'vertical'])
                    @endforeach
                </div>
            </div>

            <!-- Group N.2 (Spotlight penuh horizontal) -->
            <div class="mt-10">
                <div class="mb-5 flex items-center gap-3 text-sm">
                    <span class="inline-flex items-center rounded-md bg-[#f0f9ff] px-2.5 py-0.5 text-xs font-bold tabular-nums text-[#0069a8]">N.2</span>
                    <h3 class="font-bold text-slate-900">Tata kelola dan kemitraan</h3>
                    <span class="h-px min-w-4 flex-1 bg-slate-200"></span>
                    <span class="shrink-0 text-xs font-semibold tabular-nums text-[#475569]">{{ count($metrics['nonakademik2']) }} indikator</span>
                </div>
                <div class="reveal-stagger grid grid-cols-1 gap-6">
                    @foreach($metrics['nonakademik2'] as $idx => $m)
                        @include('pages.partials.metric-card', ['m' => $m, 'cardId' => 'nak2_'.$idx, 'layout' => 'spotlight'])
                    @endforeach
                </div>
            </div>
        </section>
    </div>
    @endif
</main>

<!-- Modal Detail Agregat -->
<div id="detailModal"
     class="fixed inset-0 z-50 hidden place-items-center bg-slate-900/50 p-3 sm:p-6"
     onclick="closeDetailModal()">
    <div id="detailDialog"
         role="dialog"
         aria-modal="true"
         aria-labelledby="detailTitle"
         class="flex max-h-[90vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl border border-slate-200 border-t-4 bg-white shadow-2xl"
         onclick="event.stopPropagation()">
        <div class="flex items-start justify-between gap-6 border-b border-slate-200 px-5 pt-6 pb-5 sm:px-8">
            <div>
                <p class="flex items-center gap-2 text-sm font-medium text-[#475569]">
                    <span id="detailDot" class="h-2.5 w-2.5 rounded-full"></span>
                    <span id="detailKicker">Dashboard › Judul</span>
                </p>
                <h2 id="detailTitle" class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">Rincian</h2>
                <p class="mt-1 flex items-baseline gap-2">
                    <span id="detailTotal" class="text-4xl font-extrabold tabular-nums text-slate-900"></span>
                    <span id="detailUnit" class="text-sm font-medium text-[#475569]"></span>
                </p>
            </div>
            <button type="button"
                    onclick="closeDetailModal()"
                    aria-label="Tutup dialog"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 transition-colors hover:border-[#0069a8] hover:text-[#0069a8]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="overflow-y-auto px-5 py-6 sm:px-8">
            <h3 id="detailHeading" class="mb-3 font-bold text-slate-900"></h3>
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-sm">
                    <thead class="sticky top-0 bg-[#f6f9fc] text-xs tracking-wide text-[#475569] uppercase">
                        <tr id="detailTheadRow"></tr>
                    </thead>
                    <tbody id="detailTbody"></tbody>
                    <tfoot id="detailTfoot"></tfoot>
                </table>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-3 border-t border-slate-200 bg-slate-50 px-5 py-4 sm:px-8">
            <p class="text-sm font-medium text-[#475569]">Sumber: Program Studi Sistem Informasi UNUSA</p>
            <div class="ml-auto flex shrink-0 gap-3">
                <button type="button" id="detailDownloadBtn"
                        class="min-h-[44px] rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-800 transition-colors hover:border-[#0069a8] hover:text-[#0069a8]">
                    Unduh CSV
                </button>
                <button type="button" onclick="closeDetailModal()"
                        class="sd-btn-primary min-h-[44px] px-5 py-2 text-sm font-bold">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('components.chart-enhancements')
<script>
    const metricDataStore = @json($allMetricCards);
    const vizDataStore = @json($vizList);

    function updateMetricCard(cardId, kind) {
        const m = metricDataStore[cardId];
        if (!m || !window.SatuDataCharts) return;

        const colors = m.palette || window.SatuDataCharts.palettes.sky;
        const renderSlot = document.getElementById('metricRenderSlot_' + cardId);
        const donutCenter = document.getElementById('metricDonutCenter_' + cardId);
        const nonCircTotal = document.getElementById('metricNonCircTotal_' + cardId);

        if (kind === 'donut') {
            donutCenter?.classList.remove('hidden');
            nonCircTotal?.classList.add('hidden');
        } else if (kind === 'pie' || kind === 'number') {
            donutCenter?.classList.add('hidden');
            nonCircTotal?.classList.add('hidden');
        } else {
            donutCenter?.classList.add('hidden');
            nonCircTotal?.classList.remove('hidden');
        }

        if (renderSlot) {
            renderSlot.innerHTML = window.SatuDataCharts.renderSvg(kind, m.data, colors, 300, 180);
        }
    }

    function selectVizKind(idx, kind) {
        const kindSelect = document.getElementById('vizKind_' + idx);
        if (kindSelect) {
            kindSelect.value = kind;
        }
        setVizView(idx, 'chart');
        updateVizCard(idx);
    }

    function setVizView(idx, mode) {
        const chartWrap = document.getElementById('vizChartWrap_' + idx);
        const tableWrap = document.getElementById('vizTableWrap_' + idx);
        const chartBtn = document.getElementById('vizViewChartBtn_' + idx);
        const dataBtn = document.getElementById('vizViewDataBtn_' + idx);
        if (!chartWrap || !tableWrap) return;

        const showData = mode === 'data';
        chartWrap.classList.toggle('hidden', showData);
        tableWrap.classList.toggle('hidden', !showData);

        if (chartBtn && dataBtn) {
            chartBtn.className = !showData
                ? 'min-h-[32px] rounded-lg bg-[#0069a8] px-3 py-1 text-white transition-colors'
                : 'min-h-[32px] rounded-lg px-3 py-1 text-slate-700 transition-colors hover:text-slate-900';
            dataBtn.className = showData
                ? 'min-h-[32px] rounded-lg bg-[#0069a8] px-3 py-1 text-white transition-colors'
                : 'min-h-[32px] rounded-lg px-3 py-1 text-slate-700 transition-colors hover:text-slate-900';
        }
    }

    function openVizDetail(idx) {
        const v = vizDataStore[idx];
        if (!v || !window.SatuDataCharts) return;

        const colors = v.palette || window.SatuDataCharts.palettes.sky;
        const colSelect = document.getElementById('vizCol_' + idx);
        const colIdx = colSelect ? parseInt(colSelect.value, 10) : v.valueCol;
        const agg = colIdx < 0 ? 'count' : (colIdx === v.valueCol ? (v.aggregation || 'auto') : 'auto');
        const seriesFn = window.SatuDataCharts.buildSeries || window.SatuDataCharts.series;
        const seriesData = seriesFn(v.rows, v.labelCol, colIdx, agg, v.excludeNa ?? true);
        const total = seriesData.reduce((acc, cur) => acc + (Number(cur.v) || 0), 0);
        const colLabel = colIdx < 0
            ? 'Jumlah Data'
            : ((v.cols && v.cols[colIdx]) || '') + (agg === 'avg' ? ' (Rata-rata)' : '');

        document.getElementById('detailDialog').style.borderTopColor = colors[0];
        document.getElementById('detailDot').style.backgroundColor = colors[0];
        document.getElementById('detailKicker').textContent = `Dashboard › ${v.kategoriName || 'Visualisasi'}`;
        document.getElementById('detailTitle').textContent = v.title;
        document.getElementById('detailTotal').textContent = total.toLocaleString('id-ID');
        document.getElementById('detailUnit').textContent = colLabel;
        document.getElementById('detailHeading').textContent = `Data Sumber: ${v.datasetTitle} (${v.tahun})`;

        const escHtml = window.SatuDataCharts.escapeHtml;
        const cols = Array.isArray(v.cols) ? v.cols : [];
        const rows = Array.isArray(v.rows) ? v.rows : [];
        const numMap = v.numericCols || {};
        const labelColName = cols[v.labelCol] || 'Kategori';

        if (colIdx < 0) {
            document.getElementById('detailTheadRow').innerHTML = `
                <th class="px-4 py-3 text-left font-semibold">#</th>
                <th class="px-4 py-3 text-left font-semibold">${escHtml(labelColName)}</th>
                <th class="px-4 py-3 text-right font-semibold">Jumlah Data</th>
                <th class="px-4 py-3 text-right font-semibold">Porsi</th>
            `;

            document.getElementById('detailTbody').innerHTML = seriesData.map((pt, rIdx) => {
                const color = colors[rIdx % colors.length];
                const pctStr = window.SatuDataCharts.fmtPct(pt.v, total);
                const pctNum = total > 0 ? Math.min(100, Math.round((pt.v / total) * 1000) / 10) : 0;
                return `
                    <tr class="border-t border-slate-100 hover:bg-[#f0f9ff]/60">
                        <td class="px-4 py-3 text-xs font-semibold tabular-nums text-slate-400">${rIdx + 1}</td>
                        <td class="px-4 py-3 font-medium text-slate-900">
                            <span class="flex items-center gap-2"><span class="h-2.5 w-2.5 shrink-0 rounded-sm" style="background: ${color}"></span>${escHtml(pt.n)}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-bold tabular-nums text-slate-900">${pt.v.toLocaleString('id-ID')}</td>
                        <td class="px-4 py-3 text-right tabular-nums text-[#475569]">
                            <div class="ml-auto flex max-w-[110px] items-center justify-end gap-2">
                                <span class="h-1.5 w-10 overflow-hidden rounded-full bg-slate-100" aria-hidden="true">
                                    <span class="block h-full rounded-full" style="width: ${pctNum}%; background: ${color}"></span>
                                </span>
                                <span>${pctStr}</span>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');

            document.getElementById('detailTfoot').innerHTML = `
                <tr class="border-t-2 border-slate-200 bg-slate-50 font-bold text-slate-900">
                    <td class="px-4 py-3"></td>
                    <td class="px-4 py-3">Total (${seriesData.length} kategori · ${rows.length} baris)</td>
                    <td class="px-4 py-3 text-right tabular-nums" style="color: ${colors[0]}">${total.toLocaleString('id-ID')}</td>
                    <td class="px-4 py-3 text-right">100%</td>
                </tr>
            `;
        } else {
            let thHtml = `<th class="px-4 py-3 text-left font-semibold">#</th>`;
            cols.forEach((c, cIdx) => {
                const isNum = Object.prototype.hasOwnProperty.call(numMap, cIdx);
                thHtml += `<th class="px-4 py-3 ${isNum ? 'text-right' : 'text-left'} font-semibold">${escHtml(c)}</th>`;
            });
            thHtml += `<th class="px-4 py-3 text-right font-semibold">Porsi (${escHtml(colLabel)})</th>`;
            document.getElementById('detailTheadRow').innerHTML = thHtml;

            document.getElementById('detailTbody').innerHTML = rows.map((row, rIdx) => {
                const color = colors[rIdx % colors.length];
                const val = window.SatuDataCharts.parseNum(row[colIdx]) ?? 0;
                const pctStr = window.SatuDataCharts.fmtPct(val, total);
                const pctNum = total > 0 ? Math.min(100, Math.round((val / total) * 1000) / 10) : 0;
                const cells = cols.map((_, cIdx) => {
                    const rawCell = row[cIdx];
                    const isNum = Object.prototype.hasOwnProperty.call(numMap, cIdx);
                    const parsed = isNum ? window.SatuDataCharts.parseNum(rawCell) : null;
                    const display = parsed !== null ? parsed.toLocaleString('id-ID') : escHtml(rawCell ?? '-');
                    if (cIdx === v.labelCol) {
                        return `<td class="px-4 py-3 font-medium text-slate-900"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 shrink-0 rounded-sm" style="background: ${color}"></span>${display}</span></td>`;
                    }
                    return `<td class="px-4 py-3 ${isNum ? 'text-right font-semibold tabular-nums text-slate-800' : 'text-slate-700'}">${display}</td>`;
                }).join('');

                return `
                    <tr class="border-t border-slate-100 hover:bg-[#f0f9ff]/60">
                        <td class="px-4 py-3 text-xs font-semibold tabular-nums text-slate-400">${rIdx + 1}</td>
                        ${cells}
                        <td class="px-4 py-3 text-right tabular-nums text-[#475569]">
                            <div class="ml-auto flex max-w-[110px] items-center justify-end gap-2">
                                <span class="h-1.5 w-10 overflow-hidden rounded-full bg-slate-100" aria-hidden="true">
                                    <span class="block h-full rounded-full" style="width: ${pctNum}%; background: ${color}"></span>
                                </span>
                                <span>${pctStr}</span>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');

            const footCells = cols.map((_, cIdx) => {
                if (cIdx === 0) return `<td class="px-4 py-3">Total (${rows.length} baris)</td>`;
                if (Object.prototype.hasOwnProperty.call(numMap, cIdx)) {
                    const sumCol = rows.reduce((acc, r) => acc + (window.SatuDataCharts.parseNum(r[cIdx]) ?? 0), 0);
                    return `<td class="px-4 py-3 text-right tabular-nums" style="color: ${cIdx === colIdx ? colors[0] : '#0f172a'}">${sumCol.toLocaleString('id-ID')}</td>`;
                }
                return `<td class="px-4 py-3"></td>`;
            }).join('');

            document.getElementById('detailTfoot').innerHTML = `
                <tr class="border-t-2 border-slate-200 bg-slate-50 font-bold text-slate-900">
                    <td class="px-4 py-3"></td>
                    ${footCells}
                    <td class="px-4 py-3 text-right">100%</td>
                </tr>
            `;
        }

        document.getElementById('detailDownloadBtn').onclick = () => {
            const esc = (val) => {
                const s = String(val ?? '');
                return /[",\n;]/.test(s) ? `"${s.replace(/"/g, '""')}"` : s;
            };
            const csvRows = [
                cols.map(esc).join(','),
                ...rows.map((r) => r.map(esc).join(',')),
            ];
            const blob = new Blob(['\uFEFF' + csvRows.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = `${v.title}.csv`;
            link.click();
            setTimeout(() => URL.revokeObjectURL(link.href), 1000);
        };

        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        modal.classList.add('grid');
    }

    function updateVizCard(idx) {
        const v = vizDataStore[idx];
        if (!v || !window.SatuDataCharts) return;

        const colSelect = document.getElementById('vizCol_' + idx);
        const kindSelect = document.getElementById('vizKind_' + idx);
        const cardEl = document.getElementById('vizCardArt_' + idx);
        const colIdx = colSelect ? parseInt(colSelect.value, 10) : v.valueCol;
        const agg = colIdx < 0 ? 'count' : (colIdx === v.valueCol ? (v.aggregation || 'auto') : 'auto');
        const kind = kindSelect ? kindSelect.value : v.kind;
        const colors = v.palette || window.SatuDataCharts.palettes.sky;

        const pillContainer = document.getElementById('vizKindPills_' + idx);
        if (pillContainer) {
            pillContainer.querySelectorAll('[data-viz-kind]').forEach((btn) => {
                const active = btn.getAttribute('data-viz-kind') === kind;
                btn.className = active
                    ? 'min-h-[32px] rounded-lg border px-2.5 py-1 text-xs font-semibold transition-colors border-[#0069a8] bg-[#0069a8] text-white'
                    : 'min-h-[32px] rounded-lg border px-2.5 py-1 text-xs font-semibold transition-colors border-slate-200 bg-[#f6f9fc] text-slate-700 hover:border-[#0069a8] hover:text-[#0069a8]';
            });
        }

        const seriesFn = window.SatuDataCharts.buildSeries || window.SatuDataCharts.series;
        const seriesData = seriesFn(v.rows, v.labelCol, colIdx, agg, v.excludeNa ?? true);
        const total = seriesData.reduce((acc, cur) => acc + (Number(cur.v) || 0), 0);
        const maxVal = Math.max(...seriesData.map((x) => Math.max(0, Number(x.v) || 0)), 1);

        const renderSlot = document.getElementById('vizRenderSlot_' + idx);
        const donutCenter = document.getElementById('vizDonutCenter_' + idx);
        const legend = document.getElementById('vizLegend_' + idx);
        const tableWrap = document.getElementById('vizTableWrap_' + idx);
        const totalFormatted = total.toLocaleString('id-ID');
        const colLabel = colIdx < 0
            ? 'Jumlah Data'
            : ((v.cols && v.cols[colIdx]) || '') + (agg === 'avg' ? ' (Rata-rata)' : '');

        if (cardEl) {
            cardEl.dataset.defaultTotal = totalFormatted;
            cardEl.dataset.defaultSub = colLabel;
        }

        if (kind === 'donut') {
            donutCenter?.classList.remove('hidden');
            document.getElementById('vizDonutTotal_' + idx).textContent = totalFormatted;
            document.getElementById('vizDonutColName_' + idx).textContent = colLabel;
        } else {
            donutCenter?.classList.add('hidden');
        }

        const isLead = cardEl?.classList.contains('lg:col-span-2');
        const svgW = isLead ? 420 : 320;
        const svgH = isLead ? 210 : 175;

        if (renderSlot) {
            renderSlot.innerHTML = window.SatuDataCharts.renderSvg(kind, seriesData, colors, svgW, svgH);
        }

        if (legend) {
            const limit = isLead ? 8 : 5;
            legend.innerHTML = seriesData.slice(0, limit).map((x, i) => {
                const color = colors[i % colors.length];
                const barW = maxVal > 0 ? Math.max(4, Math.round((Math.max(0, x.v) / maxVal) * 1000) / 10) : 0;
                return `
                    <li>
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex min-w-0 items-center gap-2">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-[3px]" style="background: ${color}"></span>
                                <span class="truncate font-medium text-slate-700">${window.SatuDataCharts.escapeHtml(x.n)}</span>
                            </span>
                            <span class="shrink-0 text-xs font-semibold tabular-nums text-slate-900">${x.v.toLocaleString('id-ID')}</span>
                        </div>
                        <div class="mt-1 h-1.5 w-full overflow-hidden rounded-full bg-slate-100" aria-hidden="true">
                            <div class="h-full rounded-full" style="width: ${barW}%; background: ${color}"></div>
                        </div>
                    </li>
                `;
            }).join('');
        }

        if (tableWrap) {
            const escHtml = window.SatuDataCharts.escapeHtml;
            const labelColName = (v.cols && v.cols[v.labelCol]) || 'Label';
            const bodyRows = seriesData.map((x, i) => {
                const color = colors[i % colors.length];
                const pct = window.SatuDataCharts.fmtPct(x.v, total);
                return `
                    <tr class="border-t border-slate-100 hover:bg-[#f0f9ff]/60">
                        <td class="px-3 py-2 font-medium text-slate-800">
                            <span class="flex items-center gap-2">
                                <span class="h-2 w-2 shrink-0 rounded-sm" style="background: ${color}"></span>
                                <span class="truncate">${escHtml(x.n)}</span>
                            </span>
                        </td>
                        <td class="px-3 py-2 text-right font-bold tabular-nums text-slate-900">${x.v.toLocaleString('id-ID')}</td>
                        <td class="px-3 py-2 text-right tabular-nums text-[#475569]">${pct}</td>
                    </tr>
                `;
            }).join('');

            tableWrap.innerHTML = `
                <table class="w-full text-xs">
                    <thead class="sticky top-0 bg-[#f6f9fc] text-[11px] font-bold text-[#475569]">
                        <tr>
                            <th class="px-3 py-2 text-left">${escHtml(labelColName)}</th>
                            <th class="px-3 py-2 text-right">${escHtml(colLabel)}</th>
                            <th class="px-3 py-2 text-right">Porsi</th>
                        </tr>
                    </thead>
                    <tbody>${bodyRows}</tbody>
                    <tfoot class="border-t border-slate-200 bg-[#f6f9fc] font-bold text-slate-900">
                        <tr>
                            <td class="px-3 py-2">Total (${seriesData.length} baris)</td>
                            <td class="px-3 py-2 text-right tabular-nums">${totalFormatted}</td>
                            <td class="px-3 py-2 text-right">100%</td>
                        </tr>
                    </tfoot>
                </table>
            `;
        }
    }

    function filterVizCards() {
        const catVal = document.getElementById('vizFilterCat')?.value || 'all';
        const yearVal = document.getElementById('vizFilterYear')?.value || 'all';
        const items = document.querySelectorAll('.viz-card-item');
        const resetBtn = document.getElementById('vizResetBtn');
        let visibleCount = 0;

        items.forEach((el) => {
            const matchCat = catVal === 'all' || el.getAttribute('data-cat') === catVal;
            const matchYear = yearVal === 'all' || el.getAttribute('data-year') === yearVal;
            if (matchCat && matchYear) {
                el.classList.remove('hidden');
                visibleCount++;
            } else {
                el.classList.add('hidden');
            }
        });

        const isFiltered = catVal !== 'all' || yearVal !== 'all';
        if (resetBtn) {
            resetBtn.classList.toggle('hidden', !isFiltered);
            resetBtn.classList.toggle('inline-flex', isFiltered);
        }

        const notice = document.getElementById('vizEmptyNotice');
        if (notice) {
            notice.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function resetVizFilters() {
        const catSel = document.getElementById('vizFilterCat');
        const yearSel = document.getElementById('vizFilterYear');
        if (catSel) catSel.value = 'all';
        if (yearSel) yearSel.value = 'all';
        filterVizCards();
    }

    function openMetricDetail(m) {
        const colors = m.palette || window.SatuDataCharts.palettes.sky;
        document.getElementById('detailDialog').style.borderTopColor = colors[0];
        document.getElementById('detailDot').style.backgroundColor = colors[0];
        document.getElementById('detailKicker').textContent = `Dashboard › ${m.title}`;
        document.getElementById('detailTitle').textContent = `Rincian ${m.title}`;
        document.getElementById('detailTotal').textContent = m.total;
        document.getElementById('detailUnit').textContent = m.unit;
        document.getElementById('detailHeading').textContent = m.table.heading;

        const t = m.table;
        const rows = t.rows.map((r) => {
            const n = r[0];
            const vals = r.slice(1).map((v) => (typeof v === 'number' ? v : window.SatuDataCharts.parseNum(v) || 0));
            const total = vals.reduce((a, b) => a + b, 0);
            return { n, vals, total };
        });

        const grand = rows.reduce((a, r) => a + r.total, 0);
        const colSum = t.cols.map((_, i) => rows.reduce((a, r) => a + r.vals[i], 0));
        const fmtPct = (x, tot) => window.SatuDataCharts.fmtPct(x, tot);

        const escHtml = window.SatuDataCharts.escapeHtml;
        let thHtml = `<th class="px-4 py-3 text-left font-semibold">${escHtml(t.label)}</th>`;
        t.cols.forEach((c) => {
            thHtml += `<th class="px-4 py-3 text-right font-semibold">${escHtml(c)}</th>`;
        });
        thHtml += `<th class="px-4 py-3 text-right font-semibold">Total</th>`;
        thHtml += `<th class="px-4 py-3 text-right font-semibold">Porsi</th>`;
        document.getElementById('detailTheadRow').innerHTML = thHtml;

        document.getElementById('detailTbody').innerHTML = rows.map((r, i) => {
            const color = colors[i % colors.length];
            const pctNum = grand > 0 ? Math.min(100, Math.round((r.total / grand) * 1000) / 10) : 0;
            const valCells = r.vals.map((v) => `<td class="px-4 text-right tabular-nums text-slate-700">${v.toLocaleString('id-ID')}</td>`).join('');
            return `
                <tr class="border-t border-slate-100 hover:bg-[#f0f9ff]/60">
                    <td class="px-4 py-3 font-medium text-slate-900">
                        <span class="flex items-center gap-2.5">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-sm" style="background: ${color}"></span>
                            ${escHtml(r.n)}
                        </span>
                    </td>
                    ${valCells}
                    <td class="px-4 text-right font-bold tabular-nums text-slate-900">${r.total.toLocaleString('id-ID')}</td>
                    <td class="px-4 py-3 text-right tabular-nums text-[#475569]">
                        <div class="ml-auto flex max-w-[100px] items-center justify-end gap-2">
                            <span class="h-1.5 w-10 overflow-hidden rounded-full bg-slate-100" aria-hidden="true">
                                <span class="block h-full rounded-full" style="width: ${pctNum}%; background: ${color}"></span>
                            </span>
                            <span>${fmtPct(r.total, grand)}</span>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        const sumCells = colSum.map((v) => `<td class="px-4 text-right tabular-nums text-slate-900">${v.toLocaleString('id-ID')}</td>`).join('');
        document.getElementById('detailTfoot').innerHTML = `
            <tr class="border-t-2 border-slate-200 bg-slate-50 font-bold text-slate-900">
                <td class="px-4 py-3">Total</td>
                ${sumCells}
                <td class="px-4 text-right tabular-nums" style="color: ${colors[0]}">${grand.toLocaleString('id-ID')}</td>
                <td class="px-4 text-right">100%</td>
            </tr>
        `;

        document.getElementById('detailDownloadBtn').onclick = () => {
            const esc = (v) => {
                const s = String(v ?? '');
                return /[",\n;]/.test(s) ? `"${s.replace(/"/g, '""')}"` : s;
            };
            const csvRows = [
                [t.label, ...t.cols, 'Total', 'Persentase'].map(esc).join(','),
                ...rows.map((r) => [r.n, ...r.vals, r.total, fmtPct(r.total, grand)].map(esc).join(',')),
                ['Total', ...colSum, grand, '100%'].map(esc).join(','),
            ];
            const blob = new Blob(['\uFEFF' + csvRows.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = `${m.title}.csv`;
            link.click();
            setTimeout(() => URL.revokeObjectURL(link.href), 1000);
        };

        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        modal.classList.add('grid');
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        modal.classList.add('hidden');
        modal.classList.remove('grid');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeDetailModal();
    });

    document.addEventListener('DOMContentLoaded', () => {
        Object.keys(metricDataStore).forEach((cardId) => {
            updateMetricCard(cardId, metricDataStore[cardId].def || 'donut');
        });
        vizDataStore.forEach((_, idx) => updateVizCard(idx));
        filterVizCards();
    });
</script>
@endpush
