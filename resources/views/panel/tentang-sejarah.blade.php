@extends('layouts.panel')

@section('title', 'Sejarah Prodi - Panel Satu Data UNUSA')

@section('panel_content')
<div>
    <x-panel-head
        scene="visualisasi"
        title="Sejarah Prodi"
        desc="Kelola narasi sejarah pendirian dan perjalanan Program Studi Sistem Informasi UNUSA yang ditampilkan pada halaman Tentang Kami."
    >
        <a href="{{ route('tentang-kami') }}#sejarah"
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

    <form action="{{ route('panel.tentang.sejarah.update') }}" method="POST" class="rounded-2xl border border-slate-200 bg-surface p-6">
        @csrf
        @method('PUT')

        <div class="mb-5 flex items-start gap-3 border-b border-slate-200/80 pb-4">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#F0F9FF] text-[#0069A8]">
                <i data-lucide="history" class="h-5 w-5" aria-hidden="true"></i>
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">Narasi Sejarah Program Studi</h2>
                <p class="text-xs text-slate-500">Teks ini akan tampil langsung pada bagian Sejarah Prodi di halaman Tentang Kami.</p>
            </div>
        </div>

        <label class="block">
            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Sejarah Prodi <span class="text-[#DC3545]">*</span></span>
            <textarea rows="10"
                      name="sejarah"
                      required
                      placeholder="Tuliskan sejarah berdirinya Program Studi Sistem Informasi UNUSA..."
                      class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-relaxed text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">{{ old('sejarah', $profil?->sejarah) }}</textarea>
            <span class="mt-1.5 block text-xs text-slate-500">Gunakan paragraf terpisah dengan baris kosong agar mudah dibaca pengunjung.</span>
        </label>

        <div class="mt-6 flex justify-end border-t border-slate-200 pt-5">
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700 motion-safe:active:scale-[0.97]">
                <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
                <span>Simpan Sejarah Prodi</span>
            </button>
        </div>
    </form>
</div>
@endsection
