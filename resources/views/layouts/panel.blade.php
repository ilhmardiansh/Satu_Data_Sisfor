@extends('layouts.app')

@section('hideFooter', true)
@section('hideTopNavLinks', true)

@section('content')
@php
    $user = auth()->user();
    $role = $user->role;

    if ($user->isProdusen()) {
        $navGroups = [
            [
                'label' => 'Menu',
                'items' => [
                    ['route' => 'panel.ringkasan', 'pattern' => 'panel.ringkasan', 'label' => 'Ringkasan', 'icon' => 'layout-dashboard', 'roles' => ['produsen']],
                    ['route' => 'panel.isi', 'pattern' => 'panel.isi*', 'label' => 'Isi Formulir', 'icon' => 'file-pen', 'roles' => ['produsen']],
                    ['route' => 'panel.riwayat', 'pattern' => 'panel.riwayat*', 'label' => 'Riwayat Pengisian', 'icon' => 'history', 'roles' => ['produsen']],
                ],
            ],
        ];
    } elseif ($user->isAdmin()) {
        $currentKontenTab = request()->query('tab', 'profil');
        if ($currentKontenTab === 'prestasi') {
            $currentKontenTab = 'berita';
        }

        $navGroups = [
            [
                'label' => 'Menu',
                'items' => [
                    ['route' => 'panel.ringkasan', 'pattern' => 'panel.ringkasan', 'label' => 'Ringkasan', 'icon' => 'layout-dashboard', 'roles' => ['admin']],
                ],
            ],
            [
                'label' => 'Administrasi',
                'items' => [
                    ['route' => 'panel.pengguna', 'pattern' => 'panel.pengguna*', 'label' => 'Pengguna & Peran', 'icon' => 'users', 'roles' => ['admin']],
                ],
            ],
            [
                'label' => 'Beranda',
                'items' => [
                    ['route' => 'panel.konten', 'params' => ['tab' => 'profil'], 'active' => request()->routeIs('panel.konten*') && $currentKontenTab === 'profil', 'label' => 'Profil Prodi', 'icon' => 'compass', 'roles' => ['admin']],
                    ['route' => 'panel.konten', 'params' => ['tab' => 'berita'], 'active' => request()->routeIs('panel.konten*') && $currentKontenTab === 'berita', 'label' => 'Berita & Prestasi', 'icon' => 'newspaper', 'roles' => ['admin']],
                    ['route' => 'panel.konten', 'params' => ['tab' => 'kurikulum'], 'active' => request()->routeIs('panel.konten*') && $currentKontenTab === 'kurikulum', 'label' => 'Kurikulum', 'icon' => 'book-open', 'roles' => ['admin']],
                ],
            ],
            [
                'label' => 'Tentang Kami',
                'items' => [
                    ['route' => 'panel.tentang.sejarah', 'pattern' => 'panel.tentang.sejarah*', 'label' => 'Sejarah Prodi', 'icon' => 'history', 'roles' => ['admin']],
                    ['route' => 'panel.tentang.visi-misi', 'pattern' => 'panel.tentang.visi-misi*', 'label' => 'Visi dan Misi', 'icon' => 'target', 'roles' => ['admin']],
                    ['route' => 'panel.tentang.dosen', 'pattern' => 'panel.tentang.dosen*', 'label' => 'Dosen Tetap', 'icon' => 'graduation-cap', 'roles' => ['admin']],
                    ['route' => 'panel.tentang.detail', 'pattern' => 'panel.tentang.detail*', 'label' => 'Detail Prodi', 'icon' => 'building-2', 'roles' => ['admin']],
                ],
            ],
        ];
    } else {
        $navGroups = [
            [
                'label' => 'Menu',
                'items' => [
                    ['route' => 'panel.ringkasan', 'pattern' => 'panel.ringkasan', 'label' => 'Ringkasan', 'icon' => 'layout-dashboard', 'roles' => ['wali', 'admin']],
                ],
            ],
            [
                'label' => 'Kelola Data',
                'items' => [
                    ['route' => 'panel.formulir', 'pattern' => 'panel.formulir*', 'label' => 'Instrumen Formulir', 'icon' => 'clipboard-list', 'roles' => ['wali', 'admin']],
                    ['route' => 'panel.isi', 'pattern' => 'panel.isi*', 'label' => 'Isi Formulir', 'icon' => 'file-pen', 'roles' => ['admin']],
                    ['route' => 'panel.preprocessing', 'pattern' => ['panel.preprocessing*', 'panel.data', 'panel.data.*'], 'label' => 'Pre-processing Data', 'icon' => 'sliders-horizontal', 'roles' => ['wali', 'admin'], 'badge' => $formsNeedingPreprocessingCount ?? 0, 'badgeTone' => 'amber'],
                    ['route' => 'panel.dataset', 'pattern' => 'panel.dataset*', 'label' => 'Kelola Dataset', 'icon' => 'table-2', 'roles' => ['wali', 'admin']],
                    ['route' => 'panel.tautan', 'pattern' => 'panel.tautan*', 'label' => 'Arsip Data', 'icon' => 'link-2', 'roles' => ['wali', 'admin']],
                    ['route' => 'panel.visualisasi', 'pattern' => 'panel.visualisasi*', 'label' => 'Visualisasi Dashboard', 'icon' => 'bar-chart-3', 'roles' => ['wali', 'admin']],
                ],
            ],
            [
                'label' => 'Layanan',
                'items' => [
                    ['route' => 'panel.riwayat', 'pattern' => 'panel.riwayat*', 'label' => 'Riwayat Pengisian', 'icon' => 'history', 'roles' => ['wali', 'admin']],
                    ['route' => 'panel.permohonan', 'pattern' => 'panel.permohonan*', 'label' => 'Permohonan Data', 'icon' => 'inbox', 'roles' => ['wali', 'admin'], 'badge' => $pendingRequestsCount ?? 0, 'badgeTone' => 'red'],
                    ['route' => 'panel.kategori', 'pattern' => 'panel.kategori*', 'label' => 'Kategori Data', 'icon' => 'folder-tree', 'roles' => ['wali', 'admin']],
                ],
            ],
        ];
    }
@endphp

<div class="relative min-h-[calc(100dvh-64px)] overflow-x-clip bg-white">
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden opacity-55" aria-hidden="true">
        <div data-scene="ambient" class="h-full w-full"></div>
    </div>

    <div class="relative grid w-full grid-cols-1 lg:grid-cols-[248px_minmax(0,1fr)] xl:grid-cols-[260px_minmax(0,1fr)]"
         x-data="{ panelNavOpen: false }"
         @keydown.escape.window="panelNavOpen = false">

        <!-- Calm & Soft Borderless UNUSA Sidebar -->
        <aside class="relative z-20 min-w-0 bg-[#F8FBFF] lg:sticky lg:top-16 lg:flex lg:h-[calc(100dvh-4rem)] lg:flex-col">
            <!-- Profil Pengguna (Kalem & Soft) -->
            <div class="bg-[#EDF4FC] px-4 py-3.5 lg:m-3.5 lg:mb-1 lg:rounded-2xl lg:px-3.5 lg:py-3">
                <div class="flex items-center justify-between gap-2.5">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-xs font-bold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.06)]">
                            {{ $user->initials() }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-[13px] leading-tight font-bold text-[#0F2747]">{{ $user->name }}</p>
                            <p class="mt-0.5 truncate text-[11px] font-medium text-[#475569]">
                                {{ $user->roleLabel() }}{{ $user->jenis ? ' · '.$user->jenis : '' }}
                            </p>
                        </div>
                    </div>
                    <button type="button"
                            @click="panelNavOpen = !panelNavOpen"
                            :aria-expanded="panelNavOpen"
                            aria-label="Menu panel"
                            class="inline-flex min-h-[40px] shrink-0 cursor-pointer items-center gap-1.5 rounded-full bg-white px-3.5 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition hover:bg-[#E5F1FC] hover:text-[#005A91] lg:hidden">
                        <i data-lucide="menu" class="h-4 w-4" x-show="!panelNavOpen" aria-hidden="true"></i>
                        <i data-lucide="x" class="h-4 w-4" x-show="panelNavOpen" x-cloak aria-hidden="true"></i>
                        <span x-text="panelNavOpen ? 'Tutup' : 'Menu'">Menu</span>
                    </button>
                </div>
            </div>

            <!-- Navigasi Utama + Aksi Bawah Tersemat -->
            <div class="lg:flex lg:min-h-0 lg:flex-1 lg:flex-col" :class="panelNavOpen ? 'flex flex-col' : 'hidden lg:flex'">
                <nav class="wd-scroll-thin flex-1 space-y-4 overflow-y-auto px-3.5 py-3.5" aria-label="Menu panel">
                    @foreach($navGroups as $group)
                        @php
                            $visibleItems = array_filter($group['items'], fn ($item) => in_array($role, $item['roles'], true));
                        @endphp
                        @if(! empty($visibleItems))
                            <div class="space-y-1">
                                <p class="px-3 pb-0.5 text-[11px] font-semibold tracking-wider text-[#475569] uppercase">
                                    {{ $group['label'] }}
                                </p>
                                @foreach($visibleItems as $item)
                                    @php
                                        $active = array_key_exists('active', $item)
                                            ? (bool) $item['active']
                                            : (is_array($item['pattern'])
                                                ? request()->routeIs(...$item['pattern'])
                                                : request()->routeIs($item['pattern']));
                                        $badgeVal = (int) ($item['badge'] ?? 0);
                                        $badgeTone = $item['badgeTone'] ?? 'red';
                                    @endphp
                                    <a href="{{ route($item['route'], $item['params'] ?? []) }}"
                                       @click="panelNavOpen = false"
                                       aria-current="{{ $active ? 'page' : 'false' }}"
                                       class="group relative flex min-h-[42px] w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-[13px] transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8] {{ $active ? 'bg-[#E5F1FC] font-semibold text-[#005A91]' : 'font-medium text-[#475569] hover:bg-white hover:text-[#0F2747]' }}">
                                        <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 shrink-0 transition-colors {{ $active ? 'text-[#0069A8]' : 'text-[#475569] group-hover:text-[#0069A8]' }}" aria-hidden="true"></i>
                                        <span class="flex-1 truncate">{{ $item['label'] }}</span>
                                        @if($badgeVal > 0)
                                            <span class="rounded-full px-2 py-0.5 text-[10.5px] font-semibold tabular-nums {{ $badgeTone === 'amber' ? 'bg-[#FEF3C7] text-[#92400E]' : 'bg-[#FEE2E2] text-[#B91C1C]' }}">
                                                {{ $badgeVal }}
                                            </span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                </nav>

                <div class="mt-auto px-3.5 pt-2 pb-3.5">
                    <div class="sd-grad-line mb-2.5" aria-hidden="true"></div>
                    <button type="button"
                            @click="$dispatch('open-confirm', {
                                title: 'Keluar dari sesi?',
                                message: 'Sesi akses Anda akan diakhiri dan Anda akan diarahkan kembali ke halaman masuk.',
                                action: @js(route('logout')),
                                method: 'POST',
                                buttonText: 'Ya, keluar',
                                tone: 'primary',
                                warningText: ''
                            })"
                            class="flex min-h-[42px] w-full cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2 text-[13px] font-medium text-[#475569] transition-colors hover:bg-[#FEF2F2] hover:text-[#B91C1C] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                        <i data-lucide="log-out" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </div>
            </div>
        </aside>

        <main class="relative min-w-0 px-4 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-7 xl:px-10 motion-safe:animate-page-in">
            @yield('panel_content')
        </main>
    </div>
</div>
@endsection
