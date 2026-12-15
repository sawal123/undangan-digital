@extends('layouts.auth-modern')

@section('content')
    <main class="min-h-screen w-full flex items-center justify-center p-gutter-md sm:p-page-margin">
        <section
            class="w-full max-w-[980px] rounded-xl bg-light-surface-container-lowest/75 border border-light-surface-container-lowest p-gutter-sm shadow-[0_24px_60px_-15px_rgba(40,98,147,0.18)] grid grid-cols-1 lg:grid-cols-12 gap-gutter-sm items-stretch">

            <!-- Left Showcase Panel -->
            <aside
                class="hidden lg:flex lg:col-span-6 relative rounded-lg overflow-hidden min-h-[320px] lg:min-h-[640px] flex-col justify-between p-gutter-xl bg-pastel-sky">
                <img src="{{ asset('assets/auth/wedding.webp') }}" alt="Ilustrasi pernikahan pastel Wayae Nikah"
                    class="absolute inset-0 w-full h-full object-cover">
                <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-b from-pastel-sky/85 via-transparent to-pastel-sky/95"></div>

                <div class="relative z-10 flex items-center justify-between">
                    <span
                        class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary-container tracking-tight">
                        Wayae Nikah
                    </span>
                </div>

                <div class="relative z-10 flex flex-col gap-gutter-xs pt-section">
                    <h2 class="font-title text-headline-md text-light-on-primary-container text-balance">
                        Buat Undangan dalam Hitungan Menit
                    </h2>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">
                        Daftar sekarang dan pilih tema undangan digital pastel yang menawan, lengkap dengan galeri foto,
                        peta lokasi, dan ucapan tamu.
                    </p>
                </div>
            </aside>

            <!-- Right Form & Trust Column -->
            <div class="lg:col-span-6 flex flex-col gap-gutter-sm">
                <!-- COMPONENT: card-elevated -->
                <article
                    class="flex-1 rounded-lg bg-light-surface-container-lowest p-gutter-lg sm:p-gutter-xl flex flex-col justify-center">
                    <header class="flex flex-col items-start gap-gutter-sm mb-gutter-md">
                        <div
                            class="w-11 h-11 rounded-md bg-pastel-sky border border-pastel-mist flex items-center justify-center shadow-sm">
                            <svg class="w-6 h-6" viewBox="0 0 40 36" fill="none" xmlns="http://www.w3.org/2000/svg"
                                aria-label="Wayae Nikah">
                                <defs>
                                    <linearGradient id="wayaeGoldSplitRegister" x1="4" y1="4" x2="36" y2="32"
                                        gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#D7A24B"></stop>
                                        <stop offset="55%" stop-color="#C5923D"></stop>
                                        <stop offset="100%" stop-color="#9C6E1B"></stop>
                                    </linearGradient>
                                </defs>
                                <path d="M5 7L13.2 29L20 13.5L26.8 29L35 7" stroke="url(#wayaeGoldSplitRegister)"
                                    stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <circle cx="20" cy="6.5" r="2.2" fill="#C5923D"></circle>
                            </svg>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <h1
                                class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                                Register your account
                            </h1>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                Mulai buat undangan digital impian Anda
                            </p>
                        </div>
                    </header>

                    @error('captcha')
                        <div role="alert"
                            class="mb-gutter-md w-full rounded-md bg-light-error-container/60 border border-light-error/20 px-gutter-md py-2.5 font-body text-body-md text-light-on-error-container">
                            {{ $message }}
                        </div>
                    @enderror

                    <form action="{{ route('register.store') }}" method="POST" class="flex flex-col gap-gutter-sm">
                        @csrf

                        <!-- COMPONENT: input-field-icon (Nama) -->
                        <label class="flex flex-col gap-gutter-xs w-full">
                            <span class="font-label text-label-md text-light-on-surface">Nama</span>
                            <div class="relative flex items-center">
                                <span
                                    class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-4 pointer-events-none"
                                    aria-hidden="true">person</span>
                                <input type="text" name="nama" value="{{ old('nama') }}"
                                    placeholder="Nama lengkap" autocomplete="name" required
                                    class="w-full rounded-full border border-light-outline-variant/80 bg-light-surface-container-low/70 pl-11 pr-gutter-md py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:bg-light-surface-container-lowest focus:border-pastel-blue focus:ring-2 focus:ring-pastel-mist focus:outline-none transition-colors duration-state-change ease-state-change">
                            </div>
                            @error('nama')
                                <span class="font-body text-body-sm text-light-error px-2">{{ $message }}</span>
                            @enderror
                        </label>

                        <!-- COMPONENT: input-field-icon (Email) -->
                        <label class="flex flex-col gap-gutter-xs w-full">
                            <span class="font-label text-label-md text-light-on-surface">Email</span>
                            <div class="relative flex items-center">
                                <span
                                    class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-4 pointer-events-none"
                                    aria-hidden="true">mail</span>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    placeholder="nama@email.com" inputmode="email" autocomplete="email" required
                                    class="w-full rounded-full border border-light-outline-variant/80 bg-light-surface-container-low/70 pl-11 pr-gutter-md py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:bg-light-surface-container-lowest focus:border-pastel-blue focus:ring-2 focus:ring-pastel-mist focus:outline-none transition-colors duration-state-change ease-state-change">
                            </div>
                            @error('email')
                                <span class="font-body text-body-sm text-light-error px-2">{{ $message }}</span>
                            @enderror
                        </label>

                        <!-- COMPONENT: input-field-icon (WhatsApp) -->
                        <label class="flex flex-col gap-gutter-xs w-full">
                            <span class="font-label text-label-md text-light-on-surface">WhatsApp</span>
                            <div class="relative flex items-center">
                                <span
                                    class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-4 pointer-events-none"
                                    aria-hidden="true">call</span>
                                <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}"
                                    placeholder="0812-3456-7890" inputmode="numeric" autocomplete="tel" required
                                    class="w-full rounded-full border border-light-outline-variant/80 bg-light-surface-container-low/70 pl-11 pr-gutter-md py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:bg-light-surface-container-lowest focus:border-pastel-blue focus:ring-2 focus:ring-pastel-mist focus:outline-none transition-colors duration-state-change ease-state-change">
                            </div>
                            @error('whatsapp')
                                <span class="font-body text-body-sm text-light-error px-2">{{ $message }}</span>
                            @enderror
                        </label>

                        <!-- COMPONENT: input-field-password -->
                        <div class="flex flex-col gap-gutter-xs w-full">
                            <label for="register-password"
                                class="font-label text-label-md text-light-on-surface">Password</label>
                            <div class="relative flex items-center">
                                <span
                                    class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-4 pointer-events-none"
                                    aria-hidden="true">lock</span>
                                <input id="register-password" type="password" name="password"
                                    autocomplete="new-password" required
                                    class="w-full rounded-full border border-light-outline-variant/80 bg-light-surface-container-low/70 pl-11 pr-12 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:bg-light-surface-container-lowest focus:border-pastel-blue focus:ring-2 focus:ring-pastel-mist focus:outline-none transition-colors duration-state-change ease-state-change">
                                <button type="button" data-toggle-password="register-password"
                                    aria-label="Toggle password visibility"
                                    class="absolute right-2.5 inline-flex items-center justify-center p-gutter-sm rounded-full text-light-on-surface-variant hover:text-light-on-surface hover:bg-pastel-sky focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pastel-blue transition-colors duration-state-change ease-state-change cursor-pointer">
                                    <span class="material-symbols-outlined text-title-lg"
                                        aria-hidden="true">visibility_off</span>
                                </button>
                            </div>
                            @error('password')
                                <span class="font-body text-body-sm text-light-error px-2">{{ $message }}</span>
                            @enderror
                        </div>

                        @if (config('security.turnstile.enabled') && config('security.turnstile.site_key'))
                            <div class="cf-turnstile" data-sitekey="{{ config('security.turnstile.site_key') }}"></div>
                            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                        @endif

                        <!-- COMPONENT: button-primary -->
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-on-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pastel-blue focus-visible:ring-offset-2 active:scale-[0.99] transition-colors duration-state-change ease-state-change cursor-pointer mt-gutter-xs">
                            <span>Register</span>
                        </button>
                    </form>

                    <div class="flex items-center gap-gutter-md my-gutter-md" role="separator" aria-label="atau">
                        <div class="h-px flex-1 bg-light-outline-variant/60"></div>
                        <span class="font-body text-body-sm text-light-on-surface-variant">atau</span>
                        <div class="h-px flex-1 bg-light-outline-variant/60"></div>
                    </div>

                    <!-- COMPONENT: button-secondary -->
                    <a href="{{ route('auth.google') }}"
                        class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-surface-container-low/50 border border-light-outline-variant/80 text-light-on-surface font-label text-label-lg hover:bg-pastel-sky/60 hover:border-pastel-blue focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pastel-blue transition-colors duration-state-change ease-state-change cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4"
                                d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z">
                            </path>
                            <path fill="#34A853"
                                d="M12 24c3.3 0 6.08-1.09 8.1-2.96l-3.88-3.05c-1.1.74-2.51 1.18-4.22 1.18-3.25 0-6-2.19-6.98-5.14H1.01v3.14C3.05 21.22 7.24 24 12 24Z">
                            </path>
                            <path fill="#FBBC05"
                                d="M5.02 14.03A7.2 7.2 0 0 1 4.64 12c0-.7.13-1.38.38-2.03V6.83H1.01A11.99 11.99 0 0 0 0 12c0 1.94.46 3.77 1.01 5.17l4.01-3.14Z">
                            </path>
                            <path fill="#EA4335"
                                d="M12 4.75c1.79 0 3.4.62 4.67 1.82l3.5-3.5C18.07 1.19 15.3 0 12 0 7.24 0 3.05 2.78 1.01 6.83l4.01 3.14c.98-2.95 3.73-5.22 6.98-5.22Z">
                            </path>
                        </svg>
                        <span>Register dengan Google</span>
                    </a>

                    <p class="font-body text-body-md text-light-on-surface-variant text-center mt-gutter-md">
                        Sudah Punya Akun ?
                        <a href="{{ route('login') }}"
                            class="font-label text-label-lg text-light-primary hover:underline ml-1">Sign in</a>
                    </p>
                </article>

                <!-- Bottom Trust Strip -->
                <footer
                    class="rounded-lg bg-light-surface-container-lowest px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
                    <div class="flex items-center gap-gutter-md">
                        <div class="flex -space-x-2.5 shrink-0">
                            @foreach (['S', 'R', 'A'] as $initial)
                                <span
                                    class="w-9 h-9 rounded-full bg-pastel-sky text-light-on-primary-container ring-2 ring-light-surface-container-lowest inline-flex items-center justify-center font-label text-label-sm">{{ $initial }}</span>
                            @endforeach
                        </div>
                        <div class="flex flex-col">
                            <span class="font-title text-title-md text-light-on-surface tabular-nums">10.000+
                                Pasangan</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">di seluruh
                                Indonesia</span>
                        </div>
                    </div>
                    <span class="font-body text-body-sm text-light-on-surface-variant shrink-0">© 2025 Wayae
                        Nikah.</span>
                </footer>
            </div>

        </section>
    </main>
@endsection
