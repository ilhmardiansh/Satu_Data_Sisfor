@extends('layouts.app')

@section('title', 'Masuk ke Satu Data - Sistem Informasi UNUSA')
@section('hideFooter', true)

@section('content')
<main class="relative flex min-h-[calc(100dvh-64px)] items-center justify-center overflow-hidden bg-[#F4F8FD] px-4 py-6 sm:px-8 sm:py-8"
      x-data="{
          nim: @js(old('nim', '')),
          pw: '',
          showPw: false,
          tried: false,
          focusMood: 'idle',
          moodTimer: null,
          setMood(mood) {
              window.dispatchEvent(new CustomEvent('login-scene:mood', { detail: { mood } }));
          },
          focusField(mood) {
              this.focusMood = mood;
              this.setMood(mood);
          },
          blurField() {
              this.focusMood = 'idle';
              this.setMood('idle');
          },
          flashMood(mood, ms = 1600) {
              clearTimeout(this.moodTimer);
              this.setMood(mood);
              this.moodTimer = setTimeout(() => this.setMood(this.focusMood), ms);
          },
          typed() {
              window.dispatchEvent(new CustomEvent('login-scene:type'));
          }
      }">
    <!-- Soft organic UNUSA-blue gallery shapes framing the login card -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-28 -right-24 h-[430px] w-[460px] rounded-[46%_54%_62%_38%/48%_42%_58%_52%] bg-gradient-to-br from-[#BAE6FD]/85 via-[#93C5FD]/70 to-[#60A5FA]/55 blur-[1px]"></div>
        <div class="absolute -bottom-36 -left-24 h-[460px] w-[520px] rounded-[58%_42%_48%_52%/56%_46%_54%_44%] bg-gradient-to-tr from-[#93C5FD]/80 via-[#7DD3FC]/65 to-[#E0F2FE]/80"></div>
        <div class="absolute top-12 left-[24%] h-24 w-24 rounded-full bg-[#BAE6FD]/75"></div>
    </div>

    <!-- Framed Minimalist Login Card -->
    <section class="relative z-10 w-full max-w-[1140px] overflow-hidden rounded-[26px] border-[2.5px] border-[#0069A8] bg-white shadow-[0_32px_80px_-28px_rgba(15,39,71,0.18)]">
        <!-- Top Brand Strip -->
        <div class="flex flex-wrap items-center justify-between gap-4 px-7 pt-6 sm:px-11 sm:pt-8">
            <a href="{{ route('beranda') }}" class="inline-flex items-center gap-2.5 group">
                <span class="grid h-8 w-8 place-items-center rounded-xl bg-gradient-to-br from-[#00A6F4] via-[#0069A8] to-[#164988] text-white shadow-xs transition-transform duration-200 group-hover:scale-105">
                    <i data-lucide="database" class="h-4 w-4" aria-hidden="true"></i>
                </span>
                <span class="leading-tight">
                    <span class="block text-[14px] font-extrabold tracking-tight text-[#0F2747]">SATU DATA</span>
                    <span class="block text-[10px] font-bold tracking-[0.14em] text-[#0069A8] uppercase">Sistem Informasi · UNUSA</span>
                </span>
            </a>

            <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#475569] transition-colors hover:text-[#0069A8]">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5" aria-hidden="true"></i>
                <span>{{ $t('Kembali ke beranda', 'Back to home') }}</span>
            </a>
        </div>

        <!-- Two-Column Composition: Minimalist Form (Left) + Three.js 3D Actors Stage (Right) -->
        <div class="grid grid-cols-1 items-center lg:grid-cols-12">
            <!-- Left Form Column -->
            <div class="px-7 pt-7 pb-8 sm:px-11 lg:col-span-5 lg:py-10 lg:pr-6 lg:pl-14">
                <h1 class="text-[32px] leading-tight font-extrabold tracking-tight text-[#0F2747] sm:text-[36px]">
                    {{ $t('Masuk', 'Login') }}
                </h1>
                <p class="mt-2 max-w-[300px] text-xs leading-relaxed text-[#64748B]">
                    {{ $t('Selamat datang di portal manajemen Satu Data Sistem Informasi UNUSA.', 'Welcome to the UNUSA Information Systems data management portal.') }}
                </p>

                <form action="{{ route('login.post') }}"
                      method="POST"
                      novalidate
                      @submit="tried = true; if (!nim.trim() || !pw) { $event.preventDefault(); } else { setMood('submit'); }"
                      class="mt-7 space-y-5">
                    @csrf

                    @if(session('notice') && ! session('error'))
                        <div role="status" class="flex gap-2.5 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-900">
                            <i data-lucide="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0"></i>
                            <div>{{ session('notice') }}</div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div role="alert" class="flex gap-2.5 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-[#b02a37]">
                            <i data-lucide="x-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif

                    <label class="block">
                        <span class="mb-1 block text-xs font-bold text-[#0F2747]">
                            NIM / NIP <span class="text-[#DC3545]">*</span>
                        </span>
                        <input
                            type="text"
                            name="nim"
                            x-model="nim"
                            autocomplete="username"
                            placeholder="Contoh: 1462200031"
                            @focus="focusField('nim')"
                            @blur="blurField()"
                            @input="typed()"
                            class="w-full border-0 border-b-[1.5px] border-slate-200 bg-transparent px-0 py-2.5 text-sm font-medium text-[#0F2747] outline-none transition-colors placeholder:text-slate-400 focus:border-[#0069A8]"
                        />
                        <span x-show="tried && !nim.trim()" x-cloak class="mt-1 block text-xs text-[#DC3545]">NIM/NIP wajib diisi.</span>
                        @error('nim')
                            <span class="mt-1 block text-xs text-[#DC3545]">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block">
                        <span class="mb-1 block text-xs font-bold text-[#0F2747]">
                            Password <span class="text-[#DC3545]">*</span>
                        </span>
                        <div class="relative">
                            <input
                                :type="showPw ? 'text' : 'password'"
                                name="password"
                                x-model="pw"
                                autocomplete="current-password"
                                placeholder="{{ $t('Masukkan kata sandi', 'Please enter your password') }}"
                                @focus="focusField(showPw ? 'peek' : 'password')"
                                @blur="blurField()"
                                class="w-full border-0 border-b-[1.5px] border-slate-200 bg-transparent py-2.5 pr-10 pl-0 text-sm font-medium text-[#0F2747] outline-none transition-colors placeholder:text-slate-400 focus:border-[#0069A8]"
                            />
                            <button
                                type="button"
                                @mousedown.prevent
                                @click="showPw = !showPw; focusField(showPw ? 'peek' : 'password')"
                                :aria-label="showPw ? 'Sembunyikan password' : 'Tampilkan password'"
                                class="absolute inset-y-0 right-0 grid w-9 place-items-center text-slate-400 transition-colors hover:text-[#0069A8]"
                            >
                                <i data-lucide="eye" class="h-4 w-4" x-show="!showPw"></i>
                                <i data-lucide="eye-off" class="h-4 w-4" x-show="showPw" x-cloak></i>
                            </button>
                        </div>
                        <span x-show="tried && !pw" x-cloak class="mt-1 block text-xs text-[#DC3545]">Password wajib diisi.</span>
                        @error('password')
                            <span class="mt-1 block text-xs text-[#DC3545]">{{ $message }}</span>
                        @enderror
                    </label>

                    <div class="pt-2">
                        <button
                            type="submit"
                            @mouseenter="setMood('ready')"
                            @mouseleave="setMood(focusMood)"
                            class="inline-flex min-h-[42px] min-w-[152px] items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-[#0069A8] to-[#0088D4] px-7 py-2.5 text-xs font-bold tracking-[0.12em] text-white uppercase shadow-[0_12px_24px_-8px_rgba(0,105,168,0.55)] transition hover:from-[#00588F] hover:to-[#0069A8] active:scale-[0.98]"
                        >
                            <span>{{ $t('Masuk', 'Login') }}</span>
                        </button>
                        <p class="mt-3 text-[11px] text-slate-400">
                            Sesi berakhir otomatis setelah 30 menit tidak aktif.
                        </p>
                    </div>
                </form>

                <!-- Quick-fill System Accounts -->
                <div class="mt-7 border-t border-slate-100 pt-4">
                    <p class="text-[10px] font-bold tracking-[0.14em] text-slate-400 uppercase">
                        Akun bawaan sistem
                    </p>
                    <div class="mt-2 grid grid-cols-1 gap-1.5 sm:grid-cols-2">
                        @foreach($demoUsers as $d)
                            <button
                                type="button"
                                @click="nim = '{{ $d['nim'] }}'; pw = '{{ $d['password'] }}'; flashMood('ready');"
                                class="flex min-w-0 flex-col rounded-xl border border-slate-100 bg-[#F8FBFF] px-3 py-2 text-left transition-colors hover:border-[#BAE6FD] hover:bg-[#F0F9FF]"
                            >
                                <span class="text-xs font-bold text-[#0F2747]">{{ $d['label'] }}</span>
                                <span class="truncate font-mono text-[11px] text-[#475569]">
                                    {{ $d['nim'] }} / {{ $d['password'] }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Three.js 3D Actors & Analytics Stage -->
            <div class="relative flex items-center justify-center px-2 pb-6 lg:col-span-7 lg:py-4 lg:pr-6 lg:pl-0">
                <div id="login-3d-stage"
                     data-scene="login-actors"
                     data-initial-mood="{{ session('error') || $errors->any() ? 'error' : 'idle' }}"
                     title="Klik untuk animasi interaktif"
                     class="h-[310px] w-full cursor-pointer sm:h-[420px] lg:h-[520px]"
                     aria-hidden="true"></div>
            </div>
        </div>
    </section>
</main>
@endsection
