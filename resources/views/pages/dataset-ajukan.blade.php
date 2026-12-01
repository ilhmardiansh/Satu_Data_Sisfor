@extends('layouts.app')

@section('title', 'Ajukan Akses ' . $dataset->judul . ' - Satu Data UNUSA')

@section('content')
@php
    $user = auth()->user();
    $defaultStatus = old('status_pemohon', $user?->jenis === 'Dosen' ? 'Dosen / Peneliti' : 'Mahasiswa');
    $defaultInstansi = old('instansi', $user ? 'Program Studi S1 Sistem Informasi UNUSA' : '');
    $showPendingCard = ! $accessible && $myLatestRequest && $myLatestRequest->status === 'menunggu' && ! $showReapplyForm;
@endphp

<main class="bg-white" x-data="datasetRequestPage()">
    <!-- Header Permohonan Akses (Seragam Dashboard & Dataset) -->
    <section class="sd-royal-hero sd-royal-hero-fade-sky relative isolate overflow-hidden text-white">
        <div data-scene="network"
             aria-hidden="true"
             class="pointer-events-none absolute inset-y-0 right-0 hidden w-[46%] opacity-65 lg:block"
             style="mask-image: radial-gradient(closest-side, #000 54%, transparent 98%); -webkit-mask-image: radial-gradient(closest-side, #000 54%, transparent 98%);"></div>

        <div class="relative z-10 mx-auto w-full max-w-[1360px] px-5 pt-24 pb-12 sm:px-8 sm:pt-28 sm:pb-14 lg:px-12">
            <div class="max-w-2xl">
                <nav aria-label="Breadcrumb" class="text-xs text-sky-100/80 sm:text-sm">
                    <a href="{{ route('beranda') }}" class="sd-focus-dark transition hover:text-white">{{ $t('Beranda', 'Home') }}</a>
                    <span class="mx-1.5 text-white/40">/</span>
                    <a href="{{ route('dataset') }}" class="sd-focus-dark transition hover:text-white">Dataset</a>
                    <span class="mx-1.5 text-white/40">/</span>
                    <span class="font-semibold text-[#7DD3FC]">{{ $t('Ajukan Akses', 'Request Access') }}</span>
                </nav>

                <h1 class="mt-2.5 text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-3xl lg:text-[34px]">
                    Permohonan Akses <span class="sd-royal-accent-text">Dataset Private</span>
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-sky-100/90 sm:text-[15px]">
                    Lengkapi identitas pemohon dan lampirkan surat permohonan resmi untuk proses verifikasi dan persetujuan akses.
                </p>
            </div>
        </div>
    </section>

    <!-- Bilah Kembali -->
    <div class="bg-[#F4F8FE]">
        <div class="mx-auto flex w-full max-w-[1360px] flex-wrap items-center justify-between gap-3 px-5 pt-5 pb-2 sm:px-8 lg:px-12">
            <a href="{{ route('dataset') }}"
               class="group inline-flex min-h-[40px] items-center gap-1.5 rounded-full bg-white px-4 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-all duration-200 hover:bg-[#0F2747] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                <span>{{ $t('Kembali ke Dataset', 'Back to Datasets') }}</span>
            </a>

            @if($accessible)
                <a href="{{ route('dataset.pratinjau', $dataset->code) }}"
                   class="inline-flex min-h-[40px] items-center gap-1.5 rounded-full bg-[#0F2747] px-5 text-xs font-semibold text-white transition-colors hover:bg-[#0069A8]">
                    <i data-lucide="eye" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Buka Pratinjau Dataset</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Ruang Kerja 2 Kolom: Informasi Dataset (Kiri) + Formulir / Status (Kanan) -->
    <section class="bg-gradient-to-b from-[#F4F8FE] via-white to-white pt-4 pb-16 sm:pb-20">
        <div class="mx-auto w-full max-w-[1360px] px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[350px_minmax(0,1fr)]">

                <!-- Kolom Kiri Sticky: Ringkasan Dataset, Status & Ketentuan -->
                <aside class="space-y-4 lg:sticky lg:top-24">
                    <!-- Ringkasan Dataset -->
                    <section class="rounded-[28px] bg-[#F5F9FE] p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-[#0069A8]">{{ $dataset->category?->nama_kategori ?? 'Umum' }}</span>
                            @if($dataset->tipe_akses === 'public')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-0.5 text-[11px] font-semibold text-[#047857] shadow-[0_1px_2px_rgba(15,39,71,0.06)]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#059669]" aria-hidden="true"></span>
                                    Publik
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-white px-2.5 py-0.5 text-[11px] font-semibold text-[#92400E] shadow-[0_1px_2px_rgba(15,39,71,0.06)]">
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    Private
                                </span>
                            @endif
                        </div>

                        <h2 class="mt-2.5 text-lg leading-snug font-bold tracking-tight text-[#0F2747]">
                            {{ $dataset->judul }}
                        </h2>
                        @if($dataset->deskripsi)
                            <p class="mt-2 text-xs leading-relaxed text-[#475569]">{{ $dataset->deskripsi }}</p>
                        @endif

                        <dl class="mt-4 space-y-2 text-xs">
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-3.5 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <dt class="font-medium text-[#475569]">Kode dataset</dt>
                                <dd class="font-bold tabular-nums text-[#0F2747]">{{ $dataset->code }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-3.5 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <dt class="font-medium text-[#475569]">Periode</dt>
                                <dd class="font-bold tabular-nums text-[#0F2747]">{{ $dataset->tahun }} · {{ $dataset->periode }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-3.5 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <dt class="font-medium text-[#475569]">Cakupan data</dt>
                                <dd class="font-bold tabular-nums text-[#0F2747]">{{ number_format(count($dataset->baris ?? []), 0, ',', '.') }} baris · {{ count($dataset->kolom ?? []) }} kolom</dd>
                            </div>
                            @if($updatedLabel !== '')
                                <div class="flex items-center justify-between gap-3 rounded-xl bg-white px-3.5 py-2.5 shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                    <dt class="font-medium text-[#475569]">Diperbarui</dt>
                                    <dd class="font-bold tabular-nums text-[#0F2747]">{{ $updatedLabel }}</dd>
                                </div>
                            @endif
                        </dl>
                    </section>

                    <!-- Status Permohonan Terakhir (Jika Pernah Mengajukan) -->
                    @if($myLatestRequest)
                        <section class="rounded-[28px] bg-[#F5F9FE] p-6">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-bold text-[#0F2747]">Pengajuan terakhir</p>
                                <span class="text-xs font-bold tabular-nums text-[#0069A8]">{{ $myLatestRequest->code }}</span>
                            </div>
                            <div class="mt-3 rounded-2xl bg-white p-4 text-xs shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-medium text-[#475569]">Status</span>
                                    @if($myLatestRequest->status === 'disetujui')
                                        <span class="rounded-full bg-[#ECFDF5] px-2.5 py-0.5 font-semibold text-[#047857]">Disetujui</span>
                                    @elseif($myLatestRequest->status === 'ditolak')
                                        <span class="rounded-full bg-[#FEF2F2] px-2.5 py-0.5 font-semibold text-[#B91C1C]">Ditolak</span>
                                    @else
                                        <span class="rounded-full bg-[#E5F1FC] px-2.5 py-0.5 font-semibold text-[#005A91]">Menunggu verifikasi</span>
                                    @endif
                                </div>
                                <p class="mt-2 tabular-nums text-[#475569]">
                                    Diajukan {{ $myLatestRequest->waktu_pengajuan?->locale('id')->translatedFormat('d M Y, H:i') }}
                                </p>
                                @if($myLatestRequest->surat_permohonan_nama)
                                    <p class="mt-2 truncate font-semibold text-[#0F2747]">
                                        Surat: {{ $myLatestRequest->surat_permohonan_nama }}
                                    </p>
                                @endif
                                @if($myLatestRequest->catatan_konfirmasi)
                                    <p class="mt-2 rounded-xl bg-[#F5F9FE] px-3 py-2 leading-relaxed text-[#334155]">
                                        “{{ $myLatestRequest->catatan_konfirmasi }}”
                                    </p>
                                @endif
                            </div>
                        </section>
                    @endif

                    <!-- Ketentuan Lampiran Surat -->
                    <section class="rounded-[28px] bg-[#F5F9FE] p-6">
                        <p class="text-xs font-bold text-[#0F2747]">Ketentuan Surat Permohonan</p>
                        <ul class="mt-3 space-y-2 text-xs leading-relaxed text-[#475569]">
                            <li class="flex items-start gap-2">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0069A8]" aria-hidden="true"></span>
                                <span>Format berkas <strong class="text-[#0F2747]">PDF, DOC, DOCX, JPG, atau PNG</strong> dengan ukuran maksimal 5 MB.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0069A8]" aria-hidden="true"></span>
                                <span>Mencantumkan identitas pemohon, asal instansi/prodi, serta tujuan penggunaan data.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0069A8]" aria-hidden="true"></span>
                                <span>Setelah disetujui, pratinjau dan unduhan CSV/XLSX otomatis terbuka pada perangkat ini.</span>
                            </li>
                        </ul>
                    </section>
                </aside>

                <!-- Kolom Kanan: Status Terbuka / Konfirmasi Menunggu / Formulir Pengajuan -->
                <div class="min-w-0">
                    @if(session('info'))
                        <div class="mb-5 rounded-[24px] bg-[#E5F1FC] px-5 py-4 text-xs font-semibold text-[#005A91]">
                            {{ session('info') }}
                        </div>
                    @endif

                    @if($accessible)
                        <section class="rounded-[28px] bg-[#F5F9FE] p-7 sm:p-10">
                            <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-[#ECFDF5] text-[#047857]">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </div>
                            <h2 class="mt-4 text-xl font-bold tracking-tight text-[#0F2747] sm:text-2xl">
                                Akses dataset sudah terbuka
                            </h2>
                            <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#475569]">
                                Anda telah memiliki hak akses untuk dataset <strong class="text-[#0F2747]">{{ $dataset->judul }}</strong>. Silakan buka halaman pratinjau interaktif atau unduh langsung dalam format CSV maupun XLSX.
                            </p>
                            <div class="mt-6 flex flex-wrap items-center gap-2.5">
                                <a href="{{ route('dataset.pratinjau', $dataset->code) }}"
                                   class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-full bg-[#0F2747] px-6 text-xs font-semibold text-white transition-colors hover:bg-[#0069A8]">
                                    <i data-lucide="eye" class="h-4 w-4" aria-hidden="true"></i>
                                    <span>Buka Pratinjau</span>
                                </a>
                                <a href="{{ route('dataset.download', [$dataset->code, 'csv']) }}"
                                   class="inline-flex min-h-[44px] items-center justify-center rounded-full bg-white px-5 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:bg-[#0069A8] hover:text-white">
                                    Unduh CSV
                                </a>
                                <a href="{{ route('dataset.download', [$dataset->code, 'xlsx']) }}"
                                   class="inline-flex min-h-[44px] items-center justify-center rounded-full bg-white px-5 text-xs font-semibold text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:bg-[#0069A8] hover:text-white">
                                    Unduh XLSX
                                </a>
                            </div>
                        </section>
                    @elseif($showPendingCard)
                        <section class="rounded-[28px] bg-[#F5F9FE] p-7 sm:p-10">
                            <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.06)]">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <h2 class="mt-4 text-xl font-bold tracking-tight text-[#0F2747] sm:text-2xl">
                                {{ session('request_sent_code') ? 'Permohonan berhasil dikirim' : 'Permohonan sedang diverifikasi' }}
                            </h2>
                            <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#475569]">
                                Pengajuan nomor <strong class="tabular-nums text-[#0F2747]">{{ $myLatestRequest->code }}</strong> telah tercatat dan menunggu peninjauan surat permohonan. Setelah disetujui, dataset dapat langsung dibuka melalui katalog maupun tautan ini.
                            </p>

                            <div class="mt-5 grid grid-cols-1 gap-3 rounded-2xl bg-white p-5 text-xs shadow-[0_1px_2px_rgba(15,39,71,0.05)] sm:grid-cols-2">
                                <div>
                                    <p class="font-medium text-[#475569]">Pemohon</p>
                                    <p class="mt-0.5 font-bold text-[#0F2747]">{{ $myLatestRequest->nama_pemohon }}</p>
                                </div>
                                @if($myLatestRequest->instansi_pemohon)
                                    <div>
                                        <p class="font-medium text-[#475569]">Instansi / Program Studi</p>
                                        <p class="mt-0.5 font-bold text-[#0F2747]">{{ $myLatestRequest->instansi_pemohon }}</p>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-medium text-[#475569]">Tujuan penggunaan</p>
                                    <p class="mt-0.5 font-bold text-[#0F2747]">{{ $myLatestRequest->tujuan }}</p>
                                </div>
                                @if($myLatestRequest->surat_permohonan_nama)
                                    <div>
                                        <p class="font-medium text-[#475569]">Lampiran surat</p>
                                        <p class="mt-0.5 truncate font-bold text-[#0069A8]">
                                            {{ $myLatestRequest->surat_permohonan_nama }}
                                            @if($myLatestRequest->letterSizeFormatted() !== '')
                                                <span class="font-medium tabular-nums text-[#475569]">({{ $myLatestRequest->letterSizeFormatted() }})</span>
                                            @endif
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-6 flex flex-wrap items-center gap-2.5">
                                <a href="{{ route('dataset') }}"
                                   class="inline-flex min-h-[44px] items-center justify-center rounded-full bg-[#0F2747] px-6 text-xs font-semibold text-white transition-colors hover:bg-[#0069A8]">
                                    Kembali ke Katalog Dataset
                                </a>
                            </div>
                        </section>
                    @else
                        @if($myLatestRequest && $myLatestRequest->status === 'ditolak')
                            <div class="mb-5 rounded-[24px] bg-[#FEF2F2] px-5 py-4 text-sm text-[#B91C1C]">
                                <p class="font-bold">Permohonan sebelumnya ({{ $myLatestRequest->code }}) ditolak</p>
                                @if($myLatestRequest->catatan_konfirmasi)
                                    <p class="mt-1 text-xs leading-relaxed">Catatan: “{{ $myLatestRequest->catatan_konfirmasi }}”</p>
                                @endif
                                <p class="mt-1 text-xs">Silakan perbaiki informasi atau lampirkan surat permohonan yang sesuai pada formulir di bawah ini.</p>
                            </div>
                        @endif

                        @if($errors->any())
                            <div role="alert" class="mb-5 rounded-[24px] bg-[#FEF2F2] px-5 py-4 text-xs font-semibold text-[#B91C1C]">
                                Periksa kembali kolom yang masih belum lengkap atau format lampiran surat permohonan.
                            </div>
                        @endif

                        <form action="{{ route('dataset.request', $dataset->code) }}"
                              method="POST"
                              enctype="multipart/form-data"
                              novalidate
                              @submit="handleSubmit($event)"
                              class="space-y-5">
                            @csrf
                            <input type="hidden" name="require_letter" value="1">

                            <!-- Bagian 1: Identitas Pemohon -->
                            <section class="rounded-[28px] bg-[#F5F9FE] p-6 sm:p-7">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h2 class="text-sm font-bold text-[#0069A8]">1. Identitas Pemohon</h2>
                                    <span class="text-xs font-medium text-[#475569]">Gunakan kontak aktif untuk konfirmasi</span>
                                </div>

                                <div class="mt-4">
                                    <span class="mb-2 block text-xs font-semibold text-[#0F2747]">Status pemohon</span>
                                    <input type="hidden" name="status_pemohon" :value="form.status_pemohon">
                                    <div class="flex flex-wrap gap-1.5" role="group" aria-label="Status pemohon">
                                        @foreach($requesterTypes as $rt)
                                            <button type="button"
                                                    @click="form.status_pemohon = @js($rt)"
                                                    :aria-pressed="form.status_pemohon === @js($rt)"
                                                    :class="form.status_pemohon === @js($rt) ? 'bg-[#0F2747] text-white' : 'bg-white text-[#475569] shadow-[0_1px_2px_rgba(15,39,71,0.06)] hover:bg-[#EAF3FD] hover:text-[#0F2747]'"
                                                    class="min-h-[38px] cursor-pointer rounded-full px-4 text-xs font-semibold transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                                {{ $rt }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mt-4 space-y-4">
                                    <label class="block">
                                        <span class="mb-1.5 block text-xs font-semibold text-[#0F2747]">Nama lengkap <span class="text-[#B91C1C]">*</span></span>
                                        <input type="text"
                                               name="nama"
                                               x-model="form.nama"
                                               placeholder="Nama lengkap sesuai identitas resmi"
                                               class="min-h-[46px] w-full rounded-xl bg-white px-4 py-2.5 text-sm font-medium text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] ring-1 ring-transparent outline-none transition placeholder:text-[#475569]/65 focus:ring-2 focus:ring-[#0069A8]/45" />
                                        <span x-show="formErrors.nama" x-cloak class="mt-1.5 block text-xs font-medium text-[#B91C1C]" x-text="formErrors.nama"></span>
                                        @error('nama')
                                            <span class="mt-1.5 block text-xs font-medium text-[#B91C1C]">{{ $message }}</span>
                                        @enderror
                                    </label>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <label class="block">
                                            <span class="mb-1.5 block text-xs font-semibold text-[#0F2747]">Asal instansi / program studi <span class="text-[#B91C1C]">*</span></span>
                                            <input type="text"
                                                   name="instansi"
                                                   x-model="form.instansi"
                                                   :placeholder="instansiPlaceholder()"
                                                   class="min-h-[46px] w-full rounded-xl bg-white px-4 py-2.5 text-sm font-medium text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] ring-1 ring-transparent outline-none transition placeholder:text-[#475569]/65 focus:ring-2 focus:ring-[#0069A8]/45" />
                                            <span x-show="formErrors.instansi" x-cloak class="mt-1.5 block text-xs font-medium text-[#B91C1C]" x-text="formErrors.instansi"></span>
                                            @error('instansi')
                                                <span class="mt-1.5 block text-xs font-medium text-[#B91C1C]">{{ $message }}</span>
                                            @enderror
                                        </label>

                                        <label class="block">
                                            <span class="mb-1.5 block text-xs font-semibold text-[#0F2747]">
                                                <span x-text="idNumberLabel()">NIM</span> <span class="text-[#B91C1C]">*</span>
                                            </span>
                                            <input type="text"
                                                   name="nim"
                                                   x-model="form.nim"
                                                   :placeholder="idNumberPlaceholder()"
                                                   class="min-h-[46px] w-full rounded-xl bg-white px-4 py-2.5 text-sm font-medium tabular-nums text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] ring-1 ring-transparent outline-none transition placeholder:text-[#475569]/65 focus:ring-2 focus:ring-[#0069A8]/45" />
                                            <span x-show="formErrors.nim" x-cloak class="mt-1.5 block text-xs font-medium text-[#B91C1C]" x-text="formErrors.nim"></span>
                                            @error('nim')
                                                <span class="mt-1.5 block text-xs font-medium text-[#B91C1C]">{{ $message }}</span>
                                            @enderror
                                        </label>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <label class="block">
                                            <span class="mb-1.5 block text-xs font-semibold text-[#0F2747]">Email aktif <span class="text-[#B91C1C]">*</span></span>
                                            <input type="email"
                                                   name="email"
                                                   x-model="form.email"
                                                   placeholder="nama@email.com"
                                                   class="min-h-[46px] w-full rounded-xl bg-white px-4 py-2.5 text-sm font-medium text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] ring-1 ring-transparent outline-none transition placeholder:text-[#475569]/65 focus:ring-2 focus:ring-[#0069A8]/45" />
                                            <span x-show="formErrors.email" x-cloak class="mt-1.5 block text-xs font-medium text-[#B91C1C]" x-text="formErrors.email"></span>
                                            @error('email')
                                                <span class="mt-1.5 block text-xs font-medium text-[#B91C1C]">{{ $message }}</span>
                                            @enderror
                                        </label>

                                        <label class="block">
                                            <span class="mb-1.5 block text-xs font-semibold text-[#0F2747]">Nomor HP / WhatsApp <span class="text-[#B91C1C]">*</span></span>
                                            <input type="tel"
                                                   name="hp"
                                                   x-model="form.hp"
                                                   placeholder="08xxxxxxxxxx"
                                                   class="min-h-[46px] w-full rounded-xl bg-white px-4 py-2.5 text-sm font-medium tabular-nums text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] ring-1 ring-transparent outline-none transition placeholder:text-[#475569]/65 focus:ring-2 focus:ring-[#0069A8]/45" />
                                            <span x-show="formErrors.hp" x-cloak class="mt-1.5 block text-xs font-medium text-[#B91C1C]" x-text="formErrors.hp"></span>
                                            @error('hp')
                                                <span class="mt-1.5 block text-xs font-medium text-[#B91C1C]">{{ $message }}</span>
                                            @enderror
                                        </label>
                                    </div>
                                </div>
                            </section>

                            <!-- Bagian 2: Kebutuhan & Tujuan Data -->
                            <section class="rounded-[28px] bg-[#F5F9FE] p-6 sm:p-7">
                                <h2 class="text-sm font-bold text-[#0069A8]">2. Kebutuhan &amp; Tujuan Data</h2>

                                <div class="mt-4 space-y-4">
                                    <label class="block">
                                        <span class="mb-1.5 block text-xs font-semibold text-[#0F2747]">Tujuan penggunaan <span class="text-[#B91C1C]">*</span></span>
                                        <select name="tujuan"
                                                x-model="form.tujuan"
                                                class="min-h-[46px] w-full cursor-pointer rounded-xl bg-white px-4 py-2.5 text-sm font-medium text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] ring-1 ring-transparent outline-none transition focus:ring-2 focus:ring-[#0069A8]/45">
                                            <option value="">Pilih tujuan penggunaan data...</option>
                                            @foreach($purposes as $p)
                                                <option value="{{ $p }}">{{ $p }}</option>
                                            @endforeach
                                        </select>
                                        <span x-show="formErrors.tujuan" x-cloak class="mt-1.5 block text-xs font-medium text-[#B91C1C]" x-text="formErrors.tujuan"></span>
                                        @error('tujuan')
                                            <span class="mt-1.5 block text-xs font-medium text-[#B91C1C]">{{ $message }}</span>
                                        @enderror
                                    </label>

                                    <label class="block">
                                        <span class="mb-1.5 block text-xs font-semibold text-[#0F2747]">Uraian kebutuhan &amp; rencana pemanfaatan <span class="text-[#B91C1C]">*</span></span>
                                        <textarea rows="4"
                                                  name="deskripsi"
                                                  x-model="form.deskripsi"
                                                  placeholder="Jelaskan rincian variabel, rentang periode, serta rencana pemanfaatan data..."
                                                  class="w-full rounded-xl bg-white px-4 py-3 text-sm leading-relaxed text-[#0F2747] shadow-[0_1px_2px_rgba(15,39,71,0.06)] ring-1 ring-transparent outline-none transition placeholder:text-[#475569]/65 focus:ring-2 focus:ring-[#0069A8]/45"></textarea>
                                        <span x-show="formErrors.deskripsi" x-cloak class="mt-1.5 block text-xs font-medium text-[#B91C1C]" x-text="formErrors.deskripsi"></span>
                                        @error('deskripsi')
                                            <span class="mt-1.5 block text-xs font-medium text-[#B91C1C]">{{ $message }}</span>
                                        @enderror
                                    </label>
                                </div>
                            </section>

                            <!-- Bagian 3: Lampiran Surat Permohonan Resmi -->
                            <section class="rounded-[28px] bg-[#F5F9FE] p-6 sm:p-7">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h2 class="text-sm font-bold text-[#0069A8]">3. Lampiran Surat Permohonan <span class="text-[#B91C1C]">*</span></h2>
                                    <span class="text-xs font-medium text-[#475569]">PDF, DOC, DOCX, JPG, PNG · maks. 5 MB</span>
                                </div>
                                <p class="mt-1.5 text-xs leading-relaxed text-[#475569]">
                                    Unggah surat permohonan data atau surat pengantar resmi dari prodi, fakultas, maupun instansi untuk diperiksa sebelum disetujui.
                                </p>

                                <input type="file"
                                       x-ref="letterFileInput"
                                       id="pageLetterFile"
                                       name="surat_permohonan"
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                       @change="handleLetterSelect($event)"
                                       class="sr-only" />

                                <div x-show="!letterFile"
                                     @dragover.prevent="dragOverLetter = true"
                                     @dragleave.prevent="dragOverLetter = false"
                                     @drop.prevent="handleLetterDrop($event)"
                                     :class="dragOverLetter ? 'border-[#0069A8] bg-[#EAF3FD]' : (formErrors.surat_permohonan ? 'border-[#B91C1C]/50 bg-[#FEF2F2]/60' : 'border-[#0069A8]/30 bg-white hover:border-[#0069A8]/65 hover:bg-[#F8FBFF]')"
                                     class="mt-4 rounded-2xl border border-dashed px-6 py-8 text-center transition-all duration-200">
                                    <label for="pageLetterFile" class="flex cursor-pointer flex-col items-center">
                                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-[#F5F9FE] text-[#0069A8]">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                        </span>
                                        <span class="mt-3 text-sm font-bold text-[#0F2747]">Unggah atau seret surat permohonan ke sini</span>
                                        <span class="mt-1 text-xs text-[#475569]">Surat pengantar bertanda tangan atau surat tugas resmi</span>
                                        <span class="mt-3.5 inline-flex min-h-[38px] items-center rounded-full bg-[#E5F1FC] px-4 text-xs font-semibold text-[#005A91]">
                                            Pilih berkas surat
                                        </span>
                                    </label>
                                </div>

                                <div x-show="letterFile"
                                     x-cloak
                                     class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 shadow-[0_1px_2px_rgba(15,39,71,0.06)] ring-1 ring-[#047857]/25">
                                    <div class="flex min-w-0 flex-1 items-center gap-3">
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#ECFDF5] text-[11px] font-extrabold text-[#047857]" x-text="letterExt()"></span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-bold text-[#0F2747]" x-text="letterFile?.name || ''"></p>
                                            <p class="mt-0.5 flex items-center gap-2 text-xs text-[#475569]">
                                                <span class="tabular-nums" x-text="formatBytes(letterFile?.size || 0)"></span>
                                                <span class="text-[#0F2747]/25" aria-hidden="true">·</span>
                                                <span class="font-semibold text-[#047857]">Siap dilampirkan</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-1.5">
                                        <label for="pageLetterFile"
                                               class="inline-flex min-h-[36px] cursor-pointer items-center rounded-full bg-[#F5F9FE] px-3.5 text-xs font-semibold text-[#0F2747] transition-colors hover:bg-[#EAF3FD] hover:text-[#0069A8]">
                                            Ganti
                                        </label>
                                        <button type="button"
                                                @click="clearLetterFile()"
                                                class="inline-flex min-h-[36px] cursor-pointer items-center rounded-full bg-[#FEF2F2] px-3.5 text-xs font-semibold text-[#B91C1C] transition-colors hover:bg-[#FEE2E2]">
                                            Hapus
                                        </button>
                                    </div>
                                </div>

                                <span x-show="formErrors.surat_permohonan" x-cloak class="mt-1.5 block text-xs font-medium text-[#B91C1C]" x-text="formErrors.surat_permohonan"></span>
                                @error('surat_permohonan')
                                    <span class="mt-1.5 block text-xs font-medium text-[#B91C1C]">{{ $message }}</span>
                                @enderror

                                <!-- Pernyataan Komitmen -->
                                <label class="mt-4 flex cursor-pointer items-start gap-3 rounded-2xl bg-white p-4 text-xs leading-relaxed text-[#334155] shadow-[0_1px_2px_rgba(15,39,71,0.05)] ring-1 ring-transparent transition-all hover:bg-[#F8FBFF] has-[:checked]:bg-[#EAF3FD] has-[:checked]:ring-[#0069A8]/35">
                                    <input type="checkbox"
                                           name="pernyataan"
                                           value="1"
                                           x-model="form.pernyataan"
                                           class="mt-0.5 h-4 w-4 shrink-0 accent-[#0069A8]" />
                                    <span>
                                        Saya menyatakan data yang diajukan hanya digunakan sesuai tujuan di atas dan tidak disebarluaskan tanpa izin Program Studi Sistem Informasi UNUSA.
                                    </span>
                                </label>
                                <span x-show="formErrors.pernyataan" x-cloak class="mt-1.5 block text-xs font-medium text-[#B91C1C]" x-text="formErrors.pernyataan"></span>
                                @error('pernyataan')
                                    <span class="mt-1.5 block text-xs font-medium text-[#B91C1C]">{{ $message }}</span>
                                @enderror
                            </section>

                            <!-- Bilah Kirim -->
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-[28px] bg-[#F5F9FE] px-6 py-4">
                                <p class="text-xs font-medium text-[#475569]">
                                    Kolom bertanda <span class="font-bold text-[#B91C1C]">*</span> wajib diisi sebelum mengirim.
                                </p>
                                <div class="ml-auto flex items-center gap-2">
                                    <button type="button"
                                            @click="resetForm()"
                                            class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-full bg-white px-5 text-xs font-semibold text-[#475569] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:bg-[#EAF3FD] hover:text-[#0F2747]">
                                        Reset
                                    </button>
                                    <button type="submit"
                                            :disabled="submitting"
                                            class="group/send inline-flex min-h-[44px] cursor-pointer items-center justify-center gap-2 rounded-full bg-[#0F2747] px-6 text-xs font-semibold text-white transition-all duration-200 hover:bg-[#0069A8] active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-55 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                                        <span x-text="submitting ? 'Mengirim permohonan...' : 'Kirim permohonan'">Kirim permohonan</span>
                                        <svg x-show="!submitting" class="h-3.5 w-3.5 transition-transform duration-200 group-hover/send:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
function datasetRequestPage() {
    return {
        form: {
            nama: @json(old('nama', $user?->name ?? '')),
            email: @json(old('email', $user?->email ?? '')),
            hp: @json(old('hp', '')),
            nim: @json(old('nim', $user?->nim ?? '')),
            instansi: @json($defaultInstansi),
            status_pemohon: @json($defaultStatus),
            tujuan: @json(old('tujuan', '')),
            deskripsi: @json(old('deskripsi', '')),
            pernyataan: @json((bool) old('pernyataan', false)),
        },
        letterFile: null,
        dragOverLetter: false,
        formErrors: {},
        submitting: false,

        idNumberLabel() {
            if (this.form.status_pemohon === 'Mahasiswa') return 'NIM';
            if (this.form.status_pemohon === 'Dosen / Peneliti') return 'NIP / NIDN';
            if (this.form.status_pemohon === 'Tenaga Kependidikan') return 'NIP / NIK';
            return 'NIK / Nomor Identitas';
        },

        idNumberPlaceholder() {
            if (this.form.status_pemohon === 'Mahasiswa') return 'Contoh: 1462200031';
            if (this.form.status_pemohon === 'Dosen / Peneliti') return 'Nomor induk dosen / pegawai';
            return 'Nomor induk atau identitas resmi';
        },

        instansiPlaceholder() {
            if (this.form.status_pemohon === 'Instansi / Eksternal') return 'Contoh: Dinas Kominfo / Lembaga Riset';
            return 'Contoh: S1 Sistem Informasi UNUSA';
        },

        letterExt() {
            const name = String(this.letterFile?.name || '');
            const ext = name.includes('.') ? name.split('.').pop().toUpperCase() : 'FILE';
            return ext.slice(0, 4);
        },

        formatBytes(bytes) {
            const b = Number(bytes || 0);
            if (b < 1024) return `${b} B`;
            if (b < 1024 * 1024) return `${(b / 1024).toFixed(1).replace('.', ',')} KB`;
            return `${(b / (1024 * 1024)).toFixed(2).replace('.', ',')} MB`;
        },

        setLetterFile(file, assignInput = false) {
            this.formErrors.surat_permohonan = '';
            if (!file) return;

            const allowed = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
            const ext = String(file.name || '').split('.').pop().toLowerCase();
            if (!allowed.includes(ext)) {
                this.formErrors.surat_permohonan = 'Format surat harus PDF, DOC, DOCX, JPG, atau PNG.';
                this.clearLetterFile(false);
                return;
            }
            if (file.size <= 0) {
                this.formErrors.surat_permohonan = 'Berkas kosong tidak dapat diunggah.';
                this.clearLetterFile(false);
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                this.formErrors.surat_permohonan = 'Ukuran surat permohonan maksimal 5 MB.';
                this.clearLetterFile(false);
                return;
            }

            if (assignInput && this.$refs.letterFileInput && typeof DataTransfer !== 'undefined') {
                const dt = new DataTransfer();
                dt.items.add(file);
                this.$refs.letterFileInput.files = dt.files;
            }

            this.letterFile = file;
        },

        handleLetterSelect(event) {
            const file = event?.target?.files?.[0] || null;
            this.setLetterFile(file, false);
        },

        handleLetterDrop(event) {
            this.dragOverLetter = false;
            const file = event?.dataTransfer?.files?.[0] || null;
            this.setLetterFile(file, true);
        },

        clearLetterFile(clearError = true) {
            this.letterFile = null;
            if (this.$refs.letterFileInput) {
                this.$refs.letterFileInput.value = '';
            }
            if (clearError) {
                this.formErrors.surat_permohonan = '';
            }
        },

        resetForm() {
            this.form = {
                nama: '',
                email: '',
                hp: '',
                nim: '',
                instansi: '',
                status_pemohon: 'Mahasiswa',
                tujuan: '',
                deskripsi: '',
                pernyataan: false,
            };
            this.clearLetterFile();
            this.formErrors = {};
        },

        validateForm() {
            this.formErrors = {};
            if (!this.form.nama.trim()) this.formErrors.nama = 'Nama lengkap wajib diisi.';
            if (!this.form.instansi.trim()) this.formErrors.instansi = 'Asal instansi atau program studi wajib diisi.';
            if (!this.form.email.trim()) {
                this.formErrors.email = 'Email aktif wajib diisi.';
            } else if (!/^\S+@\S+\.\S+$/.test(this.form.email)) {
                this.formErrors.email = 'Format email tidak valid.';
            }
            if (!this.form.hp.trim()) {
                this.formErrors.hp = 'Nomor HP wajib diisi.';
            } else if (!/^0\d{9,13}$/.test(this.form.hp)) {
                this.formErrors.hp = 'Nomor HP diawali 0, 10-14 digit.';
            }
            if (!this.form.nim.trim()) this.formErrors.nim = 'Nomor induk / identitas wajib diisi.';
            if (!this.form.tujuan) this.formErrors.tujuan = 'Tujuan penggunaan data wajib dipilih.';
            if (!this.form.deskripsi.trim()) this.formErrors.deskripsi = 'Uraian kebutuhan data wajib diisi.';
            if (!this.letterFile) this.formErrors.surat_permohonan = 'Surat permohonan resmi wajib dilampirkan.';
            if (!this.form.pernyataan) this.formErrors.pernyataan = 'Centang pernyataan komitmen penggunaan data.';

            return Object.keys(this.formErrors).length === 0;
        },

        handleSubmit(event) {
            if (!this.validateForm()) {
                event.preventDefault();
                return;
            }
            this.submitting = true;
        },
    };
}
</script>
@endpush
