@extends('layouts.panel')

@section('title', ($mode === 'edit' ? 'Ubah Visualisasi' : 'Buat Visualisasi') . ' - Panel Satu Data UNUSA')

@section('panel_content')
@php
    $paletteNames = [
        'sky' => 'Biru Langit',
        'blue' => 'Biru Navy',
        'indigo' => 'Indigo',
        'cyan' => 'Cyan',
        'teal' => 'Teal',
        'violet' => 'Violet',
    ];
    $hasOldInput = ! empty(old());
    $oldValues = [
        'title' => old('title'),
        'dataset_id' => old('dataset_id'),
        'label_col' => old('label_col'),
        'value_col' => old('value_col'),
        'aggregation' => old('aggregation'),
        'exclude_na' => $hasOldInput ? old('exclude_na', '0') : null,
        'kind' => old('kind'),
        'color' => old('color'),
        'show' => $hasOldInput ? old('show', '0') : null,
    ];
@endphp

<div x-data="vizPageBuilder(
    @js($datasetsPayload),
    @js($mode),
    @js($preselectedDatasetCode),
    @js($initialViz),
    @js($oldValues)
)">
    <x-panel-head
        scene="visualisasi"
        title="{{ $mode === 'edit' ? 'Ubah Visualisasi' : 'Buat Visualisasi' }}"
        desc="{{ $mode === 'edit'
            ? 'Sesuaikan sumber dataset, sumbu kategori, metode perhitungan, dan bentuk diagram untuk grafik ' . ($visualization->code ?? '') . '.'
            : 'Pilih dataset sumber secara langsung, atur sumbu kategori serta agregasi yang tepat, lalu pratinjau hasil grafik sebelum ditayangkan.' }}"
    >
        <a href="{{ route('panel.visualisasi') }}"
           class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/20">
            <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
            Kembali ke Visualisasi Dashboard
        </a>
    </x-panel-head>

    @if($errors->any())
        <div class="mb-5 rounded-2xl border border-red-200 bg-[#FEF2F2] px-5 py-4 text-sm text-[#B91C1C]" role="alert">
            <p class="font-bold">Periksa kembali konfigurasi visualisasi:</p>
            <ul class="mt-1 list-disc pl-5 text-xs">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(empty($datasetsPayload))
        <div class="wd-bento border-dashed border-slate-300 px-6 py-14 text-center">
            <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-[#F0F9FF] text-[#0069A8]">
                <i data-lucide="bar-chart-3" class="h-6 w-6" aria-hidden="true"></i>
            </span>
            <p class="mt-4 text-base font-bold text-slate-900">Belum ada dataset yang memiliki baris data</p>
            <p class="mx-auto mt-1 max-w-md text-sm text-[#475569]">
                Susun dataset terlebih dahulu dari menu Kelola Dataset atau muat dataset contoh untuk mulai membuat visualisasi.
            </p>
            <div class="mt-5 flex flex-wrap justify-center gap-2.5">
                <a href="{{ route('panel.dataset') }}"
                   class="inline-flex min-h-[42px] items-center justify-center rounded-xl bg-[#0069A8] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#182654]">
                    Buka Kelola Dataset
                </a>
                <form method="POST" action="{{ route('panel.visualisasi.seed-sample') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex min-h-[42px] items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        <i data-lucide="sparkles" class="h-4 w-4 text-[#0069A8]" aria-hidden="true"></i>
                        Muat Data Contoh
                    </button>
                </form>
            </div>
        </div>
    @else
        <form action="{{ $mode === 'edit' ? route('panel.visualisasi.update', $visualization->code) : route('panel.visualisasi.store') }}"
              method="POST"
              @submit="submitForm($event)"
              novalidate
              class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_390px] 2xl:grid-cols-[minmax(0,1fr)_430px]">
            @csrf
            @if($mode === 'edit')
                @method('PUT')
            @endif

            <input type="hidden" name="dataset_id" :value="v.dataset_id">
            <input type="hidden" name="label_col" :value="v.label_col">
            <input type="hidden" name="value_col" :value="v.value_col">
            <input type="hidden" name="aggregation" :value="v.aggregation">
            <input type="hidden" name="exclude_na" :value="v.exclude_na ? '1' : '0'">
            <input type="hidden" name="kind" :value="v.kind">
            <input type="hidden" name="color" :value="v.color">
            <input type="hidden" name="show" :value="v.show ? '1' : '0'">

            <!-- Kolom Kiri: Pengaturan Sumber Dataset, Sumbu, Metrik & Gaya -->
            <div class="min-w-0 space-y-5">
                <!-- 1. Pilih Sumber Dataset (Kaya Formulir: Kartu Radio + Pencarian + Filter) -->
                <section class="wd-bento p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">1. Pilih Sumber Dataset</h2>
                            <p class="mt-0.5 text-xs text-[#475569]">Pilih salah satu dataset di bawah; sistem otomatis merekomendasikan sumbu kategori dan grafik paling akurat.</p>
                        </div>
                        <span class="rounded-lg bg-[#ECFDF5] px-2.5 py-1 text-xs font-bold tabular-nums text-[#047857]"
                              x-text="`${filteredDatasets().length} / ${datasets.length} dataset`"></span>
                    </div>

                    <div class="mt-4 flex flex-col gap-2.5 sm:flex-row sm:items-center">
                        <label class="flex h-10 flex-1 items-center gap-2 rounded-xl border border-slate-200 bg-[#F8FAFC] px-3 focus-within:border-[#0069A8] focus-within:bg-white focus-within:ring-2 focus-within:ring-sky-100">
                            <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#475569]" aria-hidden="true"></i>
                            <input type="text"
                                   x-model="dsSearch"
                                   placeholder="Cari kode, judul dataset, kategori, tahun, atau nama kolom..."
                                   aria-label="Cari sumber dataset"
                                   class="min-w-0 flex-1 bg-transparent text-sm text-slate-900 outline-none placeholder:text-slate-400" />
                            <button type="button"
                                    x-show="dsSearch !== ''"
                                    x-cloak
                                    @click="dsSearch = ''"
                                    class="rounded-md px-1.5 py-0.5 text-xs font-bold text-slate-500 hover:bg-slate-200/70 hover:text-slate-900">
                                Reset
                            </button>
                        </label>

                        <select x-model="dsYearFilter"
                                aria-label="Filter tahun dataset"
                                class="h-10 rounded-xl border border-slate-200 bg-[#F8FAFC] px-3 text-xs font-semibold text-slate-700 outline-none focus:border-[#0069A8] focus:bg-white">
                            <option value="all">Semua tahun</option>
                            <template x-for="yr in availableYears()" :key="yr">
                                <option :value="String(yr)" x-text="yr"></option>
                            </template>
                        </select>
                    </div>

                    <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                        @foreach(['all' => 'Semua Akses', 'public' => 'Publik', 'private' => 'Private', 'draft' => 'Draft'] as $aKey => $aLabel)
                            <button type="button"
                                    @click="dsAccessFilter = @js($aKey)"
                                    :class="dsAccessFilter === @js($aKey) ? 'border-[#0069A8] bg-[#F0F9FF] text-[#0069A8]' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900'"
                                    class="rounded-lg border px-2.5 py-1 text-xs font-semibold transition">
                                {{ $aLabel }}
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-3 max-h-[340px] overflow-y-auto rounded-xl border border-slate-200/85 bg-[#F8FAFC]/80 p-3">
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2" role="radiogroup" aria-label="Pilih sumber dataset">
                            <template x-for="ds in filteredDatasets()" :key="ds.id">
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                                       :class="String(v.dataset_id) === String(ds.id)
                                            ? 'border-[#0069A8] bg-[#F0F9FF] ring-2 ring-[#0069A8]/15'
                                            : 'border-slate-200 bg-white hover:border-[#0069A8]/50'">
                                    <input type="radio"
                                           name="_dataset_picker"
                                           :value="String(ds.id)"
                                           :checked="String(v.dataset_id) === String(ds.id)"
                                           @change="selectDataset(ds.id)"
                                           class="mt-1 h-4 w-4 shrink-0 accent-[#0069A8]" />
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center justify-between gap-1.5">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="rounded bg-white px-2 py-0.5 text-[11px] font-bold tabular-nums text-[#0069A8] ring-1 ring-slate-200/80" x-text="ds.code"></span>
                                                <span class="rounded px-1.5 py-0.5 text-[10px] font-bold"
                                                      :class="!ds.published ? 'bg-slate-100 text-slate-600' : (ds.access === 'private' ? 'bg-[#FFFBEB] text-[#92400E]' : 'bg-[#ECFDF5] text-[#047857]')"
                                                      x-text="!ds.published ? 'Draft' : (ds.access === 'private' ? 'Private' : 'Publik')"></span>
                                            </div>
                                            <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-bold tabular-nums text-slate-700" x-text="`${ds.rowCount} baris · ${ds.cols.length} kolom`"></span>
                                        </div>
                                        <p class="mt-2 text-sm font-bold leading-snug text-slate-900" x-text="ds.title"></p>
                                        <p class="mt-1 text-xs text-[#475569]" x-text="`${ds.categoryName ? ds.categoryName + ' · ' : ''}${ds.tahun} · ${ds.periode}`"></p>
                                        <div class="mt-2 flex flex-wrap items-center justify-between gap-1.5 text-[11px]">
                                            <span class="font-semibold"
                                                  :class="Object.keys(ds.numericCols || {}).length > 0 ? 'text-[#0069A8]' : 'text-[#047857]'"
                                                  x-text="Object.keys(ds.numericCols || {}).length > 0
                                                    ? `${Object.keys(ds.numericCols).length} kolom metrik angka`
                                                    : 'Mode frekuensi / hitung baris (COUNT)'"></span>
                                            <span class="font-semibold tabular-nums text-slate-500"
                                                  x-text="ds.vizCount > 0 ? `${ds.vizCount} grafik` : 'Belum ada grafik'"></span>
                                        </div>
                                    </div>
                                </label>
                            </template>
                        </div>

                        <template x-if="filteredDatasets().length === 0">
                            <div class="py-8 text-center">
                                <p class="text-sm font-semibold text-slate-700">Dataset tidak ditemukan</p>
                                <p class="mt-1 text-xs text-[#475569]">Coba ubah kata kunci pencarian, tahun, atau filter akses.</p>
                            </div>
                        </template>
                    </div>
                </section>

                <!-- 2. Konfigurasi Sumbu, Metrik & Bentuk Diagram -->
                <section class="wd-bento space-y-5 p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">2. Konfigurasi Sumbu, Metrik &amp; Diagram</h2>
                            <p class="mt-0.5 text-xs text-[#475569]">Tentukan kolom kategori (Sumbu X), metrik angka/frekuensi (Sumbu Y), serta jenis grafik terbaik.</p>
                        </div>
                        <button type="button"
                                @click="applyRecommended()"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-sky-200 bg-[#F0F9FF] px-3 py-1.5 text-xs font-bold text-[#0069A8] transition hover:bg-sky-100">
                            <i data-lucide="sparkles" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            Terapkan Saran Otomatis
                        </button>
                    </div>

                    <!-- Kolom Label / Kategori -->
                    <div>
                        <p class="mb-2 text-xs font-bold text-slate-700">
                            Kolom Kategori / Label (Sumbu X / Irisan) <span class="text-[#B91C1C]">*</span>
                        </p>
                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                            <template x-for="col in (currentDataset()?.colMeta || [])" :key="col.index">
                                <label class="flex cursor-pointer items-center justify-between gap-2 rounded-xl border px-3 py-2.5 text-sm transition"
                                       :class="Number(v.label_col) === Number(col.index)
                                            ? 'border-[#0069A8] bg-[#F0F9FF] font-semibold text-[#0069A8] ring-1 ring-[#0069A8]/25'
                                            : 'border-slate-200 bg-white text-slate-800 hover:border-slate-300'">
                                    <span class="flex min-w-0 items-center gap-2.5">
                                        <input type="radio"
                                               name="_label_picker"
                                               :value="col.index"
                                               :checked="Number(v.label_col) === Number(col.index)"
                                               @change="selectLabelCol(col.index)"
                                               class="h-4 w-4 shrink-0 accent-[#0069A8]" />
                                        <span class="truncate" x-text="col.name"></span>
                                    </span>
                                    <span class="shrink-0 rounded px-1.5 py-0.5 text-[10px] font-bold tabular-nums"
                                          :class="col.isIdentifier
                                                ? 'bg-slate-100 text-slate-500'
                                                : (col.isIdealLabel
                                                    ? 'bg-[#ECFDF5] text-[#047857]'
                                                    : (col.isNumeric
                                                        ? 'bg-[#F0F9FF] text-[#0069A8]'
                                                        : 'bg-[#FFFBEB] text-[#92400E]'))"
                                          x-text="col.isIdentifier
                                                ? 'Kolom ID'
                                                : (col.isNumeric
                                                    ? 'Angka'
                                                    : (col.isIdealLabel
                                                        ? `${col.uniqueCount} grup · ideal`
                                                        : `${col.uniqueCount} unik`))"></span>
                                </label>
                            </template>
                        </div>
                        <template x-if="selectedLabelMeta()?.isIdentifier">
                            <p class="mt-2 rounded-lg border border-amber-200 bg-[#FFFBEB] px-3 py-2 text-xs font-medium text-[#92400E]">
                                Perhatian: Kolom ini terdeteksi sebagai pengenal (NIM/NIP/Kode). Pilih kolom kategori (mis. jalur, kategori, atau tahun) agar grafik lebih informatif.
                            </p>
                        </template>
                    </div>

                    <!-- Metrik / Nilai Sumbu Y -->
                    <div class="rounded-xl border border-slate-200 bg-[#F8FAFC] p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-bold text-slate-700">Metrik Nilai (Sumbu Y) <span class="text-[#B91C1C]">*</span></p>
                            <span class="text-[11px] font-medium text-[#475569]">Kolom identitas seperti NIM/NIP otomatis dikecualikan</span>
                        </div>

                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                            <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border bg-white px-3 py-2.5 text-sm transition"
                                   :class="Number(v.value_col) === -1
                                        ? 'border-[#0069A8] bg-[#F0F9FF] font-semibold text-[#0069A8] ring-1 ring-[#0069A8]/25'
                                        : 'border-slate-200 text-slate-800 hover:border-slate-300'">
                                <input type="radio"
                                       name="_metric_picker"
                                       :value="-1"
                                       :checked="Number(v.value_col) === -1"
                                       @change="selectMetric(-1)"
                                       class="mt-0.5 h-4 w-4 shrink-0 accent-[#0069A8]" />
                                <span class="min-w-0">
                                    <span class="block text-sm font-bold leading-snug">Jumlah Data (Frekuensi / COUNT)</span>
                                    <span class="mt-0.5 block text-[11px] font-normal text-[#475569]">Menghitung banyaknya baris per kategori label</span>
                                </span>
                            </label>

                            <template x-for="entry in Object.entries(currentDataset()?.numericCols || {})" :key="entry[0]">
                                <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border bg-white px-3 py-2.5 text-sm transition"
                                       :class="Number(v.value_col) === Number(entry[0])
                                            ? 'border-[#0069A8] bg-[#F0F9FF] font-semibold text-[#0069A8] ring-1 ring-[#0069A8]/25'
                                            : 'border-slate-200 text-slate-800 hover:border-slate-300'">
                                    <input type="radio"
                                           name="_metric_picker"
                                           :value="Number(entry[0])"
                                           :checked="Number(v.value_col) === Number(entry[0])"
                                           @change="selectMetric(Number(entry[0]))"
                                           class="mt-0.5 h-4 w-4 shrink-0 accent-[#0069A8]" />
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-bold leading-snug" x-text="entry[1]"></span>
                                        <span class="mt-0.5 block text-[11px] font-normal text-[#475569]">Kolom metrik numerik</span>
                                    </span>
                                </label>
                            </template>
                        </div>

                        <template x-if="Number(v.value_col) >= 0">
                            <div class="pt-1">
                                <p class="mb-1.5 text-xs font-bold text-slate-700">Metode Agregasi Nilai</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach(['auto' => 'Otomatis', 'sum' => 'Total (SUM)', 'avg' => 'Rata-rata (AVG)', 'none' => 'Per Baris (Tanpa Agregasi)'] as $aggKey => $aggLabel)
                                        <button type="button"
                                                @click="v.aggregation = @js($aggKey)"
                                                :class="v.aggregation === @js($aggKey) ? 'border-[#0069A8] bg-[#0069A8] text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-[#0069A8]'"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-semibold transition">
                                            {{ $aggLabel }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </template>

                        <label class="flex cursor-pointer items-center gap-2.5 pt-1 text-xs font-semibold text-slate-700">
                            <input type="checkbox"
                                   x-model="v.exclude_na"
                                   class="h-4 w-4 rounded accent-[#0069A8]" />
                            <span>Sembunyikan baris kosong atau berstatus <span class="font-bold text-slate-900">N/A (Cabang Lain)</span> dari grafik</span>
                        </label>
                    </div>

                    <!-- Bentuk Diagram & Palet Warna -->
                    <div>
                        <p class="mb-2 text-xs font-bold text-slate-700">Bentuk Diagram</p>
                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                            @foreach($kinds as $k => $label)
                                <button type="button"
                                        @click="v.kind = @js($k)"
                                        :class="v.kind === @js($k) ? 'border-[#0069A8] bg-[#F0F9FF] text-[#0069A8] ring-2 ring-[#0069A8]/20' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'"
                                        class="relative flex min-h-[54px] flex-col items-center justify-center gap-1 rounded-xl border px-2 py-2 text-xs font-bold transition">
                                    <span>{{ $label }}</span>
                                    <span x-show="currentDataset()?.recommended?.kind === @js($k)"
                                          x-cloak
                                          class="rounded bg-[#ECFDF5] px-1.5 py-0.5 text-[9px] font-bold text-[#047857]">
                                        Disarankan
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <p class="mb-2 text-xs font-bold text-slate-700">Palet Warna</p>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach($palettes as $k => $pal)
                                <button type="button"
                                        @click="v.color = @js($k)"
                                        aria-label="{{ $paletteNames[$k] ?? $k }}"
                                        :class="v.color === @js($k) ? 'border-[#0069A8] bg-[#F0F9FF] ring-2 ring-[#0069A8]/20' : 'border-slate-200 bg-white hover:border-slate-300'"
                                        class="inline-flex items-center gap-2 rounded-xl border px-3 py-1.5 text-xs font-semibold text-slate-700 transition">
                                    <span class="h-4 w-4 rounded-full shadow-xs" style="background: {{ $pal[0] }}"></span>
                                    <span>{{ $paletteNames[$k] ?? ucfirst($k) }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </section>

                <!-- 3. Judul & Visibilitas Dashboard -->
                <section class="wd-bento space-y-4 p-5 sm:p-6">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">3. Judul &amp; Visibilitas Dashboard</h2>
                        <p class="mt-0.5 text-xs text-[#475569]">Atur judul grafik yang mudah dipahami pembaca serta status penayangannya di Dashboard.</p>
                    </div>

                    <label class="block">
                        <span class="mb-1.5 flex items-center justify-between gap-2 text-xs font-bold text-slate-700">
                            <span>Judul Visualisasi <span class="text-[#B91C1C]">*</span></span>
                            <button type="button"
                                    @click="resetSuggestedTitle()"
                                    class="font-semibold text-[#0069A8] hover:underline">
                                Gunakan saran judul
                            </button>
                        </span>
                        <input type="text"
                               name="title"
                               x-model="v.title"
                               @input="titleEdited = true"
                               placeholder="Contoh: Sebaran Jalur Kegiatan Semester Berjalan"
                               class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-[#0069A8] focus:ring-4 focus:ring-sky-100" />
                        <span x-show="tried && !v.title.trim()" x-cloak class="mt-1 block text-xs font-semibold text-[#B91C1C]">Judul visualisasi wajib diisi.</span>
                    </label>

                    <label class="flex cursor-pointer items-center gap-3 text-sm font-semibold text-slate-800">
                        <button type="button"
                                role="switch"
                                :aria-checked="v.show"
                                @click="v.show = !v.show"
                                :class="v.show ? 'bg-[#0069A8]' : 'bg-slate-300'"
                                class="relative h-6 w-11 shrink-0 rounded-full transition">
                            <span :class="v.show ? 'left-[22px]' : 'left-0.5'" class="absolute top-0.5 h-5 w-5 rounded-full bg-white shadow transition"></span>
                        </button>
                        <span>Tampilkan di Dashboard publik</span>
                    </label>

                    <template x-if="currentDataset() && !currentDataset().published && v.show">
                        <p class="rounded-xl border border-amber-200 bg-[#FFFBEB] px-3.5 py-2.5 text-xs font-medium text-[#92400E]">
                            Catatan: Dataset sumber masih berstatus Draft. Terbitkan dataset di menu Kelola Dataset agar visualisasi muncul di Dashboard publik.
                        </p>
                    </template>
                    <template x-if="currentDataset() && currentDataset().published && currentDataset().access === 'private' && v.show">
                        <p class="rounded-xl border border-amber-200 bg-[#FFFBEB] px-3.5 py-2.5 text-xs font-medium text-[#92400E]">
                            Catatan: Dataset sumber berstatus Private, sehingga visualisasi ini hanya terlihat oleh Wali Data dan Admin di Dashboard. Jadikan dataset Publik agar tampil untuk umum.
                        </p>
                    </template>
                </section>
            </div>

            <!-- Kolom Kanan Sticky: Pratinjau Langsung + Tombol Simpan -->
            <aside class="space-y-4 xl:sticky xl:top-20">
                <div class="wd-bento overflow-hidden p-5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="inline-flex rounded-md bg-[#F0F9FF] px-2 py-0.5 text-[10px] font-bold text-[#0069A8]" x-text="metricBadgeText()"></span>
                            <p class="mt-1.5 text-base font-extrabold leading-snug text-slate-900" x-text="v.title || 'Judul visualisasi'"></p>
                            <p class="mt-0.5 truncate text-xs text-[#475569]" x-text="currentDataset()?.title || ''"></p>
                        </div>
                    </div>

                    <div class="mt-3 grid grid-cols-3 gap-1 rounded-xl border border-slate-200 bg-[#F8FAFC] p-1 text-[11px] font-bold">
                        <button type="button"
                                @click="previewTab = 'chart'"
                                :class="previewTab === 'chart' ? 'bg-[#0069A8] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="rounded-lg px-2 py-1.5 transition">
                            Grafik
                        </button>
                        <button type="button"
                                @click="previewTab = 'summary'"
                                :class="previewTab === 'summary' ? 'bg-[#0069A8] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="rounded-lg px-2 py-1.5 transition">
                            Ringkas (<span x-text="previewSeries().length"></span>)
                        </button>
                        <button type="button"
                                @click="previewTab = 'raw'"
                                :class="previewTab === 'raw' ? 'bg-[#0069A8] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="rounded-lg px-2 py-1.5 transition">
                            Data (<span x-text="currentDataset()?.rowCount || 0"></span>)
                        </button>
                    </div>

                    <!-- Tab 1: Live Chart -->
                    <div x-show="previewTab === 'chart'" class="mt-3 space-y-3">
                        <div class="relative h-64 rounded-xl border border-slate-200/80 bg-[#F8FAFC] p-3">
                            <div class="h-full w-full" x-html="previewChartSvg()"></div>
                            <div x-show="v.kind === 'donut' && previewSeries().length > 0"
                                 class="pointer-events-none absolute inset-0 grid place-items-center text-center">
                                <div class="max-w-[120px] px-1">
                                    <p class="text-2xl font-extrabold leading-none tabular-nums text-slate-900" x-text="previewTotal().toLocaleString('id-ID')"></p>
                                    <p class="mt-1 truncate text-[10px] font-semibold text-[#475569]" x-text="activeMetricLabel()"></p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2 text-center">
                            <div class="rounded-xl bg-[#F8FAFC] px-2.5 py-2">
                                <p class="text-[10px] font-bold text-[#475569] uppercase">Total</p>
                                <p class="mt-0.5 truncate text-sm font-extrabold tabular-nums text-slate-900" x-text="previewTotal().toLocaleString('id-ID')"></p>
                            </div>
                            <div class="rounded-xl bg-[#F8FAFC] px-2.5 py-2">
                                <p class="text-[10px] font-bold text-[#475569] uppercase">Kategori</p>
                                <p class="mt-0.5 text-sm font-extrabold tabular-nums text-slate-900" x-text="previewSeries().length"></p>
                            </div>
                            <div class="rounded-xl bg-[#F8FAFC] px-2.5 py-2">
                                <p class="text-[10px] font-bold text-[#475569] uppercase">Tertinggi</p>
                                <p class="mt-0.5 truncate text-xs font-extrabold text-[#0069A8]" x-text="topSegmentText()"></p>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <template x-for="(pt, pIdx) in previewSeries().slice(0, 6)" :key="pIdx">
                                <div class="rounded-lg bg-[#F8FAFC] px-2.5 py-1.5 text-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="flex min-w-0 items-center gap-2">
                                            <span class="h-2.5 w-2.5 shrink-0 rounded-sm" :style="`background:${activePalette()[pIdx % activePalette().length]}`"></span>
                                            <span class="truncate font-semibold text-slate-800" x-text="pt.n"></span>
                                        </span>
                                        <span class="shrink-0 font-bold tabular-nums text-slate-900" x-text="`${pt.v.toLocaleString('id-ID')} (${previewPct(pt.v)})`"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Tab 2: Ringkasan Agregat -->
                    <div x-show="previewTab === 'summary'" x-cloak class="mt-3 max-h-80 overflow-auto rounded-xl border border-slate-200 bg-white">
                        <table class="w-full text-xs">
                            <thead class="sticky top-0 bg-[#F8FAFC] text-[11px] font-bold text-[#475569]">
                                <tr>
                                    <th class="px-3 py-2 text-left" x-text="currentDataset()?.cols?.[v.label_col] || 'Label'"></th>
                                    <th class="px-3 py-2 text-right" x-text="activeMetricLabel()"></th>
                                    <th class="px-3 py-2 text-right">Porsi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="(pt, pIdx) in previewSeries()" :key="pIdx">
                                    <tr>
                                        <td class="px-3 py-2 font-medium text-slate-800" x-text="pt.n"></td>
                                        <td class="px-3 py-2 text-right font-bold tabular-nums text-slate-900" x-text="pt.v.toLocaleString('id-ID')"></td>
                                        <td class="px-3 py-2 text-right tabular-nums text-[#475569]" x-text="previewPct(pt.v)"></td>
                                    </tr>
                                </template>
                            </tbody>
                            <tfoot class="border-t border-slate-200 bg-[#F8FAFC] font-bold text-slate-900">
                                <tr>
                                    <td class="px-3 py-2">Total (<span x-text="previewSeries().length"></span> kategori)</td>
                                    <td class="px-3 py-2 text-right tabular-nums" x-text="previewTotal().toLocaleString('id-ID')"></td>
                                    <td class="px-3 py-2 text-right">100%</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Tab 3: Data Mentah -->
                    <div x-show="previewTab === 'raw'" x-cloak class="mt-3 max-h-80 overflow-auto rounded-xl border border-slate-200 bg-white">
                        <table class="w-full text-xs">
                            <thead class="sticky top-0 bg-[#F8FAFC] text-[11px] font-bold text-[#475569]">
                                <tr>
                                    <th class="px-2.5 py-2 text-left">#</th>
                                    <template x-for="(cName, cIdx) in (currentDataset()?.cols || [])" :key="cIdx">
                                        <th class="px-2.5 py-2 text-left whitespace-nowrap" x-text="cName"></th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="(row, rIdx) in (currentDataset()?.rows || []).slice(0, 25)" :key="rIdx">
                                    <tr>
                                        <td class="px-2.5 py-1.5 tabular-nums text-slate-400" x-text="rIdx + 1"></td>
                                        <template x-for="(cell, cIdx) in row" :key="cIdx">
                                            <td class="max-w-[140px] truncate px-2.5 py-1.5 text-slate-700" x-text="cell ?? '-'"></td>
                                        </template>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-5 flex flex-col gap-2.5 border-t border-slate-100 pt-4">
                        <button type="submit"
                                class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl bg-[#0069A8] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#182654]">
                            <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i>
                            {{ $mode === 'edit' ? 'Simpan Perubahan Visualisasi' : 'Simpan Visualisasi' }}
                        </button>
                        <a href="{{ route('panel.visualisasi') }}"
                           class="inline-flex min-h-[42px] w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Batal
                        </a>
                    </div>
                </div>
            </aside>
        </form>
    @endif
</div>
@endsection

@push('scripts')
@include('components.chart-enhancements')
<script>
function vizPageBuilder(datasetsPayload, mode, preselectedCode, initialViz, oldValues) {
    return {
        datasets: Array.isArray(datasetsPayload) ? datasetsPayload : [],
        mode: mode || 'create',
        dsSearch: '',
        dsYearFilter: 'all',
        dsAccessFilter: 'all',
        previewTab: 'chart',
        tried: false,
        titleEdited: mode === 'edit',
        v: {
            title: '',
            dataset_id: '',
            label_col: 0,
            value_col: -1,
            aggregation: 'count',
            exclude_na: true,
            kind: 'bar',
            color: 'sky',
            show: true,
        },

        init() {
            if (!this.datasets.length) return;

            if (this.mode === 'edit' && initialViz) {
                this.v = {
                    title: initialViz.title || '',
                    dataset_id: String(initialViz.dataset_id || this.datasets[0].id),
                    label_col: Number(initialViz.label_col ?? 0),
                    value_col: Number(initialViz.value_col ?? -1),
                    aggregation: initialViz.aggregation || (Number(initialViz.value_col) < 0 ? 'count' : 'auto'),
                    exclude_na: initialViz.exclude_na !== undefined ? !!initialViz.exclude_na : true,
                    kind: initialViz.kind || 'bar',
                    color: initialViz.color || 'sky',
                    show: initialViz.show !== undefined ? !!initialViz.show : true,
                };
            } else {
                let targetDs = null;
                if (oldValues && oldValues.dataset_id) {
                    targetDs = this.datasets.find((d) => String(d.id) === String(oldValues.dataset_id));
                }
                if (!targetDs && preselectedCode) {
                    targetDs = this.datasets.find((d) => d.code === preselectedCode);
                }
                targetDs = targetDs || this.datasets[0];
                this.selectDataset(targetDs.id, true);
            }

            if (oldValues && (oldValues.title || oldValues.dataset_id)) {
                if (oldValues.dataset_id) this.v.dataset_id = String(oldValues.dataset_id);
                if (oldValues.title !== null && oldValues.title !== undefined && oldValues.title !== '') {
                    this.v.title = oldValues.title;
                    this.titleEdited = true;
                }
                if (oldValues.label_col !== null && oldValues.label_col !== undefined && oldValues.label_col !== '') {
                    this.v.label_col = Number(oldValues.label_col);
                }
                if (oldValues.value_col !== null && oldValues.value_col !== undefined && oldValues.value_col !== '') {
                    this.v.value_col = Number(oldValues.value_col);
                }
                if (oldValues.aggregation) this.v.aggregation = oldValues.aggregation;
                if (oldValues.exclude_na !== null && oldValues.exclude_na !== undefined) {
                    this.v.exclude_na = oldValues.exclude_na === '1' || oldValues.exclude_na === true;
                }
                if (oldValues.kind) this.v.kind = oldValues.kind;
                if (oldValues.color) this.v.color = oldValues.color;
                if (oldValues.show !== null && oldValues.show !== undefined) {
                    this.v.show = oldValues.show === '1' || oldValues.show === true;
                }
            }
        },

        availableYears() {
            const yrs = [...new Set(this.datasets.map((d) => String(d.tahun)))];
            return yrs.sort((a, b) => b.localeCompare(a));
        },

        filteredDatasets() {
            const q = this.dsSearch.trim().toLowerCase();
            return this.datasets.filter((ds) => {
                if (this.dsYearFilter !== 'all' && String(ds.tahun) !== String(this.dsYearFilter)) {
                    return false;
                }
                if (this.dsAccessFilter === 'draft' && ds.published) return false;
                if (this.dsAccessFilter === 'public' && (!ds.published || ds.access !== 'public')) return false;
                if (this.dsAccessFilter === 'private' && (!ds.published || ds.access !== 'private')) return false;
                if (!q) return true;
                const haystack = `${ds.code} ${ds.title} ${ds.categoryName || ''} ${ds.tahun} ${ds.periode} ${(ds.cols || []).join(' ')}`.toLowerCase();
                return haystack.includes(q);
            });
        },

        currentDataset() {
            return this.datasets.find((d) => String(d.id) === String(this.v.dataset_id)) || null;
        },

        selectedLabelMeta() {
            const ds = this.currentDataset();
            if (!ds || !Array.isArray(ds.colMeta)) return null;
            return ds.colMeta.find((c) => Number(c.index) === Number(this.v.label_col)) || null;
        },

        suggestTitle(ds, labelCol) {
            if (!ds) return '';
            const colName = ds.cols?.[labelCol] || '';
            if (ds.isSummaryLike) return ds.title;
            return colName ? `Sebaran ${colName} (${ds.tahun})` : ds.title;
        },

        selectDataset(id, forceTitle = false) {
            this.v.dataset_id = String(id);
            this.applyRecommended(forceTitle || !this.titleEdited);
        },

        applyRecommended(updateTitle = true) {
            const ds = this.currentDataset();
            if (!ds) return;
            const rec = ds.recommended || { label_col: 0, value_col: -1, aggregation: 'count', kind: 'bar' };
            this.v.label_col = Number(rec.label_col ?? 0);
            this.v.value_col = Number(rec.value_col ?? -1);
            this.v.aggregation = rec.aggregation || (this.v.value_col < 0 ? 'count' : 'auto');
            this.v.kind = rec.kind || 'bar';
            if (updateTitle) {
                this.v.title = this.suggestTitle(ds, this.v.label_col);
            }
        },

        selectLabelCol(colIdx) {
            const ds = this.currentDataset();
            this.v.label_col = Number(colIdx);
            if (Number(this.v.value_col) === Number(colIdx)) {
                this.v.value_col = -1;
                this.v.aggregation = 'count';
            }
            if (!this.titleEdited && ds) {
                this.v.title = this.suggestTitle(ds, colIdx);
            }
        },

        selectMetric(valCol) {
            const colNum = Number(valCol);
            this.v.value_col = colNum;
            if (colNum < 0) {
                this.v.aggregation = 'count';
            } else if (this.v.aggregation === 'count') {
                this.v.aggregation = 'auto';
            }
        },

        resetSuggestedTitle() {
            const ds = this.currentDataset();
            if (!ds) return;
            this.titleEdited = false;
            this.v.title = this.suggestTitle(ds, this.v.label_col);
        },

        activePalette() {
            const pals = window.SatuDataCharts?.palettes || {};
            return pals[this.v.color] || pals.sky || ['#0069a8', '#00a6f4'];
        },

        activeMetricLabel() {
            if (Number(this.v.value_col) < 0 || this.v.aggregation === 'count') {
                return 'Jumlah Data';
            }
            const colName = this.currentDataset()?.cols?.[this.v.value_col] || 'Nilai';
            return this.v.aggregation === 'avg' ? `${colName} (Rata-rata)` : colName;
        },

        metricBadgeText() {
            if (Number(this.v.value_col) < 0 || this.v.aggregation === 'count') {
                return 'Frekuensi · Jumlah Data (COUNT)';
            }
            const aggMap = { auto: 'Otomatis', sum: 'Total (SUM)', avg: 'Rata-rata (AVG)', none: 'Per Baris' };
            return `${this.activeMetricLabel()} · ${aggMap[this.v.aggregation] || 'Otomatis'}`;
        },

        previewSeries() {
            const ds = this.currentDataset();
            if (!ds || !window.SatuDataCharts) return [];
            const builder = window.SatuDataCharts.buildSeries || window.SatuDataCharts.series;
            return builder(ds.rows || [], this.v.label_col, this.v.value_col, this.v.aggregation, this.v.exclude_na);
        },

        previewTotal() {
            const raw = this.previewSeries().reduce((acc, cur) => acc + (Number(cur.v) || 0), 0);
            return Math.round(raw * 100) / 100;
        },

        previewPct(val) {
            if (!window.SatuDataCharts) return '-';
            return window.SatuDataCharts.fmtPct(Number(val) || 0, this.previewTotal());
        },

        topSegmentText() {
            const pts = this.previewSeries();
            if (!pts.length) return '-';
            const top = [...pts].sort((a, b) => (Number(b.v) || 0) - (Number(a.v) || 0))[0];
            return `${top.n} (${Number(top.v).toLocaleString('id-ID')})`;
        },

        previewChartSvg() {
            const ds = this.currentDataset();
            if (!ds || !window.SatuDataCharts) return '';
            window.__sdPatchCharts?.();
            return window.SatuDataCharts.renderSvg(this.v.kind, this.previewSeries(), this.activePalette(), 360, 230);
        },

        submitForm(ev) {
            this.tried = true;
            if (!this.v.title.trim() || !this.currentDataset()) {
                ev.preventDefault();
            }
        },
    };
}
</script>
@endpush
