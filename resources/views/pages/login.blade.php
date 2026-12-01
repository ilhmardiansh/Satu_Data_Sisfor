@extends('layouts.app')

@section('title', 'Masuk ke Satu Data - Sistem Informasi UNUSA')
@section('hideFooter', true)

@section('content')
<main class="relative flex min-h-[100dvh] items-center justify-center overflow-hidden bg-white px-5 pt-[84px] pb-8 sm:px-8 lg:px-12"
      x-data="{
          nim: @js(old('nim', '')),
          pw: '',
          showPw: false,
          tried: false,
          selectedDemo: '',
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
          pickDemo(label, nimVal, pwVal) {
              this.nim = nimVal;
              this.pw = pwVal;
              this.selectedDemo = label;
              this.tried = false;
              this.flashMood('ready');
          },
          typed() {
              this.selectedDemo = '';
              window.dispatchEvent(new CustomEvent('login-scene:type'));
          }
      }">
    <!-- Soft Atmospheric Wash -->
    <div aria-hidden="true" class="pointer-events-none absolute -top-28 -left-24 h-80 w-80 rounded-full bg-[#E0F2FE]/55 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -right-24 bottom-0 h-80 w-80 rounded-full bg-[#F5F9FE] blur-3xl"></div>

    <!-- Two-Column Harmonized UNUSA Login Composition -->
    <section class="relative z-10 mx-auto w-full max-w-[1120px]">
        <!-- Top Bar -->
        <div class="mb-5 flex items-center justify-between gap-4">
            <a href="{{ route('beranda') }}"
               class="group inline-flex min-h-[40px] items-center gap-2 rounded-full bg-[#F5F9FE] px-4 text-xs font-semibold text-[#0F2747] transition-all duration-200 hover:bg-[#0F2747] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]">
                <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                <span>{{ $t('Kembali ke beranda', 'Back to home') }}</span>
            </a>
        </div>

        <!-- Stage (Left) + Harmonized Soft Form Panel (Right) -->
        <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-10">
            <!-- Left Animated 2D PDH Student & Satu Data Stage (React) -->
            <div class="order-2 relative flex items-center justify-center lg:order-1 lg:col-span-6 xl:col-span-7">
                <div id="sd-login-pdh-root"
                     data-login-pdh="true"
                     data-initial-mood="{{ session('error') || $errors->any() ? 'error' : 'idle' }}"
                     class="h-[320px] w-full sm:h-[400px] lg:h-[470px]"></div>
            </div>

            <!-- Right Form Column (Seragam Dashboard, Dataset & Pengisian Data) -->
            <div class="order-1 lg:order-2 lg:col-span-6 xl:col-span-5">
                <div class="relative mx-auto w-full max-w-[468px] overflow-hidden rounded-[28px] bg-[#F5F9FE] p-6 sm:p-8 lg:ml-auto">
                    <div aria-hidden="true" class="pointer-events-none absolute -top-16 -right-16 h-44 w-44 rounded-full bg-[#38BDF8]/16 blur-2xl"></div>

                    <div class="relative z-10">
                        <p class="text-xs font-semibold text-[#0069A8]">
                            Satu Data · Sistem Informasi UNUSA
                        </p>
                        <h1 class="mt-1.5 text-[26px] leading-tight font-extrabold tracking-tight text-[#0F2747] sm:text-[30px]">
                            {{ $t('Masuk', 'Login') }}
                        </h1>
                        <p class="mt-1.5 text-[13.5px] leading-relaxed text-[#475569]">
                            {{ $t('Selamat datang di portal manajemen Satu Data Sistem Informasi UNUSA.', 'Welcome to the UNUSA Information Systems data management portal.') }}
                        </p>

                        <form action="{{ route('login.post') }}"
                              method="POST"
                              novalidate
                              @submit="tried = true; if (!nim.trim() || !pw) { $event.preventDefault(); flashMood('error', 900); } else { setMood('submit'); }"
                              class="mt-6 space-y-4">
                            @csrf

                            @if(session('notice') && ! session('error'))
                                <div role="status" class="flex items-start gap-2.5 rounded-2xl bg-[#FFFBEB] px-4 py-3 text-xs font-medium text-[#92400E]">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                    <div>{{ session('notice') }}</div>
                                </div>
                            @endif

                            @if(session('error'))
                                <div role="alert" class="flex items-start gap-2.5 rounded-2xl bg-[#FEF2F2] px-4 py-3 text-xs font-medium text-[#B91C1C]">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                    <div>{{ session('error') }}</div>
                                </div>
                            @endif

                            <!-- NIM / NIP -->
                            <div>
                                <label for="loginNimInput" class="mb-1.5 block text-xs font-semibold text-[#0F2747]">
                                    NIM / NIP <span class="text-[#B91C1C]" aria-hidden="true">*</span>
                                </label>
                                <div class="group/field flex min-h-[46px] items-center gap-2.5 rounded-xl bg-white px-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.06)] ring-1 ring-transparent transition-all duration-200 focus-within:ring-2 focus-within:ring-[#0069A8]/45">
                                    <svg class="h-4 w-4 shrink-0 text-[#475569] transition-colors group-focus-within/field:text-[#0069A8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    <input
                                        id="loginNimInput"
                                        type="text"
                                        name="nim"
                                        x-model="nim"
                                        autocomplete="username"
                                        placeholder="Contoh: 1462200031"
                                        @focus="focusField('nim')"
                                        @blur="blurField()"
                                        @input="typed()"
                                        class="w-full min-w-0 bg-transparent py-2.5 text-sm font-medium text-[#0F2747] outline-none placeholder:text-[#475569]/70"
                                    />
                                </div>
                                <span x-show="tried && !nim.trim()" x-cloak class="mt-1.5 block text-xs font-medium text-[#B91C1C]">NIM/NIP wajib diisi.</span>
                                @error('nim')
                                    <span class="mt-1.5 block text-xs font-medium text-[#B91C1C]">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="loginPwInput" class="mb-1.5 block text-xs font-semibold text-[#0F2747]">
                                    Password <span class="text-[#B91C1C]" aria-hidden="true">*</span>
                                </label>
                                <div class="group/field flex min-h-[46px] items-center gap-2.5 rounded-xl bg-white pr-1.5 pl-3.5 shadow-[0_1px_2px_rgba(15,39,71,0.06)] ring-1 ring-transparent transition-all duration-200 focus-within:ring-2 focus-within:ring-[#0069A8]/45">
                                    <svg class="h-4 w-4 shrink-0 text-[#475569] transition-colors group-focus-within/field:text-[#0069A8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    <input
                                        id="loginPwInput"
                                        :type="showPw ? 'text' : 'password'"
                                        name="password"
                                        x-model="pw"
                                        autocomplete="current-password"
                                        placeholder="{{ $t('Masukkan kata sandi', 'Please enter your password') }}"
                                        @focus="focusField(showPw ? 'peek' : 'password')"
                                        @blur="blurField()"
                                        class="w-full min-w-0 bg-transparent py-2.5 text-sm font-medium text-[#0F2747] outline-none placeholder:text-[#475569]/70"
                                    />
                                    <button
                                        type="button"
                                        @mousedown.prevent
                                        @click="showPw = !showPw; focusField(showPw ? 'peek' : 'password')"
                                        :aria-label="showPw ? 'Sembunyikan password' : 'Tampilkan password'"
                                        class="inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-lg text-[#475569] transition-colors hover:bg-[#F5F9FE] hover:text-[#0069A8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]"
                                    >
                                        <i data-lucide="eye" class="h-4 w-4" x-show="!showPw" aria-hidden="true"></i>
                                        <i data-lucide="eye-off" class="h-4 w-4" x-show="showPw" x-cloak aria-hidden="true"></i>
                                    </button>
                                </div>
                                <span x-show="tried && !pw" x-cloak class="mt-1.5 block text-xs font-medium text-[#B91C1C]">Password wajib diisi.</span>
                                @error('password')
                                    <span class="mt-1.5 block text-xs font-medium text-[#B91C1C]">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Primary Pill CTA -->
                            <div class="pt-1">
                                <button
                                    type="submit"
                                    @mouseenter="setMood('ready')"
                                    @mouseleave="setMood(focusMood)"
                                    class="group/cta inline-flex min-h-[46px] w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#0F2747] px-6 text-sm font-semibold text-white transition-all duration-200 hover:bg-[#0069A8] active:scale-[0.985] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]"
                                >
                                    <span>{{ $t('Masuk', 'Login') }}</span>
                                    <svg class="h-4 w-4 transition-transform duration-200 group-hover/cta:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </button>
                                <p class="mt-3 text-center text-xs text-[#475569]">
                                    Sesi berakhir otomatis setelah 30 menit tidak aktif.
                                </p>
                            </div>
                        </form>

                        <!-- Quick-fill System Accounts -->
                        <div class="mt-6">
                            <div class="sd-grad-line mb-4" aria-hidden="true"></div>
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-semibold text-[#475569]">
                                    Akun bawaan sistem
                                </p>
                                <span x-show="selectedDemo !== ''"
                                      x-cloak
                                      class="inline-flex items-center gap-1 rounded-full bg-white px-2.5 py-0.5 text-[11px] font-semibold text-[#047857] shadow-[0_1px_2px_rgba(15,39,71,0.06)]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#059669]" aria-hidden="true"></span>
                                    <span x-text="`Terisi · ${selectedDemo}`"></span>
                                </span>
                            </div>

                            <div class="mt-2.5 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @foreach($demoUsers as $d)
                                    <button
                                        type="button"
                                        @click="pickDemo(@js($d['label']), @js($d['nim']), @js($d['password']))"
                                        :class="nim === @js($d['nim']) ? 'bg-[#EAF3FD] ring-2 ring-[#0069A8]/45' : 'bg-white hover:bg-[#EAF3FD]'"
                                        class="flex min-w-0 cursor-pointer flex-col rounded-2xl px-3.5 py-2.5 text-left shadow-[0_1px_2px_rgba(15,39,71,0.06)] transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]"
                                    >
                                        <span class="text-xs leading-tight font-bold text-[#0F2747]">{{ $d['label'] }}</span>
                                        <span class="mt-0.5 truncate text-[11.5px] font-medium tabular-nums text-[#475569]">
                                            {{ $d['nim'] }} / {{ $d['password'] }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
