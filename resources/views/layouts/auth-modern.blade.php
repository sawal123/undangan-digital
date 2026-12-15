<!doctype html>
<html lang="id" dir="ltr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- SEO & Metadata -->
    <x-seo-meta :title="$title ?? 'Autentikasi'" robots="noindex,nofollow" />

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config" nonce="{{ $nonce ?? '' }}">
        /** @type {import('tailwindcss').Config} */
        globalThis.tailwind = globalThis.tailwind || {};
        globalThis.tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'pastel-sky': '#E9F1FF',
                        'pastel-mist': '#D0E4FF',
                        'pastel-blue': '#6B9FD4',
                        'brand-gold': '#C5923D',
                        'light-primary': '#286293',
                        'light-on-primary': '#FFFFFF',
                        'light-primary-container': '#6B9FD4',
                        'light-on-primary-container': '#003559',
                        'light-secondary': '#4E6075',
                        'light-on-secondary': '#FFFFFF',
                        'light-secondary-container': '#CEE1FA',
                        'light-on-secondary-container': '#526479',
                        'light-tertiary': '#805600',
                        'light-on-tertiary': '#FFFFFF',
                        'light-tertiary-container': '#C5923D',
                        'light-on-tertiary-container': '#472E00',
                        'light-error': '#BA1A1A',
                        'light-on-error': '#FFFFFF',
                        'light-error-container': '#FFDAD6',
                        'light-on-error-container': '#93000A',
                        'light-background': '#F8F9FE',
                        'light-on-background': '#191C1F',
                        'light-surface': '#F8F9FE',
                        'light-surface-dim': '#D9DADE',
                        'light-surface-bright': '#F8F9FE',
                        'light-surface-container-lowest': '#FFFFFF',
                        'light-surface-container-low': '#F3F3F8',
                        'light-surface-container': '#EDEEF2',
                        'light-surface-container-high': '#E7E8EC',
                        'light-surface-container-highest': '#E1E2E7',
                        'light-on-surface': '#191C1F',
                        'light-surface-variant': '#DDE3EC',
                        'light-on-surface-variant': '#41474F',
                        'light-outline': '#727780',
                        'light-outline-variant': '#C1C7D0',
                        'light-inverse-surface': '#2E3134',
                        'light-inverse-on-surface': '#F0F0F5',
                        'light-inverse-primary': '#9ACBFF',
                        'light-shadow': '#000000',
                        'light-scrim': '#000000',
                        'dark-primary': '#9ACBFF',
                        'dark-on-primary': '#003355',
                        'dark-primary-container': '#6B9FD4',
                        'dark-on-primary-container': '#003559',
                        'dark-secondary': '#B5C8E0',
                        'dark-on-secondary': '#1F3245',
                        'dark-secondary-container': '#384B5F',
                        'dark-on-secondary-container': '#A7BAD2',
                        'dark-tertiary': '#F5BD63',
                        'dark-on-tertiary': '#432C00',
                        'dark-tertiary-container': '#C5923D',
                        'dark-on-tertiary-container': '#472E00',
                        'dark-error': '#FFB4AB',
                        'dark-on-error': '#690005',
                        'dark-error-container': '#93000A',
                        'dark-on-error-container': '#FFDAD6',
                        'dark-background': '#111417',
                        'dark-on-background': '#E1E2E7',
                        'dark-surface': '#111417',
                        'dark-surface-dim': '#111417',
                        'dark-surface-bright': '#37393D',
                        'dark-surface-container-lowest': '#0C0E12',
                        'dark-surface-container-low': '#191C1F',
                        'dark-surface-container': '#1D2023',
                        'dark-surface-container-high': '#282A2E',
                        'dark-surface-container-highest': '#333539',
                        'dark-on-surface': '#E1E2E7',
                        'dark-surface-variant': '#41474F',
                        'dark-on-surface-variant': '#C1C7D0',
                        'dark-outline': '#8B919A',
                        'dark-outline-variant': '#41474F',
                        'dark-inverse-surface': '#E1E2E7',
                        'dark-inverse-on-surface': '#2E3134',
                        'dark-inverse-primary': '#286293',
                        'dark-shadow': '#000000',
                        'dark-scrim': '#000000',
                    },
                    borderRadius: {
                        'sm': '6px',
                        'DEFAULT': '10px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '24px',
                        'full': '9999px',
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '40px',
                        'page-margin': '24px',
                    },
                    fontFamily: {
                        'display': ['"Red Hat Text"', 'sans-serif'],
                        'headline': ['"Red Hat Text"', 'sans-serif'],
                        'title': ['"Instrument Sans"', 'sans-serif'],
                        'body': ['"Instrument Sans"', 'sans-serif'],
                        'label': ['"Instrument Sans"', 'sans-serif'],
                        'mono': ['"Spline Sans Mono"', 'monospace'],
                    },
                    fontSize: {
                        'display-lg': ['36px', { lineHeight: '42px', letterSpacing: '-0.5px', fontWeight: '700' }],
                        'display-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '700' }],
                        'headline-lg': ['28px', { lineHeight: '34px', letterSpacing: '-0.4px', fontWeight: '700' }],
                        'headline-lg-mobile': ['24px', { lineHeight: '30px', letterSpacing: '-0.25px', fontWeight: '700' }],
                        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.25px', fontWeight: '600' }],
                        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '-0.15px', fontWeight: '600' }],
                        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
                        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '400' }],
                        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
                        'label-md': ['13px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '500' }],
                        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
                        'mono-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
                    },
                    transitionDuration: {
                        'state-change': '150ms',
                        'surface-enter': '250ms',
                        'surface-exit': '150ms',
                    },
                    transitionDelay: {
                        'state-change': '0ms',
                        'surface-enter': '0ms',
                        'surface-exit': '0ms',
                    },
                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
                    },
                },
            },
        };
        if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
    </script>

    <link
        href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Text:wght@600;700&family=Spline+Sans+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
        rel="stylesheet">
    <link href="{{ asset('assetDashboard/libs/@mdi/font/css/materialdesignicons.min.css') }}" rel="stylesheet"
        type="text/css">

    <style nonce="{{ $nonce ?? '' }}">
        .material-symbols-outlined,
        .material-symbols-rounded,
        .material-symbols-sharp,
        .material-icons {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }

        [hidden] {
            display: none !important;
        }

        /* Kelas pendukung pesan validasi dari checkName.js */
        .text-success {
            color: #2E7D32;
        }

        .text-danger {
            color: #BA1A1A;
        }

        .text-muted {
            color: #526479;
        }
    </style>
</head>

<body
    class="bg-gradient-to-br from-pastel-sky via-pastel-mist to-light-secondary-container text-light-on-surface font-body antialiased selection:bg-pastel-mist selection:text-light-on-primary-container">

    <main>
        @yield('content')
    </main>

    <script nonce="{{ $nonce ?? '' }}">
        var checkNameUrl = "{{ url('/check-name') }}";
    </script>
    <script src="{{ asset('assetDashboard/js/jquery.js') }}"></script>
    <script src="{{ asset('assetDashboard/userJs/setup/checkName.js') }}"></script>
    <script nonce="{{ $nonce ?? '' }}">
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(btn.getAttribute('data-toggle-password'));
                if (!target) return;
                var isHidden = target.type === 'password';
                target.type = isHidden ? 'text' : 'password';
                var icon = btn.querySelector('.material-symbols-outlined');
                if (icon) icon.textContent = isHidden ? 'visibility' : 'visibility_off';
            });
        });
    </script>

    @stack('scripts')
</body>

</html>
