@extends('layouts.auth-modern')

@section('content')
    <main class="min-h-screen w-full flex items-center justify-center p-gutter-md sm:p-page-margin">
        <section
            class="w-full max-w-[980px] rounded-xl bg-light-surface-container-lowest/75 border border-light-surface-container-lowest p-gutter-sm shadow-[0_24px_60px_-15px_rgba(40,98,147,0.18)] grid grid-cols-1 lg:grid-cols-12 gap-gutter-sm items-stretch">

            <!-- Left Showcase Panel -->
            <aside
                class="hidden lg:flex lg:col-span-6 relative rounded-lg overflow-hidden min-h-[320px] lg:min-h-[600px] flex-col justify-between p-gutter-xl bg-pastel-sky">
                <img src="{{ asset('assets/auth/kastil.webp') }}" alt="Ilustrasi kastil pastel biru Wayae Nikah"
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
                        Tautan Undangan Khusus untuk Anda
                    </h2>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">
                        Atur jenis acara, nama pasangan, dan alamat URL cantik yang mudah diingat serta siap dibagikan
                        ke seluruh tamu.
                    </p>
                </div>
            </aside>

            <!-- Right Form & Trust Column -->
            <div class="lg:col-span-6 flex flex-col gap-gutter-sm">
                <!-- COMPONENT: card-elevated -->
                <article
                    class="flex-1 rounded-lg bg-light-surface-container-lowest p-gutter-lg sm:p-gutter-xl flex flex-col justify-center">
                    <header class="flex flex-col items-start gap-gutter-sm mb-gutter-lg">
                        <div
                            class="w-11 h-11 rounded-md bg-pastel-sky border border-pastel-mist flex items-center justify-center text-light-primary shadow-sm">
                            <span class="material-symbols-outlined text-headline-md"
                                aria-hidden="true">drafts</span>
                        </div>
                        <h1
                            class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                            Pilih Jenis Undangan Yang Kamu Inginkan
                        </h1>
                    </header>

                    <form action="{{ route('dashboard.data.store') }}" method="POST" class="flex flex-col gap-gutter-md">
                        @csrf

                        <!-- COMPONENT: select-native -->
                        <label class="flex flex-col gap-gutter-xs w-full">
                            <span class="font-label text-label-md text-light-on-surface">Jenis Undangan</span>
                            <select id="event_type_id" name="event_type_id"
                                class="w-full rounded-full border border-light-outline-variant/80 bg-light-surface-container-low/70 px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:bg-light-surface-container-lowest focus:border-pastel-blue focus:ring-2 focus:ring-pastel-mist focus:outline-none transition-colors duration-state-change ease-state-change cursor-pointer">
                                @foreach ($eventTypes as $eventType)
                                    <option value="{{ $eventType->id }}"
                                        @selected(old('event_type_id') == $eventType->id || (!old('event_type_id') && $eventType->key === 'wedding'))>
                                        {{ $eventType->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('event_type_id')
                                <span class="font-body text-body-sm text-light-error px-2">{{ $message }}</span>
                            @enderror
                        </label>

                        <!-- COMPONENT: input-field-text -->
                        <label class="flex flex-col gap-gutter-xs w-full">
                            <span class="font-label text-label-md text-light-on-surface">Nama Yang Ingin
                                Ditampilkan</span>
                            <input type="text" id="title" name="title" placeholder="Harry & Nia"
                                value="{{ old('title') }}"
                                class="w-full rounded-full border border-light-outline-variant/80 bg-light-surface-container-low/70 px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:bg-light-surface-container-lowest focus:border-pastel-blue focus:ring-2 focus:ring-pastel-mist focus:outline-none transition-colors duration-state-change ease-state-change">
                            <span id="titleHint" class="font-body text-body-sm text-light-on-surface-variant px-2">
                                Contoh : <strong class="font-semibold text-light-on-surface">Hendra & Heni</strong>
                            </span>
                            @error('title')
                                <span class="font-body text-body-sm text-light-error px-2">{{ $message }}</span>
                            @enderror
                        </label>

                        <!-- COMPONENT: input-field-prefix -->
                        <label class="flex flex-col gap-gutter-xs w-full">
                            <span class="font-label text-label-md text-light-on-surface">Your vanity URL</span>
                            <div
                                class="flex items-stretch rounded-full border border-light-outline-variant/80 bg-light-surface-container-low/70 overflow-hidden focus-within:bg-light-surface-container-lowest focus-within:border-pastel-blue focus-within:ring-2 focus-within:ring-pastel-mist transition-colors duration-state-change ease-state-change">
                                <span
                                    class="inline-flex items-center px-gutter-md py-3 bg-pastel-sky/80 border-r border-light-outline-variant/70 font-mono text-mono-md text-light-on-primary-container select-none whitespace-nowrap">{{ url('/') }}/u/</span>
                                <input type="text" id="basic-url" name="slug" value="{{ old('slug') }}"
                                    placeholder="harrydannia"
                                    class="w-full min-w-0 border-0 bg-transparent px-3 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:ring-0 focus:outline-none">
                            </div>
                            <div id="nameValidationMessage" class="font-body text-body-sm px-2"></div>
                            @error('slug')
                                <span class="font-body text-body-sm text-light-error px-2">{{ $message }}</span>
                            @enderror
                        </label>

                        <div class="flex flex-col gap-gutter-sm mt-gutter-sm">
                            <!-- COMPONENT: button-primary -->
                            <button type="submit" id="next" disabled
                                class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-on-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pastel-blue focus-visible:ring-offset-2 active:scale-[0.99] transition-colors duration-state-change ease-state-change cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                <span class="default-label">Lanjutkan!</span>
                                <span class="loading-label hidden">Memproses...</span>
                                <span class="material-symbols-outlined text-title-md"
                                    aria-hidden="true">arrow_forward</span>
                            </button>
                        </div>
                    </form>

                    <form action="{{ route('dashboard.logout') }}" method="POST" class="mt-gutter-sm">
                        @csrf
                        <!-- COMPONENT: button-destructive -->
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-error-container/60 border border-light-error/20 text-light-on-error-container font-label text-label-lg hover:bg-light-error-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-error transition-colors duration-state-change ease-state-change cursor-pointer">
                            <span>Log Out</span>
                        </button>
                    </form>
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
                    <span class="font-body text-body-sm text-light-on-surface-variant shrink-0">© 2024 Era
                        Digital.</span>
                </footer>
            </div>

        </section>
    </main>
@endsection

@push('scripts')
    <script nonce="{{ $nonce ?? '' }}">
        document.querySelector('form[action="{{ route('dashboard.data.store') }}"]')?.addEventListener('submit',
            function () {
                const button = this.querySelector('#next');
                if (!button) return;
                button.disabled = true;
                button.querySelector('.default-label')?.classList.add('hidden');
                button.querySelector('.loading-label')?.classList.remove('hidden');
            });
    </script>
@endpush
