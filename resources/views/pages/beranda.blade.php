@extends('layouts.app')

@section('title', 'Satu Data Sistem Informasi UNUSA')

@push('styles')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:ital,wdth,wght@0,62..125,100..900;1,62..125,100..900&family=Jost:wght@200..500&display=swap">
@endpush

@section('content')
@php
    $kurikulumList = $kurikulum->map(fn ($c) => [
        'id' => $c->id,
        'tahun' => $c->tahun,
        'semester' => $c->semester,
        'kode' => $c->kode,
        'nama' => $c->nama,
        'sks' => $c->sks,
        'pilihan' => $c->pilihan,
    ])->values()->all();
    $years = $kurikulum->pluck('tahun')->unique()->sortDesc()->values()->all();
    $activeYear = $years[0] ?? (int) date('Y');

    $dosenList = $dosen->map(fn ($d) => [
        'nama' => $d->nama,
        'nidn' => $d->nidn,
        'jabatan' => $d->jabatan,
        'pendidikan' => $d->pendidikan,
        'bidang' => $d->bidang,
        'foto' => $d->foto,
        'email' => $d->email,
        'mataKuliah' => $d->mata_kuliah,
        'profil' => $d->profil,
        'initials' => $d->initials(),
    ])->values()->all();

    $berdiriYear = is_numeric($profil?->berdiri) ? (int) $profil->berdiri : 2016;
    $currentYear = (int) date('Y');
    $totalSksAll = (int) $kurikulum->where('tahun', $activeYear)->sum('sks');

    $classifyDomain = static function (string $code): string {
        if (str_starts_with($code, 'KT-AKD') || str_starts_with($code, 'KT-MHS')) {
            return 'pendidikan';
        }
        if (str_starts_with($code, 'KT-TRD')) {
            return 'tridharma';
        }
        return 'tatakelola';
    };

    $domainCounts = [
        'all' => $categories->count(),
        'pendidikan' => 0,
        'tridharma' => 0,
        'tatakelola' => 0,
    ];
    foreach ($categories as $catItem) {
        $dom = $classifyDomain((string) $catItem->code);
        $domainCounts[$dom]++;
    }

    $domainTabs = [
        'all' => $t('Semua Bidang Data', 'All Data Domains'),
        'pendidikan' => $t('Akademik & Kemahasiswaan', 'Academic & Student Affairs'),
        'tridharma' => $t('Penelitian & Pengabdian', 'Research & Outreach'),
        'tatakelola' => $t('SDM, Mutu & Tata Kelola', 'HR, Quality & Governance'),
    ];
@endphp

<main class="sd-alto"
      data-beranda-alto
      x-data="berandaPageData(@js($kurikulumList), {{ $activeYear }}, @js($dosenList), {{ $prestasi->count() }})">

    <div class="sd-alto-page">
        <!-- ================================================================
             BAND 1: HERO — Architectural UNUSA Campus Spotlight
             ================================================================ -->
        <section class="ac-hero" aria-label="Satu Data Sistem Informasi UNUSA">
            <div class="ac-hero-stage">
                <img src="{{ asset('images/kampus-unusa.jpg') }}"
                     alt="Gedung kampus Universitas Nahdlatul Ulama Surabaya"
                     width="1600"
                     height="900"
                     fetchpriority="high"
                     class="ac-hero-photo" />
                <div class="ac-hero-shade" aria-hidden="true"></div>

                <div class="ac-hero-layout">
                    <h1 class="ac-hero-title">
                        <span class="ac-line">SATU DATA</span>
                        <span class="ac-line">SISTEM INFORMASI</span>
                        <span class="ac-hero-subtitle">
                            {{ $t('Portal Data Terintegrasi · Universitas Nahdlatul Ulama Surabaya', 'Integrated Data Portal · Universitas Nahdlatul Ulama Surabaya') }}
                        </span>
                    </h1>

                    <div class="ac-field-cap">
                        <p class="ac-eyebrow text-[#B8C7D9]">
                            UNUSA · Surabaya · {{ $heroStats['datasets'] }} Dataset · {{ $heroStats['categories'] }} {{ $t('Kategori', 'Categories') }}
                        </p>
                        <p class="ac-field-desc">
                            {{ $t(
                                'Statistik, katalog dataset resmi, arsip berkala, dan analitik tridharma yang dikelola secara sistematis, tervalidasi, dan berkelanjutan.',
                                'Official statistics, curated datasets, periodic archives, and tridharma analytics managed systematically and sustainably.'
                            ) }}
                        </p>
                        <div class="ac-hero-actions">
                            <a href="{{ route('dashboard') }}" class="ac-btn-editorial">
                                <span>{{ $t('Jelajahi Dashboard', 'Explore Dashboard') }}</span>
                                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('dataset') }}" class="ac-btn-outline-light">
                                <span>{{ $t('Katalog Dataset', 'Dataset Catalog') }}</span>
                            </a>
                            <a href="{{ route('pengisian-data') }}" class="ac-btn-outline-light">
                                <span>{{ $t('Pengisian Data', 'Data Submission') }}</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Vertical Timeline HUD -->
                <div class="ac-hud" aria-hidden="true">
                    <div class="ac-hud-scale">
                        <span>{{ $berdiriYear }}</span>
                        <div class="ac-hud-rail">
                            <i class="ac-hud-progress"></i>
                            <i class="ac-hud-mark"></i>
                        </div>
                        <span>{{ $currentYear }}</span>
                    </div>
                    <div class="ac-hud-read">
                        <b><span data-hud-year data-start-year="{{ $berdiriYear }}" data-end-year="{{ $currentYear }}">{{ $berdiriYear }}</span></b>
                        <small>Sistem Informasi</small>
                        <small>{{ $heroStats['datasets'] + $heroStats['archives'] }} Sumber Data</small>
                    </div>
                </div>

                <div class="ac-grain" aria-hidden="true"></div>
            </div>
        </section>

        <!-- ================================================================
             BAND 2: PROFIL PROGRAM STUDI (#profil-prodi)
             ================================================================ -->
        <section id="profil-prodi" class="ac-crop scroll-mt-16">
            <div class="ac-crop-stage">
                <span class="ac-disc" aria-hidden="true"></span>
                <h2 class="ac-crop-title">
                    <span class="ac-line">SISTEM</span>
                    <span class="ac-line">INFORMASI</span>
                </h2>
            </div>

            <p class="ac-crop-body" data-rise>
                {{ $profil?->deskripsi ?: $t('Program Studi Sistem Informasi Universitas Nahdlatul Ulama Surabaya mengelola data akademik, kemahasiswaan, penelitian, dan tata kelola mutu secara terpadu.', 'Information Systems Study Program at UNUSA manages academic, student, research, and quality governance data in an integrated portal.') }}
            </p>

            @if($profil?->visi)
                <p class="ac-crop-visi" data-rise>
                    <strong class="block text-[11px] font-bold tracking-[0.2em] text-[#0069A8] uppercase">Visi</strong>
                    <span class="mt-1.5 block">{{ $profil->visi }}</span>
                </p>
            @endif

            <dl class="ac-crop-stats" data-rise>
                <div>
                    <dt>{{ $t('Akreditasi', 'Accreditation') }}</dt>
                    <dd>{{ $profil?->akreditasi ?: '-' }}</dd>
                </div>
                <div>
                    <dt>{{ $t('Dataset Terbit', 'Published Datasets') }}</dt>
                    <dd>{{ $heroStats['datasets'] }}</dd>
                </div>
                <div>
                    <dt>{{ $t('Dosen Tetap', 'Lecturers') }}</dt>
                    <dd>{{ $dosen->count() }}</dd>
                </div>
                <div>
                    <dt>{{ $t('Prestasi Mahasiswa', 'Achievements') }}</dt>
                    <dd>{{ $prestasi->count() }}</dd>
                </div>
            </dl>

            @if(! empty($profil?->misi))
                <div class="ac-misi-wrap" data-rise>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="ac-eyebrow text-[#0F2747]">{{ $t('Misi Program Studi', 'Program Mission') }}</p>
                        <a href="{{ route('tentang-kami') }}" class="text-xs font-bold tracking-wider text-[#0069A8] uppercase hover:underline">
                            {{ $t('Selengkapnya di Tentang kami', 'More in About us') }} →
                        </a>
                    </div>
                    <ol class="ac-misi-grid">
                        @foreach($profil->misi as $mIdx => $misiItem)
                            <li class="ac-misi-item">
                                <span class="ac-misi-num">{{ $mIdx + 1 }}</span>
                                <span>{{ $misiItem }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </section>

        <!-- ================================================================
             BAND 3: CAKUPAN BIDANG & DIREKTORI KATEGORI DATA RESMI
             ================================================================ -->
        <section class="ac-domains" aria-label="Cakupan Bidang Data Program Studi">
            <div class="ac-domains-grid">
                <div class="ac-domains-side">
                    <p class="ac-eyebrow text-[#0069A8]">
                        {{ $t('Klasifikasi & Taksonomi Data', 'Data Classification & Taxonomy') }}
                    </p>
                    <h2 class="ac-domains-title">
                        {{ $t('Cakupan Bidang Data Program Studi', 'Study Program Data Domains') }}
                    </h2>
                    <p class="ac-domains-desc">
                        {{ $t(
                            'Seluruh instrumen, dataset tervalidasi, dan arsip berkala dikelompokkan ke dalam kategori data resmi Program Studi Sistem Informasi UNUSA. Pilih kategori untuk menelusuri katalog.',
                            'All instruments, validated datasets, and periodic archives are organized into official UNUSA Information Systems data categories. Select any category to explore the catalog.'
                        ) }}
                    </p>

                    <div class="ac-domain-tabs" role="tablist" aria-label="{{ $t('Filter bidang data', 'Filter data domains') }}">
                        @foreach($domainTabs as $dKey => $dLabel)
                            <button type="button"
                                    role="tab"
                                    :aria-selected="activeDomain === @js($dKey) ? 'true' : 'false'"
                                    :class="activeDomain === @js($dKey) ? 'is-on' : ''"
                                    @click="activeDomain = @js($dKey)">
                                <span>{{ $dLabel }}</span>
                                <span class="font-mono text-xs tabular-nums opacity-75">{{ $domainCounts[$dKey] ?? 0 }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('dataset') }}" class="ac-btn-outline-light">
                            <span>{{ $t('Buka Katalog Dataset', 'Open Dataset Catalog') }}</span>
                            <i data-lucide="arrow-right" class="h-4 w-4 text-current" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <div class="ac-domain-list">
                    @foreach($categories as $cat)
                        @php
                            $catDomain = $classifyDomain((string) $cat->code);
                            $catCount = (int) ($categoryDataCounts[$cat->id] ?? 0);
                        @endphp
                        <a href="{{ route('dataset', ['kategori' => $cat->code]) }}"
                           x-show="activeDomain === 'all' || activeDomain === @js($catDomain)"
                           class="ac-domain-card group">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="ac-domain-code">{{ $cat->code }}</span>
                                    <span class="ac-domain-count">{{ $catCount }} {{ $t('data', 'items') }}</span>
                                </div>
                                <h3 class="ac-domain-name transition-colors">{{ $cat->nama_kategori }}</h3>
                                @if($cat->deskripsi)
                                    <p class="ac-domain-copy line-clamp-2">{{ $cat->deskripsi }}</p>
                                @endif
                            </div>

                            <span class="mt-4 inline-flex items-center gap-1.5 text-[11px] font-bold tracking-wider text-[#0069A8] uppercase transition group-hover:text-[#0F2747]">
                                <span>{{ $t('Lihat di katalog', 'View in catalog') }}</span>
                                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 text-[#0069A8]" aria-hidden="true"></i>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ================================================================
             BAND 4: KABAR PRODI (#berita)
             ================================================================ -->
        <section id="berita" class="ac-bean scroll-mt-16">
            @php
                $newsCategories = $berita->pluck('badge')->filter()->unique()->values();
                $leadNews = $berita->first();
                $sideNewsList = $berita->slice(1, 2);
                $gridNewsList = $berita->slice(3);
            @endphp

            <div class="ac-newsroom">
                <div class="ac-news-head">
                    <div>
                        <p class="ac-eyebrow text-[#0069A8]">{{ $t('Publikasi Program Studi', 'Study Program Publications') }}</p>
                        <h2 class="ac-news-title" aria-label="Kabar Prodi">KABAR PRODI</h2>
                        <p class="ac-news-sub">
                            {{ $t(
                                'Sorotan berita terkini, capaian riset dosen, pengabdian masyarakat, dan aktivitas akademik Sistem Informasi UNUSA.',
                                'Latest news highlights, lecturer research achievements, community service, and academic activities at UNUSA Information Systems.'
                            ) }}
                        </p>
                    </div>

                    <div class="ac-news-head-actions">
                        <span class="ac-news-count-pill">
                            <span class="h-2 w-2 rounded-full bg-[#0069A8]" aria-hidden="true"></span>
                            {{ ($totalBerita ?? $berita->count()) }} {{ $t('Publikasi Aktif', 'Published Articles') }}
                        </span>
                        <a href="{{ route('berita') }}" class="ac-btn-outline-light">
                            <span>{{ $t('Semua Berita', 'All News') }}</span>
                            <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                @if($berita->isNotEmpty())
                    @if($newsCategories->count() > 1)
                        <div class="ac-news-filters" role="tablist" aria-label="{{ $t('Filter topik berita', 'Filter news topics') }}">
                            <button type="button"
                                    role="tab"
                                    class="ac-news-filter"
                                    :class="activeNewsCat === 'all' ? 'is-on' : ''"
                                    :aria-selected="activeNewsCat === 'all' ? 'true' : 'false'"
                                    @click="activeNewsCat = 'all'">
                                <span>{{ $t('Semua Topik', 'All Topics') }}</span>
                                <span class="ac-news-filter-n">{{ $berita->count() }}</span>
                            </button>
                            @foreach($newsCategories as $newsCat)
                                <button type="button"
                                        role="tab"
                                        class="ac-news-filter"
                                        :class="activeNewsCat === @js($newsCat) ? 'is-on' : ''"
                                        :aria-selected="activeNewsCat === @js($newsCat) ? 'true' : 'false'"
                                        @click="activeNewsCat = @js($newsCat)">
                                    <span>{{ $newsCat }}</span>
                                    <span class="ac-news-filter-n">{{ $berita->where('badge', $newsCat)->count() }}</span>
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <!-- Default Editorial Bento View -->
                    <div x-show="activeNewsCat === 'all'">
                        <div class="ac-news-bento {{ $sideNewsList->isEmpty() ? 'is-single' : '' }}">
                            @if($leadNews)
                                <a href="{{ route('berita.show', $leadNews->code) }}"
                                   class="ac-news-lead"
                                   x-data="{ imgFailed: false }">
                                    @if($leadNews->image_url)
                                        <img x-show="!imgFailed"
                                             x-on:error="imgFailed = true"
                                             src="{{ $leadNews->image_url }}"
                                             alt="{{ $leadNews->title }}"
                                             loading="lazy"
                                             class="ac-news-lead-photo" />
                                    @endif
                                    <div class="ac-news-lead-scrim" aria-hidden="true"></div>

                                    <div class="ac-news-lead-top">
                                        <span class="ac-news-pill-accent">{{ $leadNews->badge }}</span>
                                        @if($leadNews->corner)
                                            <span class="ac-news-pill-glass">{{ $leadNews->corner }}</span>
                                        @endif
                                    </div>

                                    <div class="ac-news-lead-body">
                                        <h3>{{ $leadNews->title }}</h3>
                                        @if($leadNews->excerpt)
                                            <p>{{ $leadNews->excerpt }}</p>
                                        @endif
                                        <div class="ac-news-lead-meta">
                                            <div class="ac-news-author">
                                                <span class="ac-news-avatar">{{ $leadNews->author_initials ?: 'SI' }}</span>
                                                <span>{{ $leadNews->author }} · {{ $leadNews->date_label }} · {{ $leadNews->read_minutes }} {{ $t('menit baca', 'min read') }}</span>
                                            </div>
                                            <span class="ac-news-cta">
                                                {{ $t('Baca berita', 'Read article') }}
                                                <i data-lucide="arrow-up-right" class="h-4 w-4" aria-hidden="true"></i>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endif

                            @if($sideNewsList->isNotEmpty())
                                <div class="ac-news-stack">
                                    @foreach($sideNewsList as $sideNews)
                                        <a href="{{ route('berita.show', $sideNews->code) }}"
                                           class="ac-news-side"
                                           x-data="{ imgFailed: false }">
                                            <div class="ac-news-side-thumb">
                                                @if($sideNews->image_url)
                                                    <img x-show="!imgFailed"
                                                         x-on:error="imgFailed = true"
                                                         src="{{ $sideNews->image_url }}"
                                                         alt="{{ $sideNews->title }}"
                                                         loading="lazy" />
                                                @endif
                                                <i data-lucide="newspaper"
                                                   class="h-8 w-8 text-[#6FB6E3]/60"
                                                   aria-hidden="true"
                                                   x-show="{{ $sideNews->image_url ? 'imgFailed' : 'true' }}"></i>
                                            </div>
                                            <div class="ac-news-side-body">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="ac-news-tag">{{ $sideNews->badge }}</span>
                                                    @if($sideNews->corner)
                                                        <span class="text-[11px] font-medium text-[#64748B]">{{ $sideNews->corner }}</span>
                                                    @endif
                                                </div>
                                                <h4>{{ $sideNews->title }}</h4>
                                                @if($sideNews->excerpt)
                                                    <p>{{ $sideNews->excerpt }}</p>
                                                @endif
                                                <div class="ac-news-side-foot">
                                                    <span>{{ $sideNews->date_label }} · {{ $sideNews->read_minutes }} {{ $t('mnt', 'min') }}</span>
                                                    <span class="ac-news-inline-arrow">
                                                        {{ $t('Selengkapnya', 'Read') }}
                                                        <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        @if($gridNewsList->isNotEmpty())
                            <div class="ac-news-grid">
                                @foreach($gridNewsList as $gridNews)
                                    <a href="{{ route('berita.show', $gridNews->code) }}"
                                       class="ac-news-card"
                                       x-data="{ imgFailed: false }">
                                        <div class="ac-news-card-media">
                                            @if($gridNews->image_url)
                                                <img x-show="!imgFailed"
                                                     x-on:error="imgFailed = true"
                                                     src="{{ $gridNews->image_url }}"
                                                     alt="{{ $gridNews->title }}"
                                                     loading="lazy" />
                                            @endif
                                            <div class="ac-news-card-scrim" aria-hidden="true"></div>
                                            <span class="ac-news-card-badge">{{ $gridNews->badge }}</span>
                                            @if($gridNews->corner)
                                                <span class="ac-news-card-corner">{{ $gridNews->corner }}</span>
                                            @endif
                                        </div>
                                        <div class="ac-news-card-body">
                                            <h4>{{ $gridNews->title }}</h4>
                                            @if($gridNews->excerpt)
                                                <p>{{ $gridNews->excerpt }}</p>
                                            @endif
                                            <div class="ac-news-card-foot">
                                                <div class="ac-news-author">
                                                    <span class="ac-news-avatar is-sm">{{ $gridNews->author_initials ?: 'SI' }}</span>
                                                    <span>{{ $gridNews->author }}</span>
                                                </div>
                                                <span>{{ $gridNews->date_label }} · {{ $gridNews->read_minutes }}m</span>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Filtered Topic Grid -->
                    <div x-show="activeNewsCat !== 'all'" x-cloak class="ac-news-grid">
                        @foreach($berita as $fNews)
                            <a href="{{ route('berita.show', $fNews->code) }}"
                               x-show="activeNewsCat === @js($fNews->badge)"
                               class="ac-news-card"
                               x-data="{ imgFailed: false }">
                                <div class="ac-news-card-media">
                                    @if($fNews->image_url)
                                        <img x-show="!imgFailed"
                                             x-on:error="imgFailed = true"
                                             src="{{ $fNews->image_url }}"
                                             alt="{{ $fNews->title }}"
                                             loading="lazy" />
                                    @endif
                                    <div class="ac-news-card-scrim" aria-hidden="true"></div>
                                    <span class="ac-news-card-badge">{{ $fNews->badge }}</span>
                                    @if($fNews->corner)
                                        <span class="ac-news-card-corner">{{ $fNews->corner }}</span>
                                    @endif
                                </div>
                                <div class="ac-news-card-body">
                                    <h4>{{ $fNews->title }}</h4>
                                    @if($fNews->excerpt)
                                        <p>{{ $fNews->excerpt }}</p>
                                    @endif
                                    <div class="ac-news-card-foot">
                                        <div class="ac-news-author">
                                            <span class="ac-news-avatar is-sm">{{ $fNews->author_initials ?: 'SI' }}</span>
                                            <span>{{ $fNews->author }}</span>
                                        </div>
                                        <span>{{ $fNews->date_label }} · {{ $fNews->read_minutes }}m</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="mx-auto mt-10 max-w-xl rounded-2xl border border-dashed border-slate-300 bg-white/80 p-8 text-center text-sm text-[#475569]">
                        {{ $t('Belum ada berita prodi yang diterbitkan.', 'No program news published yet.') }}
                    </div>
                @endif
            </div>
        </section>

        <!-- ================================================================
             BAND 5: PRESTASI MAHASISWA (#prestasi) — Interactive Spotlight Carousel
             ================================================================ -->
        <section id="prestasi" class="ac-strip scroll-mt-16">
            <div class="ac-strip-stage">
                <div class="ac-strip-head">
                    <div>
                        <p class="ac-eyebrow text-[#6FB6E3] mb-2">{{ $t('Rekognisi & Kompetisi', 'Awards & Recognition') }}</p>
                        <h2>{{ $t('Prestasi Mahasiswa', 'Student Achievements') }}</h2>
                        <p class="mt-3">
                            {{ $t(
                                'Capaian lomba, inovasi teknologi, dan penghargaan akademik mahasiswa Program Studi Sistem Informasi UNUSA.',
                                'Competition awards, tech innovations, and academic recognitions by UNUSA Information Systems students.'
                            ) }}
                        </p>
                    </div>

                    @if($prestasi->count() >= 2)
                        <div class="ac-carousel-toolbar">
                            <span class="ac-carousel-counter"
                                  x-text="String(activePrestasiIdx + 1).padStart(2, '0') + ' / ' + String(prestasiCount).padStart(2, '0')">01 / {{ str_pad((string) $prestasi->count(), 2, '0', STR_PAD_LEFT) }}</span>

                            <button type="button"
                                    class="ac-carousel-btn"
                                    @click="togglePrestasiAutoplay()"
                                    :aria-pressed="prestasiPaused ? 'true' : 'false'"
                                    :aria-label="prestasiPaused ? @js($t('Putar otomatis carousel', 'Resume carousel autoplay')) : @js($t('Jeda otomatis carousel', 'Pause carousel autoplay'))">
                                <svg x-show="!prestasiPaused" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <rect x="6" y="5" width="4" height="14" rx="1" />
                                    <rect x="14" y="5" width="4" height="14" rx="1" />
                                </svg>
                                <svg x-show="prestasiPaused" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M8 5.5v13l11-6.5-11-6.5z" />
                                </svg>
                            </button>

                            <button type="button"
                                    class="ac-carousel-btn"
                                    @click="prevPrestasi()"
                                    aria-label="{{ $t('Prestasi sebelumnya', 'Previous achievement') }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                                </svg>
                            </button>

                            <button type="button"
                                    class="ac-carousel-btn"
                                    @click="nextPrestasi()"
                                    aria-label="{{ $t('Prestasi berikutnya', 'Next achievement') }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>

                @if($prestasi->isNotEmpty())
                    <div class="ac-carousel-shell"
                         role="region"
                         aria-roledescription="carousel"
                         aria-label="{{ $t('Carousel prestasi mahasiswa', 'Student achievements carousel') }}"
                         tabindex="0"
                         @mouseenter="prestasiHovered = true"
                         @mouseleave="prestasiHovered = false"
                         @keydown.arrow-left.prevent="prevPrestasi()"
                         @keydown.arrow-right.prevent="nextPrestasi()"
                         @touchstart.passive="onPrestasiTouchStart($event)"
                         @touchend.passive="onPrestasiTouchEnd($event)">

                        @if($prestasi->count() >= 2)
                            <button type="button"
                                    class="ac-carousel-arrow is-prev"
                                    @click="prevPrestasi()"
                                    aria-label="{{ $t('Geser ke prestasi sebelumnya', 'Slide to previous achievement') }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                                </svg>
                            </button>

                            <button type="button"
                                    class="ac-carousel-arrow is-next"
                                    @click="nextPrestasi()"
                                    aria-label="{{ $t('Geser ke prestasi berikutnya', 'Slide to next achievement') }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        @endif

                        <div class="ac-carousel-viewport">
                            <ol class="ac-carousel-track">
                                @foreach($prestasi as $pIdx => $x)
                                    <li class="ac-carousel-slide {{ $pIdx === 0 ? 'is-active' : '' }}"
                                        :class="prestasiSlideClass({{ $pIdx }})"
                                        @click="if (activePrestasiIdx !== {{ $pIdx }}) goPrestasi({{ $pIdx }})"
                                        data-tone="{{ $pIdx % 4 }}">
                                        <article class="ac-step-card">
                                            <div class="ac-step-pic" x-data="{ imgFailed: false }">
                                                @if($x->foto)
                                                    <img x-show="!imgFailed"
                                                         x-on:error="imgFailed = true"
                                                         src="{{ $x->foto }}"
                                                         alt="Dokumentasi {{ $x->judul }}"
                                                         loading="lazy"
                                                         class="ac-step-photo" />
                                                    <div x-show="!imgFailed" class="absolute inset-0 bg-gradient-to-t from-[#0C0F14]/85 via-transparent to-black/25"></div>
                                                @endif
                                                <i data-lucide="award" class="h-14 w-14 opacity-70" aria-hidden="true" x-show="{{ $x->foto ? 'imgFailed' : 'true' }}"></i>
                                                <span class="ac-step-n">{{ str_pad((string) ($pIdx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                                <span class="ac-step-level">{{ $x->tingkat }}</span>
                                            </div>
                                            <div class="ac-step-content">
                                                <b>{{ $x->peringkat }}</b>
                                                <h3>{{ $x->judul }}</h3>
                                                <p>{{ $x->nama }} · {{ $x->tahun }}</p>
                                            </div>
                                        </article>
                                    </li>
                                @endforeach
                            </ol>
                        </div>

                        @if($prestasi->count() >= 2)
                            <div class="ac-carousel-dots" role="tablist" aria-label="{{ $t('Pilih slide prestasi', 'Select achievement slide') }}">
                                @foreach($prestasi as $pIdx => $x)
                                    <button type="button"
                                            role="tab"
                                            class="ac-carousel-dot {{ $pIdx === 0 ? 'is-on' : '' }}"
                                            :class="activePrestasiIdx === {{ $pIdx }} ? 'is-on' : ''"
                                            :aria-selected="activePrestasiIdx === {{ $pIdx }} ? 'true' : 'false'"
                                            @click="goPrestasi({{ $pIdx }})"
                                            aria-label="Slide {{ $pIdx + 1 }}: {{ $x->judul }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="mx-4 rounded-2xl border border-dashed border-white/20 p-8 text-center text-sm text-[#B8C7D9] sm:mx-10">
                        {{ $t('Belum ada catatan prestasi mahasiswa.', 'No student achievements recorded yet.') }}
                    </div>
                @endif
            </div>
        </section>

        <!-- ================================================================
             BAND 6: DATA DOSEN (#dosen) — Interactive Spotlight & Directory
             ================================================================ -->
        <section id="dosen" class="ac-stick scroll-mt-16">
            <div class="ac-show">
                <p class="ac-show-pill">{{ $t('Tim Pengajar & Peneliti', 'Faculty & Researchers') }}</p>
                <h2 class="ac-display ac-display-red" aria-label="Data Dosen">
                    <span class="ac-line">DATA DOSEN</span>
                </h2>
                <p class="ac-show-sub" data-rise>
                    {{ $t(
                        'Pilih dosen tetap Program Studi Sistem Informasi UNUSA untuk meninjau bidang keahlian, mata kuliah, dan profil akademiknya.',
                        'Select a permanent lecturer of UNUSA Information Systems to inspect their research focus, courses, and academic profile.'
                    ) }}
                </p>
            </div>

            @if($dosen->isNotEmpty())
                <div class="ac-brew">
                    <div class="ac-dosen-stage">
                        <template x-if="currentDosen">
                            <div class="relative h-full w-full">
                                <template x-if="currentDosen.foto && !spotlightImgFailed">
                                    <img :src="currentDosen.foto"
                                         x-on:error="spotlightImgFailed = true"
                                         :alt="'Foto ' + currentDosen.nama"
                                         class="h-full w-full object-cover" />
                                </template>
                                <template x-if="!currentDosen.foto || spotlightImgFailed">
                                    <div class="grid h-full w-full place-items-center bg-gradient-to-br from-[#164988] to-[#0E1E38] text-5xl font-extrabold text-[#F4F1EA]"
                                         x-text="currentDosen.initials"></div>
                                </template>
                                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-[#0C0F14]/90 to-transparent"></div>
                                <div class="absolute right-5 bottom-5 left-5">
                                    <span class="inline-flex rounded-full bg-[#0069A8] px-3 py-1 text-[11px] font-bold text-white" x-text="currentDosen.bidang"></span>
                                    <p class="mt-2 font-mono text-xs text-[#B8C7D9]" x-text="'NIDN · ' + (currentDosen.nidn || '-')"></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div>
                        <div class="ac-blends" role="tablist" aria-label="{{ $t('Pilih dosen', 'Select lecturer') }}">
                            @foreach($dosen as $dIdx => $d)
                                <button type="button"
                                        role="tab"
                                        :aria-selected="activeDosenIdx === {{ $dIdx }} ? 'true' : 'false'"
                                        :class="activeDosenIdx === {{ $dIdx }} ? 'is-on' : ''"
                                        @click="selectDosen({{ $dIdx }})">
                                    {{ $d->nama }}
                                </button>
                            @endforeach
                        </div>

                        <template x-if="currentDosen">
                            <div class="mt-7 border-t border-[#0F2747]/12 pt-7">
                                <p class="text-xs font-bold tracking-[0.16em] text-[#0069A8] uppercase" x-text="currentDosen.jabatan + ' · ' + currentDosen.pendidikan"></p>
                                <h3 class="mt-2 text-2xl font-extrabold tracking-tight text-[#0F2747] sm:text-3xl" x-text="currentDosen.nama"></h3>
                                <p class="mt-3 text-sm leading-relaxed text-[#475569]" x-text="currentDosen.profil || @js($t('Dosen tetap aktif pada Program Studi Sistem Informasi UNUSA.', 'Active permanent lecturer at UNUSA Information Systems.'))"></p>

                                <div class="mt-6 flex flex-wrap items-center gap-3">
                                    <button type="button"
                                            @click="openModal(currentDosen)"
                                            aria-haspopup="dialog"
                                            class="ac-btn-editorial">
                                        <span>{{ $t('Lihat profil lengkap', 'View full profile') }}</span>
                                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            @else
                <div class="mx-auto mt-10 max-w-xl rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-[#475569]">
                    {{ $t('Data dosen belum tersedia.', 'No lecturers available yet.') }}
                </div>
            @endif
        </section>

        <!-- ================================================================
             BAND 7: KURIKULUM (#kurikulum) & DATASET EXPLORER
             ================================================================ -->
        <section id="kurikulum" class="ac-limited scroll-mt-16">
            <div class="ac-limited-head" data-rise>
                <p class="ac-tag-line">{{ $t('Struktur Akademik', 'Academic Curriculum') }}</p>
                <h2>
                    <span>{{ $t('Kurikulum', 'Curriculum') }}</span>
                    <span>Sistem Informasi {{ $activeYear }}</span>
                </h2>
                <p>
                    {{ $t(
                        'Klik setiap semester untuk melihat daftar mata kuliah wajib, mata kuliah pilihan, dan bobot SKS.',
                        'Click any semester to inspect required courses, electives, and credit weights.'
                    ) }}
                </p>

                @if(count($years) > 1)
                    <div class="mt-6 flex justify-center">
                        <select aria-label="{{ $t('Tahun kurikulum', 'Curriculum year') }}"
                                class="h-11 rounded-full border border-[#0F2747]/15 bg-white px-5 text-sm font-semibold text-[#0F2747] shadow-xs outline-none focus:border-[#0069A8]"
                                x-model="selectedYear"
                                @change="openSemesters = []">
                            @foreach($years as $y)
                                <option value="{{ $y }}">{{ $t('Kurikulum', 'Curriculum') }} {{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            <div class="ac-kur-shell">
                <template x-if="semesters.length === 0">
                    <div class="py-10 text-center text-sm text-[#475569]">
                        {{ $t('Kurikulum belum dipublikasikan oleh program studi.', 'The program has not published its curriculum yet.') }}
                    </div>
                </template>

                <template x-for="sem in semesters" :key="sem">
                    <div class="ac-kur-row">
                        <button type="button"
                                @click="toggle(sem)"
                                :aria-expanded="isOpen(sem)"
                                class="flex min-h-[64px] w-full items-center gap-4 px-2 py-4 text-left transition hover:bg-[#0069A8]/[0.04]">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full border text-sm font-extrabold tabular-nums transition-colors"
                                  :class="isOpen(sem) ? 'border-[#0069A8] bg-[#0069A8] text-white' : 'border-[#0F2747]/20 bg-white text-[#0F2747]'"
                                  x-text="sem"></span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-base font-bold text-[#0F2747]" x-text="'Semester ' + sem"></span>
                                <span class="block text-xs text-[#64748B]" x-text="getSemesterSummary(sem)"></span>
                            </span>
                            <svg class="h-5 w-5 shrink-0 text-[#64748B] transition-transform duration-200"
                                 :class="{ 'rotate-180': isOpen(sem) }"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>

                        <div x-show="isOpen(sem)" x-cloak>
                            <ul class="divide-y divide-[#0F2747]/10 border-t border-[#0F2747]/10 bg-[#F8FBFF]">
                                <template x-for="c in getCourses(sem)" :key="c.id">
                                    <li class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-1 px-4 py-3 text-sm sm:grid-cols-[8rem_minmax(0,1fr)_6rem_4.5rem]">
                                        <span class="font-mono text-xs font-semibold text-[#0069A8]" x-text="c.kode"></span>
                                        <span class="row-start-2 min-w-0 font-semibold text-[#0F2747] sm:row-start-auto" x-text="c.nama"></span>
                                        <span class="justify-self-end rounded-full border px-2.5 py-0.5 text-[11px] font-semibold sm:justify-self-start"
                                              :class="c.pilihan ? 'border-amber-300 bg-amber-50 text-amber-800' : 'border-[#0069A8]/25 bg-[#EBF5FC] text-[#0069A8]'"
                                              x-text="c.pilihan ? @js($t('Pilihan', 'Elective')) : @js($t('Wajib', 'Required'))"></span>
                                        <span class="row-start-2 text-right font-bold tabular-nums text-[#0F2747] sm:row-start-auto" x-text="c.sks + ' SKS'"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Total SKS Bar + Quick Search into Dataset Catalog -->
            <div class="mx-auto mt-10 max-w-[1020px]">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#475569]">
                    <span>{{ $t('Total Kurikulum Aktif', 'Active Curriculum Load') }}</span>
                    <strong class="tabular-nums text-[#0F2747]">{{ $totalSksAll }} SKS</strong>
                </div>
                <div class="ac-lot-bar">
                    <i style="transform: scaleX({{ $totalSksAll > 0 ? 1 : 0.15 }})"></i>
                </div>

                <form action="{{ route('dataset') }}"
                      method="GET"
                      class="mt-12 grid grid-cols-1 gap-2 rounded-2xl border border-[#0F2747]/12 bg-white p-2.5 shadow-lg shadow-[#0F2747]/5 md:grid-cols-[1fr_200px_160px_auto]">
                    <label for="bottomSearchQ" class="flex min-h-[44px] items-center gap-2.5 rounded-xl px-3.5 focus-within:bg-[#F4F8FD]">
                        <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#0069A8]" aria-hidden="true"></i>
                        <span class="sr-only">{{ $t('Cari dashboard atau dataset', 'Search dashboards or datasets') }}</span>
                        <input id="bottomSearchQ"
                               type="text"
                               name="q"
                               placeholder="{{ $t('Cari dataset atau arsip data di katalog...', 'Search datasets or data archives...') }}"
                               class="w-full bg-transparent text-sm text-[#0F2747] outline-none placeholder:text-[#64748B]" />
                    </label>
                    <label for="bottomSearchCat" class="flex min-h-[44px] items-center border-t border-[#0F2747]/10 px-2 md:border-t-0 md:border-l">
                        <span class="sr-only">{{ $t('Pilih kategori', 'Choose category') }}</span>
                        <select id="bottomSearchCat" name="kategori" class="w-full bg-transparent px-2 py-2 text-sm text-[#0F2747] outline-none">
                            <option value="all" class="bg-white text-[#0F2747]">{{ $t('Semua kategori', 'All categories') }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->code }}" class="bg-white text-[#0F2747]">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label for="bottomSearchAccess" class="flex min-h-[44px] items-center border-t border-[#0F2747]/10 px-2 md:border-t-0 md:border-l">
                        <span class="sr-only">{{ $t('Pilih akses', 'Choose access') }}</span>
                        <select id="bottomSearchAccess" name="access" class="w-full bg-transparent px-2 py-2 text-sm text-[#0F2747] outline-none">
                            <option value="all" class="bg-white text-[#0F2747]">{{ $t('Semua akses', 'All access') }}</option>
                            <option value="public" class="bg-white text-[#0F2747]">{{ $t('Publik', 'Public') }}</option>
                            <option value="terbatas" class="bg-white text-[#0F2747]">Terbatas</option>
                            <option value="private" class="bg-white text-[#0F2747]">Private</option>
                        </select>
                    </label>
                    <button type="submit" class="ac-btn-editorial w-full md:w-auto">
                        {{ $t('Cari Data', 'Search') }}
                    </button>
                </form>
            </div>
        </section>
    </div>

    <!-- Modal Dosen Detail -->
    <div x-show="modalOpen"
         x-cloak
         x-transition.opacity
         class="fixed inset-0 z-50 grid place-items-end bg-slate-950/65 backdrop-blur-xs sm:place-items-center sm:p-6"
         @keydown.escape.window="closeModal()"
         @click.self="closeModal()">
        <div role="dialog"
             aria-modal="true"
             aria-labelledby="dosen-modal-title"
             class="flex max-h-[92vh] w-full max-w-2xl flex-col overflow-hidden rounded-t-2xl border border-slate-200 bg-white text-ink shadow-2xl sm:rounded-2xl">
            <template x-if="selectedDosen">
                <div class="overflow-y-auto">
                    <div class="relative bg-[#111A2B] px-6 pt-6 pb-16 text-white sm:px-8">
                        <div class="flex items-start justify-between gap-4">
                            <p class="text-xs font-semibold tracking-wider text-[#6FB6E3] uppercase">
                                {{ $t('Profil Dosen', 'Lecturer Profile') }}
                            </p>
                            <button type="button"
                                    @click="closeModal()"
                                    aria-label="{{ $t('Tutup', 'Close') }}"
                                    class="grid min-h-[40px] min-w-[40px] place-items-center rounded-xl border border-white/20 bg-white/10 transition-colors hover:bg-white/20">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="relative -mt-12 px-6 pb-7 sm:px-8">
                        <span class="grid h-26 w-26 shrink-0 place-items-center overflow-hidden rounded-2xl bg-[#F0F9FF] text-3xl font-extrabold text-[#0069A8] shadow-md ring-4 ring-white">
                            <template x-if="selectedDosen.foto && !modalImgFailed">
                                <img :src="selectedDosen.foto" x-on:error="modalImgFailed = true" :alt="'Foto ' + selectedDosen.nama" class="h-full w-full object-cover" />
                            </template>
                            <template x-if="!selectedDosen.foto || modalImgFailed">
                                <span x-text="selectedDosen.initials"></span>
                            </template>
                        </span>

                        <h2 id="dosen-modal-title" class="mt-4 text-2xl font-extrabold tracking-tight text-ink" x-text="selectedDosen.nama"></h2>
                        <p class="mt-1 text-sm text-[#62748E]">
                            <span x-text="selectedDosen.jabatan"></span> · {{ $t('Program Studi Sistem Informasi', 'Information Systems Program') }}
                        </p>
                        <span class="mt-3 inline-flex rounded-full bg-[#F0F9FF] px-3 py-1 text-xs font-semibold text-[#0069A8]" x-text="selectedDosen.bidang"></span>

                        <template x-if="selectedDosen.profil">
                            <p class="mt-5 text-sm leading-relaxed whitespace-pre-line text-[#45556C]" x-text="selectedDosen.profil"></p>
                        </template>

                        <dl class="mt-6 grid grid-cols-1 gap-4 rounded-2xl border border-slate-200 bg-[#F6F9FC] p-5 sm:grid-cols-2">
                            <div class="min-w-0">
                                <dt class="text-xs font-semibold tracking-wide text-[#62748E] uppercase">NIDN</dt>
                                <dd class="mt-1 font-mono text-sm font-medium break-words text-ink" x-text="selectedDosen.nidn"></dd>
                            </div>
                            <div class="min-w-0">
                                <dt class="text-xs font-semibold tracking-wide text-[#62748E] uppercase">{{ $t('Pendidikan terakhir', 'Highest degree') }}</dt>
                                <dd class="mt-1 text-sm font-medium break-words text-ink" x-text="selectedDosen.pendidikan"></dd>
                            </div>
                            <div class="min-w-0">
                                <dt class="text-xs font-semibold tracking-wide text-[#62748E] uppercase">{{ $t('Jabatan fungsional', 'Academic rank') }}</dt>
                                <dd class="mt-1 text-sm font-medium break-words text-ink" x-text="selectedDosen.jabatan"></dd>
                            </div>
                            <div class="min-w-0">
                                <dt class="text-xs font-semibold tracking-wide text-[#62748E] uppercase">{{ $t('Bidang keahlian', 'Expertise') }}</dt>
                                <dd class="mt-1 text-sm font-medium break-words text-ink" x-text="selectedDosen.bidang"></dd>
                            </div>
                            <template x-if="selectedDosen.email">
                                <div class="min-w-0">
                                    <dt class="text-xs font-semibold tracking-wide text-[#62748E] uppercase">Email</dt>
                                    <dd class="mt-1 text-sm font-medium break-words text-ink">
                                        <a :href="'mailto:' + selectedDosen.email" class="inline-flex items-center gap-1.5 text-[#0069A8] hover:underline">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                            <span x-text="selectedDosen.email"></span>
                                        </a>
                                    </dd>
                                </div>
                            </template>
                        </dl>

                        <template x-if="selectedDosen.mataKuliah">
                            <div class="mt-6">
                                <h3 class="text-sm font-bold text-ink">{{ $t('Mata kuliah yang diampu', 'Courses taught') }}</h3>
                                <ul class="mt-3 flex flex-wrap gap-2">
                                    <template x-for="mk in selectedDosen.mataKuliah.split(',').map(x => x.trim()).filter(Boolean)" :key="mk">
                                        <li class="rounded-lg border border-slate-200 px-3 py-1.5 text-sm text-[#45556C]" x-text="mk"></li>
                                    </template>
                                </ul>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    function berandaPageData(rawCourses, initialYear, dosenList, prestasiCount = 0) {
        return {
            modalOpen: false,
            modalImgFailed: false,
            selectedDosen: null,
            activeDomain: 'all',
            activeNewsCat: 'all',
            dosenList: dosenList || [],
            activeDosenIdx: 0,
            spotlightImgFailed: false,
            courses: rawCourses || [],
            selectedYear: initialYear,
            openSemesters: [],
            prestasiCount: Number(prestasiCount || 0),
            activePrestasiIdx: 0,
            prestasiPaused: false,
            prestasiHovered: false,
            prestasiTouchX: null,
            prestasiTimer: null,

            init() {
                if (this.prestasiCount >= 2 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    this.restartPrestasiTimer();
                }
            },
            restartPrestasiTimer() {
                if (this.prestasiTimer) {
                    clearInterval(this.prestasiTimer);
                }
                if (this.prestasiCount < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    return;
                }
                this.prestasiTimer = setInterval(() => {
                    if (!this.prestasiPaused && !this.prestasiHovered) {
                        this.activePrestasiIdx = (this.activePrestasiIdx + 1) % this.prestasiCount;
                    }
                }, 5000);
            },
            nextPrestasi() {
                if (this.prestasiCount < 2) return;
                this.activePrestasiIdx = (this.activePrestasiIdx + 1) % this.prestasiCount;
                this.restartPrestasiTimer();
            },
            prevPrestasi() {
                if (this.prestasiCount < 2) return;
                this.activePrestasiIdx = (this.activePrestasiIdx - 1 + this.prestasiCount) % this.prestasiCount;
                this.restartPrestasiTimer();
            },
            goPrestasi(idx) {
                if (this.prestasiCount < 1) return;
                this.activePrestasiIdx = ((idx % this.prestasiCount) + this.prestasiCount) % this.prestasiCount;
                this.restartPrestasiTimer();
            },
            togglePrestasiAutoplay() {
                this.prestasiPaused = !this.prestasiPaused;
                if (!this.prestasiPaused) {
                    this.restartPrestasiTimer();
                }
            },
            onPrestasiTouchStart(e) {
                this.prestasiTouchX = e.changedTouches?.[0]?.clientX ?? null;
            },
            onPrestasiTouchEnd(e) {
                if (this.prestasiTouchX === null) return;
                const endX = e.changedTouches?.[0]?.clientX ?? this.prestasiTouchX;
                const dx = endX - this.prestasiTouchX;
                this.prestasiTouchX = null;
                if (Math.abs(dx) > 40) {
                    if (dx < 0) {
                        this.nextPrestasi();
                    } else {
                        this.prevPrestasi();
                    }
                }
            },
            prestasiOffset(idx) {
                const total = this.prestasiCount;
                if (total <= 1) return 0;
                if (total === 2) return idx === this.activePrestasiIdx ? 0 : 1;
                let diff = (idx - this.activePrestasiIdx) % total;
                if (diff < 0) diff += total;
                if (diff > total / 2) diff -= total;
                if (total % 2 === 0 && diff === -total / 2) return total / 2;
                return diff;
            },
            prestasiSlideClass(idx) {
                const offset = this.prestasiOffset(idx);
                if (offset === 0) return 'is-active';
                if (offset === -1) return 'is-prev';
                if (offset === 1) return 'is-next';
                return offset < 0 ? 'is-far-left' : 'is-far-right';
            },

            get currentDosen() {
                return this.dosenList[this.activeDosenIdx] || null;
            },
            selectDosen(idx) {
                this.activeDosenIdx = idx;
                this.spotlightImgFailed = false;
            },
            openModal(dosen) {
                this.selectedDosen = dosen;
                this.modalImgFailed = false;
                this.modalOpen = true;
            },
            closeModal() {
                this.modalOpen = false;
                this.selectedDosen = null;
            },
            get list() {
                return this.courses
                    .filter((c) => Number(c.tahun) === Number(this.selectedYear))
                    .sort((a, b) => a.semester - b.semester || a.kode.localeCompare(b.kode));
            },
            get semesters() {
                return [...new Set(this.list.map((c) => c.semester))];
            },
            isOpen(sem) {
                return this.openSemesters.includes(sem);
            },
            toggle(sem) {
                if (this.isOpen(sem)) {
                    this.openSemesters = this.openSemesters.filter((x) => x !== sem);
                } else {
                    this.openSemesters.push(sem);
                }
            },
            getCourses(sem) {
                return this.list.filter((c) => c.semester === sem);
            },
            getSemesterSummary(sem) {
                const items = this.getCourses(sem);
                const totalSks = items.reduce((sum, c) => sum + Number(c.sks), 0);
                return `${items.length} {{ $t('mata kuliah', 'courses') }} · ${totalSks} SKS`;
            },
        };
    }
</script>
@endpush
