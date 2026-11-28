<!DOCTYPE html>
<html lang="{{ $appLang }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Satu Data Sistem Informasi UNUSA')</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/lucide@latest"></script>

    @stack('styles')
</head>
@php
    $hasHeroTop = request()->routeIs('beranda', 'dashboard', 'dataset', 'berita', 'pengisian-data', 'tentang-kami');
@endphp
<body class="flex min-h-screen flex-col bg-white text-ink antialiased selection:bg-sky-100 selection:text-benhur"
      x-data="{ mobileOpen: false, berandaDrop: false, tentangDrop: false }"
      @keydown.escape.window="mobileOpen = false; berandaDrop = false; tentangDrop = false">
    <a href="#main-content" class="skip-link">{{ $t('Lewati ke konten utama', 'Skip to main content') }}</a>

    @unless(View::hasSection('hideHeader'))
    <!-- Top Header — Floating Frosted Glass Pills (Sunrock-style over Hero, Adaptive White on Scroll) -->
    <header class="{{ $hasHeroTop ? 'fixed inset-x-0 top-0' : 'sticky top-0' }} z-40 transition-all duration-300"
            x-data="{ scrolled: false, overHero: {{ $hasHeroTop ? 'true' : 'false' }} }"
            @scroll.window="scrolled = window.scrollY > 36;"
            :class="(overHero && !scrolled && !mobileOpen) ? 'bg-gradient-to-b from-[#0a1d3a]/45 via-[#0a1d3a]/15 to-transparent' : 'bg-white/90 shadow-[0_10px_30px_-16px_rgba(15,39,71,0.18)] backdrop-blur-xl'">
        <div class="flex h-16 w-full items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('beranda') }}" class="group flex min-w-0 items-center gap-2.5">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl text-white shadow-xs transition-all duration-200 group-hover:scale-105 sm:h-9 sm:w-9"
                      :class="(overHero && !scrolled && !mobileOpen) ? 'border border-white/25 bg-white/18 backdrop-blur-md' : 'bg-gradient-to-br from-[#00A6F4] via-[#0069A8] to-[#182654]'">
                    <i data-lucide="database" class="h-4 w-4 sm:h-5 sm:w-5" aria-hidden="true"></i>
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

            <!-- Desktop Navigation: Floating Frosted Glass Pills -->
            <nav class="hidden flex-1 items-center justify-center gap-1.5 lg:flex xl:gap-2" aria-label="Menu utama">
                <div class="relative flex items-center"
                     @mouseenter="berandaDrop = true"
                     @mouseleave="berandaDrop = false"
                     @click.outside="berandaDrop = false">
                    <div class="flex items-center rounded-full transition-all duration-200"
                         :class="{{ request()->routeIs('beranda') ? 'true' : 'false' }}
                             ? ((overHero && !scrolled && !mobileOpen) ? 'bg-white font-bold text-[#0F2747] shadow-[0_6px_18px_-6px_rgba(6,18,40,0.45)]' : 'bg-[#0069A8] font-bold text-white shadow-xs')
                             : ((overHero && !scrolled && !mobileOpen) ? 'border border-white/22 bg-white/14 font-medium text-white/95 backdrop-blur-md hover:border-white/40 hover:bg-white/24 hover:text-white' : 'border border-[#0F2747]/10 bg-[#F1F6FC]/90 font-medium text-[#334155] hover:border-[#0069A8]/35 hover:bg-[#E4F0FA] hover:text-[#0F2747]')">
                        <a href="{{ route('beranda') }}"
                           class="flex items-center py-2 pr-1.5 pl-4 text-[13px] whitespace-nowrap xl:text-[13.5px]">
                            {{ $t('Beranda', 'Home') }}
                        </a>
                        <button type="button"
                                @click="berandaDrop = !berandaDrop"
                                :aria-expanded="berandaDrop"
                                aria-label="{{ $t('Submenu Beranda', 'Home submenu') }}"
                                class="grid h-[34px] w-7 place-items-center rounded-r-full pr-1">
                            <i data-lucide="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" :class="{ 'rotate-180': berandaDrop }" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div x-show="berandaDrop"
                         x-cloak
                         x-transition:enter="transition duration-150 ease-out"
                         x-transition:enter-start="opacity-0 translate-y-1.5 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition duration-100 ease-in"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                         class="absolute top-full left-1/2 z-50 w-64 -translate-x-1/2 pt-2.5">
                        <div class="rounded-2xl border border-[#0F2747]/10 bg-white/96 p-1.5 shadow-xl shadow-slate-900/12 backdrop-blur-md">
                            <a href="{{ route('beranda') }}#profil-prodi" @click="berandaDrop = false" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-[#45556C] transition-colors hover:bg-[#F0F9FF] hover:text-[#0069A8]">
                                <i data-lucide="compass" class="h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                                <span>{{ $t('Profil Program Studi', 'Study Program Profile') }}</span>
                            </a>
                            <a href="{{ route('beranda') }}#berita" @click="berandaDrop = false" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-[#45556C] transition-colors hover:bg-[#F0F9FF] hover:text-[#0069A8]">
                                <i data-lucide="newspaper" class="h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                                <span>{{ $t('Berita Prodi', 'Program News') }}</span>
                            </a>
                            <a href="{{ route('beranda') }}#prestasi" @click="berandaDrop = false" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-[#45556C] transition-colors hover:bg-[#F0F9FF] hover:text-[#0069A8]">
                                <i data-lucide="award" class="h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                                <span>{{ $t('Prestasi Mahasiswa', 'Student Achievements') }}</span>
                            </a>
                            <a href="{{ route('beranda') }}#dosen" @click="berandaDrop = false" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-[#45556C] transition-colors hover:bg-[#F0F9FF] hover:text-[#0069A8]">
                                <i data-lucide="users" class="h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                                <span>{{ $t('Data Dosen', 'Lecturers') }}</span>
                            </a>
                            <a href="{{ route('beranda') }}#kurikulum" @click="berandaDrop = false" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-[#45556C] transition-colors hover:bg-[#F0F9FF] hover:text-[#0069A8]">
                                <i data-lucide="book-open" class="h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                                <span>{{ $t('Kurikulum', 'Curriculum') }}</span>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('dashboard') }}"
                   class="flex items-center rounded-full px-4 py-2 text-[13px] whitespace-nowrap transition-all duration-200 xl:text-[13.5px]"
                   :class="{{ request()->routeIs('dashboard') ? 'true' : 'false' }}
                       ? ((overHero && !scrolled && !mobileOpen) ? 'bg-white font-bold text-[#0F2747] shadow-[0_6px_18px_-6px_rgba(6,18,40,0.45)]' : 'bg-[#0069A8] font-bold text-white shadow-xs')
                       : ((overHero && !scrolled && !mobileOpen) ? 'border border-white/22 bg-white/14 font-medium text-white/95 backdrop-blur-md hover:border-white/40 hover:bg-white/24 hover:text-white' : 'border border-[#0F2747]/10 bg-[#F1F6FC]/90 font-medium text-[#334155] hover:border-[#0069A8]/35 hover:bg-[#E4F0FA] hover:text-[#0F2747]')">
                    Dashboard
                </a>

                <a href="{{ route('dataset') }}"
                   class="flex items-center rounded-full px-4 py-2 text-[13px] whitespace-nowrap transition-all duration-200 xl:text-[13.5px]"
                   :class="{{ request()->routeIs('dataset*') ? 'true' : 'false' }}
                       ? ((overHero && !scrolled && !mobileOpen) ? 'bg-white font-bold text-[#0F2747] shadow-[0_6px_18px_-6px_rgba(6,18,40,0.45)]' : 'bg-[#0069A8] font-bold text-white shadow-xs')
                       : ((overHero && !scrolled && !mobileOpen) ? 'border border-white/22 bg-white/14 font-medium text-white/95 backdrop-blur-md hover:border-white/40 hover:bg-white/24 hover:text-white' : 'border border-[#0F2747]/10 bg-[#F1F6FC]/90 font-medium text-[#334155] hover:border-[#0069A8]/35 hover:bg-[#E4F0FA] hover:text-[#0F2747]')">
                    Dataset
                </a>

                <a href="{{ route('berita') }}"
                   class="flex items-center rounded-full px-4 py-2 text-[13px] whitespace-nowrap transition-all duration-200 xl:text-[13.5px]"
                   :class="{{ request()->routeIs('berita*') ? 'true' : 'false' }}
                       ? ((overHero && !scrolled && !mobileOpen) ? 'bg-white font-bold text-[#0F2747] shadow-[0_6px_18px_-6px_rgba(6,18,40,0.45)]' : 'bg-[#0069A8] font-bold text-white shadow-xs')
                       : ((overHero && !scrolled && !mobileOpen) ? 'border border-white/22 bg-white/14 font-medium text-white/95 backdrop-blur-md hover:border-white/40 hover:bg-white/24 hover:text-white' : 'border border-[#0F2747]/10 bg-[#F1F6FC]/90 font-medium text-[#334155] hover:border-[#0069A8]/35 hover:bg-[#E4F0FA] hover:text-[#0F2747]')">
                    {{ $t('Berita', 'News') }}
                </a>

                <a href="{{ route('pengisian-data') }}"
                   class="flex items-center rounded-full px-4 py-2 text-[13px] whitespace-nowrap transition-all duration-200 xl:text-[13.5px]"
                   :class="{{ request()->routeIs('pengisian-data') ? 'true' : 'false' }}
                       ? ((overHero && !scrolled && !mobileOpen) ? 'bg-white font-bold text-[#0F2747] shadow-[0_6px_18px_-6px_rgba(6,18,40,0.45)]' : 'bg-[#0069A8] font-bold text-white shadow-xs')
                       : ((overHero && !scrolled && !mobileOpen) ? 'border border-white/22 bg-white/14 font-medium text-white/95 backdrop-blur-md hover:border-white/40 hover:bg-white/24 hover:text-white' : 'border border-[#0F2747]/10 bg-[#F1F6FC]/90 font-medium text-[#334155] hover:border-[#0069A8]/35 hover:bg-[#E4F0FA] hover:text-[#0F2747]')">
                    {{ $t('Pengisian Data', 'Data Submission') }}
                </a>

                <div class="relative flex items-center"
                     @mouseenter="tentangDrop = true"
                     @mouseleave="tentangDrop = false"
                     @click.outside="tentangDrop = false">
                    <div class="flex items-center rounded-full transition-all duration-200"
                         :class="{{ request()->routeIs('tentang-kami') ? 'true' : 'false' }}
                             ? ((overHero && !scrolled && !mobileOpen) ? 'bg-white font-bold text-[#0F2747] shadow-[0_6px_18px_-6px_rgba(6,18,40,0.45)]' : 'bg-[#0069A8] font-bold text-white shadow-xs')
                             : ((overHero && !scrolled && !mobileOpen) ? 'border border-white/22 bg-white/14 font-medium text-white/95 backdrop-blur-md hover:border-white/40 hover:bg-white/24 hover:text-white' : 'border border-[#0F2747]/10 bg-[#F1F6FC]/90 font-medium text-[#334155] hover:border-[#0069A8]/35 hover:bg-[#E4F0FA] hover:text-[#0F2747]')">
                        <a href="{{ route('tentang-kami') }}"
                           class="flex items-center py-2 pr-1.5 pl-4 text-[13px] whitespace-nowrap xl:text-[13.5px]">
                            {{ $t('Tentang kami', 'About us') }}
                        </a>
                        <button type="button"
                                @click="tentangDrop = !tentangDrop"
                                :aria-expanded="tentangDrop"
                                aria-label="{{ $t('Submenu Tentang kami', 'About us submenu') }}"
                                class="grid h-[34px] w-7 place-items-center rounded-r-full pr-1">
                            <i data-lucide="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" :class="{ 'rotate-180': tentangDrop }" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div x-show="tentangDrop"
                         x-cloak
                         x-transition:enter="transition duration-150 ease-out"
                         x-transition:enter-start="opacity-0 translate-y-1.5 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition duration-100 ease-in"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                         class="absolute top-full left-1/2 z-50 w-60 -translate-x-1/2 pt-2.5">
                        <div class="rounded-2xl border border-[#0F2747]/10 bg-white/96 p-1.5 shadow-xl shadow-slate-900/12 backdrop-blur-md">
                            <a href="{{ route('tentang-kami') }}#sejarah" @click="tentangDrop = false" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-[#45556C] transition-colors hover:bg-[#F0F9FF] hover:text-[#0069A8]">
                                <i data-lucide="history" class="h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                                <span>{{ $t('Sejarah Prodi', 'History') }}</span>
                            </a>
                            <a href="{{ route('tentang-kami') }}#tentang-prodi" @click="tentangDrop = false" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-[#45556C] transition-colors hover:bg-[#F0F9FF] hover:text-[#0069A8]">
                                <i data-lucide="target" class="h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                                <span>{{ $t('Visi & Misi', 'Vision & Mission') }}</span>
                            </a>
                            <a href="{{ route('tentang-kami') }}#dosen-prodi" @click="tentangDrop = false" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-[#45556C] transition-colors hover:bg-[#F0F9FF] hover:text-[#0069A8]">
                                <i data-lucide="graduation-cap" class="h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                                <span>{{ $t('Dosen Tetap', 'Lecturers') }}</span>
                            </a>
                            <a href="{{ route('tentang-kami') }}#detail-prodi" @click="tentangDrop = false" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-[#45556C] transition-colors hover:bg-[#F0F9FF] hover:text-[#0069A8]">
                                <i data-lucide="building-2" class="h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                                <span>{{ $t('Detail Prodi', 'Program Details') }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Language & Account Frosted Pills -->
            <div class="hidden items-center gap-2 lg:flex xl:gap-2.5">
                <div class="flex shrink-0 rounded-full p-0.5 text-xs font-semibold transition-all duration-200"
                     :class="(overHero && !scrolled && !mobileOpen) ? 'border border-white/22 bg-white/14 backdrop-blur-md' : 'border border-[#0F2747]/12 bg-[#F1F6FC]'"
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
                    :class="(overHero && !scrolled && !mobileOpen) ? 'border border-white/25 bg-white/16 text-white backdrop-blur-md hover:bg-white/25' : 'border border-[#0F2747]/14 bg-[#F1F6FC] text-[#0F2747] hover:border-[#0069A8]'"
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
        <footer class="relative bg-gradient-to-b from-white via-[#F4F8FD] to-[#EDF4FC] text-[#475569]">
            <div class="sd-grad-line-center" aria-hidden="true"></div>
            <div class="grid w-full grid-cols-1 gap-10 px-4 py-14 text-sm sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-10 xl:px-12">
                <div class="space-y-4">
                    <a href="{{ route('beranda') }}" class="inline-flex items-center gap-2.5 font-extrabold text-[#0F2747]">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-[#0069A8] to-[#164988] text-white shadow-sm">
                            <i data-lucide="database" class="h-4.5 w-4.5" aria-hidden="true"></i>
                        </span>
                        <span class="leading-tight">
                            <span class="block text-[15px] font-extrabold tracking-tight text-[#0F2747]">Satu Data Sistem Informasi</span>
                            <span class="block text-[11px] font-bold tracking-wider text-[#0069A8]">UNUSA</span>
                        </span>
                    </a>
                    <p class="max-w-xs text-xs leading-relaxed text-[#475569]">
                        {{ $t(
                            'Portal data terintegrasi Program Studi Sistem Informasi, Universitas Nahdlatul Ulama Surabaya untuk tata kelola data yang akurat dan berkelanjutan.',
                            'Integrated data portal of the Information Systems Study Program, Universitas Nahdlatul Ulama Surabaya for accurate and sustainable data governance.'
                        ) }}
                    </p>
                </div>

                <div>
                    <p class="text-[11px] font-bold tracking-[0.14em] text-[#0069A8] uppercase">{{ $t('Navigasi', 'Navigation') }}</p>
                    <nav class="mt-4 flex flex-col gap-2.5 text-[13px] font-medium" aria-label="Tautan cepat footer">
                        <a href="{{ route('beranda') }}" class="w-fit text-[#334155] transition hover:text-[#0069A8]">{{ $t('Beranda', 'Home') }}</a>
                        <a href="{{ route('dashboard') }}" class="w-fit text-[#334155] transition hover:text-[#0069A8]">Dashboard</a>
                        <a href="{{ route('dataset') }}" class="w-fit text-[#334155] transition hover:text-[#0069A8]">Dataset</a>
                        <a href="{{ route('berita') }}" class="w-fit text-[#334155] transition hover:text-[#0069A8]">{{ $t('Berita', 'News') }}</a>
                        <a href="{{ route('tentang-kami') }}" class="w-fit text-[#334155] transition hover:text-[#0069A8]">{{ $t('Tentang kami', 'About us') }}</a>
                    </nav>
                </div>

                <div>
                    <p class="text-[11px] font-bold tracking-[0.14em] text-[#0069A8] uppercase">{{ $t('Layanan Data', 'Data Services') }}</p>
                    <div class="mt-4 flex flex-col gap-2.5 text-[13px] font-medium">
                        <a href="{{ route('pengisian-data') }}" class="w-fit text-[#334155] transition hover:text-[#0069A8]">{{ $t('Pengisian Data Sivitas', 'Data Submission') }}</a>
                        <a href="{{ route('dataset') }}" class="w-fit text-[#334155] transition hover:text-[#0069A8]">{{ $t('Katalog & Arsip Data', 'Dataset & Archive Catalog') }}</a>
                        <a href="{{ route('beranda') }}#kurikulum" class="w-fit text-[#334155] transition hover:text-[#0069A8]">{{ $t('Kurikulum Prodi', 'Program Curriculum') }}</a>
                        <a href="{{ route('beranda') }}#dosen" class="w-fit text-[#334155] transition hover:text-[#0069A8]">{{ $t('Direktori Dosen', 'Lecturer Directory') }}</a>
                    </div>
                </div>

                <div>
                    <p class="text-[11px] font-bold tracking-[0.14em] text-[#0069A8] uppercase">{{ $t('Kontak', 'Contact') }}</p>
                    <div class="mt-4 space-y-3 text-[13px] text-[#475569]">
                        <p class="flex items-start gap-2.5">
                            <i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                            <span class="leading-relaxed text-[#475569]">{{ $siteProfil?->alamat ?? 'Kampus B UNUSA, Jl. Jemursari No. 51-57, Surabaya, Jawa Timur 60237' }}</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <i data-lucide="mail" class="h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                            <span class="font-medium text-[#0F2747]">{{ $siteProfil?->email ?? 'si@unusa.ac.id' }}</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <i data-lucide="phone" class="h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                            <span class="font-medium text-[#0F2747]">{{ $siteProfil?->telp ?? '(031) 8291920' }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="sd-grad-line-center" aria-hidden="true"></div>
            <div class="flex flex-col items-center justify-between gap-2 px-4 py-5 text-xs text-[#64748B] sm:flex-row sm:px-6 lg:px-10 xl:px-12">
                <p>© {{ date('Y') }} Satu Data Sistem Informasi UNUSA. {{ $t('Seluruh hak cipta dilindungi.', 'All rights reserved.') }}</p>
                <p class="font-medium text-[#475569]">{{ $t('Portal Data Resmi Program Studi Sistem Informasi UNUSA', 'Official Data Portal of UNUSA Information Systems') }}</p>
            </div>
        </footer>
    @endunless

    <x-toast />
    <x-confirm-modal />

    @stack('scripts')
</body>
</html>
