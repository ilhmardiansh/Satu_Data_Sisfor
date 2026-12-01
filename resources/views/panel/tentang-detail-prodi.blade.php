@extends('layouts.panel')

@section('title', 'Detail Prodi - Panel Satu Data UNUSA')

@section('panel_content')
<div>
    <x-panel-head
        scene="visualisasi"
        title="Detail Prodi"
        desc="Kelola identitas akademik, akreditasi, kontak resmi, persyaratan masuk, fasilitas, dan lokasi kampus program studi."
    >
        <a href="{{ route('tentang-kami') }}#detail-prodi"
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

    <form action="{{ route('panel.tentang.detail-prodi.update') }}" method="POST" class="rounded-2xl border border-slate-200 bg-surface p-6">
        @csrf
        @method('PUT')

        <div class="mb-5 flex items-start gap-3 border-b border-slate-200/80 pb-4">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                <i data-lucide="building-2" class="h-5 w-5" aria-hidden="true"></i>
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">Detail Program Studi</h2>
                <p class="text-xs text-slate-500">Data dan urutan isian ini sinkron dengan bagian Detail Prodi di halaman Tentang Kami.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <label class="block sm:col-span-2">
                <span class="mb-1.5 block text-sm font-semibold text-slate-800">Nama program</span>
                <input type="text" name="program" value="{{ old('program', $profil?->program ?? 'S1 Sistem Informasi') }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
            </label>
            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold text-slate-800">Gelar</span>
                <input type="text" name="gelar" value="{{ old('gelar', $profil?->gelar ?? 'Sarjana Komputer (S.Kom.)') }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
            </label>
            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold text-slate-800">Durasi</span>
                <input type="text" name="durasi" value="{{ old('durasi', $profil?->durasi) }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
            </label>
            <label class="block sm:col-span-2">
                <span class="mb-1.5 block text-sm font-semibold text-slate-800">Syarat masuk</span>
                <textarea rows="3" name="syarat" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">{{ old('syarat', $profil?->syarat) }}</textarea>
            </label>
            <label class="block sm:col-span-2">
                <span class="mb-1.5 block text-sm font-semibold text-slate-800">Lokasi kampus</span>
                <input type="text" name="alamat" value="{{ old('alamat', $profil?->alamat) }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
            </label>
            <label class="block sm:col-span-2">
                <span class="mb-1.5 block text-sm font-semibold text-slate-800">Fakultas</span>
                <input type="text" name="fakultas" value="{{ old('fakultas', $profil?->fakultas) }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
            </label>
            <label class="block sm:col-span-2">
                <span class="mb-1.5 block text-sm font-semibold text-slate-800">Fasilitas</span>
                <textarea rows="3" name="fasilitas" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">{{ old('fasilitas', $profil?->fasilitas) }}</textarea>
            </label>
            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold text-slate-800">Kontak — Email <span class="text-[#DC3545]">*</span></span>
                <input type="email" name="email" value="{{ old('email', $profil?->email) }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" required />
            </label>
            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold text-slate-800">Kontak — Telepon</span>
                <input type="text" name="telp" value="{{ old('telp', $profil?->telp) }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
            </label>
        </div>

        <div class="mt-6 flex justify-end border-t border-slate-200 pt-5">
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700 motion-safe:active:scale-[0.97]">
                <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
                <span>Simpan Detail Prodi</span>
            </button>
        </div>
    </form>
</div>
@endsection
