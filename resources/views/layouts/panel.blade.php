@extends('layouts.app')

@section('hideFooter', true)
@section('hideTopNavLinks', true)

@section('content')
@php
    $user = auth()->user();
    $role = $user->role;

    $navGroups = match (true) {
        $user->isProdusen() => [
            [
                'label' => 'Menu',
                'items' => [
                    ['route' => 'panel.ringkasan', 'pattern' => 'panel.ringkasan', 'label' => 'Ringkasan', 'icon' => 'layout-dashboard', 'roles' => ['produsen']],
                    ['route' => 'panel.isi', 'pattern' => 'panel.isi*', 'label' => 'Isi Formulir', 'icon' => 'file-pen', 'roles' => ['produsen']],
                    ['route' => 'panel.riwayat', 'pattern' => 'panel.riwayat*', 'label' => 'Riwayat Pengisian', 'icon' => 'history', 'roles' => ['produsen']],
                ],
            ],
        ],
        $user->isAdmin() => [
            [
                'label' => 'Administrasi',
                'items' => [
                    ['route' => 'panel.pengguna', 'pattern' => 'panel.pengguna*', 'label' => 'Pengguna & Peran', 'icon' => 'users', 'roles' => ['admin']],
                ],
            ],
            [
                'label' => 'Beranda',
                'items' => [
                    ['route' => 'panel.konten', 'params' => ['tab' => 'profil'], 'tab' => 'profil', 'pattern' => 'panel.konten*', 'label' => 'Profil Prodi', 'icon' => 'layout-template', 'roles' => ['admin']],
                    ['route' => 'panel.konten', 'params' => ['tab' => 'berita'], 'tab' => 'berita', 'pattern' => 'panel.konten*', 'label' => 'Berita & Prestasi', 'icon' => 'newspaper', 'roles' => ['admin']],
                    ['route' => 'panel.konten', 'params' => ['tab' => 'kurikulum'], 'tab' => 'kurikulum', 'pattern' => 'panel.konten*', 'label' => 'Kurikulum', 'icon' => 'book-open', 'roles' => ['admin']],
                ],
            ],
            [
                'label' => 'Tentang Kami',
                'items' => [
                    ['route' => 'panel.tentang.sejarah', 'pattern' => 'panel.tentang.sejarah*', 'label' => 'Sejarah Prodi', 'icon' => 'history', 'roles' => ['admin']],
                    ['route' => 'panel.tentang.visi-misi', 'pattern' => 'panel.tentang.visi-misi*', 'label' => 'Visi dan Misi', 'icon' => 'compass', 'roles' => ['admin']],
                    ['route' => 'panel.tentang.dosen', 'pattern' => 'panel.tentang.dosen*', 'label' => 'Dosen Tetap', 'icon' => 'graduation-cap', 'roles' => ['admin']],
                    ['route' => 'panel.tentang.detail-prodi', 'pattern' => 'panel.tentang.detail-prodi*', 'label' => 'Detail Prodi', 'icon' => 'building-2', 'roles' => ['admin']],
                ],
            ],
        ],
        default => [
            [
                'label' => 'Menu',
                'items' => [
                    ['route' => 'panel.ringkasan', 'pattern' => 'panel.ringkasan', 'label' => 'Ringkasan', 'icon' => 'layout-dashboard', 'roles' => ['wali']],
                ],
            ],
            [
                'label' => 'Kelola Data',
                'items' => [
                    ['route' => 'panel.formulir', 'pattern' => 'panel.formulir*', 'label' => 'Instrumen Formulir', 'icon' => 'clipboard-list', 'roles' => ['wali']],
                    ['route' => 'panel.preprocessing', 'pattern' => ['panel.preprocessing*', 'panel.data', 'panel.data.*'], 'label' => 'Pre-processing Data', 'icon' => 'sparkles', 'roles' => ['wali'], 'badge' => $formsNeedingPreprocessingCount ?? 0, 'badgeTone' => 'amber'],
                    ['route' => 'panel.dataset', 'pattern' => 'panel.dataset*', 'label' => 'Kelola Dataset', 'icon' => 'table-2', 'roles' => ['wali']],
                    ['route' => 'panel.tautan', 'pattern' => 'panel.tautan*', 'label' => 'Arsip Data', 'icon' => 'link-2', 'roles' => ['wali']],
                    ['route' => 'panel.visualisasi', 'pattern' => 'panel.visualisasi*', 'label' => 'Visualisasi Dashboard', 'icon' => 'bar-chart-3', 'roles' => ['wali']],
                ],
            ],
            [
                'label' => 'Layanan',
                'items' => [
                    ['route' => 'panel.riwayat', 'pattern' => 'panel.riwayat*', 'label' => 'Riwayat Pengisian', 'icon' => 'history', 'roles' => ['wali']],
                    ['route' => 'panel.permohonan', 'pattern' => 'panel.permohonan*', 'label' => 'Permohonan Data', 'icon' => 'inbox', 'roles' => ['wali'], 'badge' => $pendingRequestsCount ?? 0, 'badgeTone' => 'red'],
                    ['route' => 'panel.kategori', 'pattern' => 'panel.kategori*', 'label' => 'Kategori Data', 'icon' => 'folder-tree', 'roles' => ['wali']],
                ],
            ],
        ],
    };
@endphp

<div class="relative mx-auto grid max-w-[1200px] grid-cols-1 gap-6 px-4 py-8 sm:px-8 lg:grid-cols-[240px_minmax(0,1fr)]">
    <div data-scene="ambient"
         aria-hidden="true"
         class="pointer-events-none absolute top-2 right-8 hidden h-32 w-72 opacity-65 lg:block"
         style="mask-image: radial-gradient(closest-side, #000 58%, transparent 98%); -webkit-mask-image: radial-gradient(closest-side, #000 58%, transparent 98%);"></div>
    <aside class="relative z-10 min-w-0 lg:sticky lg:top-24 lg:self-start">
        <div class="sd-card p-4">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gradient-to-b from-brand to-brand-dark text-sm font-bold text-white shadow-[0_2px_6px_rgba(68,114,208,0.35),inset_0_1px_0_rgba(255,255,255,0.25)]">
                    {{ $user->initials() }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold text-slate-900">{{ $user->name }}</p>
                    <p class="text-xs text-slate-500">
                        {{ $user->roleLabel() }}{{ $user->jenis ? ' · '.$user->jenis : '' }}
                    </p>
                </div>
            </div>

            <nav class="mt-3 flex gap-1 overflow-x-auto lg:block lg:space-y-4 lg:overflow-visible" aria-label="Menu panel">
                @foreach($navGroups as $group)
                    @php
                        $visibleItems = array_filter($group['items'], fn ($item) => in_array($role, $item['roles'], true));
                    @endphp
                    @if(! empty($visibleItems))
                        <div class="flex gap-1 lg:block lg:space-y-0.5">
                            @if($group['label'] !== '')
                                <p class="hidden px-3 pb-1 text-[11px] font-bold tracking-wider text-slate-400 uppercase lg:block">
                                    {{ $group['label'] }}
                                </p>
                            @endif
                            @foreach($visibleItems as $item)
                                @php
                                    $active = isset($item['tab'])
                                        ? (request()->routeIs($item['pattern']) && (request()->query('tab', 'profil') === $item['tab'] || ($item['tab'] === 'berita' && request()->query('tab') === 'prestasi')))
                                        : (is_array($item['pattern'])
                                            ? request()->routeIs(...$item['pattern'])
                                            : request()->routeIs($item['pattern']));
                                    $badgeVal = (int) ($item['badge'] ?? 0);
                                    $badgeTone = $item['badgeTone'] ?? 'red';
                                @endphp
                                <a href="{{ route($item['route'], $item['params'] ?? []) }}"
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

            <form action="{{ route('logout') }}" method="POST" class="mt-4 border-t border-slate-100 pt-3">
                @csrf
                <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-1.5 text-sm font-semibold text-slate-600 transition hover:text-[#DC3545]">
                    <i data-lucide="log-out" class="h-4 w-4"></i>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <section class="relative z-10 min-w-0 motion-safe:animate-page-in">
        @yield('panel_content')
    </section>
</div>
@endsection
```[cite: 8]