@extends('layouts.panel')

@section('title', ($mode === 'edit' ? 'Ubah Arsip Data' : 'Tambah Arsip Data') . ' - Panel Satu Data UNUSA')

@section('panel_content')
@php
    $isEdit = $mode === 'edit' && $dataLink !== null;
    $initialPeriod = old('kategori_periode', $isEdit ? $dataLink->kategori_periode : $preselectedPeriod);
    $initialYear = (int) old('tahun', $isEdit ? $dataLink->tahun : (int) date('Y'));
    $initialLabelPeriode = old('label_periode', $isEdit ? ($dataLink->label_periode ?? '') : '');
    $initialAccess = old('tipe_akses', $isEdit ? $dataLink->tipe_akses : 'private');
    $initialUrl = old('tautan_url', $isEdit ? ($dataLink->tautan_url ?? '') : '');
    $initialTitle = old('judul', $isEdit ? $dataLink->judul : '');
    $initialDesc = old('deskripsi', $isEdit ? ($dataLink->deskripsi ?? '') : '');
    $initialCatId = (string) old('id_kategori', $isEdit ? ($dataLink->id_kategori ?? '') : '');
    $initialAccessNote = old('catatan_akses', $isEdit ? ($dataLink->catatan_akses ?? '') : '');

    $periodCardDetails = [
        'tahunan' => ['label' => 'Tahunan', 'desc' => 'Laporan/data sekali per tahun (mis. 2026)'],
        'semester' => ['label' => 'Setiap Semester', 'desc' => 'Data berkala Semester Ganjil / Genap'],
        'bulanan' => ['label' => 'Bulanan', 'desc' => 'Rekap rutin bulanan (Januari – Desember)'],
        'triwulan' => ['label' => 'Triwulan', 'desc' => 'Laporan per kuartal (Triwulan I – IV)'],
    ];

    $accessCardDetails = [
        'publik' => [
            'label' => 'Publik',
            'desc' => 'Terbuka untuk umum; tautan arsip data dapat diakses siapa saja.',
            'badge' => 'bg-[#ECFDF5] text-[#047857] border-emerald-200',
            'ring' => 'border-emerald-500 bg-[#ECFDF5]/60 ring-2 ring-emerald-500/15',
        ],
        'terbatas' => [
            'label' => 'Terbatas',
            'desc' => 'Hanya untuk sivitas / pengguna terdaftar yang sudah masuk (login) ke sistem.',
            'badge' => 'bg-[#FFFBEB] text-[#92400E] border-amber-200',
            'ring' => 'border-amber-500 bg-[#FFFBEB]/70 ring-2 ring-amber-500/15',
        ],
        'private' => [
            'label' => 'Private',
            'desc' => 'Rahasia internal; hanya dapat diakses oleh Wali Data dan Admin.',
            'badge' => 'bg-[#FEF2F2] text-[#B91C1C] border-rose-200',
            'ring' => 'border-rose-500 bg-[#FEF2F2]/60 ring-2 ring-rose-500/15',
        ],
    ];
@endphp

<div x-data="dataLinkFormManager(
    @js([
        'judul' => $initialTitle,
        'deskripsi' => $initialDesc,
        'id_kategori' => $initialCatId,
        'kategori_periode' => $initialPeriod,
        'tahun' => $initialYear,
        'label_periode' => $initialLabelPeriode,
        'tautan_url' => $initialUrl,
        'tipe_akses' => $initialAccess,
        'catatan_akses' => $initialAccessNote,
    ]),
    @js($semesterOptions),
    @js($quarterOptions),
    @js($monthOptions)
)">
    <x-panel-head
        scene="dataset"
        title="{{ $isEdit ? 'Ubah Arsip Data' : 'Tambah Arsip Data' }}"
        desc="{{ $isEdit
            ? 'Perbarui tautan/link, kategori periode, atau tingkat akses untuk arsip ' . $dataLink->code . '.'
            : 'Tautkan data yang sudah ada berupa link eksternal, lalu tentukan kategori periode dan tingkat aksesnya.' }}"
    >
        <a href="{{ route('panel.tautan') }}"
           class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/20">
            <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
            Kembali ke Arsip Data
        </a>
    </x-panel-head>

    @if($errors->any())
        <div class="mb-5 rounded-2xl border border-red-200 bg-[#FEF2F2] px-5 py-4 text-sm text-[#B91C1C]" role="alert">
            <p class="font-bold">Periksa kembali isian formulir:</p>
            <ul class="mt-1 list-disc pl-5 text-xs">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $isEdit ? route('panel.tautan.update', $dataLink->code) : route('panel.tautan.store') }}"
          method="POST"
          @submit="onSubmit($event)"
          novalidate
          class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_360px] 2xl:grid-cols-[minmax(0,1fr)_400px]">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="min-w-0 space-y-5">
            <!-- 1. Identitas & Kategori Periode Data -->
            <section class="wd-bento space-y-4 p-5 sm:p-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900">1. Identitas &amp; Kategori Periode Data</h2>
                    <p class="mt-0.5 text-xs text-[#475569]">Kelompokkan data berdasarkan siklus waktunya: Tahunan, Setiap Semester, Bulanan, atau Triwulan.</p>
                </div>

                <label class="block">
                    <span class="mb-1.5 block text-xs font-bold text-slate-700">Judul Data / Dokumen <span class="text-[#B91C1C]">*</span></span>
                    <input type="text"
                           name="judul"
                           x-model="f.judul"
                           placeholder="Contoh: Rekapitulasi Mahasiswa Aktif Prodi SI Semester Ganjil 2026"
                           class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-[#0069A8] focus:ring-4 focus:ring-sky-100" />
                    <span x-show="tried && !f.judul.trim()" x-cloak class="mt-1 block text-xs font-semibold text-[#B91C1C]">Judul data wajib diisi.</span>
                </label>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-bold text-slate-700">Kategori Bidang Data (Opsional)</span>
                        <select name="id_kategori"
                                x-model="f.id_kategori"
                                class="min-h-[42px] w-full rounded-xl border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none focus:border-[#0069A8]">
                            <option value="">Umum / Tanpa Kategori Khusus</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block">
                        <span class="mb-1.5 block text-xs font-bold text-slate-700">Tahun Data <span class="text-[#B91C1C]">*</span></span>
                        <input type="number"
                               name="tahun"
                               x-model.number="f.tahun"
                               min="2000"
                               max="2100"
                               class="min-h-[42px] w-full rounded-xl border border-slate-200 bg-white px-3.5 text-sm tabular-nums text-slate-900 outline-none focus:border-[#0069A8]" />
                    </label>
                </div>

                <div>
                    <p class="mb-2 text-xs font-bold text-slate-700">Kategori Periode Data <span class="text-[#B91C1C]">*</span></p>
                    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2" role="radiogroup" aria-label="Pilih kategori periode data">
                        @foreach($periodCardDetails as $pKey => $pInfo)
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition"
                                   :class="f.kategori_periode === @js($pKey)
                                        ? 'border-[#0069A8] bg-[#F0F9FF] ring-2 ring-[#0069A8]/15'
                                        : 'border-slate-200 bg-white hover:border-[#0069A8]/50'">
                                <input type="radio"
                                       name="kategori_periode"
                                       value="{{ $pKey }}"
                                       x-model="f.kategori_periode"
                                       @change="onPeriodChange()"
                                       class="mt-0.5 h-4 w-4 shrink-0 accent-[#0069A8]" />
                                <span class="min-w-0">
                                    <span class="block text-sm font-bold text-slate-900">{{ $pInfo['label'] }}</span>
                                    <span class="mt-0.5 block text-xs text-[#475569]">{{ $pInfo['desc'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Sub-Periode Dinamis sesuai Kategori Periode -->
                <div class="rounded-xl border border-slate-200 bg-[#F8FAFC] p-4">
                    <template x-if="f.kategori_periode === 'tahunan'">
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-bold text-slate-700">Keterangan Tahun / Label (Opsional)</span>
                            <input type="text"
                                   name="label_periode"
                                   x-model="f.label_periode"
                                   :placeholder="`Tahun ${f.tahun || new Date().getFullYear()}`"
                                   class="min-h-[40px] w-full rounded-xl border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none focus:border-[#0069A8]" />
                        </label>
                    </template>

                    <template x-if="f.kategori_periode === 'semester'">
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-bold text-slate-700">Pilih Semester <span class="text-[#B91C1C]">*</span></span>
                            <select name="label_periode"
                                    x-model="f.label_periode"
                                    class="min-h-[40px] w-full rounded-xl border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none focus:border-[#0069A8]">
                                <template x-for="opt in semesterOptions" :key="opt">
                                    <option :value="opt" x-text="opt"></option>
                                </template>
                            </select>
                        </label>
                    </template>

                    <template x-if="f.kategori_periode === 'bulanan'">
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-bold text-slate-700">Pilih Bulan <span class="text-[#B91C1C]">*</span></span>
                            <select name="label_periode"
                                    x-model="f.label_periode"
                                    class="min-h-[40px] w-full rounded-xl border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none focus:border-[#0069A8]">
                                <template x-for="opt in monthOptions" :key="opt">
                                    <option :value="opt" x-text="opt"></option>
                                </template>
                            </select>
                        </label>
                    </template>

                    <template x-if="f.kategori_periode === 'triwulan'">
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-bold text-slate-700">Pilih Triwulan <span class="text-[#B91C1C]">*</span></span>
                            <select name="label_periode"
                                    x-model="f.label_periode"
                                    class="min-h-[40px] w-full rounded-xl border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none focus:border-[#0069A8]">
                                <template x-for="opt in quarterOptions" :key="opt">
                                    <option :value="opt" x-text="opt"></option>
                                </template>
                            </select>
                        </label>
                    </template>
                </div>

                <label class="block">
                    <span class="mb-1.5 block text-xs font-bold text-slate-700">Deskripsi Singkat (Opsional)</span>
                    <textarea name="deskripsi"
                              x-model="f.deskripsi"
                              rows="2"
                              placeholder="Jelaskan cakupan isi data, sumber instansi, atau catatan pembaruan..."
                              class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-[#0069A8] focus:ring-4 focus:ring-sky-100"></textarea>
                </label>
            </section>

            <!-- 2. Tautan / Link Data -->
            <section class="wd-bento space-y-4 p-5 sm:p-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900">2. Tautan / Link Data</h2>
                    <p class="mt-0.5 text-xs text-[#475569]">Masukkan tautan data yang sudah ada (Google Drive, Google Sheets, OneDrive, SharePoint, atau portal resmi lainnya).</p>
                </div>

                <label class="block">
                    <span class="mb-1.5 flex items-center justify-between gap-2 text-xs font-bold text-slate-700">
                        <span>Tautan / Link Data (URL) <span class="text-[#B91C1C]">*</span></span>
                        <span x-show="detectedPlatform()" x-cloak class="rounded bg-[#F0F9FF] px-2 py-0.5 text-[10px] font-bold text-[#0069A8]" x-text="detectedPlatform()"></span>
                    </span>
                    <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 focus-within:border-[#0069A8] focus-within:ring-4 focus-within:ring-sky-100">
                        <i data-lucide="link-2" class="h-4 w-4 shrink-0 text-[#475569]" aria-hidden="true"></i>
                        <input type="url"
                               name="tautan_url"
                               x-model="f.tautan_url"
                               placeholder="https://drive.google.com/file/d/... atau https://docs.google.com/spreadsheets/..."
                               class="min-h-[42px] min-w-0 flex-1 bg-transparent text-sm text-slate-900 outline-none placeholder:text-slate-400" />
                    </div>
                    <span x-show="tried && !f.tautan_url.trim()" x-cloak class="mt-1 block text-xs font-semibold text-[#B91C1C]">
                        Tautan / Link URL wajib diisi.
                    </span>
                </label>
            </section>

            <!-- 3. Tingkat Akses (Publik, Terbatas, Private) -->
            <section class="wd-bento space-y-4 p-5 sm:p-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900">3. Definisi Tingkat Akses Arsip Data</h2>
                    <p class="mt-0.5 text-xs text-[#475569]">Tentukan siapa saja yang berhak mengakses tautan arsip data ini: Publik, Terbatas, atau Private.</p>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3" role="radiogroup" aria-label="Pilih tingkat akses data">
                    @foreach($accessCardDetails as $aKey => $aInfo)
                        <label class="flex cursor-pointer flex-col rounded-xl border p-4 transition"
                               :class="f.tipe_akses === @js($aKey) ? @js($aInfo['ring']) : 'border-slate-200 bg-white hover:border-slate-300'">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-2 text-sm font-extrabold text-slate-900">
                                    <input type="radio"
                                           name="tipe_akses"
                                           value="{{ $aKey }}"
                                           x-model="f.tipe_akses"
                                           class="h-4 w-4 accent-[#0069A8]" />
                                    <span>{{ $aInfo['label'] }}</span>
                                </span>
                                <span class="rounded-md border px-1.5 py-0.5 text-[10px] font-bold {{ $aInfo['badge'] }}">{{ $aInfo['label'] }}</span>
                            </div>
                            <p class="mt-2 text-xs leading-relaxed text-[#475569]">{{ $aInfo['desc'] }}</p>
                        </label>
                    @endforeach
                </div>

                <label class="block">
                    <span class="mb-1.5 block text-xs font-bold text-slate-700">Catatan / Keterangan Akses (Opsional)</span>
                    <input type="text"
                           name="catatan_akses"
                           x-model="f.catatan_akses"
                           placeholder="Contoh: Khusus Dosen & Tim Akreditasi Prodi SI, atau perlu izin Wali Data"
                           class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-[#0069A8] focus:ring-4 focus:ring-sky-100" />
                </label>
            </section>
        </div>

        <!-- Kolom Kanan Sticky: Ringkasan & Simpan -->
        <aside class="space-y-4 xl:sticky xl:top-20">
            <div class="wd-bento p-5">
                <p class="text-[11px] font-bold tracking-wider text-[#0069A8] uppercase">Pratinjau Arsip Data</p>
                <p class="mt-1.5 text-base font-extrabold leading-snug text-slate-900" x-text="f.judul.trim() || 'Judul arsip data'"></p>
                <p class="mt-1 text-xs text-[#475569]" x-text="f.deskripsi.trim() || 'Belum ada deskripsi singkat.'"></p>

                <dl class="mt-4 space-y-2.5 border-t border-slate-100 pt-4 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="font-semibold text-[#475569]">Kategori Periode</dt>
                        <dd class="rounded-lg bg-[#F0F9FF] px-2 py-0.5 font-bold text-[#0069A8]" x-text="periodLabel()"></dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="font-semibold text-[#475569]">Waktu / Periode</dt>
                        <dd class="font-bold tabular-nums text-slate-900" x-text="periodDetailText()"></dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="font-semibold text-[#475569]">Tingkat Akses</dt>
                        <dd class="rounded-lg border px-2 py-0.5 font-bold"
                            :class="{
                                'border-emerald-200 bg-[#ECFDF5] text-[#047857]': f.tipe_akses === 'publik',
                                'border-amber-200 bg-[#FFFBEB] text-[#92400E]': f.tipe_akses === 'terbatas',
                                'border-rose-200 bg-[#FEF2F2] text-[#B91C1C]': f.tipe_akses === 'private'
                            }"
                            x-text="accessLabel()"></dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="font-semibold text-[#475569]">Platform Link</dt>
                        <dd class="max-w-[200px] truncate font-semibold text-slate-800" x-text="f.tautan_url.trim() ? (detectedPlatform() || 'Tautan Eksternal') : 'Belum diisi'"></dd>
                    </div>
                </dl>

                <div class="mt-5 flex flex-col gap-2.5 border-t border-slate-100 pt-4">
                    <button type="submit"
                            class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl bg-[#0069A8] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#182654]">
                        <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i>
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Arsip Data' }}
                    </button>
                    <a href="{{ route('panel.tautan') }}"
                       class="inline-flex min-h-[42px] w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Batal
                    </a>
                </div>
            </div>
        </aside>
    </form>
</div>
@endsection

@push('scripts')
<script>
function dataLinkFormManager(initial, semesterOptions, quarterOptions, monthOptions) {
    return {
        f: { ...initial },
        semesterOptions,
        quarterOptions,
        monthOptions,
        tried: false,

        init() {
            this.ensureValidPeriodLabel();
        },

        ensureValidPeriodLabel() {
            if (this.f.kategori_periode === 'semester' && !this.semesterOptions.includes(this.f.label_periode)) {
                this.f.label_periode = this.semesterOptions[0];
            } else if (this.f.kategori_periode === 'triwulan' && !this.quarterOptions.includes(this.f.label_periode)) {
                this.f.label_periode = this.quarterOptions[0];
            } else if (this.f.kategori_periode === 'bulanan' && !this.monthOptions.includes(this.f.label_periode)) {
                this.f.label_periode = this.monthOptions[0];
            }
        },

        onPeriodChange() {
            if (this.f.kategori_periode === 'tahunan') {
                this.f.label_periode = '';
            } else {
                this.ensureValidPeriodLabel();
            }
        },

        detectedPlatform() {
            const raw = (this.f.tautan_url || '').trim();
            if (!raw) return '';
            try {
                const parsed = new URL(raw);
                const host = parsed.hostname.toLowerCase();
                const path = parsed.pathname.toLowerCase();
                if (host.includes('docs.google.com')) {
                    if (path.includes('/spreadsheets')) return 'Google Sheets';
                    if (path.includes('/presentation')) return 'Google Slides';
                    if (path.includes('/forms')) return 'Google Forms';
                    return 'Google Docs';
                }
                if (host.includes('drive.google.com')) return 'Google Drive';
                if (host.includes('onedrive.live.com') || host.includes('1drv.ms')) return 'OneDrive';
                if (host.includes('sharepoint.com')) return 'SharePoint';
                if (host.includes('dropbox.com')) return 'Dropbox';
                if (host.includes('github.com')) return 'GitHub';
                if (host.includes('notion.so') || host.includes('notion.site')) return 'Notion';
                return host.replace(/^www\./, '');
            } catch {
                return '';
            }
        },

        periodLabel() {
            const map = { tahunan: 'Tahunan', semester: 'Setiap Semester', bulanan: 'Bulanan', triwulan: 'Triwulan' };
            return map[this.f.kategori_periode] || 'Tahunan';
        },

        periodDetailText() {
            const yr = this.f.tahun || new Date().getFullYear();
            if (this.f.kategori_periode === 'tahunan') {
                return (this.f.label_periode || '').trim() || `Tahun ${yr}`;
            }
            return `${this.f.label_periode || ''} ${yr}`.trim();
        },

        accessLabel() {
            const map = { publik: 'Publik', terbatas: 'Terbatas', private: 'Private' };
            return map[this.f.tipe_akses] || 'Private';
        },

        onSubmit(ev) {
            this.tried = true;
            if (!this.f.judul.trim() || !(this.f.tautan_url || '').trim()) {
                ev.preventDefault();
            }
        },
    };
}
</script>
@endpush
