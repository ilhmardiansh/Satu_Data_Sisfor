@extends('layouts.panel')

@section('title', 'Visi dan Misi - Panel Satu Data UNUSA')

@section('panel_content')
<x-panel-head
    scene="visualisasi"
    title="Visi dan Misi"
    desc="Perbarui informasi Tentang Prodi, Visi, dan Misi Program Studi Sistem Informasi UNUSA."
>
    <a href="{{ route('tentang-kami') }}#tentang-prodi" target="_blank" rel="noopener noreferrer"
       class="inline-flex items-center gap-1.5 rounded-xl border border-white/25 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20">
        <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
        <span>Lihat halaman publik</span>
    </a>
</x-panel-head>

@if($errors->any())
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-[#b02a37]" role="alert">
        <p class="font-bold">Periksa kembali data yang dikirim:</p>
        <ul class="mt-1 list-disc pl-5 text-xs">
            @foreach($errors->all() as $msg)
                <li>{{ $msg }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('panel.tentang.visi-misi.update') }}" method="POST" class="space-y-5">
    @csrf
    @method('PUT')

    <!-- 1. Form Tentang Prodi -->
    <section class="rounded-2xl border border-slate-200 bg-surface p-6">
        <div class="mb-4 flex items-center gap-3 border-b border-slate-200/80 pb-4">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                <i data-lucide="book-open-text" class="h-5 w-5" aria-hidden="true"></i>
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">1. Tentang Prodi</h2>
                <p class="text-xs text-slate-500">Ringkasan profil Program Studi Sistem Informasi yang tampil pada bagian Tentang Prodi.</p>
            </div>
        </div>
        <label class="block">
            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Deskripsi Tentang Prodi <span class="text-[#DC3545]">*</span></span>
            <textarea rows="4"
                      name="deskripsi"
                      required
                      class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm leading-relaxed text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">{{ old('deskripsi', $profil?->deskripsi) }}</textarea>
        </label>
    </section>

    <!-- 2. Form Visi -->
    <section class="rounded-2xl border border-slate-200 bg-surface p-6">
        <div class="mb-4 flex items-center gap-3 border-b border-slate-200/80 pb-4">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                <i data-lucide="compass" class="h-5 w-5" aria-hidden="true"></i>
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">2. Visi</h2>
                <p class="text-xs text-slate-500">Pernyataan visi Program Studi Sistem Informasi UNUSA.</p>
            </div>
        </div>
        <label class="block">
            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Visi Program Studi <span class="text-[#DC3545]">*</span></span>
            <textarea rows="3"
                      name="visi"
                      required
                      class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm leading-relaxed text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">{{ old('visi', $profil?->visi) }}</textarea>
        </label>
    </section>

    <!-- 3. Form Misi -->
    <section class="rounded-2xl border border-slate-200 bg-surface p-6">
        <div class="mb-4 flex items-center gap-3 border-b border-slate-200/80 pb-4">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                <i data-lucide="list-ordered" class="h-5 w-5" aria-hidden="true"></i>
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">3. Misi</h2>
                <p class="text-xs text-slate-500">Daftar misi Program Studi Sistem Informasi UNUSA (satu poin per baris).</p>
            </div>
        </div>
        <label class="block">
            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Misi Program Studi <span class="text-[#DC3545]">*</span></span>
            <textarea rows="6"
                      name="misi_text"
                      required
                      class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm leading-relaxed text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">{{ old('misi_text', implode("\n", $profil?->misi ?? [])) }}</textarea>
            <span class="mt-1.5 block text-xs text-slate-500">Tulis satu poin misi per baris. Setiap baris otomatis ditampilkan bernomor di halaman publik.</span>
        </label>
    </section>

    <div class="flex justify-end">
        <button type="submit" class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700 motion-safe:active:scale-[0.97]">
            <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
            Simpan perubahan
        </button>
    </div>
</form>
@endsection
