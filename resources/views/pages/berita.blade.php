@extends('layouts.app')

@section('title', 'Berita Sistem Informasi - Satu Data UNUSA')

@section('content')
@php
    $lead = $berita->first();
    $rest = $berita->slice(1);
@endphp

<main class="bg-white">
    <!-- Header Editorial Berita (UNUSA Royal Blue + Three.js Network) -->
    <section class="sd-royal-hero sd-royal-hero-fade relative isolate overflow-hidden px-4 pt-24 pb-20 text-white sm:px-6 sm:pt-28 sm:pb-24 lg:px-10 xl:px-12">
        <div data-scene="network"
             aria-hidden="true"
             class="pointer-events-none absolute inset-y-0 right-0 hidden w-[48%] opacity-65 lg:block"
             style="mask-image: radial-gradient(closest-side, #000 55%, transparent 98%); -webkit-mask-image: radial-gradient(closest-side, #000 55%, transparent 98%);"></div>

        <div class="relative z-10">
            <nav aria-label="Breadcrumb" class="text-xs text-sky-100/80 sm:text-sm">
                <a href="{{ route('beranda') }}" class="sd-focus-dark transition hover:text-white">{{ $t('Beranda', 'Home') }}</a>
                <span class="mx-1.5 text-white/40">/</span>
                <span class="font-semibold text-[#7DD3FC]">{{ $t('Berita', 'News') }}</span>
            </nav>

            <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between sm:gap-6">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold tracking-[0.16em] text-[#7DD3FC] uppercase">
                        {{ $t('Publikasi Program Studi', 'Study Program Publications') }}
                    </p>
                    <h1 class="mt-1.5 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-3xl lg:text-[34px]">
                        Berita <span class="sd-royal-accent-text">Sistem Informasi</span>
                    </h1>
                    <p class="mt-1.5 text-xs leading-relaxed text-sky-100/85 sm:text-sm">
                        Kabar prestasi, riset, pengabdian, dan kegiatan Program Studi Sistem Informasi UNUSA.
                    </p>
                </div>

                <form action="{{ route('berita') }}" method="GET" class="w-full shrink-0 sm:w-80">
                    @if($selectedTag && $selectedTag !== 'Semua')
                        <input type="hidden" name="tag" value="{{ $selectedTag }}">
                    @endif
                    <div class="relative">
                        <i data-lucide="search" class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-[#64748B]" aria-hidden="true"></i>
                        <input
                            type="text"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cari berita…"
                            aria-label="Cari berita"
                            class="h-11 w-full rounded-xl border border-white/25 bg-white pr-4 pl-10 text-sm text-[#0F2747] shadow-md outline-none transition placeholder:text-[#64748B] focus:border-[#7DD3FC] focus:ring-4 focus:ring-sky-300/30"
                        />
                    </div>
                </form>
            </div>

            <div class="mt-6 flex gap-2 overflow-x-auto pb-1">
                @foreach($tags as $tag)
                    <a
                        href="{{ route('berita', array_filter(['tag' => $tag === 'Semua' ? null : $tag, 'q' => $q ?: null])) }}"
                        aria-pressed="{{ $selectedTag === $tag ? 'true' : 'false' }}"
                        class="shrink-0 rounded-full px-4 py-2 text-xs font-semibold whitespace-nowrap transition-all sm:text-sm {{ $selectedTag === $tag ? 'bg-white text-[#0069A8] shadow-xs' : 'border border-white/22 bg-white/10 text-white hover:bg-white/18' }}"
                    >
                        {{ $tag }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <div class="w-full px-4 pt-8 pb-14 sm:px-6 lg:px-10 xl:px-12">
        @if(! $lead)
            <p class="rounded-2xl border border-dashed border-slate-300 bg-[#F8FBFF] py-12 text-center text-sm text-[#475569]">
                Tidak ada berita yang cocok dengan kata kunci atau kategori yang dipilih.
            </p>
        @else
            <a
                href="{{ route('berita.show', $lead->code) }}"
                class="group grid w-full grid-cols-1 items-center gap-6 overflow-hidden rounded-2xl border border-[#0F2747]/10 bg-white p-4 text-left shadow-[0_12px_32px_-16px_rgba(15,39,71,0.14)] transition-all duration-200 hover:border-[#0069A8]/50 hover:shadow-[0_18px_40px_-16px_rgba(0,105,168,0.2)] sm:p-6 md:grid-cols-[1.25fr_1fr]"
            >
                <div class="relative aspect-[16/10] overflow-hidden rounded-xl bg-slate-100">
                    <img
                        src="{{ $lead->image_url }}"
                        alt="{{ $lead->title }}"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                    />
                </div>
                <div class="flex min-w-0 flex-col justify-center sm:px-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="w-fit rounded-full bg-[#0069A8] px-3 py-1 text-[11px] font-bold tracking-wide text-white uppercase">
                            {{ $lead->badge }}
                        </span>
                        @if($lead->corner)
                            <span class="rounded-full bg-[#EBF5FC] px-2.5 py-1 text-[11px] font-semibold text-[#0069A8]">
                                {{ $lead->corner }}
                            </span>
                        @endif
                    </div>
                    <h2 class="mt-4 text-2xl leading-snug font-extrabold tracking-tight text-[#0F2747] transition-colors group-hover:text-[#0069A8]">
                        {{ $lead->title }}
                    </h2>
                    <p class="mt-3 leading-relaxed text-[#475569]">{{ $lead->excerpt }}</p>
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-[#0F2747]/8 pt-4">
                        <div class="flex items-center gap-2.5 text-xs font-medium text-[#64748B]">
                            <span class="grid h-7 w-7 place-items-center rounded-full bg-[#EBF5FC] text-[10px] font-extrabold text-[#0069A8]">
                                {{ $lead->author_initials }}
                            </span>
                            <span class="font-semibold text-[#334155]">{{ $lead->author }}</span>
                            <span>·</span>
                            <span>{{ $lead->date_label }}</span>
                            <span>·</span>
                            <span>{{ $lead->read_minutes }} menit baca</span>
                        </div>
                        <span class="inline-flex items-center gap-1 text-sm font-bold text-[#0069A8]">
                            Baca berita
                            <i data-lucide="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>
            </a>

            @if($rest->isNotEmpty())
                <div class="reveal-stagger mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($rest as $n)
                        <a
                            href="{{ route('berita.show', $n->code) }}"
                            class="group flex flex-col overflow-hidden rounded-2xl border border-[#0F2747]/10 bg-white text-left shadow-[0_8px_24px_-12px_rgba(15,39,71,0.1)] transition-all duration-200 hover:-translate-y-1 hover:border-[#0069A8]/50 hover:shadow-[0_16px_36px_-14px_rgba(0,105,168,0.18)]"
                        >
                            <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
                                <img
                                    src="{{ $n->image_url }}"
                                    alt="{{ $n->title }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]"
                                />
                                <span class="absolute top-3 left-3 rounded-full bg-[#0069A8] px-2.5 py-1 text-[10.5px] font-bold tracking-wide text-white uppercase shadow-xs">
                                    {{ $n->badge }}
                                </span>
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex items-center gap-2.5 text-xs font-medium text-[#64748B]">
                                    <span>{{ $n->date_label }}</span>
                                    <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                    <span>{{ $n->read_minutes }} menit baca</span>
                                </div>
                                <h3 class="mt-2.5 line-clamp-3 text-[17px] leading-snug font-extrabold tracking-tight text-[#0F2747] transition-colors group-hover:text-[#0069A8]">
                                    {{ $n->title }}
                                </h3>
                                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-[#475569]">{{ $n->excerpt }}</p>
                                <div class="mt-auto flex items-center justify-between border-t border-[#0F2747]/8 pt-4">
                                    <span class="flex items-center gap-2 text-xs font-semibold text-[#334155]">
                                        <span class="grid h-7 w-7 place-items-center rounded-full bg-[#EBF5FC] text-[10px] font-extrabold text-[#0069A8]">
                                            {{ $n->author_initials }}
                                        </span>
                                        {{ $n->author }}
                                    </span>
                                    <span class="text-xs font-bold text-[#0069A8]">Baca →</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
</main>
@endsection
