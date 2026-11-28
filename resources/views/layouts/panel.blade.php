@extends('layouts.app')

@section('hideFooter', true)

@section('content')
@php
    $user = auth()->user();
    $role = $user->role;

    $navGroups = $user->isProdusen()
        ? [
            [
                'label' => 'Menu',
                'items' => [
                    ['route' => 'panel.ringkasan', 'pattern' => 'panel.ringkasan', 'label' => 'Ringkasan', 'icon' => 'layout-dashboard', 'roles' => ['produsen']],
                    ['route' => 'panel.isi', 'pattern' => 'panel.isi*', 'label' => 'Isi Formulir', 'icon' => 'file-pen', 'roles' => ['produsen']],
                    ['route' => 'panel.riwayat', 'pattern' => 'panel.riwayat*', 'label' => 'Riwayat Pengisian', 'icon' => 'history', 'roles' => ['produsen']],
                ],
            ],
        ]
        : [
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
                    ['route' => 'panel.preprocessing', 'pattern' => ['panel.preprocessing*', 'panel.data', 'panel.data.*'], 'label' => 'Pre-processing Data', 'icon' => 'sparkles', 'roles' => ['wali', 'admin'], 'badge' => $formsNeedingPreprocessingCount ?? 0, 'badgeTone' => 'amber'],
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
            [
                'label' => 'Administrasi',
                'items' => [
                    ['route' => 'panel.pengguna', 'pattern' => 'panel.pengguna*', 'label' => 'Pengguna & Peran', 'icon' => 'users', 'roles' => ['admin']],
                    ['route' => 'panel.konten', 'pattern' => 'panel.konten*', 'label' => 'Konten Portal', 'icon' => 'layout-template', 'roles' => ['admin']],
                ],
            ],
        ];
@endphp

<div class="wd-studio-bg relative min-h-[calc(100dvh-64px)] overflow-x-clip">
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden opacity-75" aria-hidden="true">
        <div data-scene="ambient" class="h-full w-full"></div>
    </div>

    <div class="relative z-10 grid w-full grid-cols-1 lg:grid-cols-[236px_minmax(0,1fr)] xl:grid-cols-[248px_minmax(0,1fr)]"
         x-data="{ panelNavOpen: false }"
         @keydown.escape.window="panelNavOpen = false">

        <!-- Docked Full-Height Sidebar -->
        <aside class="relative z-20 min-w-0 border-b border-slate-200/85 bg-white lg:sticky lg:top-16 lg:flex lg:h-[calc(100dvh-4rem)] lg:flex-col lg:border-r lg:border-b-0 lg:border-slate-200/90 lg:bg-white/95 lg:shadow-[1px_0_4px_rgba(15,23,42,0.03)] lg:backdrop-blur-sm">
            <!-- Profil Pengguna -->
            <div class="bg-gradient-to-r from-[#0F1C44] via-[#182654] to-[#1E3575] px-4 py-3 text-white lg:m-3 lg:mb-1 lg:rounded-xl lg:px-3 lg:py-2.5 lg:shadow-xs">
                <div class="flex items-center justify-between gap-2.5">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white/15 text-xs font-extrabold text-white ring-1 ring-white/20">
                            {{ $user->initials() }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-[13px] leading-tight font-bold text-white">{{ $user->name }}</p>
                            <p class="mt-0.5 truncate text-[11px] font-medium text-[#BAE6FD]">
                                {{ $user->roleLabel() }}{{ $user->jenis ? ' · '.$user->jenis : '' }}
                            </p>
                        </div>
                    </div>
                    <button type="button"
                            @click="panelNavOpen = !panelNavOpen"
                            :aria-expanded="panelNavOpen"
                            aria-label="Menu panel"
                            class="inline-flex min-h-[36px] shrink-0 items-center gap-1.5 rounded-lg border border-white/20 bg-white/10 px-2.5 text-xs font-semibold text-white transition hover:bg-white/20 lg:hidden">
                        <i data-lucide="menu" class="h-4 w-4" x-show="!panelNavOpen" aria-hidden="true"></i>
                        <i data-lucide="x" class="h-4 w-4" x-show="panelNavOpen" x-cloak aria-hidden="true"></i>
                        <span x-text="panelNavOpen ? 'Tutup' : 'Menu'">Menu</span>
                    </button>
                </div>
            </div>

            <!-- Navigasi Utama + Aksi Bawah Tersemat -->
            <div class="lg:flex lg:min-h-0 lg:flex-1 lg:flex-col" :class="panelNavOpen ? 'flex flex-col' : 'hidden lg:flex'">
                <nav class="wd-scroll-thin flex-1 space-y-3.5 overflow-y-auto px-3 py-3" aria-label="Menu panel">
                    @foreach($navGroups as $group)
                        @php
                            $visibleItems = array_filter($group['items'], fn ($item) => in_array($role, $item['roles'], true));
                        @endphp
                        @if(! empty($visibleItems))
                            <div class="space-y-0.5">
                                <p class="px-2.5 pb-1 text-[10px] font-bold tracking-[0.09em] text-slate-400 uppercase">
                                    {{ $group['label'] }}
                                </p>
                                @foreach($visibleItems as $item)
                                    @php
                                        $active = is_array($item['pattern'])
                                            ? request()->routeIs(...$item['pattern'])
                                            : request()->routeIs($item['pattern']);
                                        $badgeVal = (int) ($item['badge'] ?? 0);
                                        $badgeTone = $item['badgeTone'] ?? 'red';
                                    @endphp
                                    <a href="{{ route($item['route']) }}"
                                       @click="panelNavOpen = false"
                                       aria-current="{{ $active ? 'page' : 'false' }}"
                                       class="group relative flex min-h-[36px] w-full items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-left text-[13px] transition-all {{ $active ? 'bg-[#F0F9FF] font-bold text-[#0069A8] ring-1 ring-[#BAE6FD]/90' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                        @if($active)
                                            <span class="absolute top-1.5 bottom-1.5 left-0 w-[3px] rounded-r-full bg-[#0069A8]" aria-hidden="true"></span>
                                        @endif
                                        <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 shrink-0 transition-colors {{ $active ? 'text-[#0069A8]' : 'text-slate-400 group-hover:text-[#0069A8]' }}" aria-hidden="true"></i>
                                        <span class="flex-1 truncate">{{ $item['label'] }}</span>
                                        @if($badgeVal > 0)
                                            <span class="rounded-full px-1.5 py-0.5 text-[10px] font-bold tabular-nums {{ $badgeTone === 'amber' ? 'bg-[#FFFBEB] text-[#92400E] ring-1 ring-amber-300/70' : 'bg-[#B91C1C] text-white' }}">
                                                {{ $badgeVal }}
                                            </span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                </nav>

                <div class="mt-auto border-t border-slate-200/80 bg-slate-50/70 p-2.5">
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
                            class="flex min-h-[36px] w-full items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-red-50 hover:text-[#B91C1C]">
                        <i data-lucide="log-out" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </div>
            </div>
        </aside>

        <main class="relative z-10 min-w-0 px-4 py-4 sm:px-6 sm:py-5 lg:px-7 lg:py-6 xl:px-8 motion-safe:animate-page-in">
            @yield('panel_content')
        </main>
    </div>
</div>
@endsection
