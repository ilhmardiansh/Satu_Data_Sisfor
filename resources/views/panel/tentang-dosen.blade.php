@extends('layouts.panel')

@section('title', 'Dosen Tetap - Panel Satu Data UNUSA')

@section('panel_content')
<div x-data="dosenManager()">
    <x-panel-head
        scene="visualisasi"
        title="Dosen Tetap"
        desc="Kelola data dosen tetap Program Studi Sistem Informasi beserta NIDN/NPP, jabatan fungsional, pendidikan terakhir, dan bidang keahlian."
        :badge="$lecturers->count().' Dosen'"
    >
        <a href="{{ route('tentang-kami') }}#dosen-prodi"
           target="_blank"
           rel="noopener"
           class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20 sm:text-sm">
            <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
            <span>Lihat Halaman Publik</span>
        </a>
        <button type="button"
                @click="openLecturer()"
                class="inline-flex items-center gap-2 rounded-xl bg-brand px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-sky-700 sm:text-sm">
            <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
            <span>Tambah Dosen</span>
        </button>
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

    @if($lecturers->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-surface p-10 text-center">
            <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-[#F0F9FF] text-[#0069A8]">
                <i data-lucide="graduation-cap" class="h-6 w-6" aria-hidden="true"></i>
            </span>
            <h2 class="mt-3 text-base font-bold text-slate-900">Belum ada data dosen tetap</h2>
            <p class="mt-1 text-sm text-slate-500">Tambahkan data dosen tetap agar tampil pada halaman Beranda dan Tentang Kami.</p>
            <button type="button"
                    @click="openLecturer()"
                    class="mt-4 inline-flex items-center gap-2 rounded-xl bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700">
                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                <span>Tambah Dosen Pertama</span>
            </button>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach($lecturers as $d)
                <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-surface p-5 transition hover:border-sky-200">
                    <div class="flex items-start gap-3.5">
                        @if($d->foto)
                            <img src="{{ $d->foto }}" alt="{{ $d->nama }}" class="h-14 w-14 shrink-0 rounded-full border border-slate-200 object-cover" />
                        @else
                            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-sky-100 text-sm font-bold text-sky-700">
                                {{ $d->initials() }}
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-[11px] font-bold tabular-nums text-sky-700">{{ $d->code }}</span>
                                <span class="rounded bg-sky-100/80 px-1.5 py-0.5 text-[10px] font-bold text-sky-700">{{ $d->pendidikan }}</span>
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">{{ $d->jabatan }}</span>
                            </div>
                            <h3 class="mt-1 text-sm font-bold text-slate-900">{{ $d->nama }}</h3>
                            <p class="text-xs text-slate-500">NIDN/NPP {{ $d->nidn }} · {{ $d->bidang }}</p>
                            @if($d->email)
                                <p class="mt-1 text-xs text-slate-500">{{ $d->email }}</p>
                            @endif
                            @if($d->mata_kuliah)
                                <p class="mt-1.5 line-clamp-1 text-xs text-slate-600">{{ $d->mata_kuliah }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end gap-1.5 border-t border-slate-200/70 pt-3">
                        <button
                            type="button"
                            @click="openLecturer({
                                isEdit: true,
                                action: @js(route('panel.tentang.dosen.update', $d->id)),
                                nama: @js($d->nama),
                                nidn: @js($d->nidn),
                                pendidikan: @js($d->pendidikan),
                                jabatan: @js($d->jabatan),
                                bidang: @js($d->bidang),
                                foto: @js($d->foto ?? ''),
                                email: @js($d->email ?? ''),
                                mata_kuliah: @js($d->mata_kuliah ?? ''),
                                profil: @js($d->profil ?? '')
                            })"
                            class="inline-flex h-8 items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-700 hover:border-sky-300 hover:text-sky-700"
                        >
                            Ubah
                        </button>
                        <button
                            type="button"
                            @click="$dispatch('open-confirm', {
                                message: @js("Dosen “{$d->nama}” akan dihapus."),
                                action: @js(route('panel.tentang.dosen.destroy', $d->id)),
                                method: 'DELETE'
                            })"
                            class="inline-flex h-8 items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-[#DC3545] hover:border-red-200 hover:bg-red-50"
                        >
                            Hapus
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <!-- Modal Tambah / Ubah Dosen Tetap -->
    <template x-if="modalOpen">
        <div class="fixed inset-0 z-50 grid place-items-end bg-slate-900/50 sm:place-items-center sm:p-6" @click.self="modalOpen = false" @keydown.escape.window="modalOpen = false">
            <div role="dialog" aria-modal="true" class="flex max-h-[92vh] w-full max-w-2xl flex-col overflow-hidden rounded-t-2xl bg-white shadow-2xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-5 pt-5 pb-4 sm:px-8 sm:pt-6">
                    <div>
                        <p class="text-sm text-slate-500">Dosen Tetap</p>
                        <h2 class="mt-1 text-xl font-extrabold text-slate-900" x-text="dosen.isEdit ? 'Ubah data dosen' : 'Tambah dosen tetap'"></h2>
                    </div>
                    <button type="button" @click="modalOpen = false" aria-label="Tutup" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:border-sky-300 hover:text-sky-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
                <form :action="dosen.action" method="POST" enctype="multipart/form-data" class="flex min-h-0 flex-col">
                    @csrf
                    <template x-if="dosen.isEdit"><input type="hidden" name="_method" value="PUT"></template>
                    <div class="grid grid-cols-1 gap-4 overflow-y-auto px-5 py-6 sm:grid-cols-2 sm:px-8">
                        <label class="block sm:col-span-2">
                            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Nama lengkap &amp; gelar <span class="text-[#DC3545]">*</span></span>
                            <input type="text" name="nama" x-model="dosen.nama" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-semibold text-slate-800">NIDN / NPP <span class="text-[#DC3545]">*</span></span>
                            <input type="text" name="nidn" x-model="dosen.nidn" maxlength="40" placeholder="Contoh: 0712345678 atau NPP" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Pendidikan Terakhir <span class="text-[#DC3545]">*</span></span>
                            <select name="pendidikan" x-model="dosen.pendidikan" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">
                                @foreach($pendidikanOptions as $opt)
                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Jabatan Fungsional <span class="text-[#DC3545]">*</span></span>
                            <select name="jabatan" x-model="dosen.jabatan" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">
                                @foreach($jabatanOptions as $opt)
                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Bidang Keahlian <span class="text-[#DC3545]">*</span></span>
                            <input type="text" name="bidang" x-model="dosen.bidang" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Email</span>
                            <input type="email" name="email" x-model="dosen.email" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
                        </label>
                        <div class="block sm:col-span-2">
                            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Lampiran Foto Dosen</span>
                            <div class="flex flex-col gap-3 rounded-xl border border-dashed border-slate-300 bg-slate-50/60 p-3.5 sm:flex-row sm:items-center">
                                <template x-if="previewUrl || dosen.foto">
                                    <img :src="previewUrl || dosen.foto" alt="Preview foto dosen" class="h-14 w-14 shrink-0 rounded-full border border-slate-200 bg-white object-cover" />
                                </template>
                                <div class="min-w-0 flex-1">
                                    <input type="file"
                                           name="foto_file"
                                           accept="image/jpeg,image/png,image/webp,image/gif"
                                           @change="onFotoSelected($event)"
                                           class="block w-full text-xs text-slate-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#F0F9FF] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#0069A8] hover:file:bg-sky-100" />
                                    <p class="mt-1 text-[11px] text-slate-500">Format JPG, PNG, WEBP, atau GIF. Maksimal 2 MB.</p>
                                    <template x-if="dosen.isEdit && dosen.foto && !previewUrl">
                                        <label class="mt-1.5 inline-flex items-center gap-1.5 text-xs font-medium text-[#DC3545]">
                                            <input type="checkbox" name="remove_foto" value="1" x-model="removeFoto" class="rounded border-slate-300 text-[#DC3545] focus:ring-red-200" />
                                            <span>Hapus foto saat ini</span>
                                        </label>
                                    </template>
                                </div>
                            </div>
                        </div>
                        <label class="block sm:col-span-2">
                            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Mata Kuliah yang Diampu</span>
                            <input type="text" name="mata_kuliah" x-model="dosen.mata_kuliah" placeholder="Contoh: Machine Learning, Analitika Data, Metodologi Penelitian" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" />
                            <span class="mt-1 block text-[11px] text-slate-500">Pisahkan setiap mata kuliah dengan tanda koma (,).</span>
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="mb-1.5 block text-sm font-semibold text-slate-800">Profil Singkat</span>
                            <textarea rows="3" name="profil" x-model="dosen.profil" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100"></textarea>
                        </label>
                    </div>
                    <div class="flex justify-end gap-3 border-t border-slate-200 bg-slate-50 px-5 py-4 sm:px-8">
                        <button type="button" @click="modalOpen = false" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                        <button type="submit" class="rounded-xl bg-brand px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script>
function dosenManager() {
    return {
        modalOpen: false,
        previewUrl: null,
        removeFoto: false,
        dosen: {
            isEdit: false,
            action: @js(route('panel.tentang.dosen.store')),
            nama: '',
            nidn: '',
            pendidikan: @js($pendidikanOptions[0] ?? 'S2'),
            jabatan: @js($jabatanOptions[0] ?? 'Lektor'),
            bidang: '',
            foto: '',
            email: '',
            mata_kuliah: '',
            profil: '',
        },

        onFotoSelected(event) {
            const file = event.target?.files?.[0];
            if (this.previewUrl) {
                URL.revokeObjectURL(this.previewUrl);
                this.previewUrl = null;
            }
            if (file) {
                this.previewUrl = URL.createObjectURL(file);
                this.removeFoto = false;
            }
        },

        openLecturer(item = null) {
            if (this.previewUrl) {
                URL.revokeObjectURL(this.previewUrl);
                this.previewUrl = null;
            }
            this.removeFoto = false;
            this.dosen = item || {
                isEdit: false,
                action: @js(route('panel.tentang.dosen.store')),
                nama: '',
                nidn: '',
                pendidikan: @js($pendidikanOptions[0] ?? 'S2'),
                jabatan: @js($jabatanOptions[0] ?? 'Lektor'),
                bidang: '',
                foto: '',
                email: '',
                mata_kuliah: '',
                profil: '',
            };
            this.modalOpen = true;
        },
    };
}
</script>
@endpush
