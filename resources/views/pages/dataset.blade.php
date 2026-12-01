@extends('layouts.app')

@section('title', 'Dataset Sistem Informasi - Satu Data UNUSA')

@section('content')
<main x-data="datasetManager()" x-cloak class="bg-white">
    <!-- Header Arsitektural Ringkas + Bilah Pencarian Mengambang -->
    <section class="relative isolate">
        <div class="sd-royal-hero sd-royal-hero-fade relative overflow-hidden text-white">
            <div data-scene="network"
                 aria-hidden="true"
                 class="pointer-events-none absolute inset-y-0 right-0 hidden w-[48%] opacity-70 lg:block"
                 style="mask-image: radial-gradient(closest-side, #000 54%, transparent 98%); -webkit-mask-image: radial-gradient(closest-side, #000 54%, transparent 98%);"></div>

            <div class="relative z-10 mx-auto w-full max-w-[1440px] px-4 pt-24 pb-16 sm:px-6 sm:pt-28 sm:pb-20 lg:px-10 xl:px-12">
                <div class="max-w-2xl">
                    <nav aria-label="Breadcrumb" class="text-xs text-sky-100/80 sm:text-sm">
                        <a href="{{ route('beranda') }}" class="sd-focus-dark transition hover:text-white">{{ $t('Beranda', 'Home') }}</a>
                        <span class="mx-1.5 text-white/40">/</span>
                        <span class="font-semibold text-[#7DD3FC]">Dataset</span>
                    </nav>

                    <h1 class="mt-2 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-3xl lg:text-[34px]">
                        Dataset <span class="sd-royal-accent-text">Sistem Informasi</span>
                    </h1>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-sky-100/90 sm:text-[15px]">
                        {{ $t(
                            'Katalog dataset resmi dan arsip data Program Studi Sistem Informasi UNUSA.',
                            'Official dataset catalog and data archives of the UNUSA Information Systems Study Program.'
                        ) }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Bilah Pencarian & Kontrol Utama Mengambang -->
        <div class="relative z-20 mx-auto w-full max-w-[1440px] px-4 sm:px-6 lg:px-10 xl:px-12">
            <div class="-mt-9 grid grid-cols-1 gap-2 rounded-2xl border border-[#0F2747]/10 bg-white p-2 shadow-[0_16px_38px_-18px_rgba(15,39,71,0.18)] lg:grid-cols-[1fr_auto_auto]">
                <label class="flex min-h-[44px] flex-1 items-center gap-2.5 rounded-xl bg-[#F4F7FB] px-3.5 transition-colors focus-within:bg-white focus-within:ring-2 focus-within:ring-[#0069A8]/25">
                    <svg class="h-4 w-4 shrink-0 text-[#475569]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <span class="sr-only">{{ $t('Cari dataset', 'Search datasets') }}</span>
                    <input
                        type="text"
                        x-model="q"
                        @input="page = 1"
                        placeholder="{{ $t('Cari dataset atau arsip…', 'Search datasets or archives…') }}"
                        class="w-full min-w-0 bg-transparent text-sm text-[#0F2747] outline-none placeholder:text-[#475569]"
                    />
                    <button
                        type="button"
                        x-show="q !== ''"
                        @click="q = ''; page = 1"
                        aria-label="Hapus pencarian"
                        class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[#64748B] transition-colors hover:bg-slate-200/70 hover:text-[#0F2747]"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </label>

                <div class="grid grid-cols-4 rounded-xl bg-[#F4F7FB] p-1 sm:inline-flex sm:items-center" role="group" aria-label="{{ $t('Filter status akses', 'Access filter') }}">
                    <button type="button" @click="setAccess('all')" :aria-pressed="access === 'all'" :class="access === 'all' ? 'bg-white text-[#0069A8] shadow-xs' : 'text-[#475569] hover:text-[#0F2747]'" class="min-h-[36px] flex-1 rounded-lg px-2.5 py-1.5 text-xs font-bold transition-all sm:px-3.5">{{ $t('Semua', 'All') }}</button>
                    <button type="button" @click="setAccess('public')" :aria-pressed="access === 'public'" :class="access === 'public' ? 'bg-white text-[#0069A8] shadow-xs' : 'text-[#475569] hover:text-[#0F2747]'" class="min-h-[36px] flex-1 rounded-lg px-2.5 py-1.5 text-xs font-bold transition-all sm:px-3.5">{{ $t('Publik', 'Public') }}</button>
                    <button type="button" @click="setAccess('terbatas')" :aria-pressed="access === 'terbatas'" :class="access === 'terbatas' ? 'bg-white text-[#0069A8] shadow-xs' : 'text-[#475569] hover:text-[#0F2747]'" class="min-h-[36px] flex-1 rounded-lg px-2.5 py-1.5 text-xs font-bold transition-all sm:px-3.5">Terbatas</button>
                    <button type="button" @click="setAccess('private')" :aria-pressed="access === 'private'" :class="access === 'private' ? 'bg-white text-[#0069A8] shadow-xs' : 'text-[#475569] hover:text-[#0F2747]'" class="min-h-[36px] flex-1 rounded-lg px-2.5 py-1.5 text-xs font-bold transition-all sm:px-3.5">Private</button>
                </div>

                <div class="grid grid-cols-2 rounded-xl bg-[#F4F7FB] p-1 sm:inline-flex sm:items-center" role="group" aria-label="{{ $t('Mode tampilan', 'View mode') }}">
                    <button type="button" @click="viewMode = 'cards'" :aria-pressed="viewMode === 'cards'" :class="viewMode === 'cards' ? 'bg-[#0F2747] text-white shadow-xs' : 'text-[#475569] hover:text-[#0F2747]'" class="inline-flex min-h-[36px] flex-1 items-center justify-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-bold transition-all">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                        <span>{{ $t('Kartu', 'Cards') }}</span>
                    </button>
                    <button type="button" @click="viewMode = 'table'" :aria-pressed="viewMode === 'table'" :class="viewMode === 'table' ? 'bg-[#0F2747] text-white shadow-xs' : 'text-[#475569] hover:text-[#0F2747]'" class="inline-flex min-h-[36px] flex-1 items-center justify-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-bold transition-all">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                        <span>{{ $t('Tabel', 'Table') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto w-full max-w-[1440px] px-4 pt-8 pb-16 sm:px-6 lg:px-10 xl:px-12">
        <!-- Ringkas: Permohonan Saya (Hanya tampil jika ada) -->
        <template x-if="myRequests.length > 0">
            <div class="mb-6 flex flex-wrap items-center gap-2 rounded-2xl border border-slate-200/80 bg-[#F8FAFC] px-4 py-3">
                <span class="mr-1 text-xs font-bold tracking-wider text-[#475569] uppercase">
                    {{ $t('Permohonan Saya', 'My Requests') }}
                </span>
                <template x-for="r in myRequests" :key="r.id">
                    <a
                        :href="requestPillUrl(r)"
                        :class="{
                            'border-[#bae6fd] bg-white text-[#0069A8]': r.status === 'menunggu',
                            'border-emerald-200 bg-emerald-50 text-emerald-700': r.status === 'disetujui',
                            'border-rose-200 bg-rose-50 text-rose-700': r.status === 'ditolak'
                        }"
                        class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl border px-3 py-1 text-xs font-semibold transition-opacity hover:opacity-85"
                    >
                        <span class="max-w-[190px] truncate" x-text="getDataset(r.datasetId)?.title || r.datasetId"></span>
                        <span aria-hidden="true">·</span>
                        <span class="font-bold" x-text="r.status === 'menunggu' ? 'Menunggu' : (r.status === 'disetujui' ? 'Disetujui' : 'Ditolak')"></span>
                    </a>
                </template>
            </div>
        </template>

        <!-- Strip Kategori Mobile & Tablet -->
        <div class="mb-5 lg:hidden">
            <div class="sd-chip-scroll -mx-1 flex gap-2 overflow-x-auto px-1 pb-1">
                <button
                    type="button"
                    @click="setKategori('all')"
                    :class="kategori === 'all' ? 'border-[#0069A8] bg-[#0069A8] text-white' : 'border-slate-200 bg-white text-[#334155]'"
                    class="inline-flex min-h-[40px] shrink-0 items-center gap-1.5 rounded-xl border px-3.5 text-xs font-bold transition-colors"
                >
                    <span>{{ $t('Semua', 'All') }}</span>
                    <span class="text-[11px] tabular-nums opacity-80" x-text="allDatasets.length + archiveLinks.length"></span>
                </button>
                <template x-for="cat in categories" :key="cat.code">
                    <button
                        type="button"
                        @click="setKategori(cat.code)"
                        :class="kategori === cat.code ? 'border-[#0069A8] bg-[#0069A8] text-white' : 'border-slate-200 bg-white text-[#334155]'"
                        class="inline-flex min-h-[40px] shrink-0 items-center gap-1.5 rounded-xl border px-3.5 text-xs font-bold transition-colors"
                    >
                        <span x-text="cat.name"></span>
                        <span class="text-[11px] tabular-nums opacity-80" x-text="cat.count"></span>
                    </button>
                </template>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-[216px_minmax(0,1fr)] xl:grid-cols-[232px_minmax(0,1fr)]">
            <!-- Sidebar Kategori Minimalis (Desktop) -->
            <aside class="hidden lg:sticky lg:top-24 lg:block lg:self-start">
                <p class="mb-2.5 px-3 text-[11px] font-bold tracking-[0.14em] text-[#64748B] uppercase">
                    {{ $t('Kategori', 'Categories') }}
                </p>
                <nav class="space-y-0.5" aria-label="{{ $t('Filter kategori', 'Category filter') }}">
                    <button
                        type="button"
                        @click="setKategori('all')"
                        :class="kategori === 'all' ? 'bg-[#F0F9FF] font-bold text-[#0069A8]' : 'font-medium text-[#475569] hover:bg-slate-50 hover:text-[#0F2747]'"
                        class="flex min-h-[40px] w-full items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-[13.5px] transition-colors"
                    >
                        <span>{{ $t('Semua', 'All') }}</span>
                        <span class="text-xs font-semibold tabular-nums opacity-75" x-text="allDatasets.length + archiveLinks.length"></span>
                    </button>
                    <template x-for="cat in categories" :key="cat.code">
                        <button
                            type="button"
                            @click="setKategori(cat.code)"
                            :class="kategori === cat.code ? 'bg-[#F0F9FF] font-bold text-[#0069A8]' : 'font-medium text-[#475569] hover:bg-slate-50 hover:text-[#0F2747]'"
                            class="flex min-h-[40px] w-full items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-[13.5px] transition-colors"
                        >
                            <span class="min-w-0 truncate" x-text="cat.name"></span>
                            <span class="shrink-0 text-xs font-semibold tabular-nums opacity-75" x-text="cat.count"></span>
                        </button>
                    </template>
                </nav>
            </aside>

            <section class="min-w-0">
                <!-- Satu Baris Kontrol Terpadu: Tab Sumber + Filter Ringkas + Jumlah -->
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/80 pb-3.5">
                    <template x-if="archiveLinks.length > 0">
                        <div class="flex flex-wrap items-center gap-1" role="tablist" aria-label="Pilih sumber data">
                            <button type="button"
                                    @click="sourceTab = 'all'; page = 1"
                                    :class="sourceTab === 'all' ? 'bg-[#0F2747] text-white' : 'text-[#475569] hover:bg-slate-100 hover:text-[#0F2747]'"
                                    class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl px-3.5 py-1.5 text-xs font-bold transition-colors">
                                <span>Semua</span>
                                <span class="text-[11px] tabular-nums opacity-75" x-text="filteredDatasets.length + filteredArchives.length"></span>
                            </button>
                            <button type="button"
                                    @click="sourceTab = 'dataset'; page = 1"
                                    :class="sourceTab === 'dataset' ? 'bg-[#0069A8] text-white' : 'text-[#475569] hover:bg-slate-100 hover:text-[#0F2747]'"
                                    class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl px-3.5 py-1.5 text-xs font-bold transition-colors">
                                <span>Dataset Tabel</span>
                                <span class="text-[11px] tabular-nums opacity-75" x-text="filteredDatasets.length"></span>
                            </button>
                            <button type="button"
                                    @click="sourceTab = 'arsip'; page = 1"
                                    :class="sourceTab === 'arsip' ? 'bg-[#0069A8] text-white' : 'text-[#475569] hover:bg-slate-100 hover:text-[#0F2747]'"
                                    class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl px-3.5 py-1.5 text-xs font-bold transition-colors">
                                <span>Arsip Data</span>
                                <span class="text-[11px] tabular-nums opacity-75" x-text="filteredArchives.length"></span>
                            </button>
                        </div>
                    </template>

                    <template x-if="archiveLinks.length === 0">
                        <p class="text-sm font-medium text-[#64748B]">
                            <span class="font-extrabold tabular-nums text-[#0F2747]" x-text="filteredDatasets.length"></span>
                            <span>{{ $t('dataset', 'datasets') }}</span>
                        </p>
                    </template>

                    <!-- Filter Dropdown Ringkas (Inline, Tanpa Kotak Berlapis) -->
                    <div class="flex flex-wrap items-center gap-2">
                        <select x-model="archivePeriod" @change="page = 1" aria-label="Periode" class="min-h-[38px] rounded-xl border border-slate-200/90 bg-white px-3 text-xs font-semibold text-[#334155] outline-none transition-colors hover:border-slate-300 focus:border-[#0069A8]">
                            <option value="all">Semua Periode</option>
                            @foreach($archivePeriodCategories as $pKey => $pLabel)
                                <option value="{{ $pKey }}">{{ $pLabel }}</option>
                            @endforeach
                        </select>

                        <select x-model="tahun" @change="page = 1" aria-label="Tahun" class="min-h-[38px] rounded-xl border border-slate-200/90 bg-white px-3 text-xs font-semibold text-[#334155] outline-none transition-colors hover:border-slate-300 focus:border-[#0069A8]">
                            <option value="all">{{ $t('Semua tahun', 'All years') }}</option>
                            <template x-for="y in years" :key="y">
                                <option :value="String(y)" x-text="y"></option>
                            </template>
                        </select>

                        <select x-model="periode" @change="page = 1" aria-label="Semester" class="min-h-[38px] rounded-xl border border-slate-200/90 bg-white px-3 text-xs font-semibold text-[#334155] outline-none transition-colors hover:border-slate-300 focus:border-[#0069A8]">
                            <option value="all">{{ $t('Semester', 'Semester') }}</option>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>

                        <select x-model="format" @change="page = 1" aria-label="Format" class="min-h-[38px] rounded-xl border border-slate-200/90 bg-white px-3 text-xs font-semibold text-[#334155] outline-none transition-colors hover:border-slate-300 focus:border-[#0069A8]">
                            <option value="all">{{ $t('Format', 'Format') }}</option>
                            <option value="CSV">CSV</option>
                            <option value="XLSX">XLSX</option>
                        </select>

                        <button type="button" x-show="hasActiveFilters" @click="resetFilters()" class="inline-flex min-h-[38px] items-center rounded-xl px-2.5 text-xs font-bold text-[#0069A8] transition-colors hover:bg-[#F0F9FF]">
                            Reset
                        </button>
                    </div>
                </div>

                <!-- Chip Filter Aktif (Hanya muncul saat ada filter aktif) -->
                <div x-show="hasActiveFilters" class="mt-3 flex flex-wrap items-center gap-1.5">
                    <template x-if="kategori !== 'all'">
                        <button type="button" @click="setKategori('all')" class="inline-flex min-h-[30px] items-center gap-1.5 rounded-lg bg-[#F0F9FF] px-2.5 py-1 text-xs font-semibold text-[#0069A8] transition-colors hover:bg-[#E0F2FE]">
                            <span x-text="getCategoryName(kategori)"></span>
                            <span aria-hidden="true">×</span>
                        </button>
                    </template>
                    <template x-if="access !== 'all'">
                        <button type="button" @click="setAccess('all')" class="inline-flex min-h-[30px] items-center gap-1.5 rounded-lg bg-[#F0F9FF] px-2.5 py-1 text-xs font-semibold text-[#0069A8] transition-colors hover:bg-[#E0F2FE]">
                            <span x-text="access === 'public' ? 'Publik' : (access === 'terbatas' ? 'Terbatas' : 'Private')"></span>
                            <span aria-hidden="true">×</span>
                        </button>
                    </template>
                    <template x-if="archivePeriod !== 'all'">
                        <button type="button" @click="setPeriodCategory('all')" class="inline-flex min-h-[30px] items-center gap-1.5 rounded-lg bg-[#F0F9FF] px-2.5 py-1 text-xs font-semibold text-[#0069A8] transition-colors hover:bg-[#E0F2FE]">
                            <span x-text="getPeriodCategoryLabel(archivePeriod)"></span>
                            <span aria-hidden="true">×</span>
                        </button>
                    </template>
                    <template x-if="tahun !== 'all'">
                        <button type="button" @click="tahun = 'all'; page = 1" class="inline-flex min-h-[30px] items-center gap-1.5 rounded-lg bg-[#F0F9FF] px-2.5 py-1 text-xs font-semibold text-[#0069A8] transition-colors hover:bg-[#E0F2FE]">
                            <span x-text="tahun"></span>
                            <span aria-hidden="true">×</span>
                        </button>
                    </template>
                    <template x-if="periode !== 'all'">
                        <button type="button" @click="periode = 'all'; page = 1" class="inline-flex min-h-[30px] items-center gap-1.5 rounded-lg bg-[#F0F9FF] px-2.5 py-1 text-xs font-semibold text-[#0069A8] transition-colors hover:bg-[#E0F2FE]">
                            <span x-text="periode"></span>
                            <span aria-hidden="true">×</span>
                        </button>
                    </template>
                    <template x-if="format !== 'all'">
                        <button type="button" @click="format = 'all'; page = 1" class="inline-flex min-h-[30px] items-center gap-1.5 rounded-lg bg-[#F0F9FF] px-2.5 py-1 text-xs font-semibold text-[#0069A8] transition-colors hover:bg-[#E0F2FE]">
                            <span x-text="format"></span>
                            <span aria-hidden="true">×</span>
                        </button>
                    </template>
                    <template x-if="q.trim() !== ''">
                        <button type="button" @click="q = ''; page = 1" class="inline-flex min-h-[30px] items-center gap-1.5 rounded-lg bg-[#F0F9FF] px-2.5 py-1 text-xs font-semibold text-[#0069A8] transition-colors hover:bg-[#E0F2FE]">
                            <span x-text="`“${q.trim()}”`"></span>
                            <span aria-hidden="true">×</span>
                        </button>
                    </template>
                </div>

                <!-- Tampilan Kartu Katalog Lembut & Dinamis (Seragam Dashboard) -->
                <div x-show="sourceTab !== 'arsip' && filteredDatasets.length > 0 && viewMode === 'cards'" class="mt-6">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <template x-for="r in tableRows" :key="r._rowKey">
                            <div :class="r._isHeader ? 'md:col-span-2 mt-3 first:mt-0' : 'flex'">
                                <template x-if="r._isHeader">
                                    <div class="flex items-center gap-3 pb-1 text-sm">
                                        <span class="font-bold tracking-tight text-[#0F2747]" x-text="r.groupTitle"></span>
                                        <span class="sd-grad-line flex-1" aria-hidden="true"></span>
                                        <span class="text-xs font-semibold tabular-nums text-[#475569]" x-text="r.groupCount"></span>
                                    </div>
                                </template>

                                <template x-if="!r._isHeader">
                                    <article class="group relative flex w-full flex-col overflow-hidden rounded-[28px] bg-[#F5F9FE] p-6 transition-all duration-300 ease-out hover:-translate-y-1 hover:bg-[#EDF5FD] hover:shadow-[0_22px_40px_-24px_rgba(15,39,71,0.22)]">
                                        <div aria-hidden="true" class="pointer-events-none absolute -top-16 -right-16 h-40 w-40 rounded-full bg-[#38BDF8]/16 opacity-0 blur-2xl transition-opacity duration-500 group-hover:opacity-100"></div>

                                        <!-- Baris Meta Atas: Kategori & Periode + Status Akses -->
                                        <div class="relative z-10 flex items-center justify-between gap-3">
                                            <p class="min-w-0 truncate text-xs font-semibold text-[#475569]">
                                                <span class="text-[#0069A8]" x-text="getCategoryName(r.dataset.kategori)"></span>
                                                <span class="mx-1.5 text-[#0F2747]/25" aria-hidden="true">·</span>
                                                <span x-text="r.dataset.periodCategoryLabel"></span>
                                            </p>

                                            <template x-if="r.dataset.access === 'public'">
                                                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold text-[#047857] shadow-[0_1px_2px_rgba(15,39,71,0.06)]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[#059669]" aria-hidden="true"></span>
                                                    Publik
                                                </span>
                                            </template>
                                            <template x-if="r.dataset.access === 'private'">
                                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold text-[#92400E] shadow-[0_1px_2px_rgba(15,39,71,0.06)]">
                                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                                    Private
                                                </span>
                                            </template>
                                        </div>

                                        <!-- Judul & Ringkasan -->
                                        <h2 class="relative z-10 mt-3 line-clamp-2 text-[17.5px] leading-snug font-bold tracking-tight text-[#0F2747] transition-colors duration-200 group-hover:text-[#0069A8]" x-text="r.dataset.title"></h2>
                                        <p x-show="r.dataset.desc" class="relative z-10 mt-1.5 line-clamp-2 text-[13.5px] leading-relaxed text-[#475569]" x-text="r.dataset.desc"></p>

                                        <template x-if="r.dataset.access === 'private' && getMyRequest(r.dataset)">
                                            <div class="relative z-10 mt-3">
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-[11.5px] font-semibold shadow-[0_1px_2px_rgba(15,39,71,0.05)]"
                                                      :class="{
                                                          'text-[#047857]': getMyRequest(r.dataset).status === 'disetujui',
                                                          'text-[#B91C1C]': getMyRequest(r.dataset).status === 'ditolak',
                                                          'text-[#0069A8]': getMyRequest(r.dataset).status === 'menunggu'
                                                      }">
                                                    <span class="h-1.5 w-1.5 rounded-full"
                                                          :class="{
                                                              'bg-[#059669]': getMyRequest(r.dataset).status === 'disetujui',
                                                              'bg-[#DC2626]': getMyRequest(r.dataset).status === 'ditolak',
                                                              'bg-[#0069A8]': getMyRequest(r.dataset).status === 'menunggu'
                                                          }"
                                                          aria-hidden="true"></span>
                                                    <span x-text="getMyRequest(r.dataset).status === 'disetujui' ? 'Akses disetujui' : (getMyRequest(r.dataset).status === 'ditolak' ? 'Permohonan ditolak' : 'Menunggu konfirmasi')"></span>
                                                </span>
                                            </div>
                                        </template>

                                        <!-- Footer Ringkas Tanpa Garis Kotak Kaku -->
                                        <div class="relative z-10 mt-auto pt-5">
                                            <div class="flex flex-wrap items-center justify-between gap-3">
                                                <p class="text-xs font-medium tabular-nums text-[#475569]">
                                                    <span class="font-semibold text-[#0F2747]" x-text="`${r.dataset.tahun} ${r.dataset.periode}`"></span>
                                                    <span class="mx-1.5 text-[#0F2747]/25" aria-hidden="true">·</span>
                                                    <span x-text="`${r.dataset.rowCount.toLocaleString('id-ID')} baris`"></span>
                                                </p>

                                                <template x-if="canUse(r.dataset)">
                                                    <div class="flex items-center gap-1.5">
                                                        <a :href="r.dataset.previewPageUrl"
                                                           class="group/btn inline-flex min-h-[40px] items-center justify-center gap-1.5 rounded-full bg-[#0F2747] px-4 py-1.5 text-xs font-semibold text-white transition-all duration-200 hover:bg-[#0069A8] active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                                            <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btn:scale-110" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                                            <span>{{ $t('Pratinjau', 'Preview') }}</span>
                                                        </a>
                                                        <a :href="r.dataset.csvUrl"
                                                           class="inline-flex min-h-[40px] items-center justify-center rounded-xl bg-white px-3 py-1.5 text-xs font-semibold text-[#334155] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#0069A8] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                                            CSV
                                                        </a>
                                                        <a :href="r.dataset.xlsxUrl"
                                                           class="inline-flex min-h-[40px] items-center justify-center rounded-xl bg-white px-3 py-1.5 text-xs font-semibold text-[#334155] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#0069A8] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                                            XLSX
                                                        </a>
                                                    </div>
                                                </template>

                                                <template x-if="!canUse(r.dataset)">
                                                    <a :href="r.dataset.requestPageUrl"
                                                       class="inline-flex min-h-[40px] items-center justify-center gap-1.5 rounded-full bg-[#0069A8] px-4 py-1.5 text-xs font-semibold text-white transition-all duration-200 hover:bg-[#0F2747] active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                                        <span x-text="getMyRequest(r.dataset)?.status === 'menunggu' ? 'Lihat status' : @js($t('Ajukan akses', 'Request access'))"></span>
                                                    </a>
                                                </template>
                                            </div>
                                        </div>
                                    </article>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Tampilan Tabel Katalog Ringkas -->
                <div x-show="sourceTab !== 'arsip' && filteredDatasets.length > 0 && viewMode === 'table'" class="mt-5 overflow-hidden rounded-2xl border border-slate-200/85 bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[680px]">
                            <thead class="border-b border-slate-200/80 bg-[#F8FAFC]">
                                <tr>
                                    <th class="px-4 py-3 text-left text-[11px] font-bold tracking-wider whitespace-nowrap text-[#64748B] uppercase">Dataset</th>
                                    <th class="px-4 py-3 text-left text-[11px] font-bold tracking-wider whitespace-nowrap text-[#64748B] uppercase">{{ $t('Periode', 'Period') }}</th>
                                    <th class="px-4 py-3 text-left text-[11px] font-bold tracking-wider whitespace-nowrap text-[#64748B] uppercase">Status</th>
                                    <th class="px-4 py-3 text-right text-[11px] font-bold tracking-wider whitespace-nowrap text-[#64748B] uppercase">{{ $t('Aksi', 'Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="r in tableRows" :key="r._rowKey">
                                    <tr :class="r._isHeader ? 'border-t border-slate-100 bg-[#F0F9FF]' : 'border-t border-slate-100 align-middle transition-colors hover:bg-[#F8FAFC]'">
                                        <template x-if="r._isHeader">
                                            <td colspan="4" class="px-4 py-2 text-xs font-bold text-[#0069A8]">
                                                <span x-text="r.groupTitle"></span>
                                                <span class="ml-1 font-medium tabular-nums text-[#64748B]" x-text="'· ' + r.groupCount"></span>
                                            </td>
                                        </template>

                                        <template x-if="!r._isHeader">
                                            <td class="max-w-[360px] px-4 py-3.5">
                                                <p class="truncate text-sm font-bold text-[#0F2747]" x-text="r.dataset.title"></p>
                                                <p class="mt-0.5 truncate text-xs font-medium tabular-nums text-[#64748B]">
                                                    <span class="text-[#0069A8]" x-text="getCategoryName(r.dataset.kategori)"></span>
                                                    <span class="mx-1 text-slate-300" aria-hidden="true">·</span>
                                                    <span x-text="`${r.dataset.rowCount.toLocaleString('id-ID')} baris`"></span>
                                                    <span class="mx-1 text-slate-300" aria-hidden="true">·</span>
                                                    <span x-text="r.dataset.format"></span>
                                                </p>
                                            </td>
                                        </template>

                                        <template x-if="!r._isHeader">
                                            <td class="px-4 py-3.5 text-xs whitespace-nowrap tabular-nums text-[#475569]">
                                                <p class="font-bold text-[#0F2747]" x-text="`${r.dataset.tahun} · ${r.dataset.periode}`"></p>
                                                <p class="mt-0.5 text-[#64748B]" x-text="r.dataset.periodCategoryLabel"></p>
                                            </td>
                                        </template>

                                        <template x-if="!r._isHeader">
                                            <td class="px-4 py-3.5 text-sm">
                                                <template x-if="r.dataset.access === 'public'">
                                                    <span class="inline-flex rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700">Publik</span>
                                                </template>
                                                <template x-if="r.dataset.access === 'private'">
                                                    <span class="inline-flex rounded-md bg-amber-50 px-2 py-0.5 text-[11px] font-bold text-amber-800">Private</span>
                                                </template>
                                            </td>
                                        </template>

                                        <template x-if="!r._isHeader">
                                            <td class="px-4 py-3.5 text-right">
                                                <template x-if="canUse(r.dataset)">
                                                    <div class="flex justify-end gap-1.5">
                                                        <a :href="r.dataset.previewPageUrl"
                                                           class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors hover:bg-[#0069A8] hover:text-white"
                                                           title="Pratinjau"
                                                           aria-label="Lihat pratinjau data">
                                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                                        </a>
                                                        <a :href="r.dataset.csvUrl"
                                                           class="inline-flex h-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white px-2.5 text-xs font-bold text-[#475569] transition-colors hover:border-[#0069A8] hover:text-[#0069A8]">
                                                            CSV
                                                        </a>
                                                        <a :href="r.dataset.xlsxUrl"
                                                           class="inline-flex h-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white px-2.5 text-xs font-bold text-[#475569] transition-colors hover:border-[#0069A8] hover:text-[#0069A8]">
                                                            XLSX
                                                        </a>
                                                    </div>
                                                </template>
                                                <template x-if="!canUse(r.dataset)">
                                                    <a :href="r.dataset.requestPageUrl"
                                                       class="inline-flex min-h-[36px] items-center justify-center rounded-xl border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-[#0F2747] transition-colors hover:border-[#0069A8] hover:text-[#0069A8]">
                                                        <span x-text="getMyRequest(r.dataset)?.status === 'menunggu' ? 'Status' : @js($t('Ajukan akses', 'Request access'))"></span>
                                                    </a>
                                                </template>
                                            </td>
                                        </template>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Paginasi Katalog -->
                <div x-show="sourceTab !== 'arsip' && filteredDatasets.length > pageSize" class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-[#F8FAFC] px-4 py-2.5 text-xs font-medium text-[#475569]">
                    <span class="tabular-nums">
                        <strong class="text-[#0F2747]" x-text="(page - 1) * pageSize + 1"></strong>-<strong class="text-[#0F2747]" x-text="Math.min(page * pageSize, filteredDatasets.length)"></strong> dari <strong class="text-[#0F2747]" x-text="filteredDatasets.length"></strong>
                    </span>
                    <div class="flex items-center gap-1.5">
                        <button type="button" :disabled="page <= 1" @click="page--" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-[#334155] transition-colors hover:border-[#0069A8] hover:text-[#0069A8] disabled:opacity-45" aria-label="Halaman sebelumnya">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                        </button>
                        <span class="px-2 text-xs font-bold tabular-nums text-[#0F2747]" x-text="`${page} / ${totalPages}`"></span>
                        <button type="button" :disabled="page >= totalPages" @click="page++" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-[#334155] transition-colors hover:border-[#0069A8] hover:text-[#0069A8] disabled:opacity-45" aria-label="Halaman berikutnya">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Status Kosong Ringkas (R-27) -->
                <div x-show="sourceTab !== 'arsip' && filteredDatasets.length === 0 && (sourceTab === 'dataset' || filteredArchives.length === 0)" class="mt-5 rounded-2xl border border-dashed border-slate-200 bg-[#F8FAFC] px-6 py-12 text-center">
                    <span class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-white text-[#0069A8] shadow-xs">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"/><path d="M2 10h20"/></svg>
                    </span>
                    <p class="mt-3.5 text-base font-bold text-[#0F2747]" x-text="(allDatasets.length === 0 && archiveLinks.length === 0) ? @js($t('Belum ada dataset yang diterbitkan', 'No published datasets yet')) : @js($t('Tidak ada dataset yang cocok', 'No matching datasets'))"></p>
                    <p class="mt-1 text-sm text-[#64748B]" x-text="(allDatasets.length === 0 && archiveLinks.length === 0) ? @js($t('Koleksi dataset resmi akan tampil di halaman ini setelah tersedia.', 'Official datasets will appear here once published.')) : @js($t('Coba ubah kata kunci atau reset filter yang aktif.', 'Try another keyword or reset active filters.'))"></p>
                    <div class="mt-5 flex flex-wrap justify-center gap-2.5">
                        <button type="button" x-show="allDatasets.length > 0 || archiveLinks.length > 0" @click="resetFilters()" class="sd-btn-primary min-h-[44px] px-5 py-2.5 text-sm">
                            {{ $t('Reset filter', 'Reset filters') }}
                        </button>
                        <a href="{{ route('pengisian-data') }}" x-show="allDatasets.length === 0 && archiveLinks.length === 0" class="sd-btn-primary inline-flex min-h-[44px] items-center px-5 py-2.5 text-sm">
                            {{ $t('Pengisian Data', 'Data Submission') }}
                        </a>
                    </div>
                </div>

                <!-- Bagian Arsip Data Ringkas -->
                <div x-show="sourceTab !== 'dataset' && archiveLinks.length > 0"
                     :class="sourceTab === 'all' && filteredDatasets.length > 0 ? 'mt-10 border-t border-slate-200/80 pt-7' : 'mt-5'">
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-base font-extrabold tracking-tight text-[#0F2747]">Arsip Data</h2>
                        <span class="rounded-md bg-[#F0F9FF] px-2 py-0.5 text-xs font-bold tabular-nums text-[#0069A8]" x-text="filteredArchives.length"></span>
                    </div>

                    <div x-show="filteredArchives.length > 0" class="mt-4 grid grid-cols-1 gap-5 md:grid-cols-2">
                        <template x-for="item in filteredArchives" :key="item.id">
                            <article class="group relative flex w-full flex-col overflow-hidden rounded-[28px] bg-[#F5F9FE] p-6 transition-all duration-300 ease-out hover:-translate-y-1 hover:bg-[#EDF5FD] hover:shadow-[0_22px_40px_-24px_rgba(15,39,71,0.22)]">
                                <div aria-hidden="true" class="pointer-events-none absolute -top-16 -right-16 h-40 w-40 rounded-full bg-[#38BDF8]/16 opacity-0 blur-2xl transition-opacity duration-500 group-hover:opacity-100"></div>

                                <div class="relative z-10 flex items-center justify-between gap-3">
                                    <p class="min-w-0 truncate text-xs font-semibold text-[#475569]">
                                        <span class="text-[#0069A8]" x-text="item.kategoriName"></span>
                                        <span class="mx-1.5 text-[#0F2747]/25" aria-hidden="true">·</span>
                                        <span x-text="item.platform"></span>
                                    </p>

                                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold shadow-[0_1px_2px_rgba(15,39,71,0.06)]"
                                          :class="{
                                              'text-[#047857]': item.access === 'publik',
                                              'text-[#92400E]': item.access === 'terbatas',
                                              'text-[#B91C1C]': item.access === 'private'
                                          }">
                                        <span class="h-1.5 w-1.5 rounded-full"
                                              :class="{
                                                  'bg-[#059669]': item.access === 'publik',
                                                  'bg-[#D97706]': item.access === 'terbatas',
                                                  'bg-[#DC2626]': item.access === 'private'
                                              }"
                                              aria-hidden="true"></span>
                                        <span x-text="item.accessLabel"></span>
                                    </span>
                                </div>

                                <h3 class="relative z-10 mt-3 line-clamp-2 text-[17.5px] leading-snug font-bold tracking-tight text-[#0F2747] transition-colors duration-200 group-hover:text-[#0069A8]" x-text="item.title"></h3>
                                <p x-show="item.desc" class="relative z-10 mt-1.5 line-clamp-2 text-[13.5px] leading-relaxed text-[#475569]" x-text="item.desc"></p>

                                <div class="relative z-10 mt-auto pt-5">
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <p class="text-xs font-medium tabular-nums text-[#475569]">
                                            <span class="font-semibold text-[#0F2747]" x-text="item.labelPeriode && item.labelPeriode !== `Tahun ${item.tahun}` ? `${item.labelPeriode} · ${item.tahun}` : item.tahun"></span>
                                            <span class="mx-1.5 text-[#0F2747]/25" aria-hidden="true">·</span>
                                            <span x-text="item.periodCategoryLabel"></span>
                                        </p>

                                        <template x-if="item.accessible && item.openUrl">
                                            <div class="flex items-center gap-1.5">
                                                <a :href="item.openUrl"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="group/btn inline-flex min-h-[40px] items-center justify-center gap-1.5 rounded-full bg-[#0F2747] px-4 py-1.5 text-xs font-semibold text-white transition-all duration-200 hover:bg-[#0069A8] active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                                    <span>Buka</span>
                                                    <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                                </a>
                                                <button type="button"
                                                        x-show="item.rawUrl"
                                                        @click="copyArchiveUrl(item.rawUrl)"
                                                        title="Salin tautan"
                                                        aria-label="Salin tautan arsip"
                                                        class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl bg-white text-[#475569] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#0069A8] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                                                </button>
                                            </div>
                                        </template>

                                        <template x-if="!item.accessible && item.access === 'terbatas'">
                                            <a href="{{ route('login') }}"
                                               class="inline-flex min-h-[40px] items-center justify-center gap-1.5 rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-[#92400E] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-all duration-200 hover:bg-[#0F2747] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                                <span>Masuk</span>
                                            </a>
                                        </template>

                                        <template x-if="!item.accessible && item.access === 'private'">
                                            <span class="inline-flex min-h-[38px] items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#B91C1C] shadow-[0_1px_2px_rgba(15,39,71,0.05)]">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                                <span>Internal Prodi</span>
                                            </span>
                                        </template>
                                    </div>
                                </div>
                            </article>
                        </template>
                    </div>

                    <div x-show="filteredArchives.length === 0" class="mt-4 rounded-2xl border border-dashed border-slate-200 bg-[#F8FAFC] px-6 py-10 text-center">
                        <p class="text-sm font-bold text-[#0F2747]">Tidak ada arsip yang cocok</p>
                        <button type="button" @click="resetFilters()" class="sd-btn-primary mt-3.5 min-h-[40px] px-4 py-2 text-xs">
                            Reset filter
                        </button>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
function datasetManager() {
    return {
        allDatasets: @json($allDatasets),
        archiveLinks: @json($archiveLinks ?? []),
        periodCategories: @json($archivePeriodCategories),
        categories: @json($categories),
        years: @json($years),
        myRequests: @json($myRequests),
        isAuthenticated: @json($isAuthenticated ?? false),

        kategori: @json($kategori),
        access: @json($access),
        tahun: @json($tahun),
        periode: @json($periode),
        archivePeriod: @json($archivePeriod ?? 'all'),
        sourceTab: @json($sourceTab ?? 'all'),
        format: @json($format),
        group: @json($group),
        q: @json($q),
        viewMode: 'cards',

        page: 1,
        pageSize: 8,

        get hasActiveFilters() {
            return (
                this.kategori !== 'all' ||
                this.access !== 'all' ||
                this.tahun !== 'all' ||
                this.periode !== 'all' ||
                this.archivePeriod !== 'all' ||
                this.format !== 'all' ||
                this.q.trim() !== ''
            );
        },

        setKategori(catCode) {
            this.kategori = catCode;
            this.page = 1;
        },

        setAccess(acc) {
            this.access = acc;
            this.page = 1;
        },

        setPeriodCategory(val) {
            this.archivePeriod = val;
            this.page = 1;
        },

        getPeriodCategoryLabel(key) {
            return this.periodCategories[key] || key;
        },

        resetFilters() {
            this.kategori = 'all';
            this.access = 'all';
            this.tahun = 'all';
            this.periode = 'all';
            this.archivePeriod = 'all';
            this.format = 'all';
            this.group = 'none';
            this.q = '';
            this.page = 1;
        },

        copyArchiveUrl(url) {
            if (!url) return;
            navigator.clipboard?.writeText(url).then(() => {
                window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Tautan arsip data disalin ke clipboard.', tone: 'info' } }));
            });
        },

        getCategoryName(code) {
            const found = this.categories.find((c) => c.code === code);
            return found ? found.name : code;
        },

        getDataset(id) {
            return this.allDatasets.find((d) => d.id === id);
        },

        getMyRequest(dataset) {
            const reqs = this.myRequests.filter((r) => r.datasetId === dataset.id);
            if (!reqs.length) return null;
            return [...reqs].sort((a, b) => b.at.localeCompare(a.at))[0];
        },

        canUse(dataset) {
            if (dataset.accessible) return true;
            const req = this.getMyRequest(dataset);
            return req && req.status === 'disetujui';
        },

        getKeyOf(dataset) {
            if (this.group === 'kategori') return this.getCategoryName(dataset.kategori);
            if (this.group === 'tahun') return `Tahun ${dataset.tahun}`;
            if (this.group === 'kategori-tahun') return `${this.getCategoryName(dataset.kategori)} · ${dataset.tahun}`;
            return '';
        },

        getGroupCount(key) {
            return this.sortedDatasets.filter((d) => this.getKeyOf(d) === key).length;
        },

        get filteredDatasets() {
            const kw = this.q.trim().toLowerCase();
            return this.allDatasets.filter((d) => {
                const matchCat = this.kategori === 'all' || d.kategori === this.kategori;
                const matchAcc = this.access === 'all' || d.access === this.access;
                const matchYr = this.tahun === 'all' || String(d.tahun) === this.tahun;
                const matchPer = this.periode === 'all' || d.periode === this.periode;
                const matchPeriodCat = this.archivePeriod === 'all' || d.periodCategory === this.archivePeriod;
                const matchFmt = this.format === 'all' || d.format === this.format;
                const matchKw = !kw || `${d.id} ${d.title} ${d.desc} ${d.periodCategoryLabel} ${this.getCategoryName(d.kategori)} ${d.cols.join(' ')}`.toLowerCase().includes(kw);

                return matchCat && matchAcc && matchYr && matchPer && matchPeriodCat && matchFmt && matchKw;
            });
        },

        get filteredArchives() {
            const kw = this.q.trim().toLowerCase();
            return this.archiveLinks.filter((a) => {
                const matchCat = this.kategori === 'all' || a.kategori === this.kategori;
                const matchAcc =
                    this.access === 'all' ||
                    (this.access === 'public' && a.access === 'publik') ||
                    (this.access === 'terbatas' && a.access === 'terbatas') ||
                    (this.access === 'private' && a.access === 'private');
                const matchYr = this.tahun === 'all' || String(a.tahun) === this.tahun;
                const matchPeriod = this.archivePeriod === 'all' || a.periodCategory === this.archivePeriod;
                const matchKw =
                    !kw ||
                    `${a.id} ${a.title} ${a.desc} ${a.kategoriName} ${a.periodCategoryLabel} ${a.labelPeriode} ${a.platform} ${a.accessLabel}`
                        .toLowerCase()
                        .includes(kw);

                return matchCat && matchAcc && matchYr && matchPeriod && matchKw;
            });
        },

        get sortedDatasets() {
            const list = [...this.filteredDatasets];
            return list.sort((a, b) => {
                if (this.group === 'kategori' || this.group === 'kategori-tahun') {
                    const comp = this.getKeyOf(a).localeCompare(this.getKeyOf(b));
                    if (comp !== 0) return comp;
                }
                const yrDiff = b.tahun - a.tahun;
                if (yrDiff !== 0) return yrDiff;
                if (a.periode === b.periode) return 0;
                return a.periode === 'Genap' ? -1 : 1;
            });
        },

        get totalPages() {
            return Math.max(1, Math.ceil(this.sortedDatasets.length / this.pageSize));
        },

        get paginatedDatasets() {
            const cur = Math.min(this.page, this.totalPages);
            const start = (cur - 1) * this.pageSize;
            return this.sortedDatasets.slice(start, start + this.pageSize);
        },

        get tableRows() {
            const rows = [];
            const slice = this.paginatedDatasets;
            for (let i = 0; i < slice.length; i++) {
                const d = slice[i];
                const k = this.getKeyOf(d);
                const showHead = this.group !== 'none' && (i === 0 || this.getKeyOf(slice[i - 1]) !== k);
                if (showHead) {
                    rows.push({
                        _isHeader: true,
                        _rowKey: 'header_' + k + '_' + i,
                        groupTitle: k,
                        groupCount: this.getGroupCount(k),
                    });
                }
                rows.push({
                    _isHeader: false,
                    _rowKey: 'data_' + d.id,
                    dataset: d,
                });
            }
            return rows;
        },

        requestPillUrl(request) {
            const d = this.getDataset(request.datasetId);
            if (!d) return '#';
            return request.status === 'disetujui' ? d.previewPageUrl : d.requestPageUrl;
        },
    };
}
</script>
@endpush
