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

<main class="bg-white">
    <!-- Header Dashboard -->
    <section class="sd-royal-hero {{ ! empty($vizList) ? 'sd-royal-hero-fade-sky' : 'sd-royal-hero-fade' }} relative isolate overflow-hidden text-white">
        <div data-scene="waves"
             aria-hidden="true"
             class="pointer-events-none absolute inset-0 opacity-60"
             style="mask-image: radial-gradient(ellipse at top right, #000 46%, transparent 94%); -webkit-mask-image: radial-gradient(ellipse at top right, #000 46%, transparent 94%);"></div>

        <div class="relative z-10 mx-auto w-full max-w-[1360px] px-5 pt-24 pb-12 sm:px-8 sm:pt-28 sm:pb-14 lg:px-12">
            <div class="max-w-2xl">
                <nav aria-label="Breadcrumb" class="text-xs text-sky-100/80 sm:text-sm">
                    <a href="{{ route('beranda') }}" class="sd-focus-dark transition hover:text-white">{{ $t('Beranda', 'Home') }}</a>
                    <span class="mx-1.5 text-white/40">/</span>
                    <span class="font-semibold text-[#7DD3FC]">Dashboard</span>
                </nav>
                <h1 class="mt-2 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-3xl lg:text-[34px]">
                    Dashboard <span class="sd-royal-accent-text">Sistem Informasi</span>
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-sky-100/90 sm:text-[15px]">
                    {{ $t(
                        'Ringkasan visual indikator kinerja dan capaian Program Studi Sistem Informasi UNUSA.',
                        'Visual summary of performance indicators and achievements of the UNUSA Information Systems Study Program.'
                    ) }}
                </p>
            </div>
        </div>
    </section>

    @if(! empty($vizList))
        <!-- Filter Ringkas Tanpa Bingkai Kaku -->
        <div class="bg-[#F4F8FE]">
            <div class="mx-auto flex w-full max-w-[1360px] flex-wrap items-center justify-between gap-3 px-5 pt-6 pb-2 sm:px-8 lg:px-12">
                <div class="sd-chip-scroll flex min-w-0 items-center gap-1.5 overflow-x-auto py-1" role="group" aria-label="{{ $t('Filter kategori', 'Category filter') }}">
                    <button type="button"
                            data-viz-cat-pill="all"
                            onclick="selectVizCat('all')"
                            class="min-h-[40px] shrink-0 cursor-pointer rounded-full px-4 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8] {{ $selectedCat === 'all' ? 'bg-[#0F2747] text-white' : 'text-[#475569] hover:bg-white/80 hover:text-[#0F2747]' }}">
                        {{ $t('Semua', 'All') }}
                    </button>
                    @foreach($cats as $c)
                        <button type="button"
                                data-viz-cat-pill="{{ $c['code'] }}"
                                onclick="selectVizCat('{{ $c['code'] }}')"
                                class="min-h-[40px] shrink-0 cursor-pointer rounded-full px-4 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8] {{ $selectedCat === $c['code'] ? 'bg-[#0F2747] text-white' : 'text-[#475569] hover:bg-white/80 hover:text-[#0F2747]' }}">
                            {{ $c['name'] }}
                        </button>
                    @endforeach
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    <select id="vizFilterCat" onchange="filterVizCards()" aria-label="{{ $t('Kategori', 'Category') }}" class="sr-only">
                        <option value="all">{{ $t('Semua', 'All') }}</option>
                        @foreach($cats as $c)
                            <option value="{{ $c['code'] }}" {{ $selectedCat === $c['code'] ? 'selected' : '' }}>{{ $c['name'] }}</option>
                        @endforeach
                    </select>

                    <select id="vizFilterYear"
                            onchange="filterVizCards()"
                            aria-label="{{ $t('Tahun', 'Year') }}"
                            class="min-h-[40px] cursor-pointer rounded-xl bg-white px-3.5 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] outline-none transition-colors hover:bg-[#F0F9FF] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                        <option value="all">{{ $t('Semua tahun', 'All years') }}</option>
                        @foreach($years as $y)
                            <option value="{{ $y }}" {{ $selectedYear === (string) $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>

                    <button type="button"
                            id="vizResetBtn"
                            onclick="resetVizFilters()"
                            class="hidden min-h-[40px] cursor-pointer items-center rounded-full px-3 text-xs font-semibold text-[#0069A8] transition-colors hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                        Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Galeri Visualisasi Grid 2 Kolom (Permukaan Lembut Tanpa Garis Kotak Kaku) -->
        <section id="visualisasi-pilihan" class="scroll-mt-20 bg-gradient-to-b from-[#F4F8FE] via-white to-white pt-4 pb-12 sm:pt-5 sm:pb-16">
            <div class="mx-auto w-full max-w-[1360px] px-5 sm:px-8 lg:px-12">
                @php
                    $vizTotal = count($vizList);
                    $hasLeadSpan = ($vizTotal === 1 || ($vizTotal >= 3 && $vizTotal % 2 === 1));
                @endphp

                <div id="vizCardsGrid" class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    @foreach($vizList as $vIdx => $v)
                        @php
                            $isLead = ($vIdx === 0 && $hasLeadSpan);
                            $metricOpts = $v['metricOptions'] ?? $v['numericCols'];
                            $hasMultiParams = count($metricOpts) > 1;
                        @endphp

                        <article id="vizCardArt_{{ $vIdx }}"
                                 data-cat="{{ $v['kategori'] }}"
                                 data-year="{{ $v['tahun'] }}"
                                 data-donut-card
                                 data-react-reveal="up"
                                 class="viz-card-item flex flex-col rounded-[28px] bg-[#F5F9FE] p-6 sm:p-7 {{ $isLead ? 'lg:col-span-2' : '' }}">
                            <!-- Baris Atas: Kategori/Tahun + Aksi Tenang -->
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold text-[#0069A8]">
                                        {{ $v['kategoriName'] }} · <span class="tabular-nums">{{ $v['tahun'] }}</span>
                                    </p>
                                    <h2 id="vizTitle_{{ $vIdx }}" class="mt-1.5 text-[18px] leading-snug font-bold tracking-tight text-[#0F2747] {{ $isLead ? 'sm:text-[22px]' : 'sm:text-[19px]' }}">
                                        {{ $v['title'] }}
                                    </h2>
                                </div>

                                <div class="flex shrink-0 items-center gap-3 text-xs">
                                    <button type="button"
                                            onclick="openVizDetail({{ $vIdx }})"
                                            class="inline-flex min-h-[38px] cursor-pointer items-center gap-1.5 font-semibold text-[#0069A8] transition-colors hover:text-[#0F2747] focus-visible:rounded focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                        <i data-lucide="table-2" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        <span>{{ $t('Lihat Data', 'View Data') }}</span>
                                    </button>
                                    <a href="{{ $v['datasetUrl'] }}"
                                       title="{{ $v['datasetTitle'] }}"
                                       aria-label="Sumber dataset {{ $v['datasetTitle'] }}"
                                       class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white text-[#475569] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:text-[#0069A8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Kontrol Ringkas Tanpa Kotak Kaku -->
                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                <span class="sr-only">Pilih Bentuk Diagram</span>
                                <select id="vizKind_{{ $vIdx }}"
                                        onchange="selectVizKind({{ $vIdx }}, this.value)"
                                        aria-label="Pilih Bentuk Diagram {{ $v['title'] }}"
                                        class="min-h-[38px] cursor-pointer rounded-xl bg-white px-3.5 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] outline-none transition-colors hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                    @foreach($chartKinds as $kKey => $kLabel)
                                        <option value="{{ $kKey }}" {{ $v['kind'] === $kKey ? 'selected' : '' }}>
                                            {{ $kLabel }}
                                        </option>
                                    @endforeach
                                </select>

                                <select id="vizCol_{{ $vIdx }}"
                                        onchange="updateVizCard({{ $vIdx }})"
                                        aria-label="Parameter nilai {{ $v['title'] }}"
                                        class="{{ $hasMultiParams ? 'min-h-[38px] max-w-[220px] cursor-pointer rounded-xl bg-white px-3.5 text-xs font-semibold text-[#475569] shadow-[0_1px_2px_rgba(15,39,71,0.06)] outline-none transition-colors hover:text-[#0F2747] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]' : 'sr-only' }}">
                                    @foreach($metricOpts as $cIdx => $cName)
                                        <option value="{{ $cIdx }}" {{ (int) $cIdx === (int) $v['valueCol'] ? 'selected' : '' }}>
                                            {{ $cName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Kanvas Grafik Terbuka (Rasio SVG 1:1) -->
                            <div id="vizChartLayout_{{ $vIdx }}" class="mt-5 flex-1">
                                <div id="vizChartBox_{{ $vIdx }}" class="relative {{ $isLead ? 'h-[264px] sm:h-[288px]' : 'h-[232px] sm:h-[248px]' }} w-full">
                                    <div id="vizRenderSlot_{{ $vIdx }}" class="h-full w-full"></div>
                                    <div id="vizDonutCenter_{{ $vIdx }}" class="pointer-events-none absolute inset-0 grid place-items-center text-center {{ $v['kind'] === 'donut' ? '' : 'hidden' }}">
                                        <div class="max-w-[114px] px-1">
                                            <p id="vizDonutTotal_{{ $vIdx }}" data-donut-total class="text-[17px] leading-tight font-bold tracking-tight tabular-nums text-[#0F2747]"></p>
                                            <p id="vizDonutColName_{{ $vIdx }}" data-donut-sub class="mt-0.5 truncate text-[10.5px] font-medium text-[#475569]"></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Legenda hanya tampil untuk grafik melingkar/radar -->
                                <ul id="vizLegend_{{ $vIdx }}" class="hidden space-y-1.5 text-xs tabular-nums"></ul>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Status Kosong Hasil Filter -->
                <div id="vizEmptyNotice" class="hidden py-14 text-center">
                    <p class="text-base font-bold text-[#0F2747]">{{ $t('Tidak ada grafik pada filter ini.', 'No charts match this filter.') }}</p>
                    <button type="button"
                            onclick="resetVizFilters()"
                            class="mt-4 inline-flex min-h-[44px] cursor-pointer items-center rounded-full bg-[#0F2747] px-6 text-xs font-semibold text-white transition-colors hover:bg-[#0069A8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                        {{ $t('Tampilkan semua', 'Show all') }}
                    </button>
                </div>
            </div>
        </section>
    @endif

    @if(empty($vizList) && $summaryStats['metricCards'] === 0)
        <section id="dashboard-empty-state" class="mx-auto w-full max-w-[1360px] px-5 py-16 sm:px-8 lg:px-12">
            <div class="mx-auto max-w-lg rounded-[32px] bg-[#F5F9FE] px-6 py-12 text-center sm:px-10">
                <h2 class="text-lg font-bold tracking-tight text-[#0F2747] sm:text-xl">
                    {{ $t('Belum ada visualisasi dashboard yang diterbitkan', 'No published dashboard visualizations yet') }}
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-[#475569]">
                    {{ $t(
                        'Grafik interaktif akan tampil di sini setelah dataset resmi diterbitkan.',
                        'Interactive charts will appear here once official datasets are published.'
                    ) }}
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('dataset') }}" class="inline-flex min-h-[44px] items-center rounded-full bg-[#0069A8] px-6 text-xs font-bold text-white transition-colors hover:bg-[#0F2747]">
                        {{ $t('Lihat Dataset', 'Browse Datasets') }}
                    </a>
                    <a href="{{ route('pengisian-data') }}" class="inline-flex min-h-[44px] items-center rounded-full bg-white px-6 text-xs font-semibold text-[#0F2747] transition-colors hover:text-[#0069A8]">
                        {{ $t('Pengisian Data', 'Data Submission') }}
                    </a>
                </div>
            </div>
        </section>
    @endif

    @if($summaryStats['metricCards'] > 0)
    <div class="mx-auto w-full max-w-[1360px] px-5 py-12 sm:px-8 lg:px-12">
        <!-- Seksi A -->
        <section id="seksi-akademik" class="scroll-mt-20">
            <div class="flex flex-wrap items-baseline justify-between gap-2 pb-4">
                <h2 class="text-xl font-bold tracking-tight text-[#0F2747] sm:text-2xl">Akademik</h2>
                <p class="text-xs font-medium text-[#475569]">Pendidikan, penelitian, dan luaran</p>
            </div>
            <div class="sd-grad-line" aria-hidden="true"></div>

            <!-- Group A.1 -->
            <div class="mt-8">
                <h3 class="mb-5 text-sm font-semibold text-[#475569]">Pendidikan dan mahasiswa</h3>
                <div class="reveal-stagger grid grid-cols-1 gap-6 lg:grid-cols-2">
                    @foreach($metrics['akademik1'] as $idx => $m)
                        @include('pages.partials.metric-card', ['m' => $m, 'cardId' => 'ak1_'.$idx, 'layout' => 'split'])
                    @endforeach
                </div>
            </div>

            <!-- Group A.2 -->
            <div class="mt-12">
                <h3 class="mb-5 text-sm font-semibold text-[#475569]">Penelitian, prestasi, dan luaran</h3>
                <div class="reveal-stagger grid grid-cols-1 gap-6 lg:grid-cols-2">
                    @foreach($metrics['akademik2'] as $idx => $m)
                        @include('pages.partials.metric-card', ['m' => $m, 'cardId' => 'ak2_'.$idx, 'layout' => 'split'])
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Seksi N -->
        <section id="seksi-non-akademik" class="mt-16 scroll-mt-20">
            <div class="flex flex-wrap items-baseline justify-between gap-2 pb-4">
                <h2 class="text-xl font-bold tracking-tight text-[#0F2747] sm:text-2xl">Non-Akademik</h2>
                <p class="text-xs font-medium text-[#475569]">Sumber daya dan tata kelola</p>
            </div>
            <div class="sd-grad-line" aria-hidden="true"></div>

            <!-- Group N.1 -->
            <div class="mt-8">
                <h3 class="mb-5 text-sm font-semibold text-[#475569]">Sumber daya manusia</h3>
                <div class="reveal-stagger grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($metrics['nonakademik1'] as $idx => $m)
                        @include('pages.partials.metric-card', ['m' => $m, 'cardId' => 'nak1_'.$idx, 'layout' => 'vertical'])
                    @endforeach
                </div>
            </div>

            <!-- Group N.2 -->
            <div class="mt-12">
                <h3 class="mb-5 text-sm font-semibold text-[#475569]">Tata kelola dan kemitraan</h3>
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

<!-- Modal Rincian Data -->
<div id="detailModal"
     class="fixed inset-0 z-50 hidden place-items-end bg-[#061124]/45 sm:place-items-center sm:p-6"
     onclick="closeDetailModal()">
    <div id="detailDialog"
         role="dialog"
         aria-modal="true"
         aria-labelledby="detailTitle"
         class="flex max-h-[88vh] w-full max-w-4xl flex-col overflow-hidden rounded-t-[28px] bg-white shadow-2xl sm:rounded-[28px]"
         onclick="event.stopPropagation()">
        <div class="flex items-start justify-between gap-6 px-6 pt-6 pb-4 sm:px-8">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold text-[#0069A8]">
                    <span id="detailDot" class="h-2 w-2 rounded-full"></span>
                    <span id="detailKicker">Dashboard</span>
                </p>
                <h2 id="detailTitle" class="mt-1 text-lg font-bold tracking-tight text-[#0F2747] sm:text-xl">Rincian</h2>
                <p class="mt-1 flex items-baseline gap-2">
                    <span id="detailTotal" class="text-lg font-bold tabular-nums text-[#0F2747]"></span>
                    <span id="detailUnit" class="text-xs font-medium text-[#475569]"></span>
                </p>
            </div>
            <button type="button"
                    onclick="closeDetailModal()"
                    aria-label="Tutup dialog"
                    class="inline-flex h-11 w-11 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#F4F8FE] text-[#475569] transition-colors hover:bg-[#EAF3FD] hover:text-[#0F2747] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="overflow-y-auto px-6 py-4 sm:px-8">
            <h3 id="detailHeading" class="mb-3 text-xs font-medium text-[#475569]"></h3>
            <div class="overflow-x-auto rounded-2xl bg-[#F8FBFF]">
                <table class="w-full text-sm">
                    <thead class="sticky top-0 bg-[#F4F8FE] text-[11px] font-semibold text-[#475569]">
                        <tr id="detailTheadRow"></tr>
                    </thead>
                    <tbody id="detailTbody" class="bg-white"></tbody>
                    <tfoot id="detailTfoot"></tfoot>
                </table>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 sm:px-8">
            <p class="text-xs text-[#475569]">Sistem Informasi UNUSA</p>
            <div class="ml-auto flex shrink-0 gap-2">
                <button type="button" id="detailDownloadBtn"
                        class="min-h-[44px] cursor-pointer rounded-xl bg-[#F4F8FE] px-5 text-xs font-semibold text-[#0F2747] transition-colors hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                    Unduh CSV
                </button>
                <button type="button" onclick="closeDetailModal()"
                        class="min-h-[44px] cursor-pointer rounded-xl bg-[#0069A8] px-5 text-xs font-bold text-white transition-colors hover:bg-[#0F2747] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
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

    function measureSlot(el, fallbackW, fallbackH) {
        if (!el) return { w: fallbackW, h: fallbackH };
        const rect = el.getBoundingClientRect();
        const w = rect.width > 120 ? Math.round(rect.width) : fallbackW;
        const h = rect.height > 120 ? Math.round(rect.height) : fallbackH;
        return { w, h };
    }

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
            const { w, h } = measureSlot(renderSlot, 240, 176);
            renderSlot.innerHTML = window.SatuDataCharts.renderSvg(kind, m.data, colors, w, h);
        }
    }

    function selectVizCat(catCode) {
        const catSelect = document.getElementById('vizFilterCat');
        if (catSelect) {
            catSelect.value = catCode;
        }
        document.querySelectorAll('[data-viz-cat-pill]').forEach((btn) => {
            const active = btn.getAttribute('data-viz-cat-pill') === catCode;
            btn.className = active
                ? 'min-h-[40px] shrink-0 cursor-pointer rounded-full bg-[#0F2747] px-4 text-xs font-semibold text-white transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]'
                : 'min-h-[40px] shrink-0 cursor-pointer rounded-full px-4 text-xs font-semibold text-[#475569] transition-colors hover:bg-white/80 hover:text-[#0F2747] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]';
        });
        filterVizCards();
    }

    function selectVizKind(idx, kind) {
        const kindSelect = document.getElementById('vizKind_' + idx);
        if (kindSelect) {
            kindSelect.value = kind;
        }
        updateVizCard(idx);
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

        document.getElementById('detailDot').style.backgroundColor = colors[0];
        document.getElementById('detailKicker').textContent = `${v.kategoriName || 'Visualisasi'} · ${v.tahun}`;
        document.getElementById('detailTitle').textContent = v.title;
        document.getElementById('detailTotal').textContent = total.toLocaleString('id-ID');
        document.getElementById('detailUnit').textContent = colLabel;
        document.getElementById('detailHeading').textContent = v.datasetTitle;

        const escHtml = window.SatuDataCharts.escapeHtml;
        const cols = Array.isArray(v.cols) ? v.cols : [];
        const rows = Array.isArray(v.rows) ? v.rows : [];
        const numMap = v.numericCols || {};
        const labelColName = cols[v.labelCol] || 'Kategori';

        if (colIdx < 0) {
            document.getElementById('detailTheadRow').innerHTML = `
                <th class="px-4 py-3 text-left font-semibold">#</th>
                <th class="px-4 py-3 text-left font-semibold">${escHtml(labelColName)}</th>
                <th class="px-4 py-3 text-right font-semibold">Jumlah</th>
                <th class="px-4 py-3 text-right font-semibold">Porsi</th>
            `;

            document.getElementById('detailTbody').innerHTML = seriesData.map((pt, rIdx) => {
                const color = colors[rIdx % colors.length];
                const pctStr = window.SatuDataCharts.fmtPct(pt.v, total);
                return `
                    <tr class="border-t border-slate-100/80 hover:bg-[#F8FBFF]">
                        <td class="px-4 py-2.5 text-xs tabular-nums text-[#475569]">${rIdx + 1}</td>
                        <td class="px-4 py-2.5 font-medium text-[#0F2747]">
                            <span class="flex items-center gap-2.5"><span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: ${color}"></span>${escHtml(pt.n)}</span>
                        </td>
                        <td class="px-4 py-2.5 text-right font-semibold tabular-nums text-[#0F2747]">${pt.v.toLocaleString('id-ID')}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums text-[#475569]">${pctStr}</td>
                    </tr>
                `;
            }).join('');

            document.getElementById('detailTfoot').innerHTML = `
                <tr class="bg-[#F4F8FE] font-semibold text-[#0F2747]">
                    <td class="px-4 py-3"></td>
                    <td class="px-4 py-3">Total (${seriesData.length} kategori)</td>
                    <td class="px-4 py-3 text-right tabular-nums">${total.toLocaleString('id-ID')}</td>
                    <td class="px-4 py-3 text-right">100%</td>
                </tr>
            `;
        } else {
            let thHtml = `<th class="px-4 py-3 text-left font-semibold">#</th>`;
            cols.forEach((c, cIdx) => {
                const isNum = Object.prototype.hasOwnProperty.call(numMap, cIdx);
                thHtml += `<th class="px-4 py-3 ${isNum ? 'text-right' : 'text-left'} font-semibold">${escHtml(c)}</th>`;
            });
            thHtml += `<th class="px-4 py-3 text-right font-semibold">Porsi</th>`;
            document.getElementById('detailTheadRow').innerHTML = thHtml;

            document.getElementById('detailTbody').innerHTML = rows.map((row, rIdx) => {
                const color = colors[rIdx % colors.length];
                const val = window.SatuDataCharts.parseNum(row[colIdx]) ?? 0;
                const pctStr = window.SatuDataCharts.fmtPct(val, total);
                const cells = cols.map((_, cIdx) => {
                    const rawCell = row[cIdx];
                    const isNum = Object.prototype.hasOwnProperty.call(numMap, cIdx);
                    const parsed = isNum ? window.SatuDataCharts.parseNum(rawCell) : null;
                    const display = parsed !== null ? parsed.toLocaleString('id-ID') : escHtml(rawCell ?? '-');
                    if (cIdx === v.labelCol) {
                        return `<td class="px-4 py-2.5 font-medium text-[#0F2747]"><span class="flex items-center gap-2.5"><span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: ${color}"></span>${display}</span></td>`;
                    }
                    return `<td class="px-4 py-2.5 ${isNum ? 'text-right font-semibold tabular-nums text-[#0F2747]' : 'text-[#334155]'}">${display}</td>`;
                }).join('');

                return `
                    <tr class="border-t border-slate-100/80 hover:bg-[#F8FBFF]">
                        <td class="px-4 py-2.5 text-xs tabular-nums text-[#475569]">${rIdx + 1}</td>
                        ${cells}
                        <td class="px-4 py-2.5 text-right tabular-nums text-[#475569]">${pctStr}</td>
                    </tr>
                `;
            }).join('');

            const footCells = cols.map((_, cIdx) => {
                if (cIdx === 0) return `<td class="px-4 py-3">Total (${rows.length} baris)</td>`;
                if (Object.prototype.hasOwnProperty.call(numMap, cIdx)) {
                    const sumCol = rows.reduce((acc, r) => acc + (window.SatuDataCharts.parseNum(r[cIdx]) ?? 0), 0);
                    return `<td class="px-4 py-3 text-right tabular-nums">${sumCol.toLocaleString('id-ID')}</td>`;
                }
                return `<td class="px-4 py-3"></td>`;
            }).join('');

            document.getElementById('detailTfoot').innerHTML = `
                <tr class="bg-[#F4F8FE] font-semibold text-[#0F2747]">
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
        const layoutEl = document.getElementById('vizChartLayout_' + idx);
        const colIdx = colSelect ? parseInt(colSelect.value, 10) : v.valueCol;
        const agg = colIdx < 0 ? 'count' : (colIdx === v.valueCol ? (v.aggregation || 'auto') : 'auto');
        const kind = kindSelect ? kindSelect.value : v.kind;
        const colors = v.palette || window.SatuDataCharts.palettes.sky;

        const seriesFn = window.SatuDataCharts.buildSeries || window.SatuDataCharts.series;
        const seriesData = seriesFn(v.rows, v.labelCol, colIdx, agg, v.excludeNa ?? true);
        const total = seriesData.reduce((acc, cur) => acc + (Number(cur.v) || 0), 0);

        const renderSlot = document.getElementById('vizRenderSlot_' + idx);
        const donutCenter = document.getElementById('vizDonutCenter_' + idx);
        const legend = document.getElementById('vizLegend_' + idx);
        const totalFormatted = total.toLocaleString('id-ID');
        const colLabel = colIdx < 0
            ? 'Total'
            : ((v.cols && v.cols[colIdx]) || '') + (agg === 'avg' ? ' (Rata-rata)' : '');

        if (cardEl) {
            cardEl.dataset.defaultTotal = totalFormatted;
            cardEl.dataset.defaultSub = colLabel;
        }

        const isLead = cardEl?.classList.contains('lg:col-span-2');
        const isCircular = kind === 'donut' || kind === 'pie' || kind === 'radar';

        if (layoutEl) {
            layoutEl.className = isCircular
                ? (isLead
                    ? 'mt-5 grid flex-1 grid-cols-1 items-center gap-6 sm:grid-cols-[260px_1fr] lg:gap-10'
                    : 'mt-5 grid flex-1 grid-cols-1 items-center gap-5 sm:grid-cols-[195px_1fr]')
                : 'mt-5 flex-1';
        }

        if (kind === 'donut') {
            donutCenter?.classList.remove('hidden');
            document.getElementById('vizDonutTotal_' + idx).textContent = totalFormatted;
            document.getElementById('vizDonutColName_' + idx).textContent = colLabel;
        } else {
            donutCenter?.classList.add('hidden');
        }

        if (renderSlot) {
            const fallbackW = isCircular ? (isLead ? 260 : 195) : (isLead ? 780 : 480);
            const fallbackH = isLead ? 276 : 240;
            const { w, h } = measureSlot(renderSlot, fallbackW, fallbackH);
            renderSlot.innerHTML = window.SatuDataCharts.renderSvg(kind, seriesData, colors, w, h);
        }

        if (legend) {
            const escHtml = window.SatuDataCharts.escapeHtml;
            if (isCircular) {
                legend.classList.remove('hidden');
                const limit = isLead ? 8 : 5;
                legend.innerHTML = seriesData.slice(0, limit).map((x, i) => {
                    const color = colors[i % colors.length];
                    const pct = window.SatuDataCharts.fmtPct(x.v, total);
                    return `
                        <li data-legend-idx="${i}" class="sd-legend-row flex cursor-pointer items-center justify-between gap-3 rounded-xl px-2 py-1.5">
                            <span class="flex min-w-0 items-center gap-2">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: ${color}"></span>
                                <span class="truncate text-[12.5px] font-medium text-[#334155]">${escHtml(x.n)}</span>
                            </span>
                            <span class="shrink-0 text-[12.5px] font-semibold text-[#0F2747]">
                                ${x.v.toLocaleString('id-ID')}
                                <span class="ml-1 text-[11.5px] font-normal text-[#475569]">${pct}</span>
                            </span>
                        </li>
                    `;
                }).join('');
            } else {
                legend.classList.add('hidden');
                legend.innerHTML = '';
            }
        }
    }

    function filterVizCards() {
        const catVal = document.getElementById('vizFilterCat')?.value || 'all';
        const yearVal = document.getElementById('vizFilterYear')?.value || 'all';
        const items = Array.from(document.querySelectorAll('.viz-card-item'));
        const resetBtn = document.getElementById('vizResetBtn');
        const visibleItems = [];

        items.forEach((el, idx) => {
            const matchCat = catVal === 'all' || el.getAttribute('data-cat') === catVal;
            const matchYear = yearVal === 'all' || el.getAttribute('data-year') === yearVal;
            if (matchCat && matchYear) {
                visibleItems.push({ el, idx, wasHidden: el.classList.contains('hidden') });
                el.classList.remove('hidden');
            } else {
                el.classList.add('hidden');
            }
        });

        const visibleCount = visibleItems.length;
        const needLead = visibleCount === 1 || (visibleCount >= 3 && visibleCount % 2 === 1);

        visibleItems.forEach(({ el, idx, wasHidden }, pos) => {
            const shouldLead = needLead && pos === 0;
            const wasLead = el.classList.contains('lg:col-span-2');
            el.classList.toggle('lg:col-span-2', shouldLead);

            const titleEl = document.getElementById('vizTitle_' + idx);
            if (titleEl) {
                titleEl.classList.toggle('sm:text-[22px]', shouldLead);
                titleEl.classList.toggle('sm:text-[19px]', !shouldLead);
            }

            const box = document.getElementById('vizChartBox_' + idx);
            if (box) {
                box.classList.toggle('h-[264px]', shouldLead);
                box.classList.toggle('sm:h-[288px]', shouldLead);
                box.classList.toggle('h-[232px]', !shouldLead);
                box.classList.toggle('sm:h-[248px]', !shouldLead);
            }

            if (wasHidden || wasLead !== shouldLead) {
                updateVizCard(idx);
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
        const yearSel = document.getElementById('vizFilterYear');
        if (yearSel) yearSel.value = 'all';
        selectVizCat('all');
    }

    function openMetricDetail(m) {
        const colors = m.palette || window.SatuDataCharts.palettes.sky;
        document.getElementById('detailDot').style.backgroundColor = colors[0];
        document.getElementById('detailKicker').textContent = m.title;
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
            const valCells = r.vals.map((v) => `<td class="px-4 text-right tabular-nums text-[#334155]">${v.toLocaleString('id-ID')}</td>`).join('');
            return `
                <tr class="border-t border-slate-100/80 hover:bg-[#F8FBFF]">
                    <td class="px-4 py-2.5 font-medium text-[#0F2747]">
                        <span class="flex items-center gap-2.5">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: ${color}"></span>
                            ${escHtml(r.n)}
                        </span>
                    </td>
                    ${valCells}
                    <td class="px-4 text-right font-semibold tabular-nums text-[#0F2747]">${r.total.toLocaleString('id-ID')}</td>
                    <td class="px-4 py-2.5 text-right tabular-nums text-[#475569]">${fmtPct(r.total, grand)}</td>
                </tr>
            `;
        }).join('');

        const sumCells = colSum.map((v) => `<td class="px-4 text-right tabular-nums text-[#0F2747]">${v.toLocaleString('id-ID')}</td>`).join('');
        document.getElementById('detailTfoot').innerHTML = `
            <tr class="bg-[#F4F8FE] font-semibold text-[#0F2747]">
                <td class="px-4 py-3">Total</td>
                ${sumCells}
                <td class="px-4 text-right tabular-nums">${grand.toLocaleString('id-ID')}</td>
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

    function renderAllDashboardCharts() {
        Object.keys(metricDataStore).forEach((cardId) => {
            const sel = document.getElementById('metricKind_' + cardId);
            updateMetricCard(cardId, sel ? sel.value : (metricDataStore[cardId].def || 'donut'));
        });
        vizDataStore.forEach((_, idx) => updateVizCard(idx));
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderAllDashboardCharts();
        filterVizCards();

        let resizeTimer = null;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(renderAllDashboardCharts, 140);
        }, { passive: true });
    });
</script>
@endpush
