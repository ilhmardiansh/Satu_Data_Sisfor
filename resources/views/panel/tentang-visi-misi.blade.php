@extends('layouts.panel')

@section('title', 'Visi dan Misi - Panel Satu Data UNUSA')

@section('panel_content')
<div>
    <x-panel-head
        scene="visualisasi"
        title="Visi dan Misi"
        desc="Perbarui rumusan visi, daftar misi, serta deskripsi singkat Program Studi Sistem Informasi UNUSA."
    >
        <a href="{{ route('tentang-kami') }}#tentang-prodi"
           target="_blank"
           rel="noopener"
           class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20 sm:text-sm">
            <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
            <span>Lihat Halaman Publik</span>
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

    <form action="{{ route('panel.tentang.visi-misi.update') }}" method="POST" class="rounded-2xl border border-slate-200 bg-surface p-6">
        @csrf
        @method('PUT')

        <div class="mb-5 flex items-start gap-3 border-b border-slate-200/80 pb-4">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                <i data-lucide="compass" class="h-5 w-5" aria-hidden="true"></i>
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">Visi &amp; Misi Program Studi</h2>
                <p class="text-xs text-slate-500">Perubahan akan langsung memperbarui tampilan Visi dan Misi pada halaman Beranda &amp; Tentang Kami.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5">
            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold text-slate-800">Tentang Prodi <span class="text-[#DC3545]">*</span></span>
                <textarea rows="4"
                          name="deskripsi"
                          required
                          placeholder="Ringkasan mengenai Program Studi Sistem Informasi..."
                          class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-relaxed text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">{{ old('deskripsi', $profil?->deskripsi) }}</textarea>
            </label>

            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold text-slate-800">Visi <span class="text-[#DC3545]">*</span></span>
                <textarea rows="4"
                          name="visi"
                          required
                          placeholder="Tuliskan visi Program Studi Sistem Informasi..."
                          class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-relaxed text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">{{ old('visi', $profil?->visi) }}</textarea>
            </label>

            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold text-slate-800">Misi <span class="text-[#DC3545]">*</span></span>
                <textarea rows="6"
                          name="misi_text"
                          required
                          placeholder="Tuliskan poin-poin misi (satu poin per baris)..."
                          class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-relaxed text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">{{ old('misi_text', implode("\n", $profil?->misi ?? [])) }}</textarea>
                <span class="mt-1.5 block text-xs text-slate-500">Tulis satu poin misi per baris. Nomor urut akan ditampilkan otomatis di halaman publik.</span>
            </label>
        </div>

        <div class="mt-6 flex justify-end border-t border-slate-200 pt-5">
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700 motion-safe:active:scale-[0.97]">
                <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
                <span>Simpan Visi dan Misi</span>
            </button>
        </div>
    </form>
</div>
@endsection
