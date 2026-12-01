<!DOCTYPE html>
<html lang="{{ $appLang }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Satu Data Sistem Informasi UNUSA')</title>

    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/logo-satudata.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-satudata.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/lucide@latest"></script>

    @stack('styles')
</head>
@php
    $hasHeroTop = request()->routeIs('beranda', 'dashboard', 'dataset', 'dataset.pratinjau', 'dataset.ajukan', 'berita', 'pengisian-data', 'tentang-kami');
    $isTransparentLightTop = request()->routeIs('login');

    $proximityNavItems = [
        [
            'key' => 'beranda',
            'label' => $t('Beranda', 'Home'),
            'href' => route('beranda'),
            'active' => request()->routeIs('beranda'),
            'submenuLabel' => $t('Submenu Beranda', 'Home submenu'),
            'children' => [
                ['label' => $t('Profil Program Studi', 'Study Program Profile'), 'href' => route('beranda').'#profil-prodi', 'icon' => 'compass'],
                ['label' => $t('Berita Prodi', 'Program News'), 'href' => route('beranda').'#berita', 'icon' => 'newspaper'],
                ['label' => $t('Prestasi Mahasiswa', 'Student Achievements'), 'href' => route('beranda').'#prestasi', 'icon' => 'award'],
                ['label' => $t('Data Dosen', 'Lecturers'), 'href' => route('beranda').'#dosen', 'icon' => 'users'],
                ['label' => $t('Kurikulum', 'Curriculum'), 'href' => route('beranda').'#kurikulum', 'icon' => 'book-open'],
            ],
        ],
        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'href' => route('dashboard'),
            'active' => request()->routeIs('dashboard'),
        ],
        [
            'key' => 'dataset',
            'label' => 'Dataset',
            'href' => route('dataset'),
            'active' => request()->routeIs('dataset*'),
        ],
        [
            'key' => 'berita',
            'label' => $t('Berita', 'News'),
            'href' => route('berita'),
            'active' => request()->routeIs('berita*'),
        ],
        [
            'key' => 'pengisian-data',
            'label' => $t('Pengisian Data', 'Data Submission'),
            'href' => route('pengisian-data'),
            'active' => request()->routeIs('pengisian-data'),
        ],
        [
            'key' => 'tentang-kami',
            'label' => $t('Tentang kami', 'About us'),
            'href' => route('tentang-kami'),
            'active' => request()->routeIs('tentang-kami'),
            'submenuLabel' => $t('Submenu Tentang kami', 'About us submenu'),
            'children' => [
                ['label' => $t('Sejarah Prodi', 'History'), 'href' => route('tentang-kami').'#sejarah', 'icon' => 'history'],
                ['label' => $t('Visi & Misi', 'Vision & Mission'), 'href' => route('tentang-kami').'#tentang-prodi', 'icon' => 'target'],
                ['label' => $t('Dosen Tetap', 'Lecturers'), 'href' => route('tentang-kami').'#dosen-prodi', 'icon' => 'graduation-cap'],
                ['label' => $t('Detail Prodi', 'Program Details'), 'href' => route('tentang-kami').'#detail-prodi', 'icon' => 'building-2'],
            ],
        ],
    ];

    $proximityNavProps = [
        'items' => $proximityNavItems,
        'overHero' => $hasHeroTop,
        'transparentLight' => $isTransparentLightTop,
        'ariaLabel' => 'Menu utama',
    ];
@endphp
<body class="flex min-h-screen flex-col bg-white text-ink antialiased selection:bg-sky-100 selection:text-benhur"
      x-data="{ mobileOpen: false }"
      @keydown.escape.window="mobileOpen = false">
    <a href="#main-content" class="skip-link">{{ $t('Lewati ke konten utama', 'Skip to main content') }}</a>

    @unless(View::hasSection('hideHeader'))
    <!-- Top Header — Floating Frosted Glass Pills (Sunrock-style over Hero, Adaptive White on Scroll) -->
    <header class="{{ ($hasHeroTop || $isTransparentLightTop) ? 'fixed inset-x-0 top-0' : 'sticky top-0' }} z-40 transition-all duration-300"
            x-data="{ scrolled: false, overHero: {{ $hasHeroTop ? 'true' : 'false' }}, transparentLight: {{ $isTransparentLightTop ? 'true' : 'false' }} }"
            x-init="scrolled = window.scrollY > 36"
            @scroll.window="scrolled = window.scrollY > 36;"
            :class="(overHero && !scrolled && !mobileOpen) ? 'bg-gradient-to-b from-[#0a1d3a]/45 via-[#0a1d3a]/15 to-transparent' : ((transparentLight && !scrolled && !mobileOpen) ? 'bg-transparent' : 'bg-white/90 shadow-[0_10px_30px_-16px_rgba(15,39,71,0.18)] backdrop-blur-xl')">
        <div class="flex h-16 w-full items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('beranda') }}" class="group flex min-w-0 items-center gap-2.5">
                <span class="grid h-9 w-9 shrink-0 place-items-center p-0.5 transition-transform duration-200 group-hover:scale-105 sm:h-10 sm:w-10">
                    <img src="{{ asset('images/logo-satudata.png') }}"
                         alt="Logo Satu Data Sistem Informasi UNUSA"
                         width="40"
                         height="40"
                         class="h-full w-full object-contain transition-[filter] duration-300"
                         :class="(overHero && !scrolled && !mobileOpen) ? 'brightness-0 invert' : 'brightness-100 invert-0'" />
                </span>
                <span class="min-w-0 leading-tight">
                    <span class="block truncate text-[13.5px] font-extrabold tracking-tight transition-colors sm:text-[15px]"
                          :class="(overHero && !scrolled && !mobileOpen) ? 'text-white drop-shadow-xs' : 'text-[#0F2747]'">
                        Satu Data Sistem Informasi
                    </span>
                    <span class="block text-[10.5px] font-bold tracking-wider transition-colors sm:text-[11px]"
                          :class="(overHero && !scrolled && !mobileOpen) ? 'text-[#BAE6FD]' : 'text-[#0069A8]'">UNUSA</span>
                </span>
            </a>

            <!-- Desktop Navigation: Variable Font Cursor Proximity (React + Framer Motion) -->
            <div id="sd-navbar-proximity-root"
                 data-props='@json($proximityNavProps, JSON_HEX_APOS)'
                 class="hidden flex-1 items-center justify-center lg:flex">
                <nav class="flex flex-1 items-center justify-center gap-6 px-2 xl:gap-8" aria-label="Menu utama">
                    @foreach($proximityNavItems as $navItem)
                        <a href="{{ $navItem['href'] }}"
                           @if($navItem['active']) aria-current="page" @endif
                           class="relative inline-flex items-center py-2 text-[14px] whitespace-nowrap transition-colors xl:text-[14.5px]"
                           :class="{{ $navItem['active'] ? 'true' : 'false' }}
                               ? ((overHero && !scrolled && !mobileOpen) ? 'font-bold text-white' : 'font-bold text-[#0069A8]')
                               : ((overHero && !scrolled && !mobileOpen) ? 'font-normal text-white/85 hover:text-white' : 'font-normal text-[#475569] hover:text-[#0F2747]')">
                            <span>{{ $navItem['label'] }}</span>
                            @if($navItem['active'])
                                <span aria-hidden="true"
                                      class="absolute inset-x-0 -bottom-0.5 h-[2px] rounded-full"
                                      :class="(overHero && !scrolled && !mobileOpen) ? 'bg-[#7DD3FC]' : 'bg-[#0069A8]'"></span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            <!-- Language & Account Frosted Pills -->
            <div class="hidden items-center gap-2 lg:flex xl:gap-2.5">
                <div class="flex shrink-0 rounded-full p-0.5 text-xs font-semibold transition-all duration-200"
                     :class="(overHero && !scrolled && !mobileOpen) ? 'border border-white/22 bg-white/14 backdrop-blur-md' : ((transparentLight && !scrolled && !mobileOpen) ? 'border border-[#0F2747]/10 bg-white/55 backdrop-blur-md' : 'border border-[#0F2747]/12 bg-[#F1F6FC]')"
                     role="group"
                     aria-label="Bahasa">
                    <form action="{{ route('lang.switch', 'id') }}" method="POST">
                        @csrf
                        <button type="submit"
                                aria-pressed="{{ $appLang === 'id' ? 'true' : 'false' }}"
                                class="rounded-full px-2.5 py-1 uppercase transition-all"
                                :class="{{ $appLang === 'id' ? 'true' : 'false' }} ? ((overHero && !scrolled && !mobileOpen) ? 'bg-white text-[#0069A8] shadow-xs' : 'bg-[#0069A8] text-white shadow-xs') : ((overHero && !scrolled && !mobileOpen) ? 'text-white/90 hover:text-white' : 'text-[#475569] hover:text-[#0F2747]')">ID</button>
                    </form>
                    <form action="{{ route('lang.switch', 'en') }}" method="POST">
                        @csrf
                        <button type="submit"
                                aria-pressed="{{ $appLang === 'en' ? 'true' : 'false' }}"
                                class="rounded-full px-2.5 py-1 uppercase transition-all"
                                :class="{{ $appLang === 'en' ? 'true' : 'false' }} ? ((overHero && !scrolled && !mobileOpen) ? 'bg-white text-[#0069A8] shadow-xs' : 'bg-[#0069A8] text-white shadow-xs') : ((overHero && !scrolled && !mobileOpen) ? 'text-white/90 hover:text-white' : 'text-[#475569] hover:text-[#0F2747]')">EN</button>
                    </form>
                </div>

                @auth
                    <a href="{{ route('panel.ringkasan') }}"
                       class="flex shrink-0 items-center gap-2 rounded-full py-1 pr-3.5 pl-1.5 text-[13px] font-semibold transition-all duration-200 xl:text-[13.5px]"
                       :class="(overHero && !scrolled && !mobileOpen) ? 'border border-white/25 bg-white/16 text-white backdrop-blur-md hover:border-white/45 hover:bg-white/26' : 'border border-[#0F2747]/12 bg-white text-[#0F2747] shadow-xs hover:border-[#0069A8] hover:bg-[#F0F9FF] hover:text-[#0069A8]'">
                        <span class="grid h-7 w-7 place-items-center rounded-full text-[10px] font-bold"
                              :class="(overHero && !scrolled && !mobileOpen) ? 'bg-white text-[#0069A8]' : 'bg-gradient-to-br from-[#0069A8] to-[#182654] text-white'">
                            {{ auth()->user()->initials() }}
                        </span>
                        <span class="max-w-[110px] truncate">{{ auth()->user()->roleLabel() }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-full px-4 py-2 text-[13px] font-bold shadow-xs transition-all duration-200 active:scale-[0.98] xl:px-5 xl:text-[13.5px]"
                       :class="(overHero && !scrolled && !mobileOpen) ? 'border border-white/30 bg-white/18 text-white backdrop-blur-md hover:bg-white hover:text-[#0F2747]' : 'bg-gradient-to-r from-[#0069A8] to-[#164988] text-white hover:from-[#005187] hover:to-[#0F2747]'">
                        <i data-lucide="log-in" class="h-4 w-4" aria-hidden="true"></i>
                        {{ $t('Masuk', 'Sign in') }}
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Trigger -->
            <button type="button"
                    @click="mobileOpen = !mobileOpen"
                    class="inline-flex min-h-[40px] shrink-0 items-center gap-1.5 rounded-full px-3.5 text-xs font-semibold transition-all sm:min-h-[42px] sm:text-sm lg:hidden"
                    :class="(overHero && !scrolled && !mobileOpen) ? 'border border-white/25 bg-white/16 text-white backdrop-blur-md hover:bg-white/25' : ((transparentLight && !scrolled && !mobileOpen) ? 'border border-[#0F2747]/12 bg-white/60 text-[#0F2747] backdrop-blur-md hover:border-[#0069A8]' : 'border border-[#0F2747]/14 bg-[#F1F6FC] text-[#0F2747] hover:border-[#0069A8]')"
                    aria-label="Toggle menu"
                    :aria-expanded="mobileOpen">
                <i data-lucide="menu" class="h-4 w-4" x-show="!mobileOpen" aria-hidden="true"></i>
                <i data-lucide="x" class="h-4 w-4" x-show="mobileOpen" x-cloak aria-hidden="true"></i>
                <span x-text="mobileOpen ? @js($t('Tutup', 'Close')) : 'Menu'">Menu</span>
            </button>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileOpen" x-cloak x-transition class="max-h-[calc(100dvh-60px)] overflow-y-auto border-t border-slate-200 bg-white px-4 pt-3 pb-5 sm:px-6 lg:hidden">
            <nav class="grid gap-1" aria-label="Menu utama">
                <div>
                    <a href="{{ route('beranda') }}" class="flex min-h-[44px] items-center rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('beranda') ? 'bg-[#F0F9FF] font-semibold text-[#0069A8]' : 'text-[#45556C]' }}">
                        {{ $t('Beranda', 'Home') }}
                    </a>
                    <div class="mb-1 ml-3 grid gap-0.5 border-l border-slate-200 pl-2">
                        <a href="{{ route('beranda') }}#profil-prodi" @click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-lg px-3 py-1.5 text-[13px] text-[#45556C] hover:bg-slate-50 hover:text-ink">{{ $t('Profil Program Studi', 'Study Program Profile') }}</a>
                        <a href="{{ route('beranda') }}#berita" @click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-lg px-3 py-1.5 text-[13px] text-[#45556C] hover:bg-slate-50 hover:text-ink">{{ $t('Berita Prodi', 'Program News') }}</a>
                        <a href="{{ route('beranda') }}#prestasi" @click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-lg px-3 py-1.5 text-[13px] text-[#45556C] hover:bg-slate-50 hover:text-ink">{{ $t('Prestasi Mahasiswa', 'Student Achievements') }}</a>
                        <a href="{{ route('beranda') }}#dosen" @click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-lg px-3 py-1.5 text-[13px] text-[#45556C] hover:bg-slate-50 hover:text-ink">{{ $t('Data Dosen', 'Lecturers') }}</a>
                        <a href="{{ route('beranda') }}#kurikulum" @click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-lg px-3 py-1.5 text-[13px] text-[#45556C] hover:bg-slate-50 hover:text-ink">{{ $t('Kurikulum', 'Curriculum') }}</a>
                    </div>
                </div>

                <a href="{{ route('dashboard') }}" class="flex min-h-[44px] items-center rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-[#F0F9FF] font-semibold text-[#0069A8]' : 'text-[#45556C]' }}">Dashboard</a>
                <a href="{{ route('dataset') }}" class="flex min-h-[44px] items-center rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('dataset*') ? 'bg-[#F0F9FF] font-semibold text-[#0069A8]' : 'text-[#45556C]' }}">Dataset</a>
                <a href="{{ route('berita') }}" class="flex min-h-[44px] items-center rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('berita*') ? 'bg-[#F0F9FF] font-semibold text-[#0069A8]' : 'text-[#45556C]' }}">{{ $t('Berita', 'News') }}</a>
                <a href="{{ route('pengisian-data') }}" class="flex min-h-[44px] items-center rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('pengisian-data') ? 'bg-[#F0F9FF] font-semibold text-[#0069A8]' : 'text-[#45556C]' }}">{{ $t('Pengisian Data', 'Data Submission') }}</a>

                <div>
                    <a href="{{ route('tentang-kami') }}" class="flex min-h-[44px] items-center rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('tentang-kami') ? 'bg-[#F0F9FF] font-semibold text-[#0069A8]' : 'text-[#45556C]' }}">
                        {{ $t('Tentang kami', 'About us') }}
                    </a>
                    <div class="mb-1 ml-3 grid gap-0.5 border-l border-slate-200 pl-2">
                        <a href="{{ route('tentang-kami') }}#sejarah" @click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-lg px-3 py-1.5 text-[13px] text-[#45556C] hover:bg-slate-50 hover:text-ink">{{ $t('Sejarah Prodi', 'History') }}</a>
                        <a href="{{ route('tentang-kami') }}#tentang-prodi" @click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-lg px-3 py-1.5 text-[13px] text-[#45556C] hover:bg-slate-50 hover:text-ink">{{ $t('Visi & Misi', 'Vision & Mission') }}</a>
                        <a href="{{ route('tentang-kami') }}#dosen-prodi" @click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-lg px-3 py-1.5 text-[13px] text-[#45556C] hover:bg-slate-50 hover:text-ink">{{ $t('Dosen Tetap', 'Lecturers') }}</a>
                        <a href="{{ route('tentang-kami') }}#detail-prodi" @click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-lg px-3 py-1.5 text-[13px] text-[#45556C] hover:bg-slate-50 hover:text-ink">{{ $t('Detail Prodi', 'Program Details') }}</a>
                    </div>
                </div>
            </nav>

            <div class="mt-3 flex items-center justify-between gap-3 border-t border-slate-200 pt-3">
                <div class="flex shrink-0 rounded-xl border border-slate-200 bg-slate-50 p-0.5 text-xs font-semibold">
                    <form action="{{ route('lang.switch', 'id') }}" method="POST">
                        @csrf
                        <button type="submit" class="min-h-[36px] rounded-lg px-3 py-1 uppercase {{ $appLang === 'id' ? 'bg-[#0069A8] text-white' : 'text-[#45556C]' }}">ID</button>
                    </form>
                    <form action="{{ route('lang.switch', 'en') }}" method="POST">
                        @csrf
                        <button type="submit" class="min-h-[36px] rounded-lg px-3 py-1 uppercase {{ $appLang === 'en' ? 'bg-[#0069A8] text-white' : 'text-[#45556C]' }}">EN</button>
                    </form>
                </div>

                @auth
                    <a href="{{ route('panel.ringkasan') }}" class="flex min-h-[44px] shrink-0 items-center gap-2 rounded-xl border border-slate-200 px-3 py-1.5 text-sm font-semibold text-[#45556C]">
                        <span class="grid h-6 w-6 place-items-center rounded-full bg-[#0069A8] text-[10px] font-bold text-white">
                            {{ auth()->user()->initials() }}
                        </span>
                        <span>{{ auth()->user()->roleLabel() }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="sd-btn-primary min-h-[44px] shrink-0 gap-1.5 px-4 py-2 text-sm">
                        <i data-lucide="log-in" class="h-4 w-4" aria-hidden="true"></i>
                        {{ $t('Masuk', 'Sign in') }}
                    </a>
                @endauth
            </div>
        </div>
    </header>
    @endunless

    <!-- Main Page Content -->
    <div id="main-content" tabindex="-1" class="flex-1 motion-safe:animate-page-in outline-none">
        @yield('content')
    </div>

    @unless(View::hasSection('hideFooter'))
        @php
            $footerEmail = $siteProfil?->email ?? 'si@unusa.ac.id';
            $footerPhone = $siteProfil?->telp ?? '(031) 8291920';
            $footerAddress = $siteProfil?->alamat ?? 'Kampus B UNUSA, Surabaya';

            $siteFooterProps = [
                'homeHref' => route('beranda'),
                'logoSrc' => asset('images/logo-satudata.png'),
                'brandTitle' => 'Satu Data SI UNUSA',
                'tagline' => $t(
                    'Portal data terintegrasi Program Studi Sistem Informasi UNUSA.',
                    'Integrated data portal of the UNUSA Information Systems Study Program.'
                ),
                'copyrightText' => '© '.date('Y').' Satu Data Sistem Informasi UNUSA.',
                'navAriaLabel' => 'Tautan cepat footer',
                'columns' => [
                    [
                        'heading' => 'Portal',
                        'items' => [
                            ['label' => $t('Beranda', 'Home'), 'href' => route('beranda')],
                            ['label' => 'Dashboard', 'href' => route('dashboard')],
                            ['label' => 'Dataset', 'href' => route('dataset')],
                            ['label' => $t('Pengisian Data', 'Data Submission'), 'href' => route('pengisian-data')],
                        ],
                    ],
                    [
                        'heading' => $t('Program Studi', 'Study Program'),
                        'items' => [
                            ['label' => $t('Tentang kami', 'About us'), 'href' => route('tentang-kami')],
                            ['label' => $t('Berita', 'News'), 'href' => route('berita')],
                            ['label' => $t('Data Dosen', 'Lecturers'), 'href' => route('beranda').'#dosen'],
                            ['label' => $t('Kurikulum', 'Curriculum'), 'href' => route('beranda').'#kurikulum'],
                        ],
                    ],
                    [
                        'heading' => $t('Kontak', 'Contact'),
                        'items' => [
                            ['label' => $footerEmail, 'href' => 'mailto:'.$footerEmail],
                            ['label' => $footerPhone, 'href' => 'tel:'.preg_replace('/[^+\d]/', '', $footerPhone)],
                            ['label' => $footerAddress],
                        ],
                    ],
                ],
            ];
        @endphp

        <div id="sd-site-footer-root" data-props='@json($siteFooterProps, JSON_HEX_APOS)'>
            <footer data-site-footer="animated"
                    class="relative overflow-hidden bg-gradient-to-b from-white via-[#F4F8FD] to-[#EDF4FC] text-[#475569]">
                <div class="h-[2px] w-full bg-[linear-gradient(90deg,#FFFFFF_0%,#BAE6FD_22%,#0069A8_50%,#BAE6FD_78%,#FFFFFF_100%)]" aria-hidden="true"></div>
                <div class="mx-auto w-full max-w-[1280px] px-5 py-11 sm:px-8 sm:py-12 lg:px-12">
                    <div class="grid grid-cols-1 gap-10 md:grid-cols-12 md:gap-8">
                        <div class="md:col-span-5">
                            <a href="{{ $siteFooterProps['homeHref'] }}" class="inline-flex items-center gap-2.5">
                                <img src="{{ $siteFooterProps['logoSrc'] }}"
                                     alt="Logo Satu Data Sistem Informasi UNUSA"
                                     width="30"
                                     height="30"
                                     class="h-[30px] w-[30px] shrink-0 object-contain" />
                                <span class="text-[15.5px] font-extrabold tracking-tight text-[#0F2747]">{{ $siteFooterProps['brandTitle'] }}</span>
                            </a>
                            <p class="mt-3 max-w-[270px] text-[13px] leading-relaxed text-[#64748B]">{{ $siteFooterProps['tagline'] }}</p>
                            <p class="mt-5 text-[12px] tabular-nums text-[#64748B]">{{ $siteFooterProps['copyrightText'] }}</p>
                        </div>

                        <nav aria-label="{{ $siteFooterProps['navAriaLabel'] }}" class="grid grid-cols-2 gap-x-8 gap-y-8 sm:grid-cols-3 md:col-span-7 md:pl-8">
                            @foreach($siteFooterProps['columns'] as $fCol)
                                <div class="min-w-0">
                                    <p class="text-[12.5px] font-medium text-[#64748B]">{{ $fCol['heading'] }}</p>
                                    <ul class="mt-3.5 space-y-2.5">
                                        @foreach($fCol['items'] as $fItem)
                                            <li>
                                                @if(!empty($fItem['href']))
                                                    <a href="{{ $fItem['href'] }}" class="inline-flex py-0.5 text-[13.5px] font-semibold text-[#0F2747] transition-colors hover:text-[#0069A8]">{{ $fItem['label'] }}</a>
                                                @else
                                                    <span class="text-[13.5px] leading-relaxed font-medium text-[#475569]">{{ $fItem['label'] }}</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </nav>
                    </div>
                </div>
                <div class="h-[2px] w-full bg-[linear-gradient(90deg,#FFFFFF_0%,#BAE6FD_22%,#0069A8_50%,#BAE6FD_78%,#FFFFFF_100%)]" aria-hidden="true"></div>
            </footer>
        </div>
    @endunless

    @unless(request()->routeIs('panel.*', 'login'))
        <div id="sd-react-scroll-root" data-react-scroll-mount></div>
    @endunless

    <x-toast />
    <x-confirm-modal />

    @stack('scripts')
</body>
</html>
