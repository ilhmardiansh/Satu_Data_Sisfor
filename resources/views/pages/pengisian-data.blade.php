@extends('layouts.app')

@section('title', 'Pengisian Data - Satu Data Sistem Informasi UNUSA')

@section('content')
@php
    $user = auth()->user();
    $isLoggedIn = $user !== null;
    $userRole = $user?->role ?? null;
@endphp

<main class="bg-white" x-data="pengisianDataManager()">
    <!-- Header Pengisian Data (Seragam Dashboard + Three.js Orbit) -->
    <section class="sd-royal-hero {{ $activeCount > 0 ? 'sd-royal-hero-fade-sky' : 'sd-royal-hero-fade' }} relative isolate overflow-hidden text-white">
        <div data-scene="orbit"
             aria-hidden="true"
             class="pointer-events-none absolute inset-y-2 right-4 hidden w-[44%] opacity-75 md:block lg:right-10 lg:w-[40%] lg:opacity-85"
             style="mask-image: radial-gradient(closest-side, #000 62%, transparent 96%); -webkit-mask-image: radial-gradient(closest-side, #000 62%, transparent 96%);"></div>

        <div class="relative z-10 mx-auto w-full max-w-[1360px] px-5 pt-24 pb-12 sm:px-8 sm:pt-28 sm:pb-14 lg:px-12">
            <div class="max-w-2xl">
                <nav aria-label="Breadcrumb" class="text-xs text-sky-100/80 sm:text-sm">
                    <a href="{{ route('beranda') }}" class="sd-focus-dark transition hover:text-white">{{ $t('Beranda', 'Home') }}</a>
                    <span class="mx-1.5 text-white/40">/</span>
                    <span class="font-semibold text-[#7DD3FC]">{{ $t('Pengisian Data', 'Data Submission') }}</span>
                </nav>

                <h1 class="mt-2 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-3xl lg:text-[34px]">
                    {{ $t('Pilih dan isi', 'Choose and complete') }} <span class="sd-royal-accent-text">{{ $t('formulir pengumpulan data', 'your data form') }}</span>
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-sky-100/90 sm:text-[15px]">
                    {{ $t(
                        'Daftar formulir pengumpulan data resmi yang sedang dibuka untuk mahasiswa dan dosen Sistem Informasi UNUSA.',
                        'Official data collection forms currently open for students and lecturers of UNUSA Information Systems.'
                    ) }}
                </p>
            </div>
        </div>
    </section>

    @if($activeCount > 0)
        <!-- Filter Ringkas Tanpa Bingkai Kaku (Seragam Dashboard) -->
        <div class="bg-[#F4F8FE]">
            <div class="mx-auto flex w-full max-w-[1360px] flex-wrap items-center justify-between gap-3 px-5 pt-6 pb-2 sm:px-8 lg:px-12">
                <div class="sd-chip-scroll flex min-w-0 items-center gap-1.5 overflow-x-auto py-1" role="group" aria-label="{{ $t('Filter sasaran', 'Target filter') }}">
                    <button type="button"
                            @click="targetFilter = 'Semua'"
                            :aria-pressed="targetFilter === 'Semua'"
                            :class="targetFilter === 'Semua' ? 'bg-[#0F2747] text-white' : 'text-[#475569] hover:bg-white/80 hover:text-[#0F2747]'"
                            class="inline-flex min-h-[40px] shrink-0 cursor-pointer items-center gap-1.5 rounded-full px-4 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                        <span>{{ $t('Semua', 'All') }}</span>
                        <span class="tabular-nums opacity-75" x-text="countByTarget('Semua')"></span>
                    </button>
                    <button type="button"
                            @click="targetFilter = 'Mahasiswa'"
                            :aria-pressed="targetFilter === 'Mahasiswa'"
                            :class="targetFilter === 'Mahasiswa' ? 'bg-[#0F2747] text-white' : 'text-[#475569] hover:bg-white/80 hover:text-[#0F2747]'"
                            class="inline-flex min-h-[40px] shrink-0 cursor-pointer items-center gap-1.5 rounded-full px-4 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                        <span>{{ $t('Mahasiswa', 'Students') }}</span>
                        <span class="tabular-nums opacity-75" x-text="countByTarget('Mahasiswa')"></span>
                    </button>
                    <button type="button"
                            @click="targetFilter = 'Dosen'"
                            :aria-pressed="targetFilter === 'Dosen'"
                            :class="targetFilter === 'Dosen' ? 'bg-[#0F2747] text-white' : 'text-[#475569] hover:bg-white/80 hover:text-[#0F2747]'"
                            class="inline-flex min-h-[40px] shrink-0 cursor-pointer items-center gap-1.5 rounded-full px-4 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                        <span>{{ $t('Dosen', 'Lecturers') }}</span>
                        <span class="tabular-nums opacity-75" x-text="countByTarget('Dosen')"></span>
                    </button>
                </div>

                <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                    <label for="formSearchInput" class="flex min-h-[40px] flex-1 items-center gap-2 rounded-xl bg-white px-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-shadow focus-within:ring-2 focus-within:ring-[#0069A8]/30 sm:w-64 sm:flex-initial">
                        <svg class="h-3.5 w-3.5 shrink-0 text-[#475569]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <span class="sr-only">{{ $t('Cari formulir', 'Search forms') }}</span>
                        <input
                            id="formSearchInput"
                            type="text"
                            x-model="searchQuery"
                            placeholder="{{ $t('Cari formulir atau kategori...', 'Search forms or categories...') }}"
                            class="w-full min-w-0 bg-transparent text-xs font-medium text-[#0F2747] outline-none placeholder:text-[#475569]"
                        />
                        <button type="button"
                                x-show="searchQuery !== ''"
                                x-cloak
                                @click="searchQuery = ''"
                                aria-label="Hapus pencarian"
                                class="inline-flex h-6 w-6 shrink-0 cursor-pointer items-center justify-center rounded-full text-[#475569] transition-colors hover:bg-[#F4F8FE] hover:text-[#0F2747]">
                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                    </label>

                    <select x-show="categories.length > 1"
                            x-cloak
                            x-model="categoryFilter"
                            aria-label="{{ $t('Kategori', 'Category') }}"
                            class="min-h-[40px] cursor-pointer rounded-xl bg-white px-3.5 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] outline-none transition-colors hover:bg-[#F0F9FF] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                        <option value="all">{{ $t('Semua kategori', 'All categories') }}</option>
                        <template x-for="cat in categories" :key="cat">
                            <option :value="cat" x-text="cat"></option>
                        </template>
                    </select>

                    <button type="button"
                            x-show="hasActiveFilters"
                            x-cloak
                            @click="resetFilters()"
                            class="inline-flex min-h-[40px] cursor-pointer items-center rounded-full px-3 text-xs font-semibold text-[#0069A8] transition-colors hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                        Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Daftar Formulir Grid 2 Kolom Seimbang -->
        <section class="bg-gradient-to-b from-[#F4F8FE] via-white to-white pt-4 pb-16 sm:pt-5 sm:pb-20">
            <div class="mx-auto w-full max-w-[1360px] px-5 sm:px-8 lg:px-12">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2" x-show="filteredForms.length > 0">
                    <template x-for="(form, idx) in filteredForms" :key="form.code">
                        <article
                            :class="isLead(idx) ? 'lg:col-span-2' : ''"
                            class="group relative flex flex-col overflow-hidden rounded-[28px] bg-[#F5F9FE] p-6 transition-all duration-300 ease-out hover:-translate-y-1 hover:bg-[#EDF5FD] hover:shadow-[0_22px_40px_-24px_rgba(15,39,71,0.22)] sm:p-7">
                            <div aria-hidden="true" class="pointer-events-none absolute -top-16 -right-16 h-44 w-44 rounded-full bg-[#38BDF8]/16 opacity-0 blur-2xl transition-opacity duration-500 group-hover:opacity-100"></div>

                            <!-- Baris Atas: Kategori/Periode + Pill Sasaran & Status -->
                            <div class="relative z-10 flex flex-wrap items-center justify-between gap-3">
                                <p class="min-w-0 truncate text-xs font-semibold text-[#475569]">
                                    <span class="text-[#0069A8]" x-text="form.categoryName || 'Umum'"></span>
                                    <span class="mx-1.5 text-[#0F2747]/25" aria-hidden="true">·</span>
                                    <span class="tabular-nums" x-text="`${form.tahun} ${form.periode}`"></span>
                                </p>

                                <div class="flex shrink-0 flex-wrap items-center gap-1.5">
                                    <template x-if="form.mine > 0">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold text-[#047857] shadow-[0_1px_2px_rgba(15,39,71,0.06)]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#059669]" aria-hidden="true"></span>
                                            <span x-text="`Terkirim ${form.mine}x`"></span>
                                        </span>
                                    </template>

                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-[11px] font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)]">
                                        <template x-if="form.target === 'Mahasiswa'">
                                            <svg class="h-3.5 w-3.5 text-[#0069A8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                                        </template>
                                        <template x-if="form.target === 'Dosen'">
                                            <svg class="h-3.5 w-3.5 text-[#0069A8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect width="20" height="14" x="2" y="7" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                        </template>
                                        <template x-if="form.target === 'Semua'">
                                            <svg class="h-3.5 w-3.5 text-[#0069A8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                        </template>
                                        <span x-text="form.target"></span>
                                    </span>
                                </div>
                            </div>

                            <!-- Judul & Deskripsi Ringkas -->
                            <h2 class="relative z-10 mt-3 leading-snug font-bold tracking-tight text-[#0F2747] transition-colors duration-200 group-hover:text-[#0069A8]"
                                :class="isLead(idx) ? 'text-[19px] sm:text-[22px]' : 'text-[18px] sm:text-[19.5px]'"
                                x-text="form.title"></h2>
                            <p x-show="form.desc"
                               class="relative z-10 mt-2 line-clamp-2 max-w-3xl text-sm leading-relaxed text-[#475569]"
                               x-text="form.desc"></p>

                            <!-- Footer Dinamis: Tenggat + Jumlah Pertanyaan + Aksi -->
                            <div class="relative z-10 mt-auto flex flex-wrap items-end justify-between gap-4 pt-6">
                                <div class="min-w-0 space-y-1.5 text-xs">
                                    <p class="flex items-center gap-2 font-semibold"
                                       :class="form.urgent ? 'text-[#B91C1C]' : 'text-[#0F2747]'">
                                        <template x-if="form.urgent">
                                            <span class="relative flex h-2 w-2 shrink-0" aria-hidden="true">
                                                <span class="absolute inline-flex h-full w-full rounded-full bg-[#DC2626] opacity-75 motion-safe:animate-ping"></span>
                                                <span class="relative inline-flex h-2 w-2 rounded-full bg-[#B91C1C]"></span>
                                            </span>
                                        </template>
                                        <template x-if="!form.urgent">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#0069A8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        </template>
                                        <span class="tabular-nums" x-text="`${form.timeLeft} · ${form.deadlineFormatted}`"></span>
                                    </p>

                                    <p class="font-medium tabular-nums text-[#475569]">
                                        <span x-text="`${form.fields.length} pertanyaan`"></span>
                                        <template x-if="form.batasiSatuRespon">
                                            <span>
                                                <span class="mx-1.5 text-[#0F2747]/25" aria-hidden="true">·</span>
                                                <span>Maks 1x per akun</span>
                                            </span>
                                        </template>
                                    </p>
                                </div>

                                <a :href="form.formUrl"
                                   :class="(form.batasiSatuRespon && form.mine > 0)
                                       ? 'bg-white text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] hover:bg-[#0069A8] hover:text-white'
                                       : 'bg-[#0F2747] text-white hover:bg-[#0069A8]'"
                                   class="group/cta inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-full px-5 text-xs font-semibold transition-all duration-200 active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                    <span x-text="buttonLabel(form)"></span>
                                    <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover/cta:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
                            </div>
                        </article>
                    </template>
                </div>

                <!-- Status Kosong Hasil Filter -->
                <div class="py-14 text-center" x-show="filteredForms.length === 0" x-cloak>
                    <p class="text-base font-bold text-[#0F2747]">{{ $t('Formulir tidak ditemukan', 'No forms found') }}</p>
                    <p class="mt-1 text-sm text-[#475569]">{{ $t('Coba ubah kata kunci atau filter sasaran yang dipilih.', 'Try changing your search keyword or target filter.') }}</p>
                    <button type="button"
                            @click="resetFilters()"
                            class="mt-5 inline-flex min-h-[44px] cursor-pointer items-center rounded-full bg-[#0F2747] px-6 text-xs font-semibold text-white transition-colors hover:bg-[#0069A8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                        {{ $t('Tampilkan semua', 'Show all') }}
                    </button>
                </div>
            </div>
        </section>
    @else
        <!-- Status Kosong Awal (Seragam Dashboard) -->
        <section class="mx-auto w-full max-w-[1360px] px-5 py-16 sm:px-8 lg:px-12">
            <div class="mx-auto max-w-lg rounded-[32px] bg-[#F5F9FE] px-6 py-12 text-center sm:px-10">
                <h2 class="text-lg font-bold tracking-tight text-[#0F2747] sm:text-xl">
                    {{ $t('Belum ada formulir pengumpulan data aktif', 'No active data collection forms yet') }}
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-[#475569]">
                    {{ $t(
                        'Formulir pengumpulan data resmi akan tampil di halaman ini saat periode pengisian dibuka.',
                        'Official data collection forms will appear here once a submission period is open.'
                    ) }}
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('dataset') }}" class="inline-flex min-h-[44px] items-center rounded-full bg-[#0069A8] px-6 text-xs font-bold text-white transition-colors hover:bg-[#0F2747]">
                        {{ $t('Lihat Dataset', 'Browse Datasets') }}
                    </a>
                    @auth
                        @if(auth()->user()->isStaff())
                            <a href="{{ route('panel.formulir') }}" class="inline-flex min-h-[44px] items-center rounded-full bg-white px-6 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:text-[#0069A8]">
                                Buat Instrumen Formulir
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </section>
    @endif
</main>
@endsection

@push('scripts')
<script>
function pengisianDataManager() {
    return {
        forms: @json($formsPayload),
        isLoggedIn: @json($isLoggedIn),
        userRole: @json($userRole),
        searchQuery: @json($q),
        targetFilter: @json($target),
        categoryFilter: 'all',

        get categories() {
            const set = new Set();
            this.forms.forEach((f) => {
                if (f.categoryName) set.add(f.categoryName);
            });
            return Array.from(set);
        },

        get filteredForms() {
            const q = this.searchQuery.trim().toLowerCase();
            return this.forms.filter((f) => {
                const matchesTarget = this.targetFilter === 'Semua' || f.target === this.targetFilter;
                const matchesCat = this.categoryFilter === 'all' || f.categoryName === this.categoryFilter;
                const matchesQuery = !q || `${f.title} ${f.desc} ${f.categoryName}`.toLowerCase().includes(q);
                return matchesTarget && matchesCat && matchesQuery;
            });
        },

        get hasActiveFilters() {
            return this.searchQuery.trim() !== '' || this.targetFilter !== 'Semua' || this.categoryFilter !== 'all';
        },

        countByTarget(target) {
            if (target === 'Semua') return this.forms.length;
            return this.forms.filter((f) => f.target === target).length;
        },

        isLead(idx) {
            const total = this.filteredForms.length;
            return idx === 0 && (total === 1 || (total >= 3 && total % 2 === 1));
        },

        resetFilters() {
            this.searchQuery = '';
            this.targetFilter = 'Semua';
            this.categoryFilter = 'all';
        },

        buttonLabel(form) {
            if (!this.isLoggedIn) {
                return @js($t('Buka formulir (Perlu masuk)', 'Open form (Sign in required)'));
            }
            if (this.userRole === 'wali') {
                return @js($t('Buka formulir', 'Open form'));
            }
            if (form.batasiSatuRespon && form.mine > 0) {
                return @js($t('Sudah diisi · Lihat detail', 'Already submitted · View details'));
            }
            if (form.eligible) {
                return form.mine > 0 ? @js($t('Isi formulir lagi', 'Submit again')) : @js($t('Isi formulir', 'Fill out form'));
            }
            return @js($t('Lihat formulir', 'View form'));
        },
    };
}
</script>
@endpush
