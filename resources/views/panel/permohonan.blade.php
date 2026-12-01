@extends('layouts.panel')

@section('title', 'Permohonan Data - Panel Satu Data UNUSA')

@section('panel_content')
@php
    $tabs = [
        ['k' => 'menunggu', 'label' => 'Menunggu', 'count' => $counts['menunggu'] ?? 0],
        ['k' => 'disetujui', 'label' => 'Disetujui', 'count' => $counts['disetujui'] ?? 0],
        ['k' => 'ditolak', 'label' => 'Ditolak', 'count' => $counts['ditolak'] ?? 0],
        ['k' => 'all', 'label' => 'Semua', 'count' => $counts['all'] ?? 0],
    ];
    $reopenCode = session('decide_request_code');
@endphp

<div x-data="permohonanManager()">
    <x-panel-head
        scene="permohonan"
        badge="{{ $counts['menunggu'] ?? 0 }} Menunggu"
        :badgeTone="($counts['menunggu'] ?? 0) > 0 ? 'amber' : 'sky'"
        title="Permohonan Data"
        desc="Tinjau surat permohonan dan putuskan persetujuan akses dataset berstatus Private."
    />

    <!-- Filter Tab & Pencarian Soft -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-[24px] bg-[#F5F9FE] p-2.5">
        <div class="flex flex-wrap gap-1.5">
            @foreach($tabs as $t)
                @php $active = $tab === $t['k']; @endphp
                <a href="{{ route('panel.permohonan', ['tab' => $t['k']]) }}"
                   class="inline-flex min-h-[40px] shrink-0 items-center gap-2 rounded-full px-4 text-xs font-semibold whitespace-nowrap transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8] {{ $active ? 'bg-[#E5F1FC] text-[#005A91]' : 'text-[#475569] hover:bg-white hover:text-[#0F2747]' }}">
                    <span>{{ $t['label'] }}</span>
                    <span class="rounded-full px-2 py-0.5 text-[11px] font-bold tabular-nums {{ $active ? 'bg-white text-[#005A91]' : 'bg-white/80 text-[#475569]' }}">
                        {{ $t['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <label class="flex min-h-[40px] min-w-[220px] flex-1 items-center gap-2 rounded-xl bg-white px-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.06)] focus-within:ring-2 focus-within:ring-[#0069A8]/35 sm:max-w-xs">
            <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#475569]" aria-hidden="true"></i>
            <input type="text"
                   x-model="quickSearch"
                   placeholder="Cari pemohon, instansi, atau dataset..."
                   class="min-w-0 flex-1 bg-transparent text-xs font-medium text-[#0F2747] outline-none placeholder:text-[#475569]/70" />
        </label>
    </div>

    @if($requests->isEmpty())
        <div class="rounded-[28px] bg-[#F5F9FE] px-6 py-14 text-center">
            <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-white text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.06)]">
                <i data-lucide="inbox" class="h-6 w-6" aria-hidden="true"></i>
            </span>
            <p class="mt-4 text-base font-bold text-[#0F2747]">Belum ada permohonan data</p>
            <p class="mx-auto mt-1 max-w-md text-sm text-[#475569]">
                Permohonan akses dataset Private beserta lampiran surat resmi akan muncul di sini untuk ditinjau.
            </p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($requests as $r)
                @php
                    $searchKey = strtolower($r->code.' '.$r->nama.' '.$r->nim.' '.($r->instansi_pemohon ?? '').' '.($r->dataset?->title ?? ''));
                    $letterPreviewUrl = $r->hasLetter()
                        ? route('panel.permohonan.letter', [$r->code, 'inline' => 1])
                        : '';
                    $letterDownloadUrl = $r->hasLetter()
                        ? route('panel.permohonan.letter', $r->code)
                        : '';
                @endphp
                <article x-show="matchesSearch(@js($searchKey))" class="rounded-[28px] bg-[#F5F9FE] p-5 transition-all duration-200 hover:bg-[#EEF6FE] sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="rounded-full bg-white px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.05)]">
                                    {{ $r->code }}
                                </span>
                                <x-req-status :status="$r->status" />
                                @if($r->dataset)
                                    <x-access-badge :access="$r->dataset->access" />
                                @endif
                                @if($r->status_pemohon)
                                    <span class="rounded-full bg-white px-2.5 py-0.5 text-[11px] font-semibold text-[#334155]">
                                        {{ $r->status_pemohon }}
                                    </span>
                                @endif
                                <span class="tabular-nums text-[#475569]">
                                    {{ $r->requested_at?->format('d M Y, H:i') }}
                                </span>
                            </div>

                            <h2 class="mt-3 text-base font-bold tracking-tight text-[#0F2747] sm:text-[17px]">
                                {{ $r->dataset?->title ?? 'Dataset tidak tersedia' }}
                            </h2>

                            <!-- Identitas Pemohon -->
                            <div class="mt-3 grid grid-cols-1 gap-x-4 gap-y-2 rounded-2xl bg-white px-4 py-3.5 text-xs text-[#475569] shadow-[0_1px_2px_rgba(15,39,71,0.04)] sm:grid-cols-2 lg:grid-cols-3">
                                <span><strong class="font-semibold text-[#0F2747]">Pemohon:</strong> {{ $r->nama }}</span>
                                @if($r->instansi_pemohon)
                                    <span class="truncate"><strong class="font-semibold text-[#0F2747]">Instansi / Prodi:</strong> {{ $r->instansi_pemohon }}</span>
                                @endif
                                <span><strong class="font-semibold text-[#0F2747]">NIM / NIP:</strong> <span class="tabular-nums">{{ $r->nim }}</span></span>
                                <span class="truncate"><strong class="font-semibold text-[#0F2747]">Email:</strong> {{ $r->email }}</span>
                                <span><strong class="font-semibold text-[#0F2747]">HP:</strong> <span class="tabular-nums">{{ $r->hp }}</span></span>
                            </div>

                            <!-- Tujuan & Uraian Kebutuhan -->
                            <div class="mt-3 rounded-2xl bg-white px-4 py-3.5 text-sm shadow-[0_1px_2px_rgba(15,39,71,0.04)]">
                                <p class="text-xs font-semibold text-[#0069A8]">{{ $r->tujuan }}</p>
                                @if($r->deskripsi)
                                    <p class="mt-1 text-[13.5px] leading-relaxed text-[#334155]">{{ $r->deskripsi }}</p>
                                @endif
                            </div>

                            <!-- Lampiran Surat Permohonan -->
                            <div class="mt-3">
                                @if($r->hasLetter())
                                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3 shadow-[0_1px_2px_rgba(15,39,71,0.05)]">
                                        <div class="flex min-w-0 flex-1 items-center gap-3">
                                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#E5F1FC] text-[10.5px] font-extrabold text-[#005A91]">
                                                {{ $r->letterExtension() }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-[11px] font-semibold text-[#475569]">Lampiran surat permohonan</p>
                                                <p class="truncate text-xs font-bold text-[#0F2747]">
                                                    {{ $r->surat_permohonan_nama }}
                                                    @if($r->letterSizeFormatted() !== '')
                                                        <span class="font-medium tabular-nums text-[#475569]">({{ $r->letterSizeFormatted() }})</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex shrink-0 flex-wrap items-center gap-1.5">
                                            @if($r->letterPreviewable())
                                                <a href="{{ $letterPreviewUrl }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="inline-flex min-h-[36px] items-center gap-1.5 rounded-full bg-[#E5F1FC] px-3.5 text-xs font-semibold text-[#005A91] transition-colors hover:bg-[#0069A8] hover:text-white">
                                                    <i data-lucide="eye" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                                    <span>Lihat surat</span>
                                                </a>
                                            @endif
                                            <a href="{{ $letterDownloadUrl }}"
                                               class="inline-flex min-h-[36px] items-center gap-1.5 rounded-full bg-[#F5F9FE] px-3.5 text-xs font-semibold text-[#0F2747] transition-colors hover:bg-[#0F2747] hover:text-white">
                                                <i data-lucide="download" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                                <span>Unduh</span>
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <p class="px-1 text-xs font-medium text-[#475569]">Tanpa lampiran surat permohonan.</p>
                                @endif
                            </div>

                            @if($r->status !== 'menunggu')
                                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 px-1 text-xs text-[#475569]">
                                    @if($r->decider)
                                        <span>Diputuskan oleh <strong class="text-[#0F2747]">{{ $r->decider->name }}</strong></span>
                                    @endif
                                    @if($r->decided_at)
                                        <span>· {{ $r->decided_at->format('d M Y, H:i') }}</span>
                                    @endif
                                    @if($r->note)
                                        <span class="w-full text-[#334155]">Catatan: “{{ $r->note }}”</span>
                                    @endif
                                </div>
                            @endif
                        </div>

                        @if($r->status === 'menunggu')
                            <div class="flex shrink-0 flex-wrap gap-2">
                                <button
                                    type="button"
                                    @click="openDecision({
                                        code: @js($r->code),
                                        datasetTitle: @js($r->dataset?->title ?? 'Dataset Private'),
                                        requester: @js($r->nama),
                                        letterName: @js($r->surat_permohonan_nama ?? ''),
                                        letterUrl: @js($r->letterPreviewable() ? $letterPreviewUrl : $letterDownloadUrl),
                                        mode: 'disetujui',
                                        action: @js(route('panel.permohonan.decide', $r->code)),
                                        note: ''
                                    })"
                                    class="inline-flex min-h-[40px] cursor-pointer items-center gap-1.5 rounded-full bg-[#047857] px-5 text-xs font-semibold text-white transition-colors hover:bg-[#065F46] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]"
                                >
                                    <i data-lucide="check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    Setujui
                                </button>
                                <button
                                    type="button"
                                    @click="openDecision({
                                        code: @js($r->code),
                                        datasetTitle: @js($r->dataset?->title ?? 'Dataset Private'),
                                        requester: @js($r->nama),
                                        letterName: @js($r->surat_permohonan_nama ?? ''),
                                        letterUrl: @js($r->letterPreviewable() ? $letterPreviewUrl : $letterDownloadUrl),
                                        mode: 'ditolak',
                                        action: @js(route('panel.permohonan.decide', $r->code)),
                                        note: ''
                                    })"
                                    class="inline-flex min-h-[40px] cursor-pointer items-center gap-1.5 rounded-full bg-white px-5 text-xs font-semibold text-[#B91C1C] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:bg-[#FEF2F2] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]"
                                >
                                    <i data-lucide="x" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    Tolak
                                </button>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-5">
            {{ $requests->links('components.pagination') }}
        </div>
    @endif

    <!-- Decision Modal (Seragam UNUSA) -->
    <template x-if="modalOpen">
        <div class="fixed inset-0 z-50 grid place-items-end bg-[#09162E]/55 backdrop-blur-[3px] sm:place-items-center sm:p-6" @click.self="modalOpen = false" @keydown.escape.window="modalOpen = false">
            <div role="dialog" aria-modal="true" class="flex max-h-[92vh] w-full max-w-lg flex-col overflow-hidden rounded-t-[30px] bg-white shadow-[0_32px_72px_-24px_rgba(9,22,46,0.45)] sm:rounded-[30px]">
                <div class="flex items-start justify-between gap-4 bg-gradient-to-b from-[#F5F9FE] to-white px-6 pt-6 pb-4 sm:px-8">
                    <div class="min-w-0">
                        <p class="text-xs font-bold tabular-nums text-[#0069A8]" x-text="target.code"></p>
                        <h2 class="mt-1 text-xl font-extrabold tracking-tight text-[#0F2747]" x-text="target.mode === 'disetujui' ? 'Setujui permohonan akses?' : 'Tolak permohonan akses?'"></h2>
                        <p class="mt-1 text-xs text-[#475569]" x-text="target.requester + ' · ' + target.datasetTitle"></p>
                    </div>
                    <button type="button" @click="modalOpen = false" aria-label="Tutup" class="inline-flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-full bg-white text-[#475569] shadow-[0_1px_3px_rgba(15,39,71,0.1)] hover:bg-[#0F2747] hover:text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>

                <form :action="target.action" method="POST" @submit="submit($event)" novalidate class="flex min-h-0 flex-col">
                    @csrf
                    <input type="hidden" name="status" :value="target.mode">
                    <input type="hidden" name="tab" value="{{ $tab }}">

                    <div class="space-y-4 overflow-y-auto px-6 py-5 sm:px-8">
                        <p class="rounded-2xl bg-[#F5F9FE] px-4 py-3 text-xs leading-relaxed text-[#334155]" x-show="target.mode === 'disetujui'">
                            Setelah disetujui, pemohon dapat melihat pratinjau serta mengunduh CSV dan XLSX dataset ini melalui halaman katalog Dataset.
                        </p>

                        <template x-if="target.letterUrl">
                            <div class="flex items-center justify-between gap-3 rounded-2xl bg-[#F5F9FE] px-4 py-3 text-xs">
                                <span class="truncate font-semibold text-[#0F2747]" x-text="target.letterName || 'Surat permohonan'"></span>
                                <a :href="target.letterUrl"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="shrink-0 rounded-full bg-white px-3 py-1 font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.06)] hover:bg-[#0069A8] hover:text-white">
                                    Buka surat
                                </a>
                            </div>
                        </template>

                        <label class="block">
                            <span class="mb-1.5 block text-xs font-semibold text-[#0F2747]">
                                <span x-text="target.mode === 'disetujui' ? 'Catatan untuk pemohon (opsional)' : 'Alasan penolakan'"></span>
                                <span x-show="target.mode === 'ditolak'" class="text-[#B91C1C]">*</span>
                            </span>
                            <textarea
                                rows="3"
                                name="note"
                                x-model="note"
                                :placeholder="target.mode === 'disetujui' ? 'Contoh: Gunakan hanya untuk penelitian skripsi.' : 'Jelaskan alasan penolakan permohonan ini...'"
                                class="w-full rounded-xl bg-[#F5F9FE] px-4 py-3 text-sm text-[#0F2747] ring-1 transition outline-none focus:bg-white focus:ring-2 focus:ring-[#0069A8]/45"
                                :class="noteErr ? 'ring-[#B91C1C]' : 'ring-transparent'"
                            ></textarea>
                            <span x-show="noteErr" class="mt-1.5 block text-xs font-medium text-[#B91C1C]" x-text="noteErr"></span>
                        </label>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-2.5 bg-white px-6 py-4 sm:px-8">
                        <button type="button" @click="modalOpen = false" class="inline-flex min-h-[42px] cursor-pointer items-center justify-center rounded-full bg-[#F5F9FE] px-5 text-xs font-semibold text-[#475569] transition-colors hover:bg-[#EAF3FD] hover:text-[#0F2747]">
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="inline-flex min-h-[42px] cursor-pointer items-center justify-center rounded-full px-5 text-xs font-semibold text-white transition-colors"
                            :class="target.mode === 'disetujui' ? 'bg-[#047857] hover:bg-[#065F46]' : 'bg-[#B91C1C] hover:bg-[#991B1B]'"
                            x-text="target.mode === 'disetujui' ? 'Setujui akses' : 'Tolak permohonan'"
                        ></button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script>
function permohonanManager() {
    @php
        $reopenReq = $reopenCode ? $requests->firstWhere('code', $reopenCode) : null;
        $initialReopenData = $reopenReq ? [
            'code' => $reopenReq->code,
            'datasetTitle' => $reopenReq->dataset?->title ?? 'Dataset Private',
            'requester' => $reopenReq->nama,
            'letterName' => $reopenReq->surat_permohonan_nama ?? '',
            'letterUrl' => $reopenReq->hasLetter()
                ? ($reopenReq->letterPreviewable()
                    ? route('panel.permohonan.letter', [$reopenReq->code, 'inline' => 1])
                    : route('panel.permohonan.letter', $reopenReq->code))
                : '',
            'mode' => old('status', 'ditolak'),
            'action' => route('panel.permohonan.decide', $reopenReq->code),
            'note' => old('note', ''),
        ] : null;
        $serverNoteError = $errors->first('note');
    @endphp
    const initialReopen = @json($initialReopenData);
    const serverNoteError = @js($serverNoteError);

    return {
        quickSearch: '',
        modalOpen: Boolean(initialReopen),
        target: initialReopen || { code: '', datasetTitle: '', requester: '', letterName: '', letterUrl: '', mode: 'disetujui', action: '', note: '' },
        note: initialReopen ? (initialReopen.note || '') : '',
        tried: Boolean(initialReopen && serverNoteError),
        serverErr: serverNoteError || '',

        matchesSearch(haystack) {
            const q = this.quickSearch.trim().toLowerCase();
            return !q || String(haystack || '').includes(q);
        },

        openDecision(data) {
            this.target = data;
            this.note = data.note || '';
            this.tried = false;
            this.serverErr = '';
            this.modalOpen = true;
        },

        get noteErr() {
            if (this.serverErr) return this.serverErr;
            if (this.tried && this.target.mode === 'ditolak' && !String(this.note || '').trim()) {
                return 'Alasan penolakan wajib diisi.';
            }
            return '';
        },

        submit(ev) {
            this.tried = true;
            this.serverErr = '';
            if (this.target.mode === 'ditolak' && !String(this.note || '').trim()) {
                ev.preventDefault();
            }
        },
    };
}
</script>
@endpush
