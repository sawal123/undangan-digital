<!doctype html>
<html lang="id" dir="ltr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- SEO & Metadata -->
    <x-seo-meta :title="$title ?? 'Autentikasi'" robots="noindex,nofollow" />

    @vite('resources/css/app.css')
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
