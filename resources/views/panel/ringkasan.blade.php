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

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <a href="{{ route('panel.isi') }}" class="wd-bento-interactive flex items-center gap-4 p-5 text-left">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                <i data-lucide="file-pen" class="h-5 w-5" aria-hidden="true"></i>
            </span>
            <div>
                <p class="text-[28px] leading-none font-extrabold tracking-tight tabular-nums text-slate-900">{{ $openFormsCount }}</p>
                <p class="mt-1 text-sm text-[#475569]">Formulir yang dibuka</p>
            </div>
        </a>

        <a href="{{ route('panel.riwayat') }}" class="wd-bento-interactive flex items-center gap-4 p-5 text-left">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                <i data-lucide="history" class="h-5 w-5" aria-hidden="true"></i>
            </span>
            <div>
                <p class="text-[28px] leading-none font-extrabold tracking-tight tabular-nums text-slate-900">{{ $mySubmissionsCount }}</p>
                <p class="mt-1 text-sm text-[#475569]">Total kiriman Anda</p>
            </div>
        </a>
    </div>

    <h2 class="mt-8 mb-3 font-bold text-slate-900">Tenggat terdekat</h2>
    <div class="wd-bento divide-y divide-slate-100">
        @forelse($nearestForms as $f)
            <a href="{{ route('formulir.show', $f->code) }}" class="flex min-h-[56px] w-full items-center gap-4 px-5 py-4 text-left transition hover:bg-[#F6F9FC]">
                <i data-lucide="calendar-clock" class="h-5 w-5 shrink-0 text-[#92400E]" aria-hidden="true"></i>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-semibold text-slate-900">{{ $f->title }}</p>
                    <p class="text-xs text-[#475569]">Tenggat {{ $f->deadlineFormatted() }}</p>
                </div>
                <span class="rounded-md bg-[#FFFBEB] px-2.5 py-1 text-xs font-bold text-[#92400E]">{{ $f->timeLeftLabel() }}</span>
            </a>
        @empty
            <p class="px-5 py-6 text-sm text-[#475569]">Tidak ada formulir yang sedang dibuka saat ini.</p>
        @endforelse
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

    <!-- Banner Sapaan Interaktif Wali Data (React + Framer Motion) -->
    <div id="sd-wali-greeting-root" data-props='@json($greetingProps, JSON_HEX_APOS)'>
        <section class="relative mb-6 overflow-hidden rounded-[24px] bg-[linear-gradient(116deg,#163882_0%,#0B5EB7_48%,#0284C7_100%)] px-6 py-6 text-white shadow-[0_22px_48px_-22px_rgba(11,94,183,0.52)] ring-1 ring-white/15 sm:px-7 lg:px-8 lg:py-7">
            <p class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/14 px-3.5 py-1.5 text-xs font-semibold tabular-nums text-white/95">
                {{ now()->locale('id')->translatedFormat('d M Y · H:i') }} WIB
            </p>
            <h1 class="mt-4 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px]">
                Halo, {{ $user->name }}!
            </h1>
            <p class="mt-1.5 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-sm">
                Siap mengelola formulir, pre-processing, dataset, dan visualisasi prodi hari ini.
            </p>
            <div class="mt-5 flex flex-wrap items-center gap-2.5">
                <a href="{{ route('panel.formulir.create') }}"
                   class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-xl bg-white px-4 py-2 text-xs font-bold text-[#0B5EB7] transition hover:bg-[#F0F9FF]">
                    <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Buat formulir</span>
                </a>
                <a href="{{ route('panel.preprocessing') }}"
                   class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-xl border border-white/25 bg-white/12 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/20">
                    <i data-lucide="sparkles" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Pre-processing</span>
                </a>
            </div>
        </section>
    </div>

    <!-- Ringkasan Angka Utama -->
    <div class="grid grid-cols-2 gap-3.5 sm:gap-4 lg:grid-cols-4">
        <a href="{{ route('panel.formulir') }}" class="wd-bento-interactive p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="truncate text-[11.5px] font-semibold text-[#475569] sm:text-xs">Formulir Aktif</span>
                <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-[#F0F9FF] text-[#0069A8] sm:h-8 sm:w-8">
                    <i data-lucide="clipboard-list" class="h-3.5 w-3.5 sm:h-4 sm:w-4" aria-hidden="true"></i>
                </span>
            </div>
            <p class="mt-2 text-xl font-extrabold tracking-tight tabular-nums text-slate-900 sm:mt-3 sm:text-2xl">{{ $openFormsCount }}</p>
            <p class="mt-0.5 truncate text-[11px] tabular-nums text-[#475569] sm:mt-1 sm:text-xs">dari {{ $totalFormsCount }} total formulir</p>
        </a>

        <a href="{{ route('panel.preprocessing') }}" class="wd-bento-interactive p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="truncate text-[11.5px] font-semibold text-[#475569] sm:text-xs">Antrean Pre-processing</span>
                <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg sm:h-8 sm:w-8 {{ $formsNeedPreprocessingCount > 0 ? 'bg-[#FFFBEB] text-[#92400E]' : 'bg-[#ECFDF5] text-[#047857]' }}">
                    <i data-lucide="sparkles" class="h-3.5 w-3.5 sm:h-4 sm:w-4" aria-hidden="true"></i>
                </span>
            </div>
            <p class="mt-2 text-xl font-extrabold tracking-tight tabular-nums text-slate-900 sm:mt-3 sm:text-2xl">{{ $formsNeedPreprocessingCount }}</p>
            <p class="mt-0.5 truncate text-[11px] tabular-nums text-[#475569] sm:mt-1 sm:text-xs">{{ $rawSubmissionsCount }} respons menunggu validasi</p>
        </a>

        <a href="{{ route('panel.dataset') }}" class="wd-bento-interactive p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="truncate text-[11.5px] font-semibold text-[#475569] sm:text-xs">Dataset Terbit</span>
                <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-[#ECFDF5] text-[#047857] sm:h-8 sm:w-8">
                    <i data-lucide="database" class="h-3.5 w-3.5 sm:h-4 sm:w-4" aria-hidden="true"></i>
                </span>
            </div>
            <p class="mt-2 text-xl font-extrabold tracking-tight tabular-nums text-slate-900 sm:mt-3 sm:text-2xl">{{ $publishedDatasetsCount }}</p>
            <p class="mt-0.5 truncate text-[11px] tabular-nums text-[#475569] sm:mt-1 sm:text-xs">{{ $formsReadyCount }} formulir siap disusun</p>
        </a>

        <a href="{{ route('panel.visualisasi') }}" class="wd-bento-interactive p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="truncate text-[11.5px] font-semibold text-[#475569] sm:text-xs">Visualisasi Tampil</span>
                <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-[#F0F9FF] text-[#0069A8] sm:h-8 sm:w-8">
                    <i data-lucide="bar-chart-3" class="h-3.5 w-3.5 sm:h-4 sm:w-4" aria-hidden="true"></i>
                </span>
            </div>
            <p class="mt-2 text-xl font-extrabold tracking-tight tabular-nums text-slate-900 sm:mt-3 sm:text-2xl">{{ $activeVisualizationsCount }}</p>
            <p class="mt-0.5 truncate text-[11px] tabular-nums text-[#475569] sm:mt-1 sm:text-xs">{{ $pendingRequestsCount }} permohonan data menunggu</p>
        </a>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Daftar Formulir Terbaru -->
        <section class="wd-bento overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-extrabold text-slate-900">Formulir Terbaru</h2>
                <a href="{{ route('panel.formulir') }}" class="text-xs font-bold text-[#0069A8] hover:underline">Kelola semua</a>
            </div>
            @if($activeFormsList->isEmpty())
                <div class="px-5 py-10 text-center">
                    <p class="text-sm font-semibold text-slate-800">Belum ada formulir</p>
                    <p class="mt-1 text-xs text-[#475569]">Buat formulir baru untuk mulai mengumpulkan data.</p>
                    <a href="{{ route('panel.formulir.create') }}" class="mt-4 inline-flex min-h-[38px] items-center rounded-xl bg-[#0069A8] px-4 text-xs font-bold text-white hover:bg-[#005187]">
                        Buat formulir baru
                    </a>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($activeFormsList as $af)
                        <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="rounded bg-[#F0F9FF] px-1.5 py-0.5 text-[11px] font-bold tabular-nums text-[#0069A8]">{{ $af->code }}</span>
                                    @if($af->isClosed())
                                        <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-semibold text-slate-600">Ditutup</span>
                                    @else
                                        <span class="rounded bg-[#ECFDF5] px-1.5 py-0.5 text-[11px] font-semibold text-[#047857]">Dibuka</span>
                                    @endif
                                </div>
                                <p class="mt-1 truncate text-sm font-bold text-slate-900">{{ $af->title }}</p>
                                <p class="text-xs tabular-nums text-[#475569]">{{ $af->submissions_count }} respons</p>
                            </div>
                            @if($af->isClosed())
                                <a href="{{ route('panel.preprocessing.show', $af->code) }}" class="inline-flex h-9 shrink-0 items-center rounded-xl bg-[#0069A8] px-3 text-xs font-bold text-white hover:bg-[#005187]">
                                    Pre-processing
                                </a>
                            @else
                                <a href="{{ route('panel.formulir.edit', $af->code) }}" class="inline-flex h-9 shrink-0 items-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 hover:border-[#0069A8] hover:text-[#0069A8]">
                                    Kelola
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Respons & Permohonan Terbaru -->
        <div class="space-y-6">
            <section class="wd-bento overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-extrabold text-slate-900">Respons Terbaru</h2>
                    <a href="{{ route('panel.riwayat') }}" class="text-xs font-bold text-[#0069A8] hover:underline">Lihat riwayat</a>
                </div>
                @if($recentSubmissions->isEmpty())
                    <p class="px-5 py-8 text-center text-xs text-[#475569]">Belum ada pengisian formulir yang masuk.</p>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($recentSubmissions as $sub)
                            @php
                                $subFormClosed = $sub->dataForm?->isClosed() ?? false;
                                $subUrl = ($subFormClosed && $sub->dataForm)
                                    ? route('panel.preprocessing.show', $sub->dataForm->code)
                                    : route('panel.riwayat');
                                $statusCls = $sub->status_validasi === 'valid'
                                    ? 'bg-[#ECFDF5] text-[#047857]'
                                    : ($sub->status_validasi === 'ditolak' ? 'bg-red-50 text-[#B91C1C]' : 'bg-[#FFFBEB] text-[#92400E]');
                            @endphp
                            <a href="{{ $subUrl }}" class="flex items-center justify-between gap-3 px-5 py-3.5 transition hover:bg-[#F8FAFC]">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $sub->dataForm?->title ?? 'Formulir' }}</p>
                                    <p class="truncate text-xs text-[#475569]">
                                        {{ $sub->user?->name ?? 'Responden' }} · {{ $sub->waktu_pengisian?->copy()->locale('id')->diffForHumans() ?? 'Baru saja' }}
                                    </p>
                                </div>
                                <span class="shrink-0 rounded-md px-2 py-0.5 text-[11px] font-bold {{ $statusCls }}">
                                    {{ $sub->validationLabel() }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            @if($pendingRequests->isNotEmpty())
                <section class="wd-bento overflow-hidden">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <h2 class="text-sm font-extrabold text-slate-900">Permohonan Data Menunggu</h2>
                        <a href="{{ route('panel.permohonan') }}" class="text-xs font-bold text-[#0069A8] hover:underline">Tinjau</a>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach($pendingRequests as $req)
                            <a href="{{ route('panel.permohonan') }}" class="flex items-center justify-between gap-3 px-5 py-3 text-xs transition hover:bg-[#F8FAFC]">
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-slate-900">{{ $req->nama }}</p>
                                    <p class="truncate text-[#475569]">{{ $req->dataset?->judul ?? 'Dataset' }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-[#FFFBEB] px-2 py-0.5 text-[11px] font-bold text-[#92400E]">Menunggu</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
@endif
@endsection
