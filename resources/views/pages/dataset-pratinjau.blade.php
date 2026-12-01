@extends('layouts.app')

@section('title', 'Pratinjau ' . $dataset->judul . ' - Satu Data UNUSA')

@section('content')
<main class="bg-white" x-data="datasetPreviewPage()">
    <!-- Header Pratinjau Dataset (Seragam Dashboard & Dataset) -->
    <section class="sd-royal-hero sd-royal-hero-fade-sky relative isolate overflow-hidden text-white">
        <div data-scene="network"
             aria-hidden="true"
             class="pointer-events-none absolute inset-y-0 right-0 hidden w-[46%] opacity-65 lg:block"
             style="mask-image: radial-gradient(closest-side, #000 54%, transparent 98%); -webkit-mask-image: radial-gradient(closest-side, #000 54%, transparent 98%);"></div>

        <div class="relative z-10 mx-auto w-full max-w-[1360px] px-5 pt-24 pb-12 sm:px-8 sm:pt-28 sm:pb-14 lg:px-12">
            <div class="max-w-3xl">
                <nav aria-label="Breadcrumb" class="text-xs text-sky-100/80 sm:text-sm">
                    <a href="{{ route('beranda') }}" class="sd-focus-dark transition hover:text-white">{{ $t('Beranda', 'Home') }}</a>
                    <span class="mx-1.5 text-white/40">/</span>
                    <a href="{{ route('dataset') }}" class="sd-focus-dark transition hover:text-white">Dataset</a>
                    <span class="mx-1.5 text-white/40">/</span>
                    <span class="font-semibold text-[#7DD3FC]">{{ $t('Pratinjau', 'Preview') }}</span>
                </nav>

                <h1 class="mt-2.5 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-3xl lg:text-[34px]">
                    {{ $dataset->judul }}
                </h1>

                @if($dataset->deskripsi)
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-sky-100/90 sm:text-[15px]">
                        {{ $dataset->deskripsi }}
                    </p>
                @endif

                <p class="mt-3.5 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs font-medium text-[#BAE6FD]">
                    <span>{{ $dataset->category?->nama_kategori ?? 'Umum' }}</span>
                    <span class="text-white/35" aria-hidden="true">·</span>
                    <span class="tabular-nums">{{ $dataset->tahun }} {{ $dataset->periode }}</span>
                    <span class="text-white/35" aria-hidden="true">·</span>
                    <span>{{ $dataset->periodCategoryLabel() }}</span>
                    <span class="text-white/35" aria-hidden="true">·</span>
                    <span class="tabular-nums text-white/90">{{ $dataset->code }}</span>
                </p>
            </div>
        </div>
    </section>

    <!-- Bilah Kembali & Unduh -->
    <div class="bg-[#F4F8FE]">
        <div class="mx-auto flex w-full max-w-[1360px] flex-wrap items-center justify-between gap-3 px-5 pt-5 pb-2 sm:px-8 lg:px-12">
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('dataset') }}"
                   class="group inline-flex min-h-[40px] items-center gap-1.5 rounded-full bg-white px-4 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-all duration-200 hover:bg-[#0F2747] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                    <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    <span>{{ $t('Kembali ke Dataset', 'Back to Datasets') }}</span>
                </a>

                @if($dataset->tipe_akses === 'public')
                    <span class="inline-flex min-h-[36px] items-center gap-1.5 rounded-full bg-white px-3.5 text-xs font-semibold text-[#047857] shadow-[0_1px_2px_rgba(15,39,71,0.05)]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#059669]" aria-hidden="true"></span>
                        Publik
                    </span>
                @else
                    <span class="inline-flex min-h-[36px] items-center gap-1.5 rounded-full bg-white px-3.5 text-xs font-semibold text-[#005A91] shadow-[0_1px_2px_rgba(15,39,71,0.05)]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#0069A8]" aria-hidden="true"></span>
                        Akses Private Terbuka
                    </span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('dataset.download', [$dataset->code, 'csv']) }}"
                   class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-4 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#0069A8] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                    <i data-lucide="download" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Unduh CSV</span>
                </a>
                <a href="{{ route('dataset.download', [$dataset->code, 'xlsx']) }}"
                   class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-[#0F2747] px-5 text-xs font-semibold text-white transition-all duration-200 hover:bg-[#0069A8] active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                    <i data-lucide="file-spreadsheet" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Unduh XLSX</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Konten Utama Eksplorasi Tabel -->
    <section class="bg-gradient-to-b from-[#F4F8FE] via-white to-white pt-4 pb-16 sm:pb-20">
        <div class="mx-auto w-full max-w-[1360px] space-y-6 px-5 sm:px-8 lg:px-12">

            <!-- Pita Ringkasan Metadata Nyata -->
            <div class="rounded-[28px] bg-[#F5F9FE] p-2.5">
                <div class="grid grid-cols-2 gap-2.5 lg:grid-cols-4">
                    <div class="rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)]">
                        <p class="text-xs font-semibold text-[#475569]">Jumlah Baris</p>
                        <p class="mt-2 text-[22px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ number_format(count($rows), 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)]">
                        <p class="text-xs font-semibold text-[#475569]">Jumlah Kolom</p>
                        <p class="mt-2 text-[22px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ count($cols) }}</p>
                    </div>
                    <div class="rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)]">
                        <p class="text-xs font-semibold text-[#475569]">Periode Data</p>
                        <p class="mt-2 truncate text-[16px] leading-tight font-bold tabular-nums text-[#0F2747]">{{ $dataset->tahun }} · {{ $dataset->periode }}</p>
                    </div>
                    <div class="rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)]">
                        <p class="text-xs font-semibold text-[#475569]">Diperbarui</p>
                        <p class="mt-2 truncate text-[16px] leading-tight font-bold tabular-nums text-[#0F2747]">{{ $updatedLabel ?: '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Eksplorasi Tabel Interaktif Penuh -->
            <div class="rounded-[28px] bg-[#F5F9FE] p-5 sm:p-6">
                <!-- Bilah Pencarian, Filter Kolom & Urutkan -->
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto sm:flex-1">
                        <label class="flex min-h-[42px] w-full items-center gap-2.5 rounded-xl bg-white px-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-shadow focus-within:ring-2 focus-within:ring-[#0069A8]/35 sm:max-w-sm">
                            <svg class="h-4 w-4 shrink-0 text-[#475569]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <span class="sr-only">Cari isi tabel</span>
                            <input
                                type="text"
                                x-model="query"
                                @input="page = 1"
                                placeholder="Cari nilai pada tabel..."
                                class="w-full min-w-0 bg-transparent text-xs font-medium text-[#0F2747] outline-none placeholder:text-[#475569]/70"
                            />
                            <button type="button"
                                    x-show="query !== ''"
                                    x-cloak
                                    @click="query = ''; page = 1"
                                    aria-label="Hapus pencarian"
                                    class="inline-flex h-6 w-6 shrink-0 cursor-pointer items-center justify-center rounded-full text-[#475569] hover:bg-[#F5F9FE] hover:text-[#0F2747]">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </label>

                        <select x-model="searchCol"
                                @change="page = 1"
                                aria-label="Pilih kolom pencarian"
                                class="min-h-[42px] cursor-pointer rounded-xl bg-white px-3.5 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] outline-none transition-colors hover:bg-[#EAF3FD]">
                            <option value="all">Semua kolom</option>
                            @foreach($cols as $cIdx => $colName)
                                <option value="{{ $cIdx }}">{{ $colName }}</option>
                            @endforeach
                        </select>

                        <button type="button"
                                x-show="query !== '' || searchCol !== 'all' || sortCol !== null"
                                x-cloak
                                @click="resetExplorer()"
                                class="inline-flex min-h-[40px] cursor-pointer items-center rounded-full px-3 text-xs font-semibold text-[#0069A8] transition-colors hover:bg-white">
                            Reset
                        </button>
                    </div>

                    <div class="flex items-center gap-3 text-xs">
                        <span class="font-medium tabular-nums text-[#475569]">
                            <strong class="text-[#0F2747]" x-text="filteredRows.length.toLocaleString('id-ID')"></strong> baris cocok
                        </span>
                        <select x-model.number="pageSize"
                                @change="page = 1"
                                aria-label="Baris per halaman"
                                class="min-h-[40px] cursor-pointer rounded-xl bg-white px-3 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] outline-none">
                            <option :value="10">10 / hal</option>
                            <option :value="25">25 / hal</option>
                            <option :value="50">50 / hal</option>
                        </select>
                    </div>
                </div>

                <!-- Tabel Data -->
                <div class="mt-4 overflow-hidden rounded-2xl bg-white shadow-[0_1px_3px_rgba(15,39,71,0.06)]">
                    <div class="wd-scroll-thin max-h-[64vh] overflow-auto">
                        <table class="w-full text-left">
                            <thead class="sticky top-0 z-10 bg-[#F4F8FE]">
                                <tr>
                                    <th class="w-12 px-4 py-3.5 text-xs font-semibold tabular-nums text-[#475569]">#</th>
                                    @foreach($cols as $cIdx => $colName)
                                        <th class="px-4 py-3.5 whitespace-nowrap">
                                            <button type="button"
                                                    @click="toggleSort({{ $cIdx }})"
                                                    class="group inline-flex cursor-pointer items-center gap-1.5 text-xs font-bold text-[#0F2747] transition-colors hover:text-[#0069A8]">
                                                <span>{{ $colName }}</span>
                                                <span class="text-[10px] font-semibold"
                                                      :class="sortCol === {{ $cIdx }} ? 'text-[#0069A8]' : 'text-[#475569]/40 group-hover:text-[#0069A8]'"
                                                      x-text="sortCol === {{ $cIdx }} ? (sortDir === 'asc' ? '▲' : '▼') : '⇅'"></span>
                                            </button>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(row, idx) in pagedRows" :key="idx">
                                    <tr class="border-t border-slate-100/80 transition-colors hover:bg-[#F8FBFF]">
                                        <td class="px-4 py-3 align-top text-xs tabular-nums text-[#475569]" x-text="(page - 1) * pageSize + idx + 1"></td>
                                        <template x-for="(val, cIdx) in row" :key="cIdx">
                                            <td class="max-w-[360px] px-4 py-3 align-top text-[13.5px] leading-relaxed whitespace-pre-line break-words tabular-nums text-[#1E293B]" x-text="val ?? '-'"></td>
                                        </template>
                                    </tr>
                                </template>

                                <template x-if="filteredRows.length === 0">
                                    <tr>
                                        <td colspan="{{ count($cols) + 1 }}" class="px-6 py-12 text-center">
                                            <p class="text-sm font-bold text-[#0F2747]">Tidak ada baris yang cocok</p>
                                            <p class="mt-1 text-xs text-[#475569]">Coba ubah kata kunci pencarian atau pilih semua kolom.</p>
                                            <button type="button"
                                                    @click="resetExplorer()"
                                                    class="mt-4 inline-flex min-h-[38px] cursor-pointer items-center rounded-full bg-[#0F2747] px-4 text-xs font-semibold text-white transition-colors hover:bg-[#0069A8]">
                                                Reset pencarian
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginasi -->
                    <div x-show="filteredRows.length > pageSize" class="flex flex-wrap items-center justify-between gap-3 bg-[#F8FBFF] px-5 py-3.5 text-xs font-medium text-[#475569]">
                        <span class="tabular-nums">
                            Menampilkan <strong class="text-[#0F2747]" x-text="(page - 1) * pageSize + 1"></strong>-<strong class="text-[#0F2747]" x-text="Math.min(page * pageSize, filteredRows.length)"></strong> dari <strong class="text-[#0F2747]" x-text="filteredRows.length.toLocaleString('id-ID')"></strong> baris
                        </span>
                        <div class="flex items-center gap-1.5">
                            <button type="button"
                                    :disabled="page <= 1"
                                    @click="page--"
                                    aria-label="Halaman sebelumnya"
                                    class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-xl bg-white text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:bg-[#0069A8] hover:text-white disabled:cursor-not-allowed disabled:opacity-40">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                            </button>
                            <span class="px-2.5 text-xs font-bold tabular-nums text-[#0F2747]" x-text="`${page} / ${totalPages}`"></span>
                            <button type="button"
                                    :disabled="page >= totalPages"
                                    @click="page++"
                                    aria-label="Halaman berikutnya"
                                    class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-xl bg-white text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:bg-[#0069A8] hover:text-white disabled:cursor-not-allowed disabled:opacity-40">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Struktur Kolom Ringkas -->
            @if(! empty($cols))
                <div class="rounded-[28px] bg-[#F5F9FE] p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-[#0F2747]">Struktur Kolom Dataset</h2>
                        <span class="text-xs font-semibold tabular-nums text-[#475569]">{{ count($cols) }} variabel</span>
                    </div>
                    <div class="mt-3.5 flex flex-wrap gap-2">
                        @foreach($cols as $cIdx => $colName)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.05)]">
                                <span class="text-[11px] font-bold tabular-nums text-[#0069A8]">{{ $cIdx + 1 }}</span>
                                <span>{{ $colName }}</span>
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
function datasetPreviewPage() {
    return {
        rows: @json($rows),
        query: '',
        searchCol: 'all',
        sortCol: null,
        sortDir: 'asc',
        page: 1,
        pageSize: 25,

        get filteredRows() {
            const kw = this.query.trim().toLowerCase();
            let list = this.rows;

            if (kw !== '') {
                list = list.filter((row) => {
                    if (this.searchCol !== 'all') {
                        const idx = parseInt(this.searchCol, 10);
                        return String(row[idx] ?? '').toLowerCase().includes(kw);
                    }
                    return row.some((cell) => String(cell ?? '').toLowerCase().includes(kw));
                });
            }

            if (this.sortCol !== null) {
                const col = this.sortCol;
                const mul = this.sortDir === 'asc' ? 1 : -1;
                list = [...list].sort((a, b) => {
                    const va = a[col] ?? '';
                    const vb = b[col] ?? '';
                    const na = Number(String(va).replace(/\./g, '').replace(',', '.'));
                    const nb = Number(String(vb).replace(/\./g, '').replace(',', '.'));
                    if (va !== '' && vb !== '' && !Number.isNaN(na) && !Number.isNaN(nb)) {
                        return (na - nb) * mul;
                    }
                    return String(va).localeCompare(String(vb), 'id', { numeric: true }) * mul;
                });
            }

            return list;
        },

        get totalPages() {
            return Math.max(1, Math.ceil(this.filteredRows.length / this.pageSize));
        },

        get pagedRows() {
            const cur = Math.min(this.page, this.totalPages);
            const start = (cur - 1) * this.pageSize;
            return this.filteredRows.slice(start, start + this.pageSize);
        },

        toggleSort(colIdx) {
            if (this.sortCol === colIdx) {
                if (this.sortDir === 'asc') {
                    this.sortDir = 'desc';
                } else {
                    this.sortCol = null;
                    this.sortDir = 'asc';
                }
            } else {
                this.sortCol = colIdx;
                this.sortDir = 'asc';
            }
            this.page = 1;
        },

        resetExplorer() {
            this.query = '';
            this.searchCol = 'all';
            this.sortCol = null;
            this.sortDir = 'asc';
            this.page = 1;
        },
    };
}
</script>
@endpush
