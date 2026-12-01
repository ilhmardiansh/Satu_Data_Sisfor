@extends('layouts.panel')

@section('title', 'Detail Prodi - Panel Satu Data UNUSA')

@section('panel_content')
<x-panel-head
    scene="visualisasi"
    title="Detail Prodi"
    desc="Kelola informasi detail program studi yang ditampilkan pada halaman Tentang Kami."
>
    <a href="{{ route('tentang-kami') }}#detail-prodi" target="_blank" rel="noopener noreferrer"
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

<form action="{{ route('panel.tentang.detail.update') }}" method="POST" class="rounded-2xl border border-slate-200 bg-surface p-6">
    @csrf
    @method('PUT')

    <div class="mb-5 flex items-center gap-3 border-b border-slate-200/80 pb-4">
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
            <i data-lucide="building-2" class="h-5 w-5" aria-hidden="true"></i>
        </span>
        <div>
            <h2 class="text-base font-bold text-slate-900">Detail Prodi</h2>
            <p class="text-xs text-slate-500">Urutan dan isian form ini disinkronkan langsung dengan bagian Detail Prodi di halaman Tentang Kami.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5">
        <label class="block">
            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Nama program</span>
            <input type="text" name="program" value="{{ old('program', $profil?->program ?? 'S1 Sistem Informasi') }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
        </label>

        <label class="block">
            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Gelar</span>
            <input type="text" name="gelar" value="{{ old('gelar', $profil?->gelar ?? 'Sarjana Komputer (S.Kom)') }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
        </label>

        <label class="block">
            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Durasi</span>
            <input type="text" name="durasi" value="{{ old('durasi', $profil?->durasi) }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
        </label>

        <label class="block">
            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Syarat masuk</span>
            <textarea rows="3" name="syarat" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm leading-relaxed text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">{{ old('syarat', $profil?->syarat) }}</textarea>
        </label>

        <label class="block">
            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Lokasi kampus</span>
            <input type="text" name="alamat" value="{{ old('alamat', $profil?->alamat) }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
        </label>

        <label class="block">
            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Fakultas</span>
            <input type="text" name="fakultas" value="{{ old('fakultas', $profil?->fakultas) }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
        </label>

        <label class="block">
            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Fasilitas</span>
            <textarea rows="3" name="fasilitas" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm leading-relaxed text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">{{ old('fasilitas', $profil?->fasilitas) }}</textarea>
        </label>

        <div class="grid grid-cols-1 gap-4 rounded-xl border border-slate-200/80 bg-white/60 p-4 sm:grid-cols-2">
            <p class="text-sm font-semibold text-slate-800 sm:col-span-2">Kontak</p>
            <label class="block">
                <span class="mb-1.5 block text-xs font-semibold text-slate-700">Email Resmi <span class="text-[#DC3545]">*</span></span>
                <input type="email" name="email" value="{{ old('email', $profil?->email) }}" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
            </label>
            <label class="block">
                <span class="mb-1.5 block text-xs font-semibold text-slate-700">Telepon</span>
                <input type="text" name="telp" value="{{ old('telp', $profil?->telp) }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
            </label>
        </div>
    </div>

    <div class="mt-6 flex justify-end border-t border-slate-200 pt-5">
        <button type="submit" class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700 motion-safe:active:scale-[0.97]">
            <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
            Simpan detail prodi
        </button>
    </div>
</form>
@endsection
