@extends('layouts.panel')

@section('title', 'Ringkasan Panel - Satu Data UNUSA')

@section('panel_content')
@php
    $user = auth()->user();
    $firstName = explode(' ', trim(preg_replace('/[ ,]+/', ' ', $user->name) ?? $user->name))[0];
@endphp

@if($user->isProdusen())
    <x-panel-head
        scene="formulir"
        title="Halo, {{ $firstName }}"
        desc="{{ $user->roleLabel() }} · {{ $user->jenis }} · {{ $user->nim }}"
    />

    <div class="rounded-[28px] bg-[#F5F9FE] p-2.5">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
            <a href="{{ route('panel.isi') }}"
               class="group flex items-center gap-4 rounded-[22px] bg-white px-5 py-4 text-left shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-[#F5F9FE] text-[#0069A8] transition-colors group-hover:bg-white">
                    <i data-lucide="file-pen" class="h-5 w-5" aria-hidden="true"></i>
                </span>
                <div>
                    <p class="text-[26px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $openFormsCount }}</p>
                    <p class="mt-1.5 text-xs font-medium text-[#475569]">Formulir yang dibuka</p>
                </div>
            </a>

            <a href="{{ route('panel.riwayat') }}"
               class="group flex items-center gap-4 rounded-[22px] bg-white px-5 py-4 text-left shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-[#F5F9FE] text-[#0069A8] transition-colors group-hover:bg-white">
                    <i data-lucide="history" class="h-5 w-5" aria-hidden="true"></i>
                </span>
                <div>
                    <p class="text-[26px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $mySubmissionsCount }}</p>
                    <p class="mt-1.5 text-xs font-medium text-[#475569]">Total kiriman Anda</p>
                </div>
            </a>
        </div>
    </div>

    <section class="mt-6 rounded-[28px] bg-[#F5F9FE] p-6 sm:p-7">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Tenggat terdekat</h2>
            <a href="{{ route('panel.isi') }}" class="text-xs font-semibold text-[#0069A8] transition-colors hover:text-[#0F2747]">
                Lihat semua
            </a>
        </div>

        <div class="mt-4 space-y-2.5">
            @forelse($nearestForms as $f)
                <a href="{{ route('formulir.show', $f->code) }}"
                   class="group flex min-h-[60px] w-full items-center gap-4 rounded-2xl bg-white px-5 py-3.5 text-left shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#FFFBEB] text-[#92400E]">
                        <i data-lucide="calendar-clock" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-[#0F2747] transition-colors group-hover:text-[#0069A8]">{{ $f->title }}</p>
                        <p class="mt-0.5 text-xs tabular-nums text-[#475569]">Tenggat {{ $f->deadlineFormatted() }}</p>
                    </div>
                    <span class="shrink-0 rounded-full bg-[#FFFBEB] px-3 py-1 text-xs font-semibold text-[#92400E]">{{ $f->timeLeftLabel() }}</span>
                </a>
            @empty
                <div class="rounded-2xl bg-white px-5 py-8 text-center">
                    <p class="text-sm font-semibold text-[#0F2747]">Tidak ada formulir yang sedang dibuka saat ini.</p>
                    <p class="mt-1 text-xs text-[#475569]">Formulir baru akan tampil di sini saat periode pengumpulan data dimulai.</p>
                </div>
            @endforelse
        </div>
    </section>
@elseif($user->isAdmin())
    <!-- Banner Sapaan Administrator Prodi -->
    <section class="relative mb-6 overflow-hidden rounded-[28px] bg-[linear-gradient(122deg,#163E7A_0%,#1C5C9E_54%,#266EB3_100%)] px-6 py-6 text-white shadow-[0_20px_42px_-26px_rgba(22,62,122,0.42)] sm:px-8 sm:py-7 lg:px-9 lg:py-8">
        <div class="pointer-events-none absolute -top-20 -right-16 h-60 w-60 rounded-full bg-[#38BDF8]/18 blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold tabular-nums text-[#BAE6FD]">
                    <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>{{ now()->locale('id')->translatedFormat('d M Y · H:i') }} WIB</span>
                </p>
                <h1 class="mt-3 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px]">
                    Halo, {{ $user->name }}!
                </h1>
                <p class="mt-2 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-sm">
                    Siap mengelola pengguna portal, konten halaman Beranda, serta informasi Tentang Kami Program Studi hari ini.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('panel.pengguna') }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-5 text-xs font-bold text-[#0F2747] transition hover:bg-[#E0F2FE]">
                        <i data-lucide="users" class="h-4 w-4 text-[#0069A8]" aria-hidden="true"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'profil']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="compass" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Profil Prodi</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="newspaper" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Berita &amp; Prestasi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Kartu Ringkasan Admin -->
    <section aria-label="Ringkasan portal admin" class="rounded-[28px] bg-[#F5F9FE] p-2.5">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('panel.pengguna') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Produsen Data</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="users" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $produsenCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $activeProdusenCount }} aktif · {{ $adminCount }} admin</p>
            </a>

            <a href="{{ route('panel.tentang.dosen') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Dosen Tetap</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $lecturersCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Tampil di Beranda &amp; Tentang Kami</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Berita &amp; Prestasi</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#ECFDF5] text-[#047857] transition-colors group-hover:bg-white">
                        <i data-lucide="newspaper" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $newsCount + $achievementsCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $newsCount }} berita · {{ $achievementsCount }} prestasi</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'kurikulum']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Mata Kuliah Kurikulum</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8] transition-colors group-hover:bg-white">
                        <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $coursesCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Struktur kurikulum terdaftar</p>
            </a>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Kiri: Berita & Prestasi Terbaru -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Berita &amp; Prestasi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[#64748B]">Publikasi terbaru yang tampil di halaman Beranda.</p>
                </div>
                <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                   class="inline-flex items-center gap-1 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:bg-[#EAF3FD]">
                    <span>Kelola semua</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse($recentNews as $item)
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="group flex items-center gap-3.5 rounded-2xl bg-white p-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-12 w-16 shrink-0 rounded-xl border border-slate-200 object-cover" />
                        @else
                            <span class="grid h-12 w-16 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                                <i data-lucide="newspaper" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-sky-100/80 px-1.5 py-0.5 text-[10px] font-bold text-[#0069A8]">{{ $item->badge }}</span>
                                <span class="text-[11px] text-[#64748B]">{{ $item->date_label }}</span>
                            </div>
                            <p class="mt-1 truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $item->title }}</p>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl bg-white p-6 text-center text-sm text-[#64748B]">
                        Belum ada berita yang ditambahkan.
                    </div>
                @endforelse
            </div>

            @if($recentAchievements->isNotEmpty())
                <div class="mt-5 border-t border-slate-200/70 pt-4">
                    <p class="mb-2.5 text-xs font-bold tracking-wide text-[#475569] uppercase">Prestasi Terbaru</p>
                    <div class="space-y-2">
                        @foreach($recentAchievements as $ach)
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-4 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-[#0F2747]">{{ $ach->judul }}</p>
                                    <p class="truncate text-[11px] text-[#64748B]">{{ $ach->nama }} · {{ $ach->peringkat }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-[#0069A8]">{{ $ach->tahun }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <!-- Kolom Kanan: Kelengkapan Informasi Program Studi -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-5">
            <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Kelengkapan Informasi Prodi</h2>
            <p class="mt-0.5 text-xs text-[#64748B]">Akses cepat halaman pengelolaan Beranda &amp; Tentang Kami.</p>

            @php
                $adminShortcuts = [
                    [
                        'label' => 'Profil Prodi (Beranda)',
                        'value' => $profil?->akreditasi ? 'Akreditasi: ' . $profil->akreditasi : 'Belum diisi',
                        'ready' => ! empty($profil?->akreditasi) && ! empty($profil?->deskripsi),
                        'route' => route('panel.konten', ['tab' => 'profil']),
                        'icon' => 'compass',
                    ],
                    [
                        'label' => 'Sejarah Prodi',
                        'value' => ! empty($profil?->sejarah) ? 'Sudah terisi' : 'Belum diisi',
                        'ready' => ! empty($profil?->sejarah),
                        'route' => route('panel.tentang.sejarah'),
                        'icon' => 'history',
                    ],
                    [
                        'label' => 'Visi dan Misi',
                        'value' => ! empty($profil?->visi) ? count($profil?->misi ?? []) . ' poin misi' : 'Belum diisi',
                        'ready' => ! empty($profil?->visi) && ! empty($profil?->misi),
                        'route' => route('panel.tentang.visi-misi'),
                        'icon' => 'target',
                    ],
                    [
                        'label' => 'Detail Prodi',
                        'value' => $profil?->program ?: 'S1 Sistem Informasi',
                        'ready' => ! empty($profil?->email) && ! empty($profil?->alamat),
                        'route' => route('panel.tentang.detail'),
                        'icon' => 'building-2',
                    ],
                ];
            @endphp

            <div class="mt-4 space-y-2.5">
                @foreach($adminShortcuts as $sc)
                    <a href="{{ $sc['route'] }}"
                       class="group flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] group-hover:bg-white">
                                <i data-lucide="{{ $sc['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $sc['label'] }}</p>
                                <p class="truncate text-xs text-[#64748B]">{{ $sc['value'] }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $sc['ready'] ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#FFFBEB] text-[#92400E]' }}">
                            {{ $sc['ready'] ? 'Lengkap' : 'Lengkapi' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@else
    @php
        $greetingProps = [
            'userName' => $user->name,
            'roleLabel' => $user->roleLabel(),
            'formsNeedPreproc' => (int) $formsNeedPreprocessingCount,
            'rawSubmissionsCount' => (int) $rawSubmissionsCount,
            'openFormsCount' => (int) $openFormsCount,
            'createFormUrl' => route('panel.formulir.create'),
            'preprocessingUrl' => route('panel.preprocessing'),
            'isAdmin' => $user->isAdmin(),
            'resetDemoUrl' => $user->isAdmin() ? route('panel.reset-demo') : '',
        ];
    @endphp

    <!-- Banner Sapaan Interaktif Wali Data (React + Framer Motion, Karakter Tetap Dipertahankan) -->
    <div id="sd-wali-greeting-root" data-props='@json($greetingProps, JSON_HEX_APOS)'>
        <section class="relative mb-6 overflow-hidden rounded-[28px] bg-[linear-gradient(122deg,#163E7A_0%,#1C5C9E_54%,#266EB3_100%)] px-6 py-6 text-white shadow-[0_20px_42px_-26px_rgba(22,62,122,0.42)] sm:px-8 sm:py-7 lg:px-9 lg:py-8">
            <p class="flex items-center gap-2 text-xs font-semibold tabular-nums text-[#BAE6FD]">
                {{ now()->locale('id')->translatedFormat('d M Y · H:i') }} WIB
            </p>
            <h1 class="mt-3 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px]">
                Halo, {{ $user->name }}!
            </h1>
            <p class="mt-2 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-sm">
                Siap mengelola formulir, pre-processing, dataset, dan visualisasi prodi hari ini.
            </p>
            <div class="mt-5 flex flex-wrap items-center gap-2.5">
                <a href="{{ route('panel.formulir.create') }}"
                   class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-full bg-white px-5 text-xs font-bold text-[#0F2747] transition hover:bg-[#E0F2FE]">
                    <i data-lucide="plus" class="h-4 w-4 text-[#0069A8]" aria-hidden="true"></i>
                    <span>Buat formulir</span>
                </a>
                <a href="{{ route('panel.preprocessing') }}"
                   class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                    <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                    <span>Pre-processing</span>
                </a>
            </div>
        </section>
    </div>

    <!-- Pita Metrik Operasional Terpadu (Tanpa Kotak Border Kaku) -->
    <section aria-label="Ringkasan indikator operasional" class="rounded-[28px] bg-[#F5F9FE] p-2.5">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('panel.formulir') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Formulir Aktif</span>
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-[#F5F9FE] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="clipboard-list" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <div class="mt-3">
                    <p class="text-[26px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $openFormsCount }}</p>
                    <p class="mt-1.5 text-xs tabular-nums text-[#475569]">dari {{ $totalFormsCount }} total formulir</p>
                </div>
            </a>

            <a href="{{ route('panel.preprocessing') }}"
               class="group flex flex-col justify-between rounded-[22px] px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8] {{ $formsNeedPreprocessingCount > 0 ? 'bg-[#FFFBEB] hover:bg-[#FEF3C7]/75' : 'bg-white hover:bg-[#EAF3FD]' }}">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold {{ $formsNeedPreprocessingCount > 0 ? 'text-[#92400E]' : 'text-[#475569]' }}">Antrean Pre-processing</span>
                    @if($formsNeedPreprocessingCount > 0)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-0.5 text-[10.5px] font-semibold text-[#92400E]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#D97706]" aria-hidden="true"></span>
                            Perlu ditindak
                        </span>
                    @elseif($user->isAdmin())
    <!-- Banner Sapaan Administrator Prodi -->
    <section class="relative mb-6 overflow-hidden rounded-[28px] bg-[linear-gradient(122deg,#163E7A_0%,#1C5C9E_54%,#266EB3_100%)] px-6 py-6 text-white shadow-[0_20px_42px_-26px_rgba(22,62,122,0.42)] sm:px-8 sm:py-7 lg:px-9 lg:py-8">
        <div class="pointer-events-none absolute -top-20 -right-16 h-60 w-60 rounded-full bg-[#38BDF8]/18 blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold tabular-nums text-[#BAE6FD]">
                    <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>{{ now()->locale('id')->translatedFormat('d M Y · H:i') }} WIB</span>
                </p>
                <h1 class="mt-3 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px]">
                    Halo, {{ $user->name }}!
                </h1>
                <p class="mt-2 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-sm">
                    Siap mengelola pengguna portal, konten halaman Beranda, serta informasi Tentang Kami Program Studi hari ini.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('panel.pengguna') }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-5 text-xs font-bold text-[#0F2747] transition hover:bg-[#E0F2FE]">
                        <i data-lucide="users" class="h-4 w-4 text-[#0069A8]" aria-hidden="true"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'profil']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="compass" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Profil Prodi</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="newspaper" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Berita &amp; Prestasi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Kartu Ringkasan Admin -->
    <section aria-label="Ringkasan portal admin" class="rounded-[28px] bg-[#F5F9FE] p-2.5">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('panel.pengguna') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Produsen Data</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="users" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $produsenCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $activeProdusenCount }} aktif · {{ $adminCount }} admin</p>
            </a>

            <a href="{{ route('panel.tentang.dosen') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Dosen Tetap</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $lecturersCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Tampil di Beranda &amp; Tentang Kami</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Berita &amp; Prestasi</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#ECFDF5] text-[#047857] transition-colors group-hover:bg-white">
                        <i data-lucide="newspaper" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $newsCount + $achievementsCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $newsCount }} berita · {{ $achievementsCount }} prestasi</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'kurikulum']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Mata Kuliah Kurikulum</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8] transition-colors group-hover:bg-white">
                        <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $coursesCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Struktur kurikulum terdaftar</p>
            </a>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Kiri: Berita & Prestasi Terbaru -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Berita &amp; Prestasi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[#64748B]">Publikasi terbaru yang tampil di halaman Beranda.</p>
                </div>
                <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                   class="inline-flex items-center gap-1 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:bg-[#EAF3FD]">
                    <span>Kelola semua</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse($recentNews as $item)
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="group flex items-center gap-3.5 rounded-2xl bg-white p-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-12 w-16 shrink-0 rounded-xl border border-slate-200 object-cover" />
                        @else
                            <span class="grid h-12 w-16 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                                <i data-lucide="newspaper" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-sky-100/80 px-1.5 py-0.5 text-[10px] font-bold text-[#0069A8]">{{ $item->badge }}</span>
                                <span class="text-[11px] text-[#64748B]">{{ $item->date_label }}</span>
                            </div>
                            <p class="mt-1 truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $item->title }}</p>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl bg-white p-6 text-center text-sm text-[#64748B]">
                        Belum ada berita yang ditambahkan.
                    </div>
                @endforelse
            </div>

            @if($recentAchievements->isNotEmpty())
                <div class="mt-5 border-t border-slate-200/70 pt-4">
                    <p class="mb-2.5 text-xs font-bold tracking-wide text-[#475569] uppercase">Prestasi Terbaru</p>
                    <div class="space-y-2">
                        @foreach($recentAchievements as $ach)
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-4 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-[#0F2747]">{{ $ach->judul }}</p>
                                    <p class="truncate text-[11px] text-[#64748B]">{{ $ach->nama }} · {{ $ach->peringkat }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-[#0069A8]">{{ $ach->tahun }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <!-- Kolom Kanan: Kelengkapan Informasi Program Studi -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-5">
            <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Kelengkapan Informasi Prodi</h2>
            <p class="mt-0.5 text-xs text-[#64748B]">Akses cepat halaman pengelolaan Beranda &amp; Tentang Kami.</p>

            @php
                $adminShortcuts = [
                    [
                        'label' => 'Profil Prodi (Beranda)',
                        'value' => $profil?->akreditasi ? 'Akreditasi: ' . $profil->akreditasi : 'Belum diisi',
                        'ready' => ! empty($profil?->akreditasi) && ! empty($profil?->deskripsi),
                        'route' => route('panel.konten', ['tab' => 'profil']),
                        'icon' => 'compass',
                    ],
                    [
                        'label' => 'Sejarah Prodi',
                        'value' => ! empty($profil?->sejarah) ? 'Sudah terisi' : 'Belum diisi',
                        'ready' => ! empty($profil?->sejarah),
                        'route' => route('panel.tentang.sejarah'),
                        'icon' => 'history',
                    ],
                    [
                        'label' => 'Visi dan Misi',
                        'value' => ! empty($profil?->visi) ? count($profil?->misi ?? []) . ' poin misi' : 'Belum diisi',
                        'ready' => ! empty($profil?->visi) && ! empty($profil?->misi),
                        'route' => route('panel.tentang.visi-misi'),
                        'icon' => 'target',
                    ],
                    [
                        'label' => 'Detail Prodi',
                        'value' => $profil?->program ?: 'S1 Sistem Informasi',
                        'ready' => ! empty($profil?->email) && ! empty($profil?->alamat),
                        'route' => route('panel.tentang.detail'),
                        'icon' => 'building-2',
                    ],
                ];
            @endphp

            <div class="mt-4 space-y-2.5">
                @foreach($adminShortcuts as $sc)
                    <a href="{{ $sc['route'] }}"
                       class="group flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] group-hover:bg-white">
                                <i data-lucide="{{ $sc['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $sc['label'] }}</p>
                                <p class="truncate text-xs text-[#64748B]">{{ $sc['value'] }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $sc['ready'] ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#FFFBEB] text-[#92400E]' }}">
                            {{ $sc['ready'] ? 'Lengkap' : 'Lengkapi' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@else
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-[#ECFDF5] text-[#047857] transition-colors group-hover:bg-white">
                            <i data-lucide="sliders-horizontal" class="h-4 w-4" aria-hidden="true"></i>
                        </span>
                    @endif
                </div>
                <div class="mt-3">
                    <p class="text-[26px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $formsNeedPreprocessingCount }}</p>
                    <p class="mt-1.5 text-xs tabular-nums {{ $formsNeedPreprocessingCount > 0 ? 'text-[#92400E]' : 'text-[#475569]' }}">{{ $rawSubmissionsCount }} respons menunggu validasi</p>
                </div>
            </a>

            <a href="{{ route('panel.dataset') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Dataset Terbit</span>
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-[#ECFDF5] text-[#047857] transition-colors group-hover:bg-white">
                        <i data-lucide="database" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <div class="mt-3">
                    <p class="text-[26px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $publishedDatasetsCount }}</p>
                    <p class="mt-1.5 text-xs tabular-nums text-[#475569]">
                        @if($draftDatasetsCount > 0)
                            {{ $draftDatasetsCount }} draf · {{ $formsReadyCount }} siap disusun
                        @elseif($user->isAdmin())
    <!-- Banner Sapaan Administrator Prodi -->
    <section class="relative mb-6 overflow-hidden rounded-[28px] bg-[linear-gradient(122deg,#163E7A_0%,#1C5C9E_54%,#266EB3_100%)] px-6 py-6 text-white shadow-[0_20px_42px_-26px_rgba(22,62,122,0.42)] sm:px-8 sm:py-7 lg:px-9 lg:py-8">
        <div class="pointer-events-none absolute -top-20 -right-16 h-60 w-60 rounded-full bg-[#38BDF8]/18 blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold tabular-nums text-[#BAE6FD]">
                    <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>{{ now()->locale('id')->translatedFormat('d M Y · H:i') }} WIB</span>
                </p>
                <h1 class="mt-3 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px]">
                    Halo, {{ $user->name }}!
                </h1>
                <p class="mt-2 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-sm">
                    Siap mengelola pengguna portal, konten halaman Beranda, serta informasi Tentang Kami Program Studi hari ini.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('panel.pengguna') }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-5 text-xs font-bold text-[#0F2747] transition hover:bg-[#E0F2FE]">
                        <i data-lucide="users" class="h-4 w-4 text-[#0069A8]" aria-hidden="true"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'profil']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="compass" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Profil Prodi</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="newspaper" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Berita &amp; Prestasi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Kartu Ringkasan Admin -->
    <section aria-label="Ringkasan portal admin" class="rounded-[28px] bg-[#F5F9FE] p-2.5">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('panel.pengguna') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Produsen Data</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="users" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $produsenCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $activeProdusenCount }} aktif · {{ $adminCount }} admin</p>
            </a>

            <a href="{{ route('panel.tentang.dosen') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Dosen Tetap</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $lecturersCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Tampil di Beranda &amp; Tentang Kami</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Berita &amp; Prestasi</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#ECFDF5] text-[#047857] transition-colors group-hover:bg-white">
                        <i data-lucide="newspaper" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $newsCount + $achievementsCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $newsCount }} berita · {{ $achievementsCount }} prestasi</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'kurikulum']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Mata Kuliah Kurikulum</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8] transition-colors group-hover:bg-white">
                        <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $coursesCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Struktur kurikulum terdaftar</p>
            </a>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Kiri: Berita & Prestasi Terbaru -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Berita &amp; Prestasi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[#64748B]">Publikasi terbaru yang tampil di halaman Beranda.</p>
                </div>
                <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                   class="inline-flex items-center gap-1 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:bg-[#EAF3FD]">
                    <span>Kelola semua</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse($recentNews as $item)
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="group flex items-center gap-3.5 rounded-2xl bg-white p-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-12 w-16 shrink-0 rounded-xl border border-slate-200 object-cover" />
                        @else
                            <span class="grid h-12 w-16 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                                <i data-lucide="newspaper" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-sky-100/80 px-1.5 py-0.5 text-[10px] font-bold text-[#0069A8]">{{ $item->badge }}</span>
                                <span class="text-[11px] text-[#64748B]">{{ $item->date_label }}</span>
                            </div>
                            <p class="mt-1 truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $item->title }}</p>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl bg-white p-6 text-center text-sm text-[#64748B]">
                        Belum ada berita yang ditambahkan.
                    </div>
                @endforelse
            </div>

            @if($recentAchievements->isNotEmpty())
                <div class="mt-5 border-t border-slate-200/70 pt-4">
                    <p class="mb-2.5 text-xs font-bold tracking-wide text-[#475569] uppercase">Prestasi Terbaru</p>
                    <div class="space-y-2">
                        @foreach($recentAchievements as $ach)
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-4 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-[#0F2747]">{{ $ach->judul }}</p>
                                    <p class="truncate text-[11px] text-[#64748B]">{{ $ach->nama }} · {{ $ach->peringkat }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-[#0069A8]">{{ $ach->tahun }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <!-- Kolom Kanan: Kelengkapan Informasi Program Studi -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-5">
            <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Kelengkapan Informasi Prodi</h2>
            <p class="mt-0.5 text-xs text-[#64748B]">Akses cepat halaman pengelolaan Beranda &amp; Tentang Kami.</p>

            @php
                $adminShortcuts = [
                    [
                        'label' => 'Profil Prodi (Beranda)',
                        'value' => $profil?->akreditasi ? 'Akreditasi: ' . $profil->akreditasi : 'Belum diisi',
                        'ready' => ! empty($profil?->akreditasi) && ! empty($profil?->deskripsi),
                        'route' => route('panel.konten', ['tab' => 'profil']),
                        'icon' => 'compass',
                    ],
                    [
                        'label' => 'Sejarah Prodi',
                        'value' => ! empty($profil?->sejarah) ? 'Sudah terisi' : 'Belum diisi',
                        'ready' => ! empty($profil?->sejarah),
                        'route' => route('panel.tentang.sejarah'),
                        'icon' => 'history',
                    ],
                    [
                        'label' => 'Visi dan Misi',
                        'value' => ! empty($profil?->visi) ? count($profil?->misi ?? []) . ' poin misi' : 'Belum diisi',
                        'ready' => ! empty($profil?->visi) && ! empty($profil?->misi),
                        'route' => route('panel.tentang.visi-misi'),
                        'icon' => 'target',
                    ],
                    [
                        'label' => 'Detail Prodi',
                        'value' => $profil?->program ?: 'S1 Sistem Informasi',
                        'ready' => ! empty($profil?->email) && ! empty($profil?->alamat),
                        'route' => route('panel.tentang.detail'),
                        'icon' => 'building-2',
                    ],
                ];
            @endphp

            <div class="mt-4 space-y-2.5">
                @foreach($adminShortcuts as $sc)
                    <a href="{{ $sc['route'] }}"
                       class="group flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] group-hover:bg-white">
                                <i data-lucide="{{ $sc['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $sc['label'] }}</p>
                                <p class="truncate text-xs text-[#64748B]">{{ $sc['value'] }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $sc['ready'] ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#FFFBEB] text-[#92400E]' }}">
                            {{ $sc['ready'] ? 'Lengkap' : 'Lengkapi' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@else
                            {{ $formsReadyCount }} formulir siap disusun
                        @endif
                    </p>
                </div>
            </a>

            <a href="{{ route('panel.visualisasi') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Visualisasi Tampil</span>
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-[#F5F9FE] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="bar-chart-3" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <div class="mt-3">
                    <p class="text-[26px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $activeVisualizationsCount }}</p>
                    <p class="mt-1.5 text-xs tabular-nums text-[#475569]">{{ $pendingRequestsCount }} permohonan data menunggu</p>
                </div>
            </a>
        </div>
    </section>

    <!-- Area Kerja Asimetris: Fokus Formulir (Kiri) + Prioritas & Aktivitas (Kanan) -->
    <div class="mt-6 grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1.35fr)_minmax(0,1fr)]">
        <!-- Kolom Utama: Daftar Formulir Terbaru -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Formulir Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[#475569]">Pantau status pengumpulan dan tindak lanjut pre-processing.</p>
                </div>
                <a href="{{ route('panel.formulir') }}"
                   class="inline-flex min-h-[36px] items-center rounded-full bg-white px-3.5 text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:bg-[#0069A8] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                    Kelola semua
                </a>
            </div>

            @if($activeFormsList->isEmpty())
                <div class="mt-5 rounded-2xl bg-white px-6 py-10 text-center shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                    <p class="text-sm font-bold text-[#0F2747]">Belum ada instrumen formulir</p>
                    <p class="mt-1 text-xs leading-relaxed text-[#475569]">
                        Buat formulir pengumpulan data pertama untuk mulai menerima kiriman mahasiswa atau dosen.
                    </p>
                    <a href="{{ route('panel.formulir.create') }}"
                       class="mt-5 inline-flex min-h-[42px] items-center justify-center rounded-full bg-[#0F2747] px-5 text-xs font-semibold text-white transition-colors hover:bg-[#0069A8]">
                        Buat formulir baru
                    </a>
                </div>
            @elseif($user->isAdmin())
    <!-- Banner Sapaan Administrator Prodi -->
    <section class="relative mb-6 overflow-hidden rounded-[28px] bg-[linear-gradient(122deg,#163E7A_0%,#1C5C9E_54%,#266EB3_100%)] px-6 py-6 text-white shadow-[0_20px_42px_-26px_rgba(22,62,122,0.42)] sm:px-8 sm:py-7 lg:px-9 lg:py-8">
        <div class="pointer-events-none absolute -top-20 -right-16 h-60 w-60 rounded-full bg-[#38BDF8]/18 blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold tabular-nums text-[#BAE6FD]">
                    <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>{{ now()->locale('id')->translatedFormat('d M Y · H:i') }} WIB</span>
                </p>
                <h1 class="mt-3 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px]">
                    Halo, {{ $user->name }}!
                </h1>
                <p class="mt-2 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-sm">
                    Siap mengelola pengguna portal, konten halaman Beranda, serta informasi Tentang Kami Program Studi hari ini.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('panel.pengguna') }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-5 text-xs font-bold text-[#0F2747] transition hover:bg-[#E0F2FE]">
                        <i data-lucide="users" class="h-4 w-4 text-[#0069A8]" aria-hidden="true"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'profil']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="compass" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Profil Prodi</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="newspaper" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Berita &amp; Prestasi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Kartu Ringkasan Admin -->
    <section aria-label="Ringkasan portal admin" class="rounded-[28px] bg-[#F5F9FE] p-2.5">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('panel.pengguna') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Produsen Data</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="users" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $produsenCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $activeProdusenCount }} aktif · {{ $adminCount }} admin</p>
            </a>

            <a href="{{ route('panel.tentang.dosen') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Dosen Tetap</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $lecturersCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Tampil di Beranda &amp; Tentang Kami</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Berita &amp; Prestasi</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#ECFDF5] text-[#047857] transition-colors group-hover:bg-white">
                        <i data-lucide="newspaper" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $newsCount + $achievementsCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $newsCount }} berita · {{ $achievementsCount }} prestasi</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'kurikulum']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Mata Kuliah Kurikulum</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8] transition-colors group-hover:bg-white">
                        <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $coursesCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Struktur kurikulum terdaftar</p>
            </a>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Kiri: Berita & Prestasi Terbaru -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Berita &amp; Prestasi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[#64748B]">Publikasi terbaru yang tampil di halaman Beranda.</p>
                </div>
                <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                   class="inline-flex items-center gap-1 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:bg-[#EAF3FD]">
                    <span>Kelola semua</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse($recentNews as $item)
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="group flex items-center gap-3.5 rounded-2xl bg-white p-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-12 w-16 shrink-0 rounded-xl border border-slate-200 object-cover" />
                        @else
                            <span class="grid h-12 w-16 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                                <i data-lucide="newspaper" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-sky-100/80 px-1.5 py-0.5 text-[10px] font-bold text-[#0069A8]">{{ $item->badge }}</span>
                                <span class="text-[11px] text-[#64748B]">{{ $item->date_label }}</span>
                            </div>
                            <p class="mt-1 truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $item->title }}</p>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl bg-white p-6 text-center text-sm text-[#64748B]">
                        Belum ada berita yang ditambahkan.
                    </div>
                @endforelse
            </div>

            @if($recentAchievements->isNotEmpty())
                <div class="mt-5 border-t border-slate-200/70 pt-4">
                    <p class="mb-2.5 text-xs font-bold tracking-wide text-[#475569] uppercase">Prestasi Terbaru</p>
                    <div class="space-y-2">
                        @foreach($recentAchievements as $ach)
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-4 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-[#0F2747]">{{ $ach->judul }}</p>
                                    <p class="truncate text-[11px] text-[#64748B]">{{ $ach->nama }} · {{ $ach->peringkat }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-[#0069A8]">{{ $ach->tahun }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <!-- Kolom Kanan: Kelengkapan Informasi Program Studi -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-5">
            <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Kelengkapan Informasi Prodi</h2>
            <p class="mt-0.5 text-xs text-[#64748B]">Akses cepat halaman pengelolaan Beranda &amp; Tentang Kami.</p>

            @php
                $adminShortcuts = [
                    [
                        'label' => 'Profil Prodi (Beranda)',
                        'value' => $profil?->akreditasi ? 'Akreditasi: ' . $profil->akreditasi : 'Belum diisi',
                        'ready' => ! empty($profil?->akreditasi) && ! empty($profil?->deskripsi),
                        'route' => route('panel.konten', ['tab' => 'profil']),
                        'icon' => 'compass',
                    ],
                    [
                        'label' => 'Sejarah Prodi',
                        'value' => ! empty($profil?->sejarah) ? 'Sudah terisi' : 'Belum diisi',
                        'ready' => ! empty($profil?->sejarah),
                        'route' => route('panel.tentang.sejarah'),
                        'icon' => 'history',
                    ],
                    [
                        'label' => 'Visi dan Misi',
                        'value' => ! empty($profil?->visi) ? count($profil?->misi ?? []) . ' poin misi' : 'Belum diisi',
                        'ready' => ! empty($profil?->visi) && ! empty($profil?->misi),
                        'route' => route('panel.tentang.visi-misi'),
                        'icon' => 'target',
                    ],
                    [
                        'label' => 'Detail Prodi',
                        'value' => $profil?->program ?: 'S1 Sistem Informasi',
                        'ready' => ! empty($profil?->email) && ! empty($profil?->alamat),
                        'route' => route('panel.tentang.detail'),
                        'icon' => 'building-2',
                    ],
                ];
            @endphp

            <div class="mt-4 space-y-2.5">
                @foreach($adminShortcuts as $sc)
                    <a href="{{ $sc['route'] }}"
                       class="group flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] group-hover:bg-white">
                                <i data-lucide="{{ $sc['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $sc['label'] }}</p>
                                <p class="truncate text-xs text-[#64748B]">{{ $sc['value'] }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $sc['ready'] ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#FFFBEB] text-[#92400E]' }}">
                            {{ $sc['ready'] ? 'Lengkap' : 'Lengkapi' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@else
                <div class="mt-5 space-y-2.5">
                    @foreach($activeFormsList as $af)
                        <div class="group flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_14px_28px_-20px_rgba(15,39,71,0.22)]">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="font-semibold tabular-nums text-[#0069A8]">{{ $af->code }}</span>
                                    @if($af->category?->nama_kategori)
                                        <span class="text-[#0F2747]/25" aria-hidden="true">·</span>
                                        <span class="truncate font-medium text-[#475569]">{{ $af->category->nama_kategori }}</span>
                                    @endif
                                    @if($af->isClosed())
                                        @if($af->status_preprocessing === 'siap')
                                            <span class="rounded-full bg-[#EAF3FD] px-2.5 py-0.5 text-[11px] font-semibold text-[#0069A8]">Siap dataset</span>
                                        @elseif($user->isAdmin())
    <!-- Banner Sapaan Administrator Prodi -->
    <section class="relative mb-6 overflow-hidden rounded-[28px] bg-[linear-gradient(122deg,#163E7A_0%,#1C5C9E_54%,#266EB3_100%)] px-6 py-6 text-white shadow-[0_20px_42px_-26px_rgba(22,62,122,0.42)] sm:px-8 sm:py-7 lg:px-9 lg:py-8">
        <div class="pointer-events-none absolute -top-20 -right-16 h-60 w-60 rounded-full bg-[#38BDF8]/18 blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold tabular-nums text-[#BAE6FD]">
                    <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>{{ now()->locale('id')->translatedFormat('d M Y · H:i') }} WIB</span>
                </p>
                <h1 class="mt-3 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px]">
                    Halo, {{ $user->name }}!
                </h1>
                <p class="mt-2 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-sm">
                    Siap mengelola pengguna portal, konten halaman Beranda, serta informasi Tentang Kami Program Studi hari ini.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('panel.pengguna') }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-5 text-xs font-bold text-[#0F2747] transition hover:bg-[#E0F2FE]">
                        <i data-lucide="users" class="h-4 w-4 text-[#0069A8]" aria-hidden="true"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'profil']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="compass" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Profil Prodi</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="newspaper" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Berita &amp; Prestasi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Kartu Ringkasan Admin -->
    <section aria-label="Ringkasan portal admin" class="rounded-[28px] bg-[#F5F9FE] p-2.5">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('panel.pengguna') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Produsen Data</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="users" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $produsenCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $activeProdusenCount }} aktif · {{ $adminCount }} admin</p>
            </a>

            <a href="{{ route('panel.tentang.dosen') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Dosen Tetap</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $lecturersCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Tampil di Beranda &amp; Tentang Kami</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Berita &amp; Prestasi</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#ECFDF5] text-[#047857] transition-colors group-hover:bg-white">
                        <i data-lucide="newspaper" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $newsCount + $achievementsCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $newsCount }} berita · {{ $achievementsCount }} prestasi</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'kurikulum']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Mata Kuliah Kurikulum</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8] transition-colors group-hover:bg-white">
                        <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $coursesCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Struktur kurikulum terdaftar</p>
            </a>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Kiri: Berita & Prestasi Terbaru -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Berita &amp; Prestasi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[#64748B]">Publikasi terbaru yang tampil di halaman Beranda.</p>
                </div>
                <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                   class="inline-flex items-center gap-1 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:bg-[#EAF3FD]">
                    <span>Kelola semua</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse($recentNews as $item)
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="group flex items-center gap-3.5 rounded-2xl bg-white p-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-12 w-16 shrink-0 rounded-xl border border-slate-200 object-cover" />
                        @else
                            <span class="grid h-12 w-16 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                                <i data-lucide="newspaper" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-sky-100/80 px-1.5 py-0.5 text-[10px] font-bold text-[#0069A8]">{{ $item->badge }}</span>
                                <span class="text-[11px] text-[#64748B]">{{ $item->date_label }}</span>
                            </div>
                            <p class="mt-1 truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $item->title }}</p>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl bg-white p-6 text-center text-sm text-[#64748B]">
                        Belum ada berita yang ditambahkan.
                    </div>
                @endforelse
            </div>

            @if($recentAchievements->isNotEmpty())
                <div class="mt-5 border-t border-slate-200/70 pt-4">
                    <p class="mb-2.5 text-xs font-bold tracking-wide text-[#475569] uppercase">Prestasi Terbaru</p>
                    <div class="space-y-2">
                        @foreach($recentAchievements as $ach)
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-4 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-[#0F2747]">{{ $ach->judul }}</p>
                                    <p class="truncate text-[11px] text-[#64748B]">{{ $ach->nama }} · {{ $ach->peringkat }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-[#0069A8]">{{ $ach->tahun }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <!-- Kolom Kanan: Kelengkapan Informasi Program Studi -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-5">
            <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Kelengkapan Informasi Prodi</h2>
            <p class="mt-0.5 text-xs text-[#64748B]">Akses cepat halaman pengelolaan Beranda &amp; Tentang Kami.</p>

            @php
                $adminShortcuts = [
                    [
                        'label' => 'Profil Prodi (Beranda)',
                        'value' => $profil?->akreditasi ? 'Akreditasi: ' . $profil->akreditasi : 'Belum diisi',
                        'ready' => ! empty($profil?->akreditasi) && ! empty($profil?->deskripsi),
                        'route' => route('panel.konten', ['tab' => 'profil']),
                        'icon' => 'compass',
                    ],
                    [
                        'label' => 'Sejarah Prodi',
                        'value' => ! empty($profil?->sejarah) ? 'Sudah terisi' : 'Belum diisi',
                        'ready' => ! empty($profil?->sejarah),
                        'route' => route('panel.tentang.sejarah'),
                        'icon' => 'history',
                    ],
                    [
                        'label' => 'Visi dan Misi',
                        'value' => ! empty($profil?->visi) ? count($profil?->misi ?? []) . ' poin misi' : 'Belum diisi',
                        'ready' => ! empty($profil?->visi) && ! empty($profil?->misi),
                        'route' => route('panel.tentang.visi-misi'),
                        'icon' => 'target',
                    ],
                    [
                        'label' => 'Detail Prodi',
                        'value' => $profil?->program ?: 'S1 Sistem Informasi',
                        'ready' => ! empty($profil?->email) && ! empty($profil?->alamat),
                        'route' => route('panel.tentang.detail'),
                        'icon' => 'building-2',
                    ],
                ];
            @endphp

            <div class="mt-4 space-y-2.5">
                @foreach($adminShortcuts as $sc)
                    <a href="{{ $sc['route'] }}"
                       class="group flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] group-hover:bg-white">
                                <i data-lucide="{{ $sc['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $sc['label'] }}</p>
                                <p class="truncate text-xs text-[#64748B]">{{ $sc['value'] }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $sc['ready'] ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#FFFBEB] text-[#92400E]' }}">
                            {{ $sc['ready'] ? 'Lengkap' : 'Lengkapi' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@else
                                            <span class="rounded-full bg-[#F1F5F9] px-2.5 py-0.5 text-[11px] font-semibold text-[#475569]">Ditutup</span>
                                        @endif
                                    @elseif($user->isAdmin())
    <!-- Banner Sapaan Administrator Prodi -->
    <section class="relative mb-6 overflow-hidden rounded-[28px] bg-[linear-gradient(122deg,#163E7A_0%,#1C5C9E_54%,#266EB3_100%)] px-6 py-6 text-white shadow-[0_20px_42px_-26px_rgba(22,62,122,0.42)] sm:px-8 sm:py-7 lg:px-9 lg:py-8">
        <div class="pointer-events-none absolute -top-20 -right-16 h-60 w-60 rounded-full bg-[#38BDF8]/18 blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold tabular-nums text-[#BAE6FD]">
                    <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>{{ now()->locale('id')->translatedFormat('d M Y · H:i') }} WIB</span>
                </p>
                <h1 class="mt-3 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px]">
                    Halo, {{ $user->name }}!
                </h1>
                <p class="mt-2 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-sm">
                    Siap mengelola pengguna portal, konten halaman Beranda, serta informasi Tentang Kami Program Studi hari ini.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('panel.pengguna') }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-5 text-xs font-bold text-[#0F2747] transition hover:bg-[#E0F2FE]">
                        <i data-lucide="users" class="h-4 w-4 text-[#0069A8]" aria-hidden="true"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'profil']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="compass" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Profil Prodi</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="newspaper" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Berita &amp; Prestasi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Kartu Ringkasan Admin -->
    <section aria-label="Ringkasan portal admin" class="rounded-[28px] bg-[#F5F9FE] p-2.5">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('panel.pengguna') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Produsen Data</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="users" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $produsenCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $activeProdusenCount }} aktif · {{ $adminCount }} admin</p>
            </a>

            <a href="{{ route('panel.tentang.dosen') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Dosen Tetap</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $lecturersCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Tampil di Beranda &amp; Tentang Kami</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Berita &amp; Prestasi</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#ECFDF5] text-[#047857] transition-colors group-hover:bg-white">
                        <i data-lucide="newspaper" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $newsCount + $achievementsCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $newsCount }} berita · {{ $achievementsCount }} prestasi</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'kurikulum']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Mata Kuliah Kurikulum</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8] transition-colors group-hover:bg-white">
                        <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $coursesCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Struktur kurikulum terdaftar</p>
            </a>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Kiri: Berita & Prestasi Terbaru -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Berita &amp; Prestasi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[#64748B]">Publikasi terbaru yang tampil di halaman Beranda.</p>
                </div>
                <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                   class="inline-flex items-center gap-1 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:bg-[#EAF3FD]">
                    <span>Kelola semua</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse($recentNews as $item)
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="group flex items-center gap-3.5 rounded-2xl bg-white p-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-12 w-16 shrink-0 rounded-xl border border-slate-200 object-cover" />
                        @else
                            <span class="grid h-12 w-16 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                                <i data-lucide="newspaper" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-sky-100/80 px-1.5 py-0.5 text-[10px] font-bold text-[#0069A8]">{{ $item->badge }}</span>
                                <span class="text-[11px] text-[#64748B]">{{ $item->date_label }}</span>
                            </div>
                            <p class="mt-1 truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $item->title }}</p>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl bg-white p-6 text-center text-sm text-[#64748B]">
                        Belum ada berita yang ditambahkan.
                    </div>
                @endforelse
            </div>

            @if($recentAchievements->isNotEmpty())
                <div class="mt-5 border-t border-slate-200/70 pt-4">
                    <p class="mb-2.5 text-xs font-bold tracking-wide text-[#475569] uppercase">Prestasi Terbaru</p>
                    <div class="space-y-2">
                        @foreach($recentAchievements as $ach)
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-4 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-[#0F2747]">{{ $ach->judul }}</p>
                                    <p class="truncate text-[11px] text-[#64748B]">{{ $ach->nama }} · {{ $ach->peringkat }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-[#0069A8]">{{ $ach->tahun }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <!-- Kolom Kanan: Kelengkapan Informasi Program Studi -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-5">
            <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Kelengkapan Informasi Prodi</h2>
            <p class="mt-0.5 text-xs text-[#64748B]">Akses cepat halaman pengelolaan Beranda &amp; Tentang Kami.</p>

            @php
                $adminShortcuts = [
                    [
                        'label' => 'Profil Prodi (Beranda)',
                        'value' => $profil?->akreditasi ? 'Akreditasi: ' . $profil->akreditasi : 'Belum diisi',
                        'ready' => ! empty($profil?->akreditasi) && ! empty($profil?->deskripsi),
                        'route' => route('panel.konten', ['tab' => 'profil']),
                        'icon' => 'compass',
                    ],
                    [
                        'label' => 'Sejarah Prodi',
                        'value' => ! empty($profil?->sejarah) ? 'Sudah terisi' : 'Belum diisi',
                        'ready' => ! empty($profil?->sejarah),
                        'route' => route('panel.tentang.sejarah'),
                        'icon' => 'history',
                    ],
                    [
                        'label' => 'Visi dan Misi',
                        'value' => ! empty($profil?->visi) ? count($profil?->misi ?? []) . ' poin misi' : 'Belum diisi',
                        'ready' => ! empty($profil?->visi) && ! empty($profil?->misi),
                        'route' => route('panel.tentang.visi-misi'),
                        'icon' => 'target',
                    ],
                    [
                        'label' => 'Detail Prodi',
                        'value' => $profil?->program ?: 'S1 Sistem Informasi',
                        'ready' => ! empty($profil?->email) && ! empty($profil?->alamat),
                        'route' => route('panel.tentang.detail'),
                        'icon' => 'building-2',
                    ],
                ];
            @endphp

            <div class="mt-4 space-y-2.5">
                @foreach($adminShortcuts as $sc)
                    <a href="{{ $sc['route'] }}"
                       class="group flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] group-hover:bg-white">
                                <i data-lucide="{{ $sc['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $sc['label'] }}</p>
                                <p class="truncate text-xs text-[#64748B]">{{ $sc['value'] }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $sc['ready'] ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#FFFBEB] text-[#92400E]' }}">
                            {{ $sc['ready'] ? 'Lengkap' : 'Lengkapi' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#ECFDF5] px-2.5 py-0.5 text-[11px] font-semibold text-[#047857]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#059669]" aria-hidden="true"></span>
                                            Dibuka
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-1.5 truncate text-[15px] font-bold text-[#0F2747]">{{ $af->title }}</p>
                                <p class="mt-0.5 flex flex-wrap items-center gap-x-2 text-xs tabular-nums text-[#475569]">
                                    <span>{{ $af->submissions_count }} respons</span>
                                    @if(($af->raw_submissions_count ?? 0) > 0)
                                        <span class="text-[#0F2747]/25" aria-hidden="true">·</span>
                                        <span class="font-semibold text-[#92400E]">{{ $af->raw_submissions_count }} menunggu validasi</span>
                                    @elseif($user->isAdmin())
    <!-- Banner Sapaan Administrator Prodi -->
    <section class="relative mb-6 overflow-hidden rounded-[28px] bg-[linear-gradient(122deg,#163E7A_0%,#1C5C9E_54%,#266EB3_100%)] px-6 py-6 text-white shadow-[0_20px_42px_-26px_rgba(22,62,122,0.42)] sm:px-8 sm:py-7 lg:px-9 lg:py-8">
        <div class="pointer-events-none absolute -top-20 -right-16 h-60 w-60 rounded-full bg-[#38BDF8]/18 blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold tabular-nums text-[#BAE6FD]">
                    <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>{{ now()->locale('id')->translatedFormat('d M Y · H:i') }} WIB</span>
                </p>
                <h1 class="mt-3 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px]">
                    Halo, {{ $user->name }}!
                </h1>
                <p class="mt-2 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-sm">
                    Siap mengelola pengguna portal, konten halaman Beranda, serta informasi Tentang Kami Program Studi hari ini.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('panel.pengguna') }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-5 text-xs font-bold text-[#0F2747] transition hover:bg-[#E0F2FE]">
                        <i data-lucide="users" class="h-4 w-4 text-[#0069A8]" aria-hidden="true"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'profil']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="compass" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Profil Prodi</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="newspaper" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Berita &amp; Prestasi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Kartu Ringkasan Admin -->
    <section aria-label="Ringkasan portal admin" class="rounded-[28px] bg-[#F5F9FE] p-2.5">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('panel.pengguna') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Produsen Data</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="users" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $produsenCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $activeProdusenCount }} aktif · {{ $adminCount }} admin</p>
            </a>

            <a href="{{ route('panel.tentang.dosen') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Dosen Tetap</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $lecturersCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Tampil di Beranda &amp; Tentang Kami</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Berita &amp; Prestasi</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#ECFDF5] text-[#047857] transition-colors group-hover:bg-white">
                        <i data-lucide="newspaper" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $newsCount + $achievementsCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $newsCount }} berita · {{ $achievementsCount }} prestasi</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'kurikulum']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Mata Kuliah Kurikulum</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8] transition-colors group-hover:bg-white">
                        <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $coursesCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Struktur kurikulum terdaftar</p>
            </a>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Kiri: Berita & Prestasi Terbaru -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Berita &amp; Prestasi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[#64748B]">Publikasi terbaru yang tampil di halaman Beranda.</p>
                </div>
                <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                   class="inline-flex items-center gap-1 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:bg-[#EAF3FD]">
                    <span>Kelola semua</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse($recentNews as $item)
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="group flex items-center gap-3.5 rounded-2xl bg-white p-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-12 w-16 shrink-0 rounded-xl border border-slate-200 object-cover" />
                        @else
                            <span class="grid h-12 w-16 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                                <i data-lucide="newspaper" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-sky-100/80 px-1.5 py-0.5 text-[10px] font-bold text-[#0069A8]">{{ $item->badge }}</span>
                                <span class="text-[11px] text-[#64748B]">{{ $item->date_label }}</span>
                            </div>
                            <p class="mt-1 truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $item->title }}</p>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl bg-white p-6 text-center text-sm text-[#64748B]">
                        Belum ada berita yang ditambahkan.
                    </div>
                @endforelse
            </div>

            @if($recentAchievements->isNotEmpty())
                <div class="mt-5 border-t border-slate-200/70 pt-4">
                    <p class="mb-2.5 text-xs font-bold tracking-wide text-[#475569] uppercase">Prestasi Terbaru</p>
                    <div class="space-y-2">
                        @foreach($recentAchievements as $ach)
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-4 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-[#0F2747]">{{ $ach->judul }}</p>
                                    <p class="truncate text-[11px] text-[#64748B]">{{ $ach->nama }} · {{ $ach->peringkat }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-[#0069A8]">{{ $ach->tahun }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <!-- Kolom Kanan: Kelengkapan Informasi Program Studi -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-5">
            <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Kelengkapan Informasi Prodi</h2>
            <p class="mt-0.5 text-xs text-[#64748B]">Akses cepat halaman pengelolaan Beranda &amp; Tentang Kami.</p>

            @php
                $adminShortcuts = [
                    [
                        'label' => 'Profil Prodi (Beranda)',
                        'value' => $profil?->akreditasi ? 'Akreditasi: ' . $profil->akreditasi : 'Belum diisi',
                        'ready' => ! empty($profil?->akreditasi) && ! empty($profil?->deskripsi),
                        'route' => route('panel.konten', ['tab' => 'profil']),
                        'icon' => 'compass',
                    ],
                    [
                        'label' => 'Sejarah Prodi',
                        'value' => ! empty($profil?->sejarah) ? 'Sudah terisi' : 'Belum diisi',
                        'ready' => ! empty($profil?->sejarah),
                        'route' => route('panel.tentang.sejarah'),
                        'icon' => 'history',
                    ],
                    [
                        'label' => 'Visi dan Misi',
                        'value' => ! empty($profil?->visi) ? count($profil?->misi ?? []) . ' poin misi' : 'Belum diisi',
                        'ready' => ! empty($profil?->visi) && ! empty($profil?->misi),
                        'route' => route('panel.tentang.visi-misi'),
                        'icon' => 'target',
                    ],
                    [
                        'label' => 'Detail Prodi',
                        'value' => $profil?->program ?: 'S1 Sistem Informasi',
                        'ready' => ! empty($profil?->email) && ! empty($profil?->alamat),
                        'route' => route('panel.tentang.detail'),
                        'icon' => 'building-2',
                    ],
                ];
            @endphp

            <div class="mt-4 space-y-2.5">
                @foreach($adminShortcuts as $sc)
                    <a href="{{ $sc['route'] }}"
                       class="group flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] group-hover:bg-white">
                                <i data-lucide="{{ $sc['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $sc['label'] }}</p>
                                <p class="truncate text-xs text-[#64748B]">{{ $sc['value'] }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $sc['ready'] ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#FFFBEB] text-[#92400E]' }}">
                            {{ $sc['ready'] ? 'Lengkap' : 'Lengkapi' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@elseif(($af->valid_submissions_count ?? 0) > 0)
                                        <span class="text-[#0F2747]/25" aria-hidden="true">·</span>
                                        <span class="font-semibold text-[#047857]">{{ $af->valid_submissions_count }} valid</span>
                                    @endif
                                </p>
                            </div>

                            @if($af->isClosed())
                                <a href="{{ route('panel.preprocessing.show', $af->code) }}"
                                   class="inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-full bg-[#E5F1FC] px-4 text-xs font-semibold text-[#005A91] transition-colors hover:bg-[#0069A8] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                    Pre-processing
                                </a>
                            @elseif($user->isAdmin())
    <!-- Banner Sapaan Administrator Prodi -->
    <section class="relative mb-6 overflow-hidden rounded-[28px] bg-[linear-gradient(122deg,#163E7A_0%,#1C5C9E_54%,#266EB3_100%)] px-6 py-6 text-white shadow-[0_20px_42px_-26px_rgba(22,62,122,0.42)] sm:px-8 sm:py-7 lg:px-9 lg:py-8">
        <div class="pointer-events-none absolute -top-20 -right-16 h-60 w-60 rounded-full bg-[#38BDF8]/18 blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold tabular-nums text-[#BAE6FD]">
                    <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>{{ now()->locale('id')->translatedFormat('d M Y · H:i') }} WIB</span>
                </p>
                <h1 class="mt-3 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px]">
                    Halo, {{ $user->name }}!
                </h1>
                <p class="mt-2 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-sm">
                    Siap mengelola pengguna portal, konten halaman Beranda, serta informasi Tentang Kami Program Studi hari ini.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('panel.pengguna') }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-5 text-xs font-bold text-[#0F2747] transition hover:bg-[#E0F2FE]">
                        <i data-lucide="users" class="h-4 w-4 text-[#0069A8]" aria-hidden="true"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'profil']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="compass" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Profil Prodi</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="newspaper" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Berita &amp; Prestasi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Kartu Ringkasan Admin -->
    <section aria-label="Ringkasan portal admin" class="rounded-[28px] bg-[#F5F9FE] p-2.5">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('panel.pengguna') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Produsen Data</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="users" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $produsenCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $activeProdusenCount }} aktif · {{ $adminCount }} admin</p>
            </a>

            <a href="{{ route('panel.tentang.dosen') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Dosen Tetap</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $lecturersCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Tampil di Beranda &amp; Tentang Kami</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Berita &amp; Prestasi</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#ECFDF5] text-[#047857] transition-colors group-hover:bg-white">
                        <i data-lucide="newspaper" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $newsCount + $achievementsCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $newsCount }} berita · {{ $achievementsCount }} prestasi</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'kurikulum']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Mata Kuliah Kurikulum</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8] transition-colors group-hover:bg-white">
                        <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $coursesCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Struktur kurikulum terdaftar</p>
            </a>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Kiri: Berita & Prestasi Terbaru -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Berita &amp; Prestasi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[#64748B]">Publikasi terbaru yang tampil di halaman Beranda.</p>
                </div>
                <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                   class="inline-flex items-center gap-1 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:bg-[#EAF3FD]">
                    <span>Kelola semua</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse($recentNews as $item)
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="group flex items-center gap-3.5 rounded-2xl bg-white p-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-12 w-16 shrink-0 rounded-xl border border-slate-200 object-cover" />
                        @else
                            <span class="grid h-12 w-16 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                                <i data-lucide="newspaper" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-sky-100/80 px-1.5 py-0.5 text-[10px] font-bold text-[#0069A8]">{{ $item->badge }}</span>
                                <span class="text-[11px] text-[#64748B]">{{ $item->date_label }}</span>
                            </div>
                            <p class="mt-1 truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $item->title }}</p>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl bg-white p-6 text-center text-sm text-[#64748B]">
                        Belum ada berita yang ditambahkan.
                    </div>
                @endforelse
            </div>

            @if($recentAchievements->isNotEmpty())
                <div class="mt-5 border-t border-slate-200/70 pt-4">
                    <p class="mb-2.5 text-xs font-bold tracking-wide text-[#475569] uppercase">Prestasi Terbaru</p>
                    <div class="space-y-2">
                        @foreach($recentAchievements as $ach)
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-4 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-[#0F2747]">{{ $ach->judul }}</p>
                                    <p class="truncate text-[11px] text-[#64748B]">{{ $ach->nama }} · {{ $ach->peringkat }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-[#0069A8]">{{ $ach->tahun }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <!-- Kolom Kanan: Kelengkapan Informasi Program Studi -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-5">
            <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Kelengkapan Informasi Prodi</h2>
            <p class="mt-0.5 text-xs text-[#64748B]">Akses cepat halaman pengelolaan Beranda &amp; Tentang Kami.</p>

            @php
                $adminShortcuts = [
                    [
                        'label' => 'Profil Prodi (Beranda)',
                        'value' => $profil?->akreditasi ? 'Akreditasi: ' . $profil->akreditasi : 'Belum diisi',
                        'ready' => ! empty($profil?->akreditasi) && ! empty($profil?->deskripsi),
                        'route' => route('panel.konten', ['tab' => 'profil']),
                        'icon' => 'compass',
                    ],
                    [
                        'label' => 'Sejarah Prodi',
                        'value' => ! empty($profil?->sejarah) ? 'Sudah terisi' : 'Belum diisi',
                        'ready' => ! empty($profil?->sejarah),
                        'route' => route('panel.tentang.sejarah'),
                        'icon' => 'history',
                    ],
                    [
                        'label' => 'Visi dan Misi',
                        'value' => ! empty($profil?->visi) ? count($profil?->misi ?? []) . ' poin misi' : 'Belum diisi',
                        'ready' => ! empty($profil?->visi) && ! empty($profil?->misi),
                        'route' => route('panel.tentang.visi-misi'),
                        'icon' => 'target',
                    ],
                    [
                        'label' => 'Detail Prodi',
                        'value' => $profil?->program ?: 'S1 Sistem Informasi',
                        'ready' => ! empty($profil?->email) && ! empty($profil?->alamat),
                        'route' => route('panel.tentang.detail'),
                        'icon' => 'building-2',
                    ],
                ];
            @endphp

            <div class="mt-4 space-y-2.5">
                @foreach($adminShortcuts as $sc)
                    <a href="{{ $sc['route'] }}"
                       class="group flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] group-hover:bg-white">
                                <i data-lucide="{{ $sc['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $sc['label'] }}</p>
                                <p class="truncate text-xs text-[#64748B]">{{ $sc['value'] }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $sc['ready'] ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#FFFBEB] text-[#92400E]' }}">
                            {{ $sc['ready'] ? 'Lengkap' : 'Lengkapi' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@else
                                <a href="{{ route('panel.formulir.edit', $af->code) }}"
                                   class="inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-full bg-[#F5F9FE] px-4 text-xs font-semibold text-[#334155] transition-colors hover:bg-[#E5F1FC] hover:text-[#005A91] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                    Kelola
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Kolom Kanan: Prioritas Permohonan, Kesehatan Data & Respons Terbaru -->
        <div class="space-y-6">
            @if($pendingRequests->isNotEmpty())
                <section class="rounded-[28px] bg-[#FFFBEB] p-6">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm font-bold text-[#0F2747]">Permohonan Menunggu</h2>
                            <span class="rounded-full bg-white px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#92400E]">{{ $pendingRequestsCount }}</span>
                        </div>
                        <a href="{{ route('panel.permohonan') }}" class="text-xs font-semibold text-[#92400E] transition-colors hover:text-[#0F2747]">
                            Tinjau semua
                        </a>
                    </div>
                    <div class="mt-3.5 space-y-2">
                        @foreach($pendingRequests as $req)
                            <a href="{{ route('panel.permohonan') }}"
                               class="flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3 text-xs shadow-[0_1px_2px_rgba(146,64,14,0.06)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#FEF3C7]/45 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-[#0F2747]">{{ $req->nama }}</p>
                                    <p class="mt-0.5 truncate text-[#475569]">{{ $req->dataset?->judul ?? 'Dataset' }}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-[#FFFBEB] px-2.5 py-0.5 text-[11px] font-semibold text-[#92400E]">Menunggu</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Kualitas Validasi (Saat Ada Data) / Alur Mulai Cepat (Saat Kosong) -->
            <section class="rounded-[28px] bg-[#F5F9FE] p-6">
                @if($submissionsCount > 0)
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-[#0F2747]">Kualitas Validasi Data</h2>
                        <span class="text-sm font-bold tabular-nums text-[#0069A8]">{{ $qualityHealthScore ?? 0 }}%</span>
                    </div>
                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-[#E2EDF8]">
                        <div class="h-full rounded-full bg-linear-to-r from-[#0069A8] to-[#38BDF8] transition-all duration-500"
                             style="width: {{ $qualityHealthScore ?? 0 }}%"></div>
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-2xl bg-white px-3 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                            <p class="text-base font-bold tabular-nums text-[#047857]">{{ $validSubmissionsCount }}</p>
                            <p class="mt-0.5 text-[11px] font-medium text-[#475569]">Valid</p>
                        </div>
                        <div class="rounded-2xl bg-white px-3 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                            <p class="text-base font-bold tabular-nums text-[#92400E]">{{ $rawSubmissionsCount }}</p>
                            <p class="mt-0.5 text-[11px] font-medium text-[#475569]">Menunggu</p>
                        </div>
                        <div class="rounded-2xl bg-white px-3 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                            <p class="text-base font-bold tabular-nums text-[#0F2747]">{{ $draftDatasetsCount }}</p>
                            <p class="mt-0.5 text-[11px] font-medium text-[#475569]">Draf Dataset</p>
                        </div>
                    </div>
                @elseif($user->isAdmin())
    <!-- Banner Sapaan Administrator Prodi -->
    <section class="relative mb-6 overflow-hidden rounded-[28px] bg-[linear-gradient(122deg,#163E7A_0%,#1C5C9E_54%,#266EB3_100%)] px-6 py-6 text-white shadow-[0_20px_42px_-26px_rgba(22,62,122,0.42)] sm:px-8 sm:py-7 lg:px-9 lg:py-8">
        <div class="pointer-events-none absolute -top-20 -right-16 h-60 w-60 rounded-full bg-[#38BDF8]/18 blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold tabular-nums text-[#BAE6FD]">
                    <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>{{ now()->locale('id')->translatedFormat('d M Y · H:i') }} WIB</span>
                </p>
                <h1 class="mt-3 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px]">
                    Halo, {{ $user->name }}!
                </h1>
                <p class="mt-2 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-sm">
                    Siap mengelola pengguna portal, konten halaman Beranda, serta informasi Tentang Kami Program Studi hari ini.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('panel.pengguna') }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-5 text-xs font-bold text-[#0F2747] transition hover:bg-[#E0F2FE]">
                        <i data-lucide="users" class="h-4 w-4 text-[#0069A8]" aria-hidden="true"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'profil']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="compass" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Profil Prodi</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="newspaper" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Berita &amp; Prestasi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Kartu Ringkasan Admin -->
    <section aria-label="Ringkasan portal admin" class="rounded-[28px] bg-[#F5F9FE] p-2.5">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('panel.pengguna') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Produsen Data</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="users" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $produsenCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $activeProdusenCount }} aktif · {{ $adminCount }} admin</p>
            </a>

            <a href="{{ route('panel.tentang.dosen') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Dosen Tetap</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $lecturersCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Tampil di Beranda &amp; Tentang Kami</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Berita &amp; Prestasi</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#ECFDF5] text-[#047857] transition-colors group-hover:bg-white">
                        <i data-lucide="newspaper" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $newsCount + $achievementsCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $newsCount }} berita · {{ $achievementsCount }} prestasi</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'kurikulum']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Mata Kuliah Kurikulum</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8] transition-colors group-hover:bg-white">
                        <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $coursesCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Struktur kurikulum terdaftar</p>
            </a>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Kiri: Berita & Prestasi Terbaru -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Berita &amp; Prestasi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[#64748B]">Publikasi terbaru yang tampil di halaman Beranda.</p>
                </div>
                <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                   class="inline-flex items-center gap-1 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:bg-[#EAF3FD]">
                    <span>Kelola semua</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse($recentNews as $item)
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="group flex items-center gap-3.5 rounded-2xl bg-white p-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-12 w-16 shrink-0 rounded-xl border border-slate-200 object-cover" />
                        @else
                            <span class="grid h-12 w-16 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                                <i data-lucide="newspaper" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-sky-100/80 px-1.5 py-0.5 text-[10px] font-bold text-[#0069A8]">{{ $item->badge }}</span>
                                <span class="text-[11px] text-[#64748B]">{{ $item->date_label }}</span>
                            </div>
                            <p class="mt-1 truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $item->title }}</p>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl bg-white p-6 text-center text-sm text-[#64748B]">
                        Belum ada berita yang ditambahkan.
                    </div>
                @endforelse
            </div>

            @if($recentAchievements->isNotEmpty())
                <div class="mt-5 border-t border-slate-200/70 pt-4">
                    <p class="mb-2.5 text-xs font-bold tracking-wide text-[#475569] uppercase">Prestasi Terbaru</p>
                    <div class="space-y-2">
                        @foreach($recentAchievements as $ach)
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-4 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-[#0F2747]">{{ $ach->judul }}</p>
                                    <p class="truncate text-[11px] text-[#64748B]">{{ $ach->nama }} · {{ $ach->peringkat }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-[#0069A8]">{{ $ach->tahun }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <!-- Kolom Kanan: Kelengkapan Informasi Program Studi -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-5">
            <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Kelengkapan Informasi Prodi</h2>
            <p class="mt-0.5 text-xs text-[#64748B]">Akses cepat halaman pengelolaan Beranda &amp; Tentang Kami.</p>

            @php
                $adminShortcuts = [
                    [
                        'label' => 'Profil Prodi (Beranda)',
                        'value' => $profil?->akreditasi ? 'Akreditasi: ' . $profil->akreditasi : 'Belum diisi',
                        'ready' => ! empty($profil?->akreditasi) && ! empty($profil?->deskripsi),
                        'route' => route('panel.konten', ['tab' => 'profil']),
                        'icon' => 'compass',
                    ],
                    [
                        'label' => 'Sejarah Prodi',
                        'value' => ! empty($profil?->sejarah) ? 'Sudah terisi' : 'Belum diisi',
                        'ready' => ! empty($profil?->sejarah),
                        'route' => route('panel.tentang.sejarah'),
                        'icon' => 'history',
                    ],
                    [
                        'label' => 'Visi dan Misi',
                        'value' => ! empty($profil?->visi) ? count($profil?->misi ?? []) . ' poin misi' : 'Belum diisi',
                        'ready' => ! empty($profil?->visi) && ! empty($profil?->misi),
                        'route' => route('panel.tentang.visi-misi'),
                        'icon' => 'target',
                    ],
                    [
                        'label' => 'Detail Prodi',
                        'value' => $profil?->program ?: 'S1 Sistem Informasi',
                        'ready' => ! empty($profil?->email) && ! empty($profil?->alamat),
                        'route' => route('panel.tentang.detail'),
                        'icon' => 'building-2',
                    ],
                ];
            @endphp

            <div class="mt-4 space-y-2.5">
                @foreach($adminShortcuts as $sc)
                    <a href="{{ $sc['route'] }}"
                       class="group flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] group-hover:bg-white">
                                <i data-lucide="{{ $sc['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $sc['label'] }}</p>
                                <p class="truncate text-xs text-[#64748B]">{{ $sc['value'] }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $sc['ready'] ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#FFFBEB] text-[#92400E]' }}">
                            {{ $sc['ready'] ? 'Lengkap' : 'Lengkapi' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@else
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-[#0F2747]">Kesiapan Data Prodi</h2>
                        <span class="text-xs font-semibold tabular-nums text-[#0069A8]">{{ $categoriesCount }} kategori</span>
                    </div>
                    <p class="mt-1 text-xs leading-relaxed text-[#475569]">
                        Belum ada respons masuk. Buka formulir pengumpulan atau rapikan struktur kategori terlebih dahulu.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="{{ route('panel.kategori') }}"
                           class="inline-flex min-h-[38px] items-center rounded-full bg-white px-4 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:bg-[#0069A8] hover:text-white">
                            Kelola kategori
                        </a>
                        <a href="{{ route('panel.tautan') }}"
                           class="inline-flex min-h-[38px] items-center rounded-full bg-white px-4 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:bg-[#0069A8] hover:text-white">
                            Arsip data
                        </a>
                    </div>
                @endif
            </section>

            <!-- Respons Terbaru -->
            <section class="rounded-[28px] bg-[#F5F9FE] p-6">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-bold text-[#0F2747]">Respons Terbaru</h2>
                    <a href="{{ route('panel.riwayat') }}" class="text-xs font-semibold text-[#0069A8] transition-colors hover:text-[#0F2747]">
                        Lihat riwayat
                    </a>
                </div>
                @if($recentSubmissions->isEmpty())
                    <div class="mt-3.5 rounded-2xl bg-white px-4 py-7 text-center shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                        <p class="text-xs font-semibold text-[#0F2747]">Belum ada pengisian yang masuk</p>
                        <p class="mt-1 text-[11.5px] text-[#475569]">Kiriman terbaru akan muncul otomatis saat responden mengisi formulir aktif.</p>
                    </div>
                @elseif($user->isAdmin())
    <!-- Banner Sapaan Administrator Prodi -->
    <section class="relative mb-6 overflow-hidden rounded-[28px] bg-[linear-gradient(122deg,#163E7A_0%,#1C5C9E_54%,#266EB3_100%)] px-6 py-6 text-white shadow-[0_20px_42px_-26px_rgba(22,62,122,0.42)] sm:px-8 sm:py-7 lg:px-9 lg:py-8">
        <div class="pointer-events-none absolute -top-20 -right-16 h-60 w-60 rounded-full bg-[#38BDF8]/18 blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold tabular-nums text-[#BAE6FD]">
                    <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>{{ now()->locale('id')->translatedFormat('d M Y · H:i') }} WIB</span>
                </p>
                <h1 class="mt-3 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px]">
                    Halo, {{ $user->name }}!
                </h1>
                <p class="mt-2 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-sm">
                    Siap mengelola pengguna portal, konten halaman Beranda, serta informasi Tentang Kami Program Studi hari ini.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('panel.pengguna') }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-5 text-xs font-bold text-[#0F2747] transition hover:bg-[#E0F2FE]">
                        <i data-lucide="users" class="h-4 w-4 text-[#0069A8]" aria-hidden="true"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'profil']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="compass" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Profil Prodi</span>
                    </a>
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition hover:bg-white/22">
                        <i data-lucide="newspaper" class="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true"></i>
                        <span>Berita &amp; Prestasi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Kartu Ringkasan Admin -->
    <section aria-label="Ringkasan portal admin" class="rounded-[28px] bg-[#F5F9FE] p-2.5">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('panel.pengguna') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Produsen Data</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="users" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $produsenCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $activeProdusenCount }} aktif · {{ $adminCount }} admin</p>
            </a>

            <a href="{{ route('panel.tentang.dosen') }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Dosen Tetap</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] transition-colors group-hover:bg-white">
                        <i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $lecturersCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Tampil di Beranda &amp; Tentang Kami</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Berita &amp; Prestasi</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#ECFDF5] text-[#047857] transition-colors group-hover:bg-white">
                        <i data-lucide="newspaper" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $newsCount + $achievementsCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">{{ $newsCount }} berita · {{ $achievementsCount }} prestasi</p>
            </a>

            <a href="{{ route('panel.konten', ['tab' => 'kurikulum']) }}"
               class="group flex flex-col justify-between rounded-[22px] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#475569]">Mata Kuliah Kurikulum</span>
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8] transition-colors group-hover:bg-white">
                        <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $coursesCount }}</p>
                <p class="mt-1.5 text-xs font-medium text-[#64748B]">Struktur kurikulum terdaftar</p>
            </a>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Kiri: Berita & Prestasi Terbaru -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Berita &amp; Prestasi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[#64748B]">Publikasi terbaru yang tampil di halaman Beranda.</p>
                </div>
                <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                   class="inline-flex items-center gap-1 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:bg-[#EAF3FD]">
                    <span>Kelola semua</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse($recentNews as $item)
                    <a href="{{ route('panel.konten', ['tab' => 'berita']) }}"
                       class="group flex items-center gap-3.5 rounded-2xl bg-white p-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-12 w-16 shrink-0 rounded-xl border border-slate-200 object-cover" />
                        @else
                            <span class="grid h-12 w-16 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                                <i data-lucide="newspaper" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-sky-100/80 px-1.5 py-0.5 text-[10px] font-bold text-[#0069A8]">{{ $item->badge }}</span>
                                <span class="text-[11px] text-[#64748B]">{{ $item->date_label }}</span>
                            </div>
                            <p class="mt-1 truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $item->title }}</p>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl bg-white p-6 text-center text-sm text-[#64748B]">
                        Belum ada berita yang ditambahkan.
                    </div>
                @endforelse
            </div>

            @if($recentAchievements->isNotEmpty())
                <div class="mt-5 border-t border-slate-200/70 pt-4">
                    <p class="mb-2.5 text-xs font-bold tracking-wide text-[#475569] uppercase">Prestasi Terbaru</p>
                    <div class="space-y-2">
                        @foreach($recentAchievements as $ach)
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-4 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-[#0F2747]">{{ $ach->judul }}</p>
                                    <p class="truncate text-[11px] text-[#64748B]">{{ $ach->nama }} · {{ $ach->peringkat }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-[#0069A8]">{{ $ach->tahun }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <!-- Kolom Kanan: Kelengkapan Informasi Program Studi -->
        <section class="rounded-[28px] bg-[#F5F9FE] p-6 lg:col-span-5">
            <h2 class="text-base font-bold tracking-tight text-[#0F2747]">Kelengkapan Informasi Prodi</h2>
            <p class="mt-0.5 text-xs text-[#64748B]">Akses cepat halaman pengelolaan Beranda &amp; Tentang Kami.</p>

            @php
                $adminShortcuts = [
                    [
                        'label' => 'Profil Prodi (Beranda)',
                        'value' => $profil?->akreditasi ? 'Akreditasi: ' . $profil->akreditasi : 'Belum diisi',
                        'ready' => ! empty($profil?->akreditasi) && ! empty($profil?->deskripsi),
                        'route' => route('panel.konten', ['tab' => 'profil']),
                        'icon' => 'compass',
                    ],
                    [
                        'label' => 'Sejarah Prodi',
                        'value' => ! empty($profil?->sejarah) ? 'Sudah terisi' : 'Belum diisi',
                        'ready' => ! empty($profil?->sejarah),
                        'route' => route('panel.tentang.sejarah'),
                        'icon' => 'history',
                    ],
                    [
                        'label' => 'Visi dan Misi',
                        'value' => ! empty($profil?->visi) ? count($profil?->misi ?? []) . ' poin misi' : 'Belum diisi',
                        'ready' => ! empty($profil?->visi) && ! empty($profil?->misi),
                        'route' => route('panel.tentang.visi-misi'),
                        'icon' => 'target',
                    ],
                    [
                        'label' => 'Detail Prodi',
                        'value' => $profil?->program ?: 'S1 Sistem Informasi',
                        'ready' => ! empty($profil?->email) && ! empty($profil?->alamat),
                        'route' => route('panel.tentang.detail'),
                        'icon' => 'building-2',
                    ],
                ];
            @endphp

            <div class="mt-4 space-y-2.5">
                @foreach($adminShortcuts as $sc)
                    <a href="{{ $sc['route'] }}"
                       class="group flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.05)] transition hover:-translate-y-0.5 hover:bg-[#EAF3FD]">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8] group-hover:bg-white">
                                <i data-lucide="{{ $sc['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0F2747] group-hover:text-[#0069A8]">{{ $sc['label'] }}</p>
                                <p class="truncate text-xs text-[#64748B]">{{ $sc['value'] }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $sc['ready'] ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#FFFBEB] text-[#92400E]' }}">
                            {{ $sc['ready'] ? 'Lengkap' : 'Lengkapi' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@else
                    <div class="mt-3.5 space-y-2">
                        @foreach($recentSubmissions->take(5) as $sub)
                            @php
                                $subFormClosed = $sub->dataForm?->isClosed() ?? false;
                                $subUrl = ($subFormClosed && $sub->dataForm)
                                    ? route('panel.preprocessing.show', $sub->dataForm->code)
                                    : route('panel.riwayat');
                                $statusCls = $sub->status_validasi === 'valid'
                                    ? 'bg-[#ECFDF5] text-[#047857]'
                                    : ($sub->status_validasi === 'ditolak' ? 'bg-[#FEF2F2] text-[#B91C1C]' : 'bg-[#FFFBEB] text-[#92400E]');
                            @endphp
                            <a href="{{ $subUrl }}"
                               class="flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3 shadow-[0_1px_2px_rgba(15,39,71,0.04)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EAF3FD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[13px] font-bold text-[#0F2747]">{{ $sub->dataForm?->title ?? 'Formulir' }}</p>
                                    <p class="mt-0.5 truncate text-[11.5px] text-[#475569]">
                                        {{ $sub->user?->name ?? 'Responden' }} · {{ $sub->waktu_pengisian?->copy()->locale('id')->diffForHumans() ?? 'Baru saja' }}
                                    </p>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $statusCls }}">
                                    {{ $sub->validationLabel() }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endif
@endsection
