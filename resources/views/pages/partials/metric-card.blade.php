@php
    $layout = $layout ?? 'vertical';
    $defKind = $m['def'] ?? 'donut';
    $palette = $m['palette'] ?? ['#0069a8', '#00a6f4', '#74d4ff', '#182654', '#0284c7', '#64748b'];
    $vals = array_column($m['data'], 'v');
    $totalSum = array_sum($vals);
@endphp

@if($layout === 'split')
    <article class="flex flex-col rounded-[28px] bg-[#F5F9FE] p-6 sm:p-7"
             data-donut-card
             data-default-total="{{ $m['total'] }}"
             data-default-sub="{{ $m['unit'] }}">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0 flex-1">
                <h3 class="truncate text-[16px] font-bold tracking-tight text-[#0F2747]" title="{{ $m['title'] }}">
                    {{ $m['title'] }}
                </h3>
                @if(! empty($m['trend']))
                    <span class="mt-1 inline-flex items-center text-xs font-semibold tabular-nums {{ $m['trend']['up'] ? 'text-emerald-700' : 'text-rose-700' }}">
                        {{ $m['trend']['up'] ? '▲' : '▼' }} {{ $m['trend']['v'] }}
                    </span>
                @endif
            </div>

            <select id="metricKind_{{ $cardId }}"
                    onchange="updateMetricCard('{{ $cardId }}', this.value)"
                    title="Ubah visualisasi"
                    aria-label="Jenis grafik {{ $m['title'] }}"
                    class="min-h-[38px] shrink-0 cursor-pointer rounded-xl bg-white px-3 text-xs font-semibold text-[#334155] shadow-[0_1px_2px_rgba(15,39,71,0.06)] outline-none hover:text-[#0F2747] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <option value="number" {{ $defKind === 'number' ? 'selected' : '' }}>Angka</option>
                <option value="donut" {{ $defKind === 'donut' ? 'selected' : '' }}>Donat</option>
                <option value="pie" {{ $defKind === 'pie' ? 'selected' : '' }}>Pai</option>
                <option value="bar" {{ $defKind === 'bar' ? 'selected' : '' }}>Batang</option>
                <option value="hbar" {{ $defKind === 'hbar' ? 'selected' : '' }}>Horizontal</option>
                <option value="line" {{ $defKind === 'line' ? 'selected' : '' }}>Garis</option>
                <option value="area" {{ $defKind === 'area' ? 'selected' : '' }}>Area</option>
                <option value="radar" {{ $defKind === 'radar' ? 'selected' : '' }}>Radar</option>
            </select>
        </div>

        <div class="mt-5 grid grid-cols-1 items-center gap-6 sm:grid-cols-[184px_1fr]">
            <div>
                <div class="relative mx-auto h-44 w-full max-w-[184px]">
                    <div id="metricRenderSlot_{{ $cardId }}" class="h-full w-full"></div>
                    <div id="metricDonutCenter_{{ $cardId }}" class="pointer-events-none absolute inset-0 grid place-items-center text-center {{ $defKind === 'donut' ? '' : 'hidden' }}">
                        <div class="max-w-[104px] px-1">
                            <p data-donut-total class="text-[17px] leading-tight font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $m['total'] }}</p>
                            <p data-donut-sub class="mt-0.5 truncate text-[10.5px] font-medium text-[#475569]">{{ $m['unit'] }}</p>
                        </div>
                    </div>
                </div>

                <p id="metricNonCircTotal_{{ $cardId }}" class="mt-2 text-center text-xs text-[#475569] {{ in_array($defKind, ['donut', 'pie'], true) ? 'hidden' : '' }}">
                    <strong class="tabular-nums text-[#0F2747]">{{ $m['total'] }}</strong> {{ $m['unit'] }}
                </p>
            </div>

            <ul class="space-y-2 text-xs tabular-nums">
                @foreach($m['data'] as $i => $d)
                    @php
                        $pct = $totalSum > 0 ? number_format(($d['v'] / $totalSum) * 100, 1, ',', '') . '%' : '0%';
                        $color = $palette[$i % count($palette)];
                    @endphp
                    <li data-legend-idx="{{ $i }}" class="sd-legend-row flex cursor-pointer items-center justify-between gap-3 rounded-xl px-2 py-1">
                        <span class="flex min-w-0 items-center gap-2">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: {{ $color }}"></span>
                            <span class="truncate font-medium text-[#334155]" title="{{ $d['n'] }}">{{ $d['n'] }}</span>
                        </span>
                        <span class="shrink-0 font-semibold text-[#0F2747]">
                            {{ number_format((float) $d['v'], 0, ',', '.') }}
                            <span class="ml-1 font-normal text-[#475569]">{{ $pct }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="mt-auto flex flex-wrap items-center justify-between gap-4 pt-5">
            @if(! empty($m['foot']))
                <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs text-[#475569]">
                    @foreach($m['foot'] as $foot)
                        <span>{{ $foot[0] }} <strong class="tabular-nums text-[#0F2747]">{{ $foot[1] }}</strong></span>
                    @endforeach
                </div>
            @else
                <span class="text-xs text-[#475569]">Total <strong class="tabular-nums text-[#0F2747]">{{ $m['total'] }}</strong> {{ $m['unit'] }}</span>
            @endif

            <button type="button"
                    onclick='openMetricDetail(@json($m))'
                    class="ml-auto inline-flex min-h-[38px] cursor-pointer items-center gap-1 text-xs font-semibold text-[#0069A8] transition-colors hover:text-[#0F2747] focus-visible:rounded focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <span>Rincian</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </button>
        </div>
    </article>
@elseif($layout === 'spotlight')
    <article class="rounded-[32px] bg-[#F5F9FE] p-6 sm:p-8"
             data-donut-card
             data-default-total="{{ $m['total'] }}"
             data-default-sub="{{ $m['unit'] }}">
        <div class="grid grid-cols-1 items-center gap-6 lg:grid-cols-[200px_1fr_200px] lg:gap-10">
            <div>
                <div class="relative mx-auto h-44 w-full max-w-[196px]">
                    <div id="metricRenderSlot_{{ $cardId }}" class="h-full w-full"></div>
                    <div id="metricDonutCenter_{{ $cardId }}" class="pointer-events-none absolute inset-0 grid place-items-center text-center {{ $defKind === 'donut' ? '' : 'hidden' }}">
                        <div class="max-w-[108px] px-1">
                            <p data-donut-total class="text-[18px] leading-tight font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $m['total'] }}</p>
                            <p data-donut-sub class="mt-0.5 truncate text-[10.5px] font-medium text-[#475569]">{{ $m['unit'] }}</p>
                        </div>
                    </div>
                </div>
                <p id="metricNonCircTotal_{{ $cardId }}" class="mt-2 text-center text-xs text-[#475569] {{ in_array($defKind, ['donut', 'pie'], true) ? 'hidden' : '' }}">
                    <strong class="tabular-nums text-[#0F2747]">{{ $m['total'] }}</strong> {{ $m['unit'] }}
                </p>
            </div>

            <div class="min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h3 class="text-[17px] font-bold tracking-tight text-[#0F2747]">{{ $m['title'] }}</h3>

                    <select id="metricKind_{{ $cardId }}"
                            onchange="updateMetricCard('{{ $cardId }}', this.value)"
                            title="Ubah visualisasi"
                            aria-label="Jenis grafik {{ $m['title'] }}"
                            class="min-h-[38px] cursor-pointer rounded-xl bg-white px-3 text-xs font-semibold text-[#334155] shadow-[0_1px_2px_rgba(15,39,71,0.06)] outline-none hover:text-[#0F2747] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                        <option value="number" {{ $defKind === 'number' ? 'selected' : '' }}>Angka</option>
                        <option value="donut" {{ $defKind === 'donut' ? 'selected' : '' }}>Donat</option>
                        <option value="pie" {{ $defKind === 'pie' ? 'selected' : '' }}>Pai</option>
                        <option value="bar" {{ $defKind === 'bar' ? 'selected' : '' }}>Batang</option>
                        <option value="hbar" {{ $defKind === 'hbar' ? 'selected' : '' }}>Horizontal</option>
                        <option value="line" {{ $defKind === 'line' ? 'selected' : '' }}>Garis</option>
                        <option value="area" {{ $defKind === 'area' ? 'selected' : '' }}>Area</option>
                        <option value="radar" {{ $defKind === 'radar' ? 'selected' : '' }}>Radar</option>
                    </select>
                </div>

                <ul class="mt-4 grid grid-cols-1 gap-x-6 gap-y-2 text-xs tabular-nums sm:grid-cols-2">
                    @foreach($m['data'] as $i => $d)
                        @php
                            $pct = $totalSum > 0 ? number_format(($d['v'] / $totalSum) * 100, 1, ',', '') . '%' : '0%';
                            $color = $palette[$i % count($palette)];
                        @endphp
                        <li data-legend-idx="{{ $i }}" class="sd-legend-row flex cursor-pointer items-center justify-between gap-2 rounded-xl px-2 py-1">
                            <span class="flex min-w-0 items-center gap-2">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: {{ $color }}"></span>
                                <span class="truncate font-medium text-[#334155]">{{ $d['n'] }}</span>
                            </span>
                            <span class="shrink-0 font-semibold text-[#0F2747]">{{ number_format((float) $d['v'], 0, ',', '.') }} <span class="ml-0.5 font-normal text-[#475569]">{{ $pct }}</span></span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex flex-col justify-between gap-4">
                <div>
                    <p class="text-xs font-medium text-[#475569]">Total</p>
                    <p class="mt-0.5 text-2xl font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $m['total'] }}</p>
                    <p class="text-xs text-[#475569]">{{ $m['unit'] }}</p>
                </div>

                <button type="button"
                        onclick='openMetricDetail(@json($m))'
                        class="inline-flex min-h-[40px] w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-white px-4 text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:bg-[#0069A8] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                    <span>Lihat rincian</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </article>
@else
    <article class="flex flex-col rounded-[28px] bg-[#F5F9FE] p-6"
             data-donut-card
             data-default-total="{{ $m['total'] }}"
             data-default-sub="{{ $m['unit'] }}">
        <div class="flex items-start justify-between gap-2">
            <h3 class="truncate text-[15.5px] font-bold tracking-tight text-[#0F2747]" title="{{ $m['title'] }}">
                {{ $m['title'] }}
            </h3>

            <select id="metricKind_{{ $cardId }}"
                    onchange="updateMetricCard('{{ $cardId }}', this.value)"
                    title="Ubah visualisasi"
                    aria-label="Jenis grafik {{ $m['title'] }}"
                    class="min-h-[36px] shrink-0 cursor-pointer rounded-xl bg-white px-3 text-xs font-semibold text-[#334155] shadow-[0_1px_2px_rgba(15,39,71,0.06)] outline-none hover:text-[#0F2747] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <option value="number" {{ $defKind === 'number' ? 'selected' : '' }}>Angka</option>
                <option value="donut" {{ $defKind === 'donut' ? 'selected' : '' }}>Donat</option>
                <option value="pie" {{ $defKind === 'pie' ? 'selected' : '' }}>Pai</option>
                <option value="bar" {{ $defKind === 'bar' ? 'selected' : '' }}>Batang</option>
                <option value="hbar" {{ $defKind === 'hbar' ? 'selected' : '' }}>Horizontal</option>
                <option value="line" {{ $defKind === 'line' ? 'selected' : '' }}>Garis</option>
                <option value="area" {{ $defKind === 'area' ? 'selected' : '' }}>Area</option>
                <option value="radar" {{ $defKind === 'radar' ? 'selected' : '' }}>Radar</option>
            </select>
        </div>

        @if(! empty($m['trend']))
            <p class="mt-1 text-xs font-semibold tabular-nums {{ $m['trend']['up'] ? 'text-emerald-700' : 'text-rose-700' }}">
                {{ $m['trend']['up'] ? '▲' : '▼' }} {{ $m['trend']['v'] }}
            </p>
        @endif

        <div class="relative mt-4 h-44 w-full">
            <div id="metricRenderSlot_{{ $cardId }}" class="h-full w-full"></div>
            <div id="metricDonutCenter_{{ $cardId }}" class="pointer-events-none absolute inset-0 grid place-items-center text-center {{ $defKind === 'donut' ? '' : 'hidden' }}">
                <div class="max-w-[104px] px-1">
                    <p data-donut-total class="text-[17px] leading-tight font-bold tracking-tight tabular-nums text-[#0F2747]">{{ $m['total'] }}</p>
                    <p data-donut-sub class="mt-0.5 truncate text-[10.5px] font-medium text-[#475569]">{{ $m['unit'] }}</p>
                </div>
            </div>
        </div>

        <p id="metricNonCircTotal_{{ $cardId }}" class="mt-2 text-xs text-[#475569] {{ in_array($defKind, ['donut', 'pie'], true) ? 'hidden' : '' }}">
            <strong class="tabular-nums text-[#0F2747]">{{ $m['total'] }}</strong> {{ $m['unit'] }}
        </p>

        <ul class="mt-3 space-y-1.5 text-xs tabular-nums">
            @foreach($m['data'] as $i => $d)
                @php
                    $pct = $totalSum > 0 ? number_format(($d['v'] / $totalSum) * 100, 1, ',', '') . '%' : '0%';
                    $color = $palette[$i % count($palette)];
                @endphp
                <li data-legend-idx="{{ $i }}" class="sd-legend-row flex cursor-pointer items-center justify-between gap-2 rounded-xl px-2 py-1">
                    <span class="flex min-w-0 items-center gap-2">
                        <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: {{ $color }}"></span>
                        <span class="truncate font-medium text-[#334155]" title="{{ $d['n'] }}">{{ $d['n'] }}</span>
                    </span>
                    <span class="shrink-0 font-semibold text-[#0F2747]">{{ $pct }}</span>
                </li>
            @endforeach
        </ul>

        <div class="mt-auto pt-4">
            <button type="button"
                    onclick='openMetricDetail(@json($m))'
                    class="inline-flex min-h-[38px] w-full cursor-pointer items-center justify-center gap-1 rounded-xl bg-white text-xs font-semibold text-[#0069A8] shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-colors hover:bg-[#0069A8] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <span>Lihat rincian</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </button>
        </div>
    </article>
@endif
