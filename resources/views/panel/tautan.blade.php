@extends('layouts.panel')

@section('title', 'Arsip Data - Panel Satu Data UNUSA')

@section('panel_content')
@php
    $periodCardMeta = [
        'tahunan' => ['label' => 'Tahunan', 'desc' => 'Data rekap per tahun', 'icon' => 'calendar', 'bg' => 'bg-[#F0F9FF]', 'text' => 'text-[#0069A8]'],
        'semester' => ['label' => 'Setiap Semester', 'desc' => 'Ganjil & Genap', 'icon' => 'calendar-range', 'bg' => 'bg-[#EEF2FF]', 'text' => 'text-[#4338CA]'],
        'bulanan' => ['label' => 'Bulanan', 'desc' => 'Laporan tiap bulan', 'icon' => 'calendar-days', 'bg' => 'bg-[#ECFDF5]', 'text' => 'text-[#047857]'],
        'triwulan' => ['label' => 'Triwulan', 'desc' => 'Triwulan I – IV', 'icon' => 'calendar-clock', 'bg' => 'bg-[#FFFBEB]', 'text' => 'text-[#92400E]'],
    ];

    $periodBadgeClasses = [
        'tahunan' => 'bg-[#F0F9FF] text-[#0069A8] ring-sky-200/80',
        'semester' => 'bg-[#EEF2FF] text-[#4338CA] ring-indigo-200/80',
        'bulanan' => 'bg-[#ECFDF5] text-[#047857] ring-emerald-200/80',
        'triwulan' => 'bg-[#FFFBEB] text-[#92400E] ring-amber-200/80',
    ];

    $hasActiveFilters = $q !== '' || $periode !== 'all' || $akses !== 'all' || $tahun !== 'all' || $kategori !== 'all';
@endphp

<div>
    <x-panel-head
        scene="dataset"
        badge="{{ $periodStats['total'] }} Data"
        badgeTone="sky"
        title="Arsip Data"
        desc="Tampung data yang sudah ada berupa tautan/link berdasarkan kategori periode (Tahunan, Setiap Semester, Bulanan, Triwulan) dan tingkat akses."
    >
        <a href="{{ route('panel.tautan.create', $periode !== 'all' ? ['periode' => $periode] : []) }}"
           class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl bg-[#00A6F4] px-4 py-2.5 text-sm font-bold text-[#09122C] transition hover:bg-[#38BDF8]">
            <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
            Tambah Arsip Data
        </a>
    </x-panel-head>

    <!-- 4 Kartu Kategori Periode (Klik untuk Filter Cepat) -->
    <div class="mb-5 grid grid-cols-2 gap-3.5 lg:grid-cols-4">
        @foreach($periodCardMeta as $pKey => $meta)
            @php
                $isActivePeriod = $periode === $pKey;
                $targetUrl = route('panel.tautan', array_filter([
                    'q' => $q !== '' ? $q : null,
                    'periode' => $isActivePeriod ? null : $pKey,
                    'akses' => $akses !== 'all' ? $akses : null,
                    'tahun' => $tahun !== 'all' ? $tahun : null,
                    'kategori' => $kategori !== 'all' ? $kategori : null,
                ]));
            @endphp
            <a href="{{ $targetUrl }}"
               class="wd-bento-interactive p-4 transition {{ $isActivePeriod ? 'border-[#0069A8] bg-[#F0F9FF]/60 ring-2 ring-[#0069A8]/20' : '' }}">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold {{ $isActivePeriod ? 'text-[#0069A8]' : 'text-[#475569]' }}">{{ $meta['label'] }}</span>
                    <span class="grid h-7 w-7 place-items-center rounded-lg {{ $meta['bg'] }} {{ $meta['text'] }}">
                        <i data-lucide="{{ $meta['icon'] }}" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-2 text-2xl font-extrabold tracking-tight tabular-nums text-slate-900">{{ $periodStats[$pKey] ?? 0 }}</p>
                <p class="mt-0.5 text-[11px] font-medium text-[#475569]">{{ $meta['desc'] }}</p>
            </a>
        @endforeach
    </div>

    <!-- Ringkasan Tingkat Akses & Filter Bar -->
    <div class="wd-bento mb-5 space-y-3 p-3.5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter tingkat akses">
                @php
                    $accessPills = [
                        'all' => ['label' => 'Semua Akses', 'count' => $periodStats['total'], 'active' => 'bg-[#182654] text-white border-[#182654]'],
                        'publik' => ['label' => 'Publik', 'count' => $accessStats['publik'], 'active' => 'bg-[#047857] text-white border-[#047857]'],
                        'terbatas' => ['label' => 'Terbatas', 'count' => $accessStats['terbatas'], 'active' => 'bg-[#B45309] text-white border-[#B45309]'],
                        'private' => ['label' => 'Private', 'count' => $accessStats['private'], 'active' => 'bg-[#B91C1C] text-white border-[#B91C1C]'],
                    ];
                @endphp
                @foreach($accessPills as $aKey => $pill)
                    @php
                        $pillUrl = route('panel.tautan', array_filter([
                            'q' => $q !== '' ? $q : null,
                            'periode' => $periode !== 'all' ? $periode : null,
                            'akses' => $aKey !== 'all' ? $aKey : null,
                            'tahun' => $tahun !== 'all' ? $tahun : null,
                            'kategori' => $kategori !== 'all' ? $kategori : null,
                        ]));
                    @endphp
                    <a href="{{ $pillUrl }}"
                       class="inline-flex min-h-[34px] items-center gap-1.5 rounded-xl border px-3 py-1 text-xs font-bold transition {{ $akses === $aKey ? $pill['active'] : 'border-slate-200 bg-[#F8FAFC] text-slate-700 hover:border-[#0069A8] hover:text-[#0069A8]' }}">
                        <span>{{ $pill['label'] }}</span>
                        <span class="rounded-md px-1.5 py-0.5 text-[10px] tabular-nums {{ $akses === $aKey ? 'bg-white/20 text-white' : 'bg-white text-slate-600' }}">{{ $pill['count'] }}</span>
                    </a>
                @endforeach
            </div>

            <span class="text-xs font-semibold text-[#475569]">
                Menampilkan <span class="font-bold tabular-nums text-slate-900">{{ $items->total() }}</span> arsip data
            </span>
        </div>

        <form method="GET" action="{{ route('panel.tautan') }}" class="grid grid-cols-2 gap-2 border-t border-slate-100 pt-3 sm:flex sm:flex-wrap sm:items-center">
            <label class="col-span-2 flex h-10 min-w-0 flex-1 items-center gap-2 rounded-xl border border-slate-200 bg-[#F8FAFC] px-3 focus-within:border-[#0069A8] focus-within:bg-white sm:min-w-[200px]">
                <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#475569]" aria-hidden="true"></i>
                <input type="text"
                       name="q"
                       value="{{ $q }}"
                       placeholder="Cari judul, kode, deskripsi, atau tautan link..."
                       class="min-w-0 flex-1 bg-transparent text-sm outline-none placeholder:text-slate-400" />
            </label>

            <select name="periode" onchange="this.form.submit()" aria-label="Filter kategori periode"
                    class="h-10 w-full rounded-xl border border-slate-200 bg-[#F8FAFC] px-2.5 text-xs font-medium text-slate-800 outline-none focus:border-[#0069A8] focus:bg-white sm:w-auto sm:px-3 sm:text-sm">
                <option value="all" {{ $periode === 'all' ? 'selected' : '' }}>Semua periode</option>
                @foreach($periodCategories as $pKey => $pLabel)
                    <option value="{{ $pKey }}" {{ $periode === $pKey ? 'selected' : '' }}>{{ $pLabel }}</option>
                @endforeach
            </select>

            <select name="akses" onchange="this.form.submit()" aria-label="Filter tingkat akses"
                    class="h-10 w-full rounded-xl border border-slate-200 bg-[#F8FAFC] px-2.5 text-xs font-medium text-slate-800 outline-none focus:border-[#0069A8] focus:bg-white sm:w-auto sm:px-3 sm:text-sm">
                <option value="all" {{ $akses === 'all' ? 'selected' : '' }}>Semua akses</option>
                @foreach($accessLevels as $aKey => $aLabel)
                    <option value="{{ $aKey }}" {{ $akses === $aKey ? 'selected' : '' }}>{{ $aLabel }}</option>
                @endforeach
            </select>

            <select name="tahun" onchange="this.form.submit()" aria-label="Filter tahun"
                    class="h-10 w-full rounded-xl border border-slate-200 bg-[#F8FAFC] px-2.5 text-xs font-medium text-slate-800 outline-none focus:border-[#0069A8] focus:bg-white sm:w-auto sm:px-3 sm:text-sm">
                <option value="all" {{ $tahun === 'all' ? 'selected' : '' }}>Semua tahun</option>
                @foreach($years as $y)
                    <option value="{{ $y }}" {{ (string) $tahun === (string) $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>

            <select name="kategori" onchange="this.form.submit()" aria-label="Filter kategori data"
                    class="h-10 w-full rounded-xl border border-slate-200 bg-[#F8FAFC] px-2.5 text-xs font-medium text-slate-800 outline-none focus:border-[#0069A8] focus:bg-white sm:w-auto sm:px-3 sm:text-sm">
                <option value="all" {{ $kategori === 'all' ? 'selected' : '' }}>Semua kategori</option>
                @foreach($categories as $c)
                    <option value="{{ $c->code }}" {{ $kategori === $c->code ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>

            <div class="col-span-2 flex items-center gap-2 sm:col-span-1 sm:w-auto">
                <button type="submit" class="inline-flex h-10 flex-1 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 hover:border-[#0069A8] hover:text-[#0069A8] sm:flex-none">
                    Cari
                </button>

                @if($hasActiveFilters)
                    <a href="{{ route('panel.tautan') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-semibold text-[#0069A8] hover:border-[#0069A8] hover:bg-[#F0F9FF]">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Arsip Data -->
    @if($items->isEmpty())
        <div class="wd-bento border-dashed border-slate-300 px-6 py-14 text-center">
            <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-[#F0F9FF] text-[#0069A8]">
                <i data-lucide="link-2" class="h-6 w-6" aria-hidden="true"></i>
            </span>
            <p class="mt-4 text-base font-bold text-slate-900">
                {{ $hasActiveFilters ? 'Tidak ada arsip data yang cocok dengan filter' : 'Belum ada arsip data' }}
            </p>
            <p class="mx-auto mt-1 max-w-lg text-sm text-[#475569]">
                {{ $hasActiveFilters
                    ? 'Coba ubah kata kunci pencarian, kategori periode, atau tingkat akses.'
                    : 'Mulai tambahkan data yang sudah ada berupa tautan/link (Google Drive, Sheets, OneDrive, portal) dengan pengaturan periode dan akses Publik, Terbatas, atau Private.' }}
            </p>
            <div class="mt-5 flex flex-wrap justify-center gap-2.5">
                @if($hasActiveFilters)
                    <a href="{{ route('panel.tautan') }}" class="inline-flex min-h-[42px] items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Reset Filter
                    </a>
                @endif
                <a href="{{ route('panel.tautan.create') }}" class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-xl bg-[#0069A8] px-5 py-2 text-sm font-bold text-white transition hover:bg-[#182654]">
                    <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                    Tambah Arsip Data
                </a>
            </div>
        </div>
    @else
        <!-- Tampilan Kartu Mobile (< md) -->
        <div class="space-y-3 md:hidden">
            @foreach($items as $item)
                <article class="wd-bento p-4"
                         x-data="{
                             access: @js($item->tipe_akses),
                             busy: false,
                             changeAccess(nextVal) {
                                 const prev = this.access;
                                 this.access = nextVal;
                                 this.busy = true;
                                 fetch(@js(route('panel.tautan.access', $item->code)), {
                                     method: 'PATCH',
                                     headers: {
                                         'Content-Type': 'application/json',
                                         Accept: 'application/json',
                                         'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                                     },
                                     body: JSON.stringify({ tipe_akses: nextVal })
                                 }).then(r => { if (!r.ok) throw new Error(); return r.json(); })
                                   .then(res => { this.access = res.tipe_akses; $dispatch('toast', { message: res.message, tone: 'success' }); })
                                   .catch(() => { this.access = prev; $dispatch('toast', { message: 'Gagal memperbarui tingkat akses.', tone: 'error' }); })
                                   .finally(() => this.busy = false);
                             }
                         }">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="rounded bg-[#F0F9FF] px-1.5 py-0.5 text-[10px] font-bold tabular-nums text-[#0069A8]">{{ $item->code }}</span>
                            <span class="rounded px-2 py-0.5 text-[10px] font-bold ring-1 {{ $periodBadgeClasses[$item->kategori_periode] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                                {{ $item->periodCategoryLabel() }}
                            </span>
                            <span class="text-[11px] font-bold tabular-nums text-slate-700">{{ $item->tahun }}</span>
                        </div>
                        <select aria-label="Tingkat akses {{ $item->judul }}"
                                :value="access"
                                :disabled="busy"
                                @change="changeAccess($event.target.value)"
                                :class="{
                                    'border-emerald-200 bg-[#ECFDF5] text-[#047857]': access === 'publik',
                                    'border-amber-200 bg-[#FFFBEB] text-[#92400E]': access === 'terbatas',
                                    'border-rose-200 bg-[#FEF2F2] text-[#B91C1C]': access === 'private'
                                }"
                                class="h-8 rounded-lg border px-2 text-[11px] font-bold outline-none">
                            @foreach($accessLevels as $aKey => $aLabel)
                                <option value="{{ $aKey }}" {{ $item->tipe_akses === $aKey ? 'selected' : '' }}>{{ $aLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <p class="mt-2 text-sm font-bold text-slate-900">{{ $item->judul }}</p>
                    @if($item->deskripsi)
                        <p class="mt-0.5 line-clamp-2 text-xs text-[#475569]">{{ $item->deskripsi }}</p>
                    @endif
                    @if($item->label_periode && $item->label_periode !== 'Tahun '.$item->tahun)
                        <p class="mt-1 text-xs font-medium text-[#475569]">{{ $item->label_periode }}{{ $item->category ? ' · '.$item->category->nama_kategori : '' }}</p>
                    @endif

                    <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3">
                        @if($item->hasLink())
                            <a href="{{ route('arsip-data.open', $item->code) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex min-h-[38px] flex-1 items-center justify-center gap-1.5 rounded-xl bg-[#0069A8] px-3 py-1.5 text-xs font-bold text-white">
                                <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                {{ $item->nama_platform ?: 'Buka Tautan' }}
                            </a>
                        @endif
                        <a href="{{ route('panel.tautan.edit', $item->code) }}"
                           class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600"
                           aria-label="Ubah {{ $item->judul }}">
                            <i data-lucide="pencil" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                        <button type="button"
                                @click="$dispatch('open-confirm', {
                                    title: 'Hapus arsip data ini?',
                                    message: @js("Arsip data “{$item->judul}” ({$item->code}) akan dihapus permanen."),
                                    action: @js(route('panel.tautan.destroy', $item->code)),
                                    method: 'DELETE',
                                    buttonText: 'Ya, Hapus'
                                })"
                                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600"
                                aria-label="Hapus {{ $item->judul }}">
                            <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>
                        </button>
                    </div>
                </article>
            @endforeach

            @if($items->hasPages())
                <div class="pt-1">
                    {{ $items->links() }}
                </div>
            @endif
        </div>

        <!-- Tampilan Tabel Laptop & Desktop (md+) -->
        <div class="wd-bento hidden overflow-hidden md:block">
            <div class="wd-scroll-thin overflow-x-auto">
                <table class="wd-hairline-table min-w-[820px]">
                    <thead>
                        <tr>
                            <th class="min-w-[320px] px-5 py-3.5 text-left text-[11px] font-bold tracking-wider whitespace-nowrap text-[#475569] uppercase">Arsip Data &amp; Tautan</th>
                            <th class="px-4 py-3.5 text-left text-[11px] font-bold tracking-wider whitespace-nowrap text-[#475569] uppercase">Kategori Periode</th>
                            <th class="px-4 py-3.5 text-left text-[11px] font-bold tracking-wider whitespace-nowrap text-[#475569] uppercase">Tingkat Akses</th>
                            <th class="px-5 py-3.5 text-right text-[11px] font-bold tracking-wider whitespace-nowrap text-[#475569] uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr x-data="{
                                    access: @js($item->tipe_akses),
                                    busy: false,
                                    copied: false,
                                    copyUrl(url) {
                                        navigator.clipboard?.writeText(url).then(() => {
                                            this.copied = true;
                                            $dispatch('toast', { message: 'Tautan disalin ke clipboard.', tone: 'info' });
                                            setTimeout(() => this.copied = false, 1800);
                                        });
                                    },
                                    changeAccess(nextVal) {
                                        const prev = this.access;
                                        this.access = nextVal;
                                        this.busy = true;
                                        fetch(@js(route('panel.tautan.access', $item->code)), {
                                            method: 'PATCH',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                Accept: 'application/json',
                                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                                            },
                                            body: JSON.stringify({ tipe_akses: nextVal })
                                        }).then(r => {
                                            if (!r.ok) throw new Error('Gagal');
                                            return r.json();
                                        }).then(res => {
                                            this.access = res.tipe_akses;
                                            $dispatch('toast', { message: res.message, tone: 'success' });
                                        }).catch(() => {
                                            this.access = prev;
                                            $dispatch('toast', { message: 'Gagal memperbarui tingkat akses.', tone: 'error' });
                                        }).finally(() => this.busy = false);
                                    }
                                }">
                                <td class="px-4 py-3.5 align-top">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="rounded bg-[#F0F9FF] px-1.5 py-0.5 text-[10px] font-bold tabular-nums text-[#0069A8]">{{ $item->code }}</span>
                                        @if($item->category)
                                            <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-700">{{ $item->category->nama_kategori }}</span>
                                        @endif
                                        @if($item->creator)
                                            <span class="text-[11px] text-slate-500">· oleh {{ $item->creator->name }}</span>
                                        @endif
                                    </div>

                                    <p class="mt-1 font-bold text-slate-900">{{ $item->judul }}</p>
                                    @if($item->deskripsi)
                                        <p class="mt-0.5 line-clamp-2 max-w-xl text-xs text-[#475569]">{{ $item->deskripsi }}</p>
                                    @endif

                                    @if($item->hasLink())
                                        <div class="mt-2 inline-flex max-w-full items-center gap-1.5 rounded-lg border border-sky-200 bg-[#F0F9FF] px-2.5 py-1 text-xs">
                                            <i data-lucide="external-link" class="h-3.5 w-3.5 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                                            <a href="{{ route('arsip-data.open', $item->code) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="max-w-[280px] truncate font-semibold text-[#0069A8] hover:underline"
                                               title="{{ $item->tautan_url }}">
                                                {{ $item->nama_platform ?: 'Buka Tautan' }}
                                            </a>
                                            <button type="button"
                                                    @click="copyUrl(@js($item->tautan_url))"
                                                    class="ml-1 rounded px-1.5 py-0.5 text-[10px] font-bold text-slate-600 hover:bg-white hover:text-[#0069A8]"
                                                    title="Salin tautan">
                                                <span x-text="copied ? 'Tersalin' : 'Salin'"></span>
                                            </button>
                                        </div>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5 align-top whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-lg px-2.5 py-1 text-xs font-bold ring-1 {{ $periodBadgeClasses[$item->kategori_periode] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                                        {{ $item->periodCategoryLabel() }}
                                    </span>
                                    <p class="mt-1.5 text-xs font-bold tabular-nums text-slate-900">{{ $item->tahun }}</p>
                                    @if($item->label_periode && $item->label_periode !== 'Tahun '.$item->tahun)
                                        <p class="text-xs text-[#475569]">{{ $item->label_periode }}</p>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5 align-top">
                                    <select aria-label="Tingkat akses {{ $item->judul }}"
                                            :value="access"
                                            :disabled="busy"
                                            @change="changeAccess($event.target.value)"
                                            :class="{
                                                'border-emerald-200 bg-[#ECFDF5] text-[#047857]': access === 'publik',
                                                'border-amber-200 bg-[#FFFBEB] text-[#92400E]': access === 'terbatas',
                                                'border-rose-200 bg-[#FEF2F2] text-[#B91C1C]': access === 'private'
                                            }"
                                            class="h-9 rounded-xl border px-2.5 text-xs font-bold outline-none transition disabled:opacity-60">
                                        @foreach($accessLevels as $aKey => $aLabel)
                                            <option value="{{ $aKey }}" {{ $item->tipe_akses === $aKey ? 'selected' : '' }}>{{ $aLabel }}</option>
                                        @endforeach
                                    </select>
                                    @if($item->catatan_akses)
                                        <p class="mt-1 max-w-[180px] text-[11px] leading-snug text-[#475569]">{{ $item->catatan_akses }}</p>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5 align-top text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if($item->hasLink())
                                            <a href="{{ route('arsip-data.open', $item->code) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-[#0069A8] hover:text-[#0069A8]"
                                               title="Buka tautan eksternal"
                                               aria-label="Buka tautan {{ $item->judul }}">
                                                <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('panel.tautan.edit', $item->code) }}"
                                           class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-[#0069A8] hover:text-[#0069A8]"
                                           title="Ubah arsip data"
                                           aria-label="Ubah {{ $item->judul }}">
                                            <i data-lucide="pencil" class="h-4 w-4" aria-hidden="true"></i>
                                        </a>
                                        <button type="button"
                                                @click="$dispatch('open-confirm', {
                                                    title: 'Hapus arsip data ini?',
                                                    message: @js("Arsip data “{$item->judul}” ({$item->code}) akan dihapus permanen."),
                                                    action: @js(route('panel.tautan.destroy', $item->code)),
                                                    method: 'DELETE',
                                                    buttonText: 'Ya, Hapus'
                                                })"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-[#B91C1C]"
                                                title="Hapus"
                                                aria-label="Hapus {{ $item->judul }}">
                                            <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($items->hasPages())
                <div class="border-t border-slate-100 px-4 py-3">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
