@extends('layouts.app')

@section('title', 'Masuk ke Satu Data - Sistem Informasi UNUSA')
@section('hideFooter', true)

@section('content')
<main class="relative flex min-h-[100dvh] items-center justify-center overflow-hidden bg-white px-5 pt-[72px] pb-6 sm:px-8 lg:px-12"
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
    <!-- Open Borderless Minimalist Login Composition -->
    <section class="relative z-10 mx-auto w-full max-w-[1120px]">
        <!-- Top Back Link -->
        <div class="flex items-center justify-end pb-2 sm:pb-3">
            <a href="{{ route('beranda') }}" class="inline-flex min-h-[36px] items-center gap-1.5 text-xs font-semibold text-[#475569] transition-colors hover:text-[#0069A8]">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5" aria-hidden="true"></i>
                <span>{{ $t('Kembali ke beranda', 'Back to home') }}</span>
            </a>
        </div>

        <!-- Two-Column Composition: Minimalist Form (Left) + Animated 2D PDH Student Stage (Right) -->
        <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-10">
            <!-- Left Form Column -->
            <div class="lg:col-span-5">
                <h1 class="text-[28px] leading-tight font-extrabold tracking-tight text-[#0F2747] sm:text-[32px]">
                    {{ $t('Masuk', 'Login') }}
                </h1>
                <p class="mt-1.5 max-w-[300px] text-[13px] leading-relaxed text-[#64748B]">
                    {{ $t('Selamat datang di portal manajemen Satu Data Sistem Informasi UNUSA.', 'Welcome to the UNUSA Information Systems data management portal.') }}
                </p>

                <form action="{{ route('login.post') }}"
                      method="POST"
                      novalidate
                      @submit="tried = true; if (!nim.trim() || !pw) { $event.preventDefault(); } else { setMood('submit'); }"
                      class="mt-5 space-y-4">
                    @csrf

                    @if(session('notice') && ! session('error'))
                        <div role="status" class="flex gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900">
                            <i data-lucide="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0"></i>
                            <div>{{ session('notice') }}</div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div role="alert" class="flex gap-2 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs text-[#b02a37]">
                            <i data-lucide="x-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif

                    <label class="block">
                        <span class="mb-0.5 block text-xs font-bold text-[#0F2747]">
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
                            class="w-full border-0 border-b-[1.5px] border-slate-200 bg-transparent px-0 py-2 text-sm font-medium text-[#0F2747] outline-none transition-colors placeholder:text-slate-400 focus:border-[#0069A8]"
                        />
                        <span x-show="tried && !nim.trim()" x-cloak class="mt-1 block text-xs text-[#DC3545]">NIM/NIP wajib diisi.</span>
                        @error('nim')
                            <span class="mt-1 block text-xs text-[#DC3545]">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block">
                        <span class="mb-0.5 block text-xs font-bold text-[#0F2747]">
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
                                class="w-full border-0 border-b-[1.5px] border-slate-200 bg-transparent py-2 pr-10 pl-0 text-sm font-medium text-[#0F2747] outline-none transition-colors placeholder:text-slate-400 focus:border-[#0069A8]"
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

                    <div class="pt-1.5">
                        <button
                            type="submit"
                            @mouseenter="setMood('ready')"
                            @mouseleave="setMood(focusMood)"
                            class="inline-flex min-h-[44px] min-w-[152px] items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-[#0069A8] to-[#0088D4] px-7 py-2.5 text-xs font-bold tracking-[0.12em] text-white uppercase shadow-[0_12px_24px_-8px_rgba(0,105,168,0.5)] transition hover:from-[#00588F] hover:to-[#0069A8] active:scale-[0.98]"
                        >
                            <span>{{ $t('Masuk', 'Login') }}</span>
                        </button>
                        <p class="mt-2.5 text-[11.5px] text-slate-400">
                            Sesi berakhir otomatis setelah 30 menit tidak aktif.
                        </p>
                    </div>
                </form>

                <!-- Quick-fill System Accounts -->
                <div class="mt-5 border-t border-slate-100 pt-3.5">
                    <p class="text-[10.5px] font-bold tracking-[0.14em] text-slate-400 uppercase">
                        Akun bawaan sistem
                    </p>
                    <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2">
                        @foreach($demoUsers as $d)
                            <button
                                type="button"
                                @click="nim = '{{ $d['nim'] }}'; pw = '{{ $d['password'] }}'; flashMood('ready');"
                                class="flex min-w-0 flex-col rounded-xl border border-slate-100 bg-[#F8FBFF] px-3 py-2 text-left transition-colors hover:border-[#BAE6FD] hover:bg-[#F0F9FF]"
                            >
                                <span class="text-xs leading-tight font-bold text-[#0F2747]">{{ $d['label'] }}</span>
                                <span class="mt-0.5 truncate text-[11px] font-medium tabular-nums text-[#475569]">
                                    {{ $d['nim'] }} / {{ $d['password'] }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Animated 2D PDH Student & Satu Data Stage (React) -->
            <div class="relative flex items-center justify-center lg:col-span-7">
                <div id="sd-login-pdh-root"
                     data-login-pdh="true"
                     data-initial-mood="{{ session('error') || $errors->any() ? 'error' : 'idle' }}"
                     class="h-[340px] w-full sm:h-[420px] lg:h-[460px]"></div>
            </div>
        </div>
    </section>
</main>
@endsection
