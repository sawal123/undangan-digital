<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  @php
    use Carbon\Carbon;
    Carbon::setLocale('id');

    $pria = $data->pria ?? null;
    $wanita = $data->wanita ?? null;
    $isWanitaFirst = (bool) ($isWanitaFirst ?? $data->is_wanita_first ?? false);
    $firstPerson = $isWanitaFirst ? $wanita : $pria;
    $secondPerson = $isWanitaFirst ? $pria : $wanita;

    $firstNick = $firstPerson?->nama_panggilan ?: ($isWanitaFirst ? 'Mempelai Wanita' : 'Mempelai Pria');
    $secondNick = $secondPerson?->nama_panggilan ?: ($isWanitaFirst ? 'Mempelai Pria' : 'Mempelai Wanita');
    $coupleNames = $coupleNames ?? $data->couple_name ?? ($firstNick . ' & ' . $secondNick);
    $initials = mb_strtoupper(mb_substr(trim($firstNick), 0, 1)) . ' & ' . mb_strtoupper(mb_substr(trim($secondNick), 0, 1));

    $storageUrl = fn ($path) => $path
        ? (str_starts_with($path, 'http') ? $path : asset('storage/' . ltrim($path, '/')))
        : null;

    $coverBgImage = $storageUrl($data->coverUndangan?->cover_satu)
        ?? asset('tema/wedding-25d/images/bg-garden.webp');
    $thumbnailImage = ($thumbnailWa ?? null)?->thumbnail ?? $data->thumbnailWas?->thumbnail;
    $heroCoupleImage = $storageUrl($thumbnailImage)
        ?? $storageUrl($data->coverUndangan?->cover_dua)
        ?? $storageUrl($data->coverUndangan?->cover_satu)
        ?? asset('tema/wedding-25d/images/couple-hero.webp');
    $priaImage = $storageUrl($pria?->image) ?? asset('tema/wedding-25d/images/groom.webp');
    $wanitaImage = $storageUrl($wanita?->image) ?? asset('tema/wedding-25d/images/bride.webp');

    $allEvents = $data->acara ?? collect();
    $primaryEvent = $acara ?? $allEvents->first();
    $eventDate = null;
    if ($primaryEvent?->date) {
        try {
            $eventDate = Carbon::parse($primaryEvent->date);
        } catch (\Throwable $e) {
            $eventDate = null;
        }
    }
    $eventTime = $primaryEvent?->jam_start ?: '08:00';
    $eventDateText = $eventDate ? $eventDate->translatedFormat('l, d F Y') : 'Segera Diumumkan';
    $coverDateText = $eventDate ? $eventDate->translatedFormat('d • F • Y') : ($data->setting?->acara ?? 'Save The Date');

    // Ikuti variable visit $calendarData (CalendarService) agar countdown konsisten
    // dengan tombol Google Calendar dan file .ICS.
    $countdownIso = now()->addDays(30)->format('Y-m-d\TH:i:sP');
    if (!empty($calendarData['start'] ?? null)) {
        try {
            $countdownIso = Carbon::parse($calendarData['start'])->format('Y-m-d\TH:i:sP');
        } catch (\Throwable $e) {
            $countdownIso = now()->addDays(30)->format('Y-m-d\TH:i:sP');
        }
    } elseif ($eventDate) {
        try {
            $countdownIso = Carbon::parse($primaryEvent->date . ' ' . $eventTime)->format('Y-m-d\TH:i:sP');
        } catch (\Throwable $e) {
            $countdownIso = $eventDate->format('Y-m-d\TH:i:sP');
        }
    }

    $guestName = $tamu ?? 'Tamu Undangan';
    $pageTitle = ($data->setting?->acara ?? 'The Wedding') . ' ' . $coupleNames;

    $galleryPhotos = is_array($poto ?? null) ? $poto : ($data->galery ? $data->galery->pluck('poto')->filter()->values()->toArray() : []);
    $galleryVideos = is_array($video ?? null) ? $video : ($data->galery ? $data->galery->pluck('video')->filter()->values()->toArray() : []);
    $hasGallery = count($galleryPhotos) > 0 || count($galleryVideos) > 0;
    $hasStory = $data->kisah && $data->kisah->isNotEmpty();
    $activeRundowns = $rundowns ?? collect();
    $hasRundown = $activeRundowns->isNotEmpty();
    $hasStreaming = (bool) ($data->streaming?->isActive && $data->streaming?->link);
    $hasGift = (bool) ($data->fiturKado?->isActive && $data->kado && $data->kado->isNotEmpty());
    $hasUcapanFeature = (bool) ($data->FiturUcapan?->isActive);
    $canPublicUcapan = (bool) ($data->FiturUcapan?->publicIsActive ?? true);
    $canViewUcapan = (bool) ($data->FiturUcapan?->viewIsActive ?? true);
    $hasMusic = (bool) ($data->sound && $data->sound->isActive && $data->sound->sound && $data->sound->sound !== 'null');

    $ucapanList = $ucapan ?? collect();
    $countHadir = $ucapanList->filter(fn ($u) => in_array(strtolower((string) $u->status), ['hadir', 'yes'], true))->count();
    $countRagu = $ucapanList->filter(fn ($u) => in_array(strtolower((string) $u->status), ['ragu', 'maybe', 'akan hadir'], true))->count();
    $countTidak = $ucapanList->filter(fn ($u) => in_array(strtolower((string) $u->status), ['tidak_hadir', 'tidak_datang', 'tidak hadir', 'tidak', 'no'], true))->count();

    $customTitleFont = $data->dataFont?->titleFont?->nama_font ?? null;
    $customSubFont = $data->dataFont?->subFont?->nama_font ?? null;
  @endphp

  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $pageTitle }}</title>
  <meta name="robots" content="noindex, nofollow" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <meta property="og:site_name" content="Wayae Nikah" />
  <meta property="og:title" content="{{ $data->title ?? $pageTitle }}" />
  <meta property="og:description" content="Undangan Pernikahan {{ $coupleNames }}{{ $eventDate ? ' — ' . $eventDateText : '' }}." />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:type" content="website" />
  @include('components.social-preview-meta', ['data' => $data, 'title' => $data->title ?? $pageTitle])

  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />

  @if ($data->dataFont)
    @if ($data->dataFont?->titleFont?->link)
      <link rel="stylesheet" href="{{ $data->dataFont->titleFont->link }}" />
    @endif
    @if ($data->dataFont?->subFont?->link)
      <link rel="stylesheet" href="{{ $data->dataFont->subFont->link }}" />
    @endif
  @endif

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            ivory: '#FAF6EF',
            parchment: '#F3EBDD',
            gold: {
              300: '#E5CA8F',
              400: '#D4B06A',
              500: '#C59B4E',
              600: '#A67C33',
              700: '#825E20'
            },
            sage: {
              100: '#E8EFE7',
              500: '#647A61',
              700: '#465844',
              900: '#2A3628'
            },
            espresso: '#2F2821',
            blush: '#C98A8E'
          },
          fontFamily: {
            serif: ['"Cormorant Garamond"', 'Georgia', 'serif'],
            script: ['{!! $customTitleFont ? '"' . e($customTitleFont) . '", ' : '' !!}"Great Vibes"', '"Cormorant Garamond"', 'Georgia', 'serif'],
            sans: ['{!! $customSubFont ? '"' . e($customSubFont) . '", ' : '' !!}"Plus Jakarta Sans"', 'system-ui', 'sans-serif']
          }
        }
      }
    };
  </script>

  <style>
    :root {
      --tilt-x: 0deg;
      --tilt-y: 0deg;
      --shift-x: 0px;
      --shift-y: 0px;
      --scroll-shift: 0px;
    }

    * {
      box-sizing: border-box;
      -webkit-tap-highlight-color: transparent;
    }

    body {
      background-color: #1F1B16;
      color: #2F2821;
      font-family: {!! $customSubFont ? "'" . e($customSubFont) . "', " : "" !!}'Plus Jakarta Sans', sans-serif;
    }

    body.locked {
      overflow: hidden;
      height: 100vh;
    }

    .desktop-ambient {
      position: fixed;
      inset: 0;
      background-image: url("{{ $coverBgImage }}");
      background-size: cover;
      background-position: center;
      filter: blur(22px) brightness(0.45) saturate(1.1);
      transform: scale(1.12);
      z-index: 0;
      pointer-events: none;
    }

    .invitation-shell {
      position: relative;
      z-index: 10;
      width: 100%;
      max-width: 448px;
      min-height: 100vh;
      margin: 0 auto;
      background: #FAF6EF;
      box-shadow: 0 25px 80px rgba(0, 0, 0, 0.55), 0 0 0 1px rgba(212, 176, 106, 0.25);
      overflow-x: hidden;
    }

    .stage-3d {
      perspective: 1100px;
      transform-style: preserve-3d;
      overflow: hidden;
      position: relative;
    }

    .scene-3d {
      position: relative;
      width: 100%;
      height: 100%;
      transform-style: preserve-3d;
      transform: rotateY(var(--tilt-x)) rotateX(var(--tilt-y));
      transition: transform 0.14s ease-out;
      will-change: transform;
    }

    .layer-bg {
      position: absolute;
      inset: -16%;
      transform: translate3d(calc(var(--shift-x) * -0.25), calc(var(--shift-y) * -0.25 + var(--scroll-shift) * 0.55), -90px) scale(1.16);
      z-index: 1;
    }

    .layer-rays {
      position: absolute;
      inset: -10%;
      background:
        radial-gradient(circle at 50% 20%, rgba(255, 240, 195, 0.65), transparent 56%),
        conic-gradient(from 165deg at 50% 0%, transparent 0deg, rgba(255, 232, 175, 0.22) 22deg, transparent 48deg, rgba(255, 244, 214, 0.16) 78deg, transparent 112deg);
      transform: translate3d(calc(var(--shift-x) * -0.15), calc(var(--shift-y) * -0.15), -40px);
      mix-blend-mode: screen;
      pointer-events: none;
      z-index: 2;
    }

    .layer-couple-frame {
      position: absolute;
      left: 50%;
      top: 43%;
      width: 58%;
      max-width: 245px;
      transform: translate3d(calc(-50% + var(--shift-x) * 0.25), calc(-50% + var(--shift-y) * 0.25 + var(--scroll-shift) * 0.15), 35px);
      z-index: 3;
    }

    .arch-photo-card {
      position: relative;
      width: 100%;
      aspect-ratio: 3 / 4;
      border-radius: 999px 999px 26px 26px;
      padding: 6px;
      background: linear-gradient(145deg, #F3DC9B, #B88A3B 45%, #F8E8BA 75%, #8C6422);
      box-shadow: 0 24px 48px rgba(34, 24, 12, 0.42), inset 0 1px 2px rgba(255, 255, 255, 0.8);
    }

    .arch-photo-inner {
      width: 100%;
      height: 100%;
      border-radius: 999px 999px 20px 20px;
      overflow: hidden;
      background: #EFE4CE;
      position: relative;
    }

    .arch-photo-inner::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(255, 248, 230, 0.08) 0%, transparent 40%, rgba(36, 26, 15, 0.28) 100%);
      pointer-events: none;
    }

    .layer-arch {
      position: absolute;
      left: 50%;
      top: 45%;
      width: 96%;
      max-width: 440px;
      transform: translate3d(calc(-50% + var(--shift-x) * 0.52), calc(-50% + var(--shift-y) * 0.42 + var(--scroll-shift) * -0.35), 75px);
      z-index: 4;
      pointer-events: none;
      filter: drop-shadow(0 18px 28px rgba(30, 22, 12, 0.28));
    }

    .layer-fg-top {
      position: absolute;
      top: -26px;
      left: 50%;
      width: 108%;
      transform: translate3d(calc(-50% + var(--shift-x) * 0.82), calc(var(--shift-y) * 0.55 + var(--scroll-shift) * -0.25), 110px) rotate(180deg);
      z-index: 5;
      pointer-events: none;
      opacity: 0.92;
      filter: drop-shadow(0 10px 20px rgba(30, 22, 12, 0.22));
    }

    .layer-fg-bottom {
      position: absolute;
      bottom: -20px;
      left: 50%;
      width: 112%;
      transform: translate3d(calc(-50% + var(--shift-x) * 1.05), calc(var(--shift-y) * 0.82 + var(--scroll-shift) * -0.75), 135px);
      z-index: 6;
      pointer-events: none;
      filter: drop-shadow(0 -12px 24px rgba(30, 22, 12, 0.28));
    }

    .hero-pop {
      opacity: 0;
      will-change: transform, opacity, filter;
    }

    .hero-pop-bg {
      transform: scale(1.75);
      filter: blur(12px);
    }
    .stage-opened .hero-pop-bg {
      animation: w25dBgPullBack 4.4s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    @keyframes w25dBgPullBack {
      0% { opacity: 0; transform: scale(1.75); filter: blur(12px); }
      18% { opacity: 1; }
      100% { opacity: 1; transform: scale(1); filter: blur(0px); }
    }

    .hero-pop-photo {
      transform: perspective(900px) scale(1.75) translate3d(0, -18px, 140px);
      filter: blur(14px);
    }
    .stage-opened .hero-pop-photo {
      animation: w25dCouplePullBack 3.8s cubic-bezier(0.22, 1, 0.36, 1) 0.75s forwards;
    }
    @keyframes w25dCouplePullBack {
      0% { opacity: 0; transform: perspective(900px) scale(1.75) translate3d(0, -18px, 140px); filter: blur(14px); }
      30% { opacity: 0.85; filter: blur(5px); }
      100% { opacity: 1; transform: perspective(900px) scale(1) translate3d(0, 0, 0); filter: blur(0px); }
    }

    .hero-pop-arch {
      transform: scale(1.95) translateY(-16px);
      filter: blur(9px);
    }
    .stage-opened .hero-pop-arch {
      animation: w25dArchPullBack 4.0s cubic-bezier(0.22, 1, 0.36, 1) 0.2s forwards;
    }
    @keyframes w25dArchPullBack {
      0% { opacity: 0; transform: scale(1.95) translateY(-16px); filter: blur(9px); }
      25% { opacity: 1; }
      100% { opacity: 1; transform: scale(1) translateY(0); filter: blur(0px); }
    }

    .hero-pop-flora-top,
    .hero-pop-flora-bottom {
      transform: scale(1.95) translateY(20px);
      filter: blur(10px);
    }
    .stage-opened .hero-pop-flora-top,
    .stage-opened .hero-pop-flora-bottom {
      animation: w25dFloraPullBack 3.8s cubic-bezier(0.22, 1, 0.36, 1) 0.35s forwards;
    }
    @keyframes w25dFloraPullBack {
      0% { opacity: 0; transform: scale(1.95) translateY(20px); filter: blur(10px); }
      30% { opacity: 1; }
      100% { opacity: 1; transform: scale(1) translateY(0); filter: blur(0px); }
    }

    .hero-pop-title {
      transform: translate3d(0, -20px, 0) scale(0.88);
    }
    .stage-opened .hero-pop-title {
      animation: w25dUiFadeIn 1.6s cubic-bezier(0.22, 1, 0.36, 1) 2.9s forwards;
    }
    @keyframes w25dUiFadeIn {
      0% { opacity: 0; transform: translate3d(0, -20px, 0) scale(0.88); }
      100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
    }

    .hero-pop-card {
      transform: perspective(900px) translate3d(0, 36px, -40px) scale(0.88);
    }
    .stage-opened .hero-pop-card {
      animation: w25dCardFadeIn 1.6s cubic-bezier(0.22, 1, 0.36, 1) 3.1s forwards;
    }
    @keyframes w25dCardFadeIn {
      0% { opacity: 0; transform: perspective(900px) translate3d(0, 36px, -40px) scale(0.88); }
      100% { opacity: 1; transform: perspective(900px) translate3d(0, 0, 0) scale(1); }
    }

    .gate-overlay {
      position: fixed;
      inset: 0;
      z-index: 60;
      display: flex;
      justify-content: center;
      background: radial-gradient(circle at center, rgba(47, 40, 33, 0.6), rgba(18, 14, 10, 0.92));
      perspective: 1400px;
      transition: opacity 0.85s ease, visibility 0.85s ease;
    }

    .gate-overlay.opened {
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
    }

    .gate-container {
      position: relative;
      width: 100%;
      max-width: 448px;
      height: 100%;
      overflow: hidden;
      background: #FAF6EF;
      transform-style: preserve-3d;
    }

    .gate-door-left,
    .gate-door-right {
      position: absolute;
      top: 0;
      bottom: 0;
      width: 50%;
      background: linear-gradient(160deg, rgba(250, 246, 239, 0.94), rgba(239, 228, 206, 0.92));
      backdrop-filter: blur(6px);
      border: 1px solid rgba(197, 155, 78, 0.45);
      transition: transform 1.05s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.9s ease;
      z-index: 20;
    }

    .gate-door-left { left: 0; transform-origin: left center; border-right: 1px solid rgba(197, 155, 78, 0.55); }
    .gate-door-right { right: 0; transform-origin: right center; border-left: 1px solid rgba(197, 155, 78, 0.55); }

    .gate-overlay.opening .gate-door-left { transform: rotateY(-108deg); opacity: 0.12; }
    .gate-overlay.opening .gate-door-right { transform: rotateY(108deg); opacity: 0.12; }

    .gate-content {
      position: relative;
      z-index: 30;
      transition: transform 0.75s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.6s ease;
    }

    .gate-overlay.opening .gate-content {
      transform: translateZ(90px) scale(1.07);
      opacity: 0;
    }

    .depth-section { perspective: 1000px; }
    .scroll-depth { will-change: transform; transition: transform 0.08s linear; }

    .reveal-3d {
      opacity: 0;
      transform: perspective(950px) translate3d(0, 56px, -60px) rotateX(18deg) scale(0.92);
      transform-origin: center top;
      transition: opacity 0.78s ease, transform 0.92s cubic-bezier(0.22, 1.22, 0.36, 1);
    }

    .reveal-3d.is-visible {
      opacity: 1;
      transform: perspective(950px) translate3d(0, 0, 0) rotateX(0deg) scale(1);
    }

    .reveal-3d .pop-photo {
      opacity: 0;
      transform: translate3d(0, 38px, 0) scale(0.82);
      transition: opacity 0.7s ease 0.16s, transform 0.85s cubic-bezier(0.22, 1.26, 0.36, 1) 0.16s;
    }

    .reveal-3d.is-visible .pop-photo {
      opacity: 1;
      transform: translate3d(0, 0, 0) scale(1);
    }

    .reveal-3d .pop-flora {
      opacity: 0;
      transform: translate3d(0, 28px, 0) scale(0.75) rotate(-5deg);
      transition: opacity 0.7s ease 0.3s, transform 0.9s cubic-bezier(0.22, 1.28, 0.36, 1) 0.3s;
    }

    .reveal-3d.is-visible .pop-flora {
      opacity: 1;
      transform: translate3d(0, 0, 0) scale(1) rotate(0deg);
    }

    .reveal-3d .pop-badge {
      opacity: 0;
      transform: translate3d(0, 16px, 0) scale(0.84);
      transition: opacity 0.6s ease 0.22s, transform 0.75s cubic-bezier(0.22, 1.24, 0.36, 1) 0.22s;
    }

    .reveal-3d.is-visible .pop-badge {
      opacity: 1;
      transform: translate3d(0, 0, 0) scale(1);
    }

    .card-3d {
      transform-style: preserve-3d;
      transition: transform 0.22s ease-out, box-shadow 0.25s ease;
      will-change: transform;
    }

    .card-3d-inner { transform: translateZ(20px); }

    .glass-card {
      background: rgba(250, 246, 239, 0.84);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid rgba(197, 155, 78, 0.36);
      box-shadow: 0 12px 35px rgba(47, 40, 33, 0.08);
    }

    .btn-gold-shimmer {
      background: linear-gradient(120deg, #A67C33, #D4B06A, #C59B4E, #A67C33);
      background-size: 220% 220%;
      animation: shimmerMove 4.5s ease infinite;
    }

    @keyframes shimmerMove {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }

    .ornament-divider {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
    }
    .ornament-divider::before,
    .ornament-divider::after {
      content: "";
      height: 1px;
      width: 48px;
      background: linear-gradient(90deg, transparent, #C59B4E, transparent);
    }

    @keyframes spinSlow {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    .spin-slow { animation: spinSlow 7s linear infinite; }

    @media (prefers-reduced-motion: reduce) {
      .hero-pop, .reveal-3d, .reveal-3d .pop-photo, .reveal-3d .pop-flora, .reveal-3d .pop-badge {
        transition: none !important;
        opacity: 1 !important;
        transform: none !important;
      }
      .btn-gold-shimmer, .spin-slow { animation: none !important; }
    }

    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: #F3EBDD; }
    ::-webkit-scrollbar-thumb { background: #C59B4E; border-radius: 99px; }
  </style>
</head>
<body class="locked antialiased selection:bg-gold-300/40 selection:text-espresso">
  <div class="desktop-ambient" aria-hidden="true"></div>

  <!-- SAMPUL / COVER UNDANGAN DENGAN EFEK PINTU 3D TERBUKA -->
  <div id="gateOverlay" class="gate-overlay" role="dialog" aria-modal="true" aria-label="Sampul Undangan Pernikahan">
    <div class="gate-container stage-3d flex flex-col items-center justify-between py-10 px-6 text-center">
      <div class="scene-3d absolute inset-0 pointer-events-none z-10">
        <div class="layer-bg">
          <img src="{{ $coverBgImage }}" alt="Taman Pernikahan" class="w-full h-full object-cover" />
        </div>
        <div class="layer-rays"></div>
        <div class="layer-arch">
          <img src="{{ asset('tema/wedding-25d/images/arch-gold.webp') }}" alt="Gerbang Bunga Emas" class="w-full h-auto" />
        </div>
        <div class="layer-fg-bottom">
          <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="Rangkaian Bunga Depan" class="w-full h-auto" />
        </div>
      </div>

      <div class="gate-door-left flex items-center justify-end pr-2">
        <div class="w-[88%] h-[92%] border border-gold-500/40 rounded-l-3xl"></div>
      </div>
      <div class="gate-door-right flex items-center justify-start pl-2">
        <div class="w-[88%] h-[92%] border border-gold-500/40 rounded-r-3xl"></div>
      </div>

      <div class="gate-content flex flex-col items-center justify-between h-full w-full py-4">
        <div class="space-y-1.5 mt-4">
          <span class="inline-block px-3.5 py-1 rounded-full bg-ivory/85 border border-gold-500/40 text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold shadow-sm">
            {{ $data->setting?->acara ?? 'The Wedding Of' }}
          </span>
          <h1 class="font-script italic text-5xl sm:text-6xl text-espresso drop-shadow-[0_2px_12px_rgba(250,246,239,0.96)] pt-2 leading-tight">
            {{ $coupleNames }}
          </h1>
          <p class="font-serif text-base tracking-[0.22em] text-sage-900 uppercase font-semibold drop-shadow-[0_1px_6px_rgba(250,246,239,0.9)]">
            {{ $coverDateText }}
          </p>
        </div>

        <div class="my-auto relative">
          <div class="w-36 h-36 rounded-full bg-ivory/92 border-2 border-gold-400 shadow-2xl flex flex-col items-center justify-center relative">
            <div class="absolute inset-1.5 rounded-full border border-dashed border-gold-500/60"></div>
            <span class="font-serif italic text-4xl text-gold-700 tracking-wider">{{ $initials }}</span>
            <span class="text-[10px] tracking-[0.25em] uppercase text-sage-700 mt-0.5">3D Pop-Up</span>
          </div>
        </div>

        <div class="w-full max-w-xs space-y-4 mb-4">
          <div class="glass-card rounded-2xl px-5 py-4">
            <p class="text-[11px] uppercase tracking-[0.2em] text-sage-700">Kepada Yth. Bapak/Ibu/Saudara/i</p>
            <p id="coverGuestName" class="font-serif text-2xl font-semibold text-espresso mt-1 truncate">
              {{ $guestName }}
            </p>
            @if (!empty($sesi))
              <p class="text-[11px] text-gold-700 font-medium mt-0.5">Sesi: {{ $sesi }}</p>
            @else
              <p class="text-[11px] text-espresso/60 mt-0.5">Di Tempat</p>
            @endif
          </div>

          <button id="btnOpenInvitation" type="button" class="btn-gold-shimmer w-full py-3.5 px-6 rounded-full text-white font-medium text-sm tracking-wider uppercase shadow-lg shadow-gold-600/35 hover:brightness-105 active:scale-95 transition flex items-center justify-center gap-2.5">
            <i data-lucide="mail-open" class="w-4 h-4"></i>
            <span>Buka Undangan</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- KONTEN UTAMA UNDANGAN -->
  <main class="invitation-shell pb-24">
    <canvas id="petalCanvas" class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-[448px] h-full pointer-events-none z-40"></canvas>

    <!-- Floating Controls Top Right -->
    <div id="floatingControls" class="fixed top-4 right-4 sm:right-[max(1rem,calc(50%-212px))] z-50 flex flex-col gap-2 opacity-0 pointer-events-none transition-opacity duration-700">
      @if ($hasMusic)
        <button id="musicToggle" type="button" title="Putar / Jeda Musik" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-gold-700 hover:bg-ivory active:scale-95 transition">
          <i class="fa-solid fa-music text-sm"></i>
        </button>
      @endif
      <button id="btnMotionMode" type="button" title="Ubah Mode Gerak 3D" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-sage-700 hover:bg-ivory active:scale-95 transition relative">
        <i data-lucide="box" class="w-4 h-4"></i>
        <span id="motionBadge" class="absolute -bottom-1 -left-1 px-1.5 py-0.5 rounded-full bg-gold-600 text-white text-[8px] font-semibold tracking-wider">3D</span>
      </button>
      <button id="btnReplayCover" type="button" title="Tutup / Ulangi Sampul 3D" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-espresso/80 hover:bg-ivory active:scale-95 transition">
        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
      </button>
    </div>

    <!-- SECTION 1: HERO 2.5D POP-UP DIORAMA -->
    <section id="beranda" class="stage-3d min-h-[100svh] flex flex-col justify-between relative">
      <div class="scene-3d absolute inset-0">
        <div class="layer-bg">
          <div class="w-full h-full hero-pop hero-pop-bg">
            <img src="{{ $coverBgImage }}" alt="Latar Taman Pernikahan" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-b from-ivory/55 via-transparent to-ivory"></div>
          </div>
        </div>

        <div class="layer-rays"></div>

        <div class="layer-couple-frame">
          <div class="hero-pop hero-pop-photo">
            <div class="arch-photo-card">
              <div class="arch-photo-inner">
                <img src="{{ $heroCoupleImage }}" alt="Foto {{ $coupleNames }}" class="w-full h-full object-cover object-top" />
              </div>
            </div>
          </div>
        </div>

        <div class="layer-arch">
          <div class="hero-pop hero-pop-arch">
            <img src="{{ asset('tema/wedding-25d/images/arch-gold.webp') }}" alt="Gerbang Bunga Emas" class="w-full h-auto" />
          </div>
        </div>

        <div class="layer-fg-top">
          <div class="hero-pop hero-pop-flora-top">
            <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="Bunga Atas" class="w-full h-auto" />
          </div>
        </div>

        <div class="layer-fg-bottom">
          <div class="hero-pop hero-pop-flora-bottom">
            <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="Bunga Depan" class="w-full h-auto" />
          </div>
        </div>
      </div>

      <div class="relative z-20 pt-12 px-6 text-center hero-pop hero-pop-title">
        <p class="text-[11px] uppercase tracking-[0.28em] text-gold-700 font-semibold drop-shadow-sm">
          {{ $data->setting?->acara ?? 'The Wedding Of' }}
        </p>
        <h2 class="font-script italic text-[50px] leading-tight text-espresso drop-shadow-[0_2px_12px_rgba(250,246,239,0.96)]">
          {{ $coupleNames }}
        </h2>
        <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-ivory/85 backdrop-blur-sm border border-gold-400/55 text-xs font-serif tracking-[0.2em] text-sage-900 uppercase shadow-sm">
          <span>{{ $eventDateText }}</span>
        </div>
      </div>

      <div class="relative z-20 px-5 pb-10 mt-auto hero-pop hero-pop-card">
        <div class="glass-card rounded-2xl p-4 text-center">
          <p class="text-[10px] uppercase tracking-[0.24em] text-sage-700 mb-2.5 font-medium">Menuju Hari Bahagia</p>
          <div class="grid grid-cols-4 gap-2" id="countdownGrid" data-countdown="{{ $countdownIso }}">
            <div class="bg-ivory/90 rounded-xl py-2 border border-gold-400/35">
              <div id="cdDays" class="font-serif text-2xl font-bold text-gold-700 leading-none">00</div>
              <div class="text-[10px] text-espresso/70 mt-1">Hari</div>
            </div>
            <div class="bg-ivory/90 rounded-xl py-2 border border-gold-400/35">
              <div id="cdHours" class="font-serif text-2xl font-bold text-gold-700 leading-none">00</div>
              <div class="text-[10px] text-espresso/70 mt-1">Jam</div>
            </div>
            <div class="bg-ivory/90 rounded-xl py-2 border border-gold-400/35">
              <div id="cdMins" class="font-serif text-2xl font-bold text-gold-700 leading-none">00</div>
              <div class="text-[10px] text-espresso/70 mt-1">Menit</div>
            </div>
            <div class="bg-ivory/90 rounded-xl py-2 border border-gold-400/35">
              <div id="cdSecs" class="font-serif text-2xl font-bold text-gold-700 leading-none">00</div>
              <div class="text-[10px] text-espresso/70 mt-1">Detik</div>
            </div>
          </div>

          <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
            @if (!empty($googleCalUrl))
              <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-sage-700 text-ivory text-xs font-medium hover:bg-sage-900 active:scale-95 transition">
                <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i>
                <span>Simpan ke Kalender</span>
              </a>
            @endif
            @if (!empty($icsDownloadUrl))
              <a href="{{ $icsDownloadUrl }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full border border-gold-500/40 bg-ivory/80 text-gold-700 text-xs font-medium hover:bg-parchment transition">
                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                <span>.ICS</span>
              </a>
            @endif
          </div>
        </div>

        <p class="text-[10px] uppercase tracking-[0.24em] text-espresso/70 text-center mt-3 flex items-center justify-center gap-1 animate-bounce">
          <i data-lucide="chevrons-down" class="w-3.5 h-3.5 text-gold-700"></i>
          <span>Gulir ke Bawah untuk Efek 3D</span>
        </p>
      </div>
    </section>

    <!-- SECTION 2: AYAT / QUOTE PEMBUKA -->
    @if ($data->qoute?->qoute)
      <section class="depth-section relative px-6 py-14 text-center bg-gradient-to-b from-ivory via-parchment/60 to-ivory overflow-hidden">
        <img src="{{ asset('tema/wedding-25d/images/arch-gold.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.22" class="scroll-depth pointer-events-none select-none absolute -top-10 left-1/2 -translate-x-1/2 w-80 opacity-20" />

        <div class="reveal-3d glass-card rounded-3xl p-6 relative z-10">
          <div class="ornament-divider mb-3 pop-badge">
            <i data-lucide="heart" class="w-4 h-4 text-gold-600"></i>
          </div>
          @if ($data->qoute?->title)
            <p class="text-[11px] uppercase tracking-[0.2em] text-sage-700 font-semibold mb-2">{{ $data->qoute->title }}</p>
          @endif
          <p class="font-serif italic text-base leading-relaxed text-espresso/90">
            &ldquo;{{ $data->qoute->qoute }}&rdquo;
          </p>
          @if ($data->qoute?->subtitle)
            <p class="mt-3 text-xs font-semibold tracking-[0.2em] uppercase text-gold-700 pop-badge">
              {{ $data->qoute->subtitle }}
            </p>
          @endif
        </div>

        <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.32" class="scroll-depth pointer-events-none select-none absolute -bottom-8 -left-16 w-60 opacity-45 rotate-6 z-20" />
      </section>
    @endif

    <!-- SECTION 3: MEMPELAI -->
    <section id="mempelai" class="depth-section relative px-6 py-14 overflow-hidden">
      <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.42" class="scroll-depth pointer-events-none select-none absolute top-4 -right-24 w-64 opacity-45 -rotate-12 z-20" />
      <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.18" class="scroll-depth pointer-events-none select-none absolute bottom-10 -left-24 w-72 opacity-30 rotate-12 z-0" />

      <div class="text-center reveal-3d mb-9 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Assalamu&rsquo;alaikum Wr. Wb.</p>
        <h3 class="font-serif text-3xl font-semibold text-espresso mt-1">Mempelai Berbahagia</h3>
        <p class="text-xs text-espresso/75 mt-2 leading-relaxed max-w-xs mx-auto">
          {{ $data->teksUndangan?->pembuka ?? 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri pernikahan putra-putri kami:' }}
        </p>
      </div>

      @php
        $coupleCards = $isWanitaFirst
            ? [
                ['person' => $wanita, 'role' => 'Mempelai Wanita', 'img' => $wanitaImage, 'grad' => 'from-gold-600 via-gold-300 to-blush', 'badge' => 'bg-gold-500/15 text-gold-700', 'floraPos' => '-left-6'],
                ['person' => $pria, 'role' => 'Mempelai Pria', 'img' => $priaImage, 'grad' => 'from-sage-700 via-gold-400 to-gold-300', 'badge' => 'bg-sage-100 text-sage-900', 'floraPos' => '-right-6 scale-x-[-1]'],
            ]
            : [
                ['person' => $pria, 'role' => 'Mempelai Pria', 'img' => $priaImage, 'grad' => 'from-sage-700 via-gold-400 to-gold-300', 'badge' => 'bg-sage-100 text-sage-900', 'floraPos' => '-left-6'],
                ['person' => $wanita, 'role' => 'Mempelai Wanita', 'img' => $wanitaImage, 'grad' => 'from-gold-600 via-gold-300 to-blush', 'badge' => 'bg-gold-500/15 text-gold-700', 'floraPos' => '-right-6 scale-x-[-1]'],
            ];
      @endphp

      <div class="space-y-8 relative z-10">
        @foreach ($coupleCards as $idx => $card)
          @php $p = $card['person']; @endphp
          <article class="reveal-3d card-3d glass-card rounded-3xl p-6 pb-8 text-center relative" data-tilt-card>
            <div class="card-3d-inner">
              <div class="pop-photo relative w-44 h-52 mx-auto mb-5">
                <div class="w-full h-full rounded-t-[90px] rounded-b-2xl p-1.5 bg-gradient-to-tr {{ $card['grad'] }} shadow-xl">
                  <div class="w-full h-full rounded-t-[84px] rounded-b-xl overflow-hidden bg-parchment">
                    <img src="{{ $card['img'] }}" alt="{{ $p?->nama_lengkap ?? $card['role'] }}" class="w-full h-full object-cover object-top" />
                  </div>
                </div>
                <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" class="pop-flora pointer-events-none select-none absolute -bottom-4 {{ $card['floraPos'] }} w-56 max-w-none drop-shadow-md" />
              </div>

              <span class="pop-badge inline-block px-3 py-0.5 rounded-full {{ $card['badge'] }} text-[10px] uppercase tracking-[0.24em] font-semibold">{{ $card['role'] }}</span>
              <h4 class="font-script italic text-4xl text-espresso mt-1.5">{{ $p?->nama_panggilan ?? $card['role'] }}</h4>
              @if ($p?->nama_lengkap)
                <p class="font-serif text-lg font-semibold text-sage-900">{{ $p->nama_lengkap }}</p>
              @endif
              @if ($p?->deskripsi)
                <p class="text-xs text-espresso/70 mt-2 leading-relaxed">{!! nl2br(e($p->deskripsi)) !!}</p>
              @endif
            </div>
          </article>

          @if ($idx === 0)
            <div class="flex items-center justify-center reveal-3d">
              <span class="font-script italic text-5xl text-gold-600 drop-shadow-sm">&amp;</span>
            </div>
          @endif
        @endforeach
      </div>
    </section>

    <!-- SECTION 4: RANGKAIAN ACARA -->
    <section id="acara" class="depth-section relative px-6 py-14 bg-parchment/75 overflow-hidden">
      <img src="{{ asset('tema/wedding-25d/images/arch-gold.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.25" class="scroll-depth pointer-events-none select-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[110%] max-w-none opacity-25 z-0" />
      <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.46" class="scroll-depth pointer-events-none select-none absolute -bottom-6 left-0 w-full opacity-55 z-20" />

      <div class="text-center reveal-3d mb-8 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Save The Date</p>
        <h3 class="font-serif text-3xl font-semibold text-espresso mt-1">{{ $data->setting?->subacara ?? 'Rangkaian Acara' }}</h3>
        @if ($data->teksUndangan?->acara)
          <p class="text-xs text-espresso/75 mt-2 max-w-xs mx-auto leading-relaxed">{{ $data->teksUndangan->acara }}</p>
        @endif
        <div class="ornament-divider mt-2">
          <i data-lucide="calendar-heart" class="w-4 h-4 text-gold-600"></i>
        </div>
      </div>

      <div class="space-y-6 relative z-10">
        @forelse ($allEvents as $idx => $event)
          @php
            $evDate = null;
            if ($event->date) {
                try {
                    $evDate = Carbon::parse($event->date)->translatedFormat('l, d F Y');
                } catch (\Throwable $e) {
                    $evDate = $event->date;
                }
            }
          @endphp
          <div class="reveal-3d card-3d glass-card rounded-3xl p-6 text-center" data-tilt-card>
            <div class="card-3d-inner">
              <div class="pop-badge w-12 h-12 mx-auto rounded-2xl {{ $idx % 2 === 0 ? 'bg-gold-500/15 text-gold-700' : 'bg-sage-700/15 text-sage-700' }} flex items-center justify-center mb-3 shadow-sm">
                <i data-lucide="{{ $idx % 2 === 0 ? 'sparkles' : 'gem' }}" class="w-5 h-5"></i>
              </div>
              <h4 class="font-serif text-2xl font-semibold text-espresso">{{ $event->nama_acara ?? 'Acara Pernikahan' }}</h4>
              @if ($evDate)
                <p class="text-xs uppercase tracking-[0.2em] text-gold-700 font-semibold mt-1">{{ $evDate }}</p>
              @endif
              @if ($event->jam_start || $event->jam_end)
                <div class="my-3 py-2.5 border-y border-gold-400/30 text-sm text-espresso/85 flex items-center justify-center gap-2">
                  <i data-lucide="clock" class="w-4 h-4 text-gold-600"></i>
                  <span>
                    {{ $event->jam_start ?? '' }}
                    @if ($event->jam_start && $event->jam_end) &mdash; @endif
                    {{ $event->jam_end ?? '' }}
                    {{ $event->zona_waktu ?? '' }}
                  </span>
                </div>
              @endif
              @if ($event->vanue)
                <p class="text-sm font-medium text-sage-900">{{ $event->vanue }}</p>
              @endif
              @if ($event->alamat)
                <p class="text-xs text-espresso/70 mt-1">{{ $event->alamat }}</p>
              @endif
              @if ($event->maps)
                <div class="mt-4">
                  <button type="button"
                    data-open-map
                    data-venue="{{ $event->vanue ?? $event->nama_acara ?? 'Lokasi Acara' }}"
                    data-address="{{ $event->alamat ?? '' }}"
                    data-maps="{{ $event->maps }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full btn-gold-shimmer text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:brightness-105 active:scale-95 transition">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                    <span>Petunjuk Arah Lokasi</span>
                  </button>
                </div>
              @endif
            </div>
          </div>
        @empty
          <div class="reveal-3d glass-card rounded-3xl p-6 text-center">
            <p class="text-sm text-espresso/75">Informasi jadwal acara akan segera diperbarui.</p>
          </div>
        @endforelse

        @if (!empty($guestQrUrl))
          <div class="reveal-3d glass-card rounded-3xl p-5 text-center space-y-2">
            <p class="text-[11px] uppercase tracking-[0.22em] text-gold-700 font-semibold">QR Check-In Tamu</p>
            <img src="{{ $guestQrUrl }}" alt="QR Tamu {{ $guestName }}" class="w-32 h-32 mx-auto rounded-xl bg-white p-2 border border-gold-400/40" />
            <p class="text-xs font-medium text-espresso">{{ $guestName }}</p>
            @if (!empty($guestCheckInUrl))
              <a href="{{ $guestCheckInUrl }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-sage-700 text-ivory text-[10px] font-semibold uppercase tracking-wider hover:bg-sage-900 transition">
                <i data-lucide="qr-code" class="w-3 h-3"></i>
                <span>Check-in Mandiri</span>
              </a>
            @endif
          </div>
        @endif
      </div>
    </section>

    <!-- SECTION 4B: RUNDOWN ACARA -->
    @if ($hasRundown)
      <section id="rundown" class="depth-section relative px-6 py-14 overflow-hidden">
        <div class="text-center reveal-3d mb-8 relative z-10">
          <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Susunan Acara</p>
          <h3 class="font-serif text-3xl font-semibold text-espresso mt-1">Rundown Acara</h3>
        </div>
        <div class="space-y-3 relative z-10">
          @foreach ($activeRundowns as $rd)
            <div class="reveal-3d glass-card rounded-2xl p-4 flex items-start gap-3">
              <div class="shrink-0 px-2.5 py-1 rounded-xl bg-gold-500/15 text-gold-700 text-xs font-semibold">
                {{ $rd->waktu ?? $rd->jam ?? '-' }}
              </div>
              <div class="min-w-0">
                <h4 class="font-serif text-lg font-semibold text-espresso leading-snug">{{ $rd->judul ?? $rd->nama_kegiatan ?? 'Agenda' }}</h4>
                @if (!empty($rd->keterangan ?? $rd->deskripsi))
                  <p class="text-xs text-espresso/75 mt-0.5">{{ $rd->keterangan ?? $rd->deskripsi }}</p>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </section>
    @endif

    <!-- SECTION 4C: LIVE STREAMING -->
    @if ($hasStreaming)
      <section id="streaming" class="depth-section relative px-6 py-12 bg-parchment/75 overflow-hidden text-center">
        <div class="reveal-3d glass-card rounded-3xl p-6 space-y-3 relative z-10">
          <div class="w-12 h-12 mx-auto rounded-2xl bg-gold-500/15 text-gold-700 flex items-center justify-center">
            <i data-lucide="video" class="w-5 h-5"></i>
          </div>
          <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Live Streaming</p>
          <h3 class="font-serif text-2xl font-semibold text-espresso">Saksikan Secara Daring</h3>
          <p class="text-xs text-espresso/75 leading-relaxed">
            Bagi Bapak/Ibu/Saudara/i yang berhalangan hadir langsung, dapat menyaksikan momen bahagia kami melalui siaran langsung.
          </p>
          <a href="{{ $data->streaming->link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-3 rounded-full btn-gold-shimmer text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:brightness-105 active:scale-95 transition">
            <i data-lucide="radio" class="w-4 h-4"></i>
            <span>Tonton Live Streaming</span>
          </a>
        </div>
      </section>
    @endif

    <!-- SECTION 5: KISAH CINTA -->
    @if ($hasStory)
      <section id="kisah" class="depth-section relative px-6 py-14 overflow-hidden">
        <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.38" class="scroll-depth pointer-events-none select-none absolute top-12 -left-24 w-60 opacity-35 rotate-45 z-20" />

        <div class="text-center reveal-3d mb-8 relative z-10">
          <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Our Journey</p>
          <h3 class="font-serif text-3xl font-semibold text-espresso mt-1">Kisah Cinta Kami</h3>
        </div>

        <div class="relative pl-6 border-l-2 border-gold-400/50 space-y-6 z-10">
          @foreach ($data->kisah as $story)
            <div class="reveal-3d relative glass-card rounded-2xl p-4 space-y-2">
              <span class="pop-badge absolute -left-[31px] top-4 w-4 h-4 rounded-full bg-gold-500 ring-4 ring-ivory"></span>
              @if ($story->image?->image)
                <div class="w-full h-40 rounded-xl overflow-hidden bg-parchment">
                  <img src="{{ $storageUrl($story->image->image) }}" alt="{{ $story->title ?? 'Kisah Cinta' }}" class="w-full h-full object-cover" />
                </div>
              @endif
              <h4 class="font-serif text-xl font-semibold text-espresso">{{ $story->title ?? 'Momen Spesial' }}</h4>
              @if ($story->deskripsi)
                <p class="text-xs text-espresso/75 leading-relaxed">{!! nl2br(e($story->deskripsi)) !!}</p>
              @endif
            </div>
          @endforeach
        </div>
      </section>
    @endif

    <!-- SECTION 5B: GALERI FOTO & VIDEO -->
    @if ($hasGallery)
      <section id="galeri" class="depth-section relative px-6 py-14 bg-parchment/60 overflow-hidden">
        <div class="text-center reveal-3d mb-8 relative z-10">
          <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Our Moments</p>
          <h3 class="font-serif text-3xl font-semibold text-espresso mt-1">Galeri Bahagia</h3>
        </div>

        @if (count($galleryPhotos) > 0)
          <div class="grid {{ count($galleryPhotos) === 1 ? 'grid-cols-1' : 'grid-cols-2' }} gap-3 relative z-10">
            @foreach ($galleryPhotos as $photo)
              @php $photoUrl = $storageUrl($photo); @endphp
              @if ($photoUrl)
                <button type="button" data-gallery-src="{{ $photoUrl }}" class="reveal-3d group relative aspect-[4/5] rounded-2xl overflow-hidden border border-gold-400/40 bg-parchment shadow-md focus:outline-none">
                  <img src="{{ $photoUrl }}" alt="Galeri {{ $coupleNames }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy" />
                </button>
              @endif
            @endforeach
          </div>
        @endif

        @if (count($galleryVideos) > 0)
          <div class="mt-6 space-y-4 relative z-10">
            @foreach ($galleryVideos as $vidUrl)
              <div class="reveal-3d glass-card rounded-2xl p-2 overflow-hidden">
                <div class="aspect-video w-full rounded-xl overflow-hidden bg-espresso/10">
                  <iframe src="{{ $vidUrl }}" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </section>
    @endif

    <!-- SECTION 6: AMPLOP DIGITAL (WEDDING GIFT) -->
    @if ($hasGift)
      <section id="hadiah" class="depth-section relative px-6 py-14 bg-parchment/75 overflow-hidden">
        <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.35" class="scroll-depth pointer-events-none select-none absolute -top-6 -right-20 w-64 opacity-40 -rotate-12 z-20" />

        <div class="text-center reveal-3d mb-7 relative z-10">
          <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Wedding Gift</p>
          <h3 class="font-serif text-3xl font-semibold text-espresso mt-1">Tanda Kasih</h3>
          <p class="text-xs text-espresso/75 mt-2 leading-relaxed max-w-xs mx-auto">
            Doa restu Anda merupakan karunia terindah bagi kami. Namun jika ingin memberi tanda kasih, Anda dapat menyampaikannya melalui:
          </p>
        </div>

        <div class="space-y-4 relative z-10">
          @foreach ($data->kado as $gIdx => $gift)
            @php
              $cardGradient = $gIdx % 2 === 0
                  ? 'from-[#2B372A] via-[#3A4A38] to-[#232D22]'
                  : 'from-[#6B5022] via-[#8F6C2F] to-[#57401A]';
            @endphp
            <div class="reveal-3d card-3d rounded-2xl p-5 bg-gradient-to-br {{ $cardGradient }} text-ivory shadow-xl relative overflow-hidden" data-tilt-card>
              <div class="card-3d-inner">
                <div class="flex items-center justify-between gap-2">
                  <span class="text-xs uppercase tracking-[0.2em] text-gold-300 font-semibold">{{ $gift->giftPay?->nama_pay ?? 'Transfer' }}</span>
                  <i data-lucide="credit-card" class="w-5 h-5 text-gold-300/80"></i>
                </div>
                @if ($gift->nomorPay)
                  <p class="font-mono text-lg tracking-[0.14em] mt-4 font-medium break-all">{{ $gift->nomorPay }}</p>
                @endif
                @if ($gift->namaPay)
                  <p class="text-xs text-ivory/80 mt-1">a.n. {{ $gift->namaPay }}</p>
                @endif
                @if ($gift->qris)
                  <div class="mt-3 bg-white rounded-xl p-2 w-36 mx-auto">
                    <img src="{{ $storageUrl($gift->qris) }}" alt="QRIS {{ $gift->namaPay ?? '' }}" class="w-full h-auto object-contain" />
                  </div>
                @endif
                @if ($gift->nomorPay)
                  <button type="button" data-copy="{{ preg_replace('/\s+/', '', $gift->nomorPay) }}" data-label="Nomor rekening {{ $gift->giftPay?->nama_pay ?? '' }}" class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-gold-500/25 border border-gold-300/40 text-gold-300 text-xs hover:bg-gold-500/40 active:scale-95 transition">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    <span>Salin Nomor Rekening</span>
                  </button>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </section>
    @endif

    <!-- SECTION 7: RSVP & BUKU UCAPAN -->
    @if ($hasUcapanFeature)
      <section id="rsvp" class="depth-section relative px-6 py-14 overflow-hidden">
        <div class="text-center reveal-3d mb-6">
          <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Konfirmasi Kehadiran</p>
          <h3 class="font-serif text-3xl font-semibold text-espresso mt-1">RSVP &amp; Ucapan Doa</h3>
        </div>

        <div class="reveal-3d grid grid-cols-3 gap-2.5 mb-6 text-center">
          <div class="glass-card rounded-2xl py-3 px-2">
            <div class="font-serif text-2xl font-bold text-sage-700">{{ $countHadir }}</div>
            <div class="text-[10px] uppercase tracking-wider text-espresso/65">Hadir</div>
          </div>
          <div class="glass-card rounded-2xl py-3 px-2">
            <div class="font-serif text-2xl font-bold text-gold-700">{{ $countRagu }}</div>
            <div class="text-[10px] uppercase tracking-wider text-espresso/65">Ragu</div>
          </div>
          <div class="glass-card rounded-2xl py-3 px-2">
            <div class="font-serif text-2xl font-bold text-blush">{{ $countTidak }}</div>
            <div class="text-[10px] uppercase tracking-wider text-espresso/65">Berhalangan</div>
          </div>
        </div>

        <div id="rsvpSuccess" role="status" class="mb-4 px-4 py-2.5 rounded-2xl bg-sage-100/80 border border-sage-500/30 text-sage-900 text-xs font-medium text-center {{ session('message') ? '' : 'hidden' }}">
          {{ session('message') }}
        </div>
        <div id="rsvpError" role="alert" class="mb-4 px-4 py-2.5 rounded-2xl bg-rose-50 border border-rose-300 text-rose-700 text-xs font-medium text-center {{ session('error') || $errors->any() ? '' : 'hidden' }}">
          {{ session('error') ?: ($errors->any() ? $errors->first() : '') }}
        </div>

        @if ($canPublicUcapan || !empty($kode))
          <form id="rsvpForm" method="POST" action="{{ route('savedoa') }}" class="reveal-3d glass-card rounded-3xl p-5 space-y-3.5 mb-6">
            @csrf
            <input type="hidden" name="dataId" value="{{ $data->id }}" />
            <input type="hidden" name="kode" value="{{ $kode ?? '' }}" />

            <div>
              <label for="inputName" class="block text-xs font-medium text-espresso/80 mb-1">Nama Lengkap</label>
              <input id="inputName" name="nama" type="text" required value="{{ old('nama', !empty($kode) ? $guestName : '') }}" placeholder="Masukkan nama Anda" class="w-full rounded-xl bg-ivory border border-gold-400/40 px-3.5 py-2.5 text-sm text-espresso focus:outline-none focus:ring-2 focus:ring-gold-500/50" />
            </div>

            @if ($allEvents->isNotEmpty())
              <div>
                <label for="inputAcara" class="block text-xs font-medium text-espresso/80 mb-1">Acara</label>
                <select id="inputAcara" name="acara_id" class="w-full rounded-xl bg-ivory border border-gold-400/40 px-3.5 py-2.5 text-sm text-espresso focus:outline-none focus:ring-2 focus:ring-gold-500/50">
                  <option value="">Umum / Semua Acara</option>
                  @foreach ($allEvents as $ev)
                    <option value="{{ $ev->id }}">{{ $ev->nama_acara }}</option>
                  @endforeach
                </select>
              </div>
            @endif

            <div>
              <label for="inputStatus" class="block text-xs font-medium text-espresso/80 mb-1">Kehadiran</label>
              <select id="inputStatus" name="status" class="w-full rounded-xl bg-ivory border border-gold-400/40 px-3.5 py-2.5 text-sm text-espresso focus:outline-none focus:ring-2 focus:ring-gold-500/50">
                <option value="hadir">Hadir</option>
                <option value="ragu">Masih Ragu</option>
                <option value="tidak_hadir">Berhalangan</option>
              </select>
            </div>

            <div>
              <label for="inputMessage" class="block text-xs font-medium text-espresso/80 mb-1">Ucapan &amp; Doa</label>
              <textarea id="inputMessage" name="ucapan" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..." class="w-full rounded-xl bg-ivory border border-gold-400/40 px-3.5 py-2.5 text-sm text-espresso focus:outline-none focus:ring-2 focus:ring-gold-500/50 resize-none">{{ old('ucapan') }}</textarea>
            </div>

            <button type="submit" class="btn-gold-shimmer w-full py-3 rounded-xl text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:brightness-105 active:scale-[0.98] transition flex items-center justify-center gap-2">
              <i data-lucide="send" class="w-3.5 h-3.5"></i>
              <span>Kirim Ucapan</span>
            </button>
          </form>
        @endif

        @if ($canViewUcapan)
          <div id="wishesList" class="space-y-3 max-h-80 overflow-y-auto pr-1">
            @forelse ($ucapanList as $item)
              @php
                $st = strtolower((string) $item->status);
                $badgeCls = $st === 'hadir'
                    ? 'bg-sage-100 text-sage-900'
                    : ($st === 'ragu' ? 'bg-gold-300/35 text-gold-700' : 'bg-blush/20 text-espresso');
                $stLabel = $st === 'hadir' ? 'Hadir' : ($st === 'ragu' ? 'Ragu' : 'Berhalangan');
              @endphp
              <div class="glass-card rounded-2xl p-4 space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                  <span class="font-semibold text-sm text-espresso truncate">{{ $item->nama ?? $item->tamu?->nama ?? 'Tamu Undangan' }}</span>
                  <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $badgeCls }}">
                    {{ $stLabel }}
                  </span>
                </div>
                <p class="text-xs text-espresso/80 leading-relaxed">{{ $item->ucapan }}</p>
                @if ($item->created_at)
                  <p class="text-[10px] text-espresso/45">{{ $item->created_at->diffForHumans() }}</p>
                @endif
              </div>
            @empty
              <div class="glass-card rounded-2xl p-4 text-center text-xs text-espresso/60">
                Belum ada ucapan. Jadilah yang pertama memberikan doa terbaik!
              </div>
            @endforelse
          </div>
        @endif
      </section>
    @endif

    <!-- FOOTER PENUTUP -->
    <footer class="depth-section relative px-6 pt-8 pb-12 text-center overflow-hidden">
      <div class="reveal-3d space-y-2 relative z-10">
        <p class="text-xs text-espresso/75 max-w-xs mx-auto leading-relaxed">
          {{ $data->teksUndangan?->penutup ?? 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.' }}
        </p>
        @if ($data->teksPenutup?->hormat_kami)
          <p class="text-[11px] uppercase tracking-[0.2em] text-sage-700 pt-2">{{ $data->teksPenutup->hormat_kami }}</p>
        @endif
        <p class="font-script italic text-4xl text-gold-700 pt-1">{{ $coupleNames }}</p>
        @if ($data->teksPenutup?->mengundang)
          <p class="text-xs text-espresso/65">{{ $data->teksPenutup->mengundang }}</p>
        @endif
      </div>
      <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.28" class="scroll-depth w-full max-w-sm mx-auto mt-4 opacity-90 pointer-events-none select-none" />
    </footer>

    <!-- BOTTOM FLOATING GLASS NAVIGATION -->
    <nav id="bottomNav" aria-label="Navigasi Undangan" class="fixed bottom-4 left-1/2 -translate-x-1/2 z-50 w-[calc(100%-2rem)] max-w-[400px] glass-card rounded-full px-2 py-2 flex items-center justify-around shadow-xl opacity-0 pointer-events-none transition-opacity duration-700">
      <a href="#beranda" data-nav="beranda" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-gold-700 transition">
        <i data-lucide="home" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Beranda</span>
      </a>
      <a href="#mempelai" data-nav="mempelai" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-espresso/60 hover:text-gold-700 transition">
        <i data-lucide="heart" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Mempelai</span>
      </a>
      <a href="#acara" data-nav="acara" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-espresso/60 hover:text-gold-700 transition">
        <i data-lucide="calendar" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Acara</span>
      </a>
      @if ($hasGallery)
        <a href="#galeri" data-nav="galeri" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-espresso/60 hover:text-gold-700 transition">
          <i data-lucide="images" class="w-4 h-4"></i>
          <span class="text-[10px] font-medium">Galeri</span>
        </a>
      @endif
      @if ($hasGift)
        <a href="#hadiah" data-nav="hadiah" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-espresso/60 hover:text-gold-700 transition">
          <i data-lucide="gift" class="w-4 h-4"></i>
          <span class="text-[10px] font-medium">Hadiah</span>
        </a>
      @endif
      @if ($hasUcapanFeature)
        <a href="#rsvp" data-nav="rsvp" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-espresso/60 hover:text-gold-700 transition">
          <i data-lucide="message-circle-heart" class="w-4 h-4"></i>
          <span class="text-[10px] font-medium">RSVP</span>
        </a>
      @endif
    </nav>
  </main>

  <!-- MODAL PETA LOKASI -->
  <div id="mapModal" class="fixed inset-0 z-[70] bg-black/55 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-ivory border border-gold-400/50 rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4 text-center">
      <div class="flex items-center justify-between">
        <h4 class="font-serif text-xl font-semibold text-espresso">Lokasi Acara</h4>
        <button type="button" data-close-modal="mapModal" class="p-1.5 rounded-full hover:bg-parchment text-espresso/70">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <div class="rounded-2xl bg-parchment p-4 border border-gold-400/30 space-y-1.5">
        <i data-lucide="map-pinned" class="w-8 h-8 text-gold-600 mx-auto"></i>
        <p id="mapModalVenue" class="font-serif text-lg font-semibold text-espresso">{{ $primaryEvent?->vanue ?? 'Lokasi Acara' }}</p>
        <p id="mapModalAddress" class="text-xs text-espresso/75">{{ $primaryEvent?->alamat ?? '' }}</p>
      </div>
      <div class="flex gap-2">
        <button id="btnCopyAddress" type="button" data-copy="{{ trim(($primaryEvent?->vanue ?? '') . ' ' . ($primaryEvent?->alamat ?? '')) }}" data-label="Alamat lokasi" class="flex-1 py-2.5 px-3 rounded-xl border border-gold-500/40 text-gold-700 text-xs font-semibold hover:bg-parchment transition">
          Salin Alamat
        </button>
        <a id="mapModalLink" href="{{ $primaryEvent?->maps ?? '#' }}" target="_blank" rel="noopener noreferrer" class="flex-1 py-2.5 px-3 rounded-xl btn-gold-shimmer text-white text-xs font-semibold inline-flex items-center justify-center gap-1.5">
          <span>Google Maps</span>
          <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
        </a>
      </div>
    </div>
  </div>

  <!-- MODAL LIGHTBOX GALERI -->
  <div id="galleryModal" class="fixed inset-0 z-[75] bg-black/80 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="relative max-w-md w-full">
      <button type="button" data-close-modal="galleryModal" class="absolute -top-10 right-0 p-2 rounded-full bg-white/15 text-white hover:bg-white/25">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
      <img id="galleryModalImg" src="" alt="Pratinjau Galeri" class="w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl" />
    </div>
  </div>

  <!-- TOAST NOTIFICATION -->
  <div id="toast" role="status" aria-live="polite" class="fixed top-5 left-1/2 -translate-x-1/2 z-[80] px-4 py-2.5 rounded-full bg-espresso text-ivory text-xs font-medium shadow-xl opacity-0 -translate-y-4 pointer-events-none transition-all duration-300 flex items-center gap-2">
    <i data-lucide="check-circle-2" class="w-4 h-4 text-gold-300"></i>
    <span id="toastText">Berhasil disalin</span>
  </div>

  <script>
    (function () {
      'use strict';

      if (window.lucide) {
        window.lucide.createIcons();
      }

      const toastEl = document.getElementById('toast');
      const toastTextEl = document.getElementById('toastText');
      let toastTimer = null;

      function showToast(msg) {
        if (!toastEl || !toastTextEl) return;
        toastTextEl.textContent = msg;
        toastEl.classList.remove('opacity-0', '-translate-y-4');
        toastEl.classList.add('opacity-100', 'translate-y-0');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
          toastEl.classList.add('opacity-0', '-translate-y-4');
          toastEl.classList.remove('opacity-100', 'translate-y-0');
        }, 2600);
      }

      function copyText(text, label) {
        if (!text) return;
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(text).then(() => showToast(label + ' berhasil disalin')).catch(() => fallbackCopy(text, label));
        } else {
          fallbackCopy(text, label);
        }
      }

      function fallbackCopy(text, label) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
          document.execCommand('copy');
          showToast(label + ' berhasil disalin');
        } catch (e) {
          showToast('Silakan salin manual: ' + text);
        }
        document.body.removeChild(ta);
      }

      document.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', () => {
          copyText(btn.getAttribute('data-copy'), btn.getAttribute('data-label') || 'Teks');
        });
      });

      const rsvpForm = document.getElementById('rsvpForm');
      const rsvpSuccess = document.getElementById('rsvpSuccess');
      const rsvpError = document.getElementById('rsvpError');
      if (rsvpForm) {
        rsvpForm.addEventListener('submit', async (e) => {
          e.preventDefault();
          const btn = rsvpForm.querySelector('button[type="submit"]');
          const btnLabel = btn ? btn.querySelector('span') : null;
          if (btn) btn.disabled = true;
          if (btnLabel) btnLabel.textContent = 'Mengirim...';
          rsvpSuccess?.classList.add('hidden');
          rsvpError?.classList.add('hidden');
          try {
            const res = await fetch(rsvpForm.action, {
              method: 'POST',
              headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
              body: new FormData(rsvpForm)
            });
            const contentType = res.headers.get('content-type') || '';
            const data = contentType.includes('application/json') ? await res.json() : null;
            if (res.ok && data && data.message) {
              rsvpForm.reset();
              if (rsvpSuccess) {
                rsvpSuccess.textContent = data.message;
                rsvpSuccess.classList.remove('hidden');
                rsvpSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });
              }
              const list = document.getElementById('wishesList');
              if (list && data.doa) {
                const st = String(data.doa.status || '').toLowerCase();
                const stLabel = st === 'hadir' ? 'Hadir' : (st === 'ragu' ? 'Ragu' : 'Berhalangan');
                const badgeCls = st === 'hadir' ? 'bg-sage-100 text-sage-900' : (st === 'ragu' ? 'bg-gold-300/35 text-gold-700' : 'bg-blush/20 text-espresso');
                const empty = list.querySelector('.text-center');
                if (empty) empty.remove();
                const card = document.createElement('div');
                card.className = 'glass-card rounded-2xl p-4 space-y-1.5';
                const head = document.createElement('div');
                head.className = 'flex items-center justify-between gap-2';
                const name = document.createElement('span');
                name.className = 'font-semibold text-sm text-espresso truncate';
                name.textContent = data.doa.nama || 'Tamu Undangan';
                const badge = document.createElement('span');
                badge.className = 'shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-semibold ' + badgeCls;
                badge.textContent = stLabel;
                head.append(name, badge);
                const msg = document.createElement('p');
                msg.className = 'text-xs text-espresso/80 leading-relaxed';
                msg.textContent = data.doa.ucapan || '';
                const time = document.createElement('p');
                time.className = 'text-[10px] text-espresso/45';
                time.textContent = data.doa.created_at || '';
                card.append(head, msg, time);
                list.prepend(card);
              }
            } else {
              let msg = 'Terjadi kesalahan, silakan coba lagi.';
              if (data) {
                const firstErr = data.errors ? (Object.values(data.errors)[0] || [])[0] : null;
                msg = firstErr || data.message || msg;
              }
              if (rsvpError) {
                rsvpError.textContent = msg;
                rsvpError.classList.remove('hidden');
                rsvpError.scrollIntoView({ behavior: 'smooth', block: 'center' });
              }
            }
          } catch (err) {
            if (rsvpError) {
              rsvpError.textContent = 'Terjadi kesalahan jaringan, silakan coba lagi.';
              rsvpError.classList.remove('hidden');
            }
          } finally {
            if (btn) btn.disabled = false;
            if (btnLabel) btnLabel.textContent = 'Kirim Ucapan';
          }
        });
      }

      // Engine Gerak 2.5D
      const motionModes = ['auto', 'interactive', 'calm'];
      const motionLabels = { auto: '3D', interactive: 'GYR', calm: 'OFF' };
      const motionNames = {
        auto: 'Mode 3D Otomatis + Kursor aktif',
        interactive: 'Mode Kursor / Sensor Gerak aktif',
        calm: 'Mode Tenang (paralaks minimal)'
      };
      let motionIdx = 0;

      const motionState = { targetX: 0, targetY: 0, currX: 0, currY: 0, pointerX: 0, pointerY: 0, lastPointerTime: 0 };
      const btnMotionMode = document.getElementById('btnMotionMode');
      const motionBadge = document.getElementById('motionBadge');

      if (btnMotionMode && motionBadge) {
        btnMotionMode.addEventListener('click', () => {
          motionIdx = (motionIdx + 1) % motionModes.length;
          const mode = motionModes[motionIdx];
          motionBadge.textContent = motionLabels[mode];
          showToast(motionNames[mode]);
        });
      }

      window.addEventListener('mousemove', (e) => {
        const nx = (e.clientX / window.innerWidth) * 2 - 1;
        const ny = (e.clientY / window.innerHeight) * 2 - 1;
        motionState.pointerX = Math.max(-1, Math.min(1, nx));
        motionState.pointerY = Math.max(-1, Math.min(1, ny));
        motionState.lastPointerTime = performance.now();
      }, { passive: true });

      window.addEventListener('deviceorientation', (e) => {
        if (typeof e.gamma === 'number' && typeof e.beta === 'number') {
          motionState.pointerX = Math.max(-1, Math.min(1, e.gamma / 28));
          motionState.pointerY = Math.max(-1, Math.min(1, (e.beta - 42) / 28));
          motionState.lastPointerTime = performance.now();
        }
      }, { passive: true });

      const rootStyle = document.documentElement.style;
      const scrollDepthEls = Array.from(document.querySelectorAll('[data-scroll-depth]'));

      function updateScrollOpticalDepth() {
        const mode = motionModes[motionIdx];
        const vh = window.innerHeight || 800;
        for (let i = 0; i < scrollDepthEls.length; i++) {
          const el = scrollDepthEls[i];
          if (mode === 'calm') {
            el.style.transform = '';
            continue;
          }
          const depth = parseFloat(el.getAttribute('data-scroll-depth')) || 0;
          const parent = el.parentElement;
          const rect = parent ? parent.getBoundingClientRect() : el.getBoundingClientRect();
          const centerOffset = (rect.top + rect.height * 0.5 - vh * 0.5) / vh;
          const clamped = Math.max(-1.4, Math.min(1.4, centerOffset));
          const translateY = (clamped * depth * -180).toFixed(2);
          const scale = (1 + Math.abs(depth) * 0.14 * (1 - Math.min(1, Math.abs(clamped)))).toFixed(3);
          const rotX = (clamped * depth * 14).toFixed(2);
          el.style.transform = `perspective(900px) translate3d(0, ${translateY}px, 0) rotateX(${rotX}deg) scale(${scale})`;
        }
      }

      let currScrollY = window.scrollY || 0;
      function animate3DStage(now) {
        const mode = motionModes[motionIdx];
        const t = now * 0.001;
        if (mode === 'calm') {
          motionState.targetX = 0;
          motionState.targetY = 0;
        } else if (mode === 'auto') {
          const idleWeight = now - motionState.lastPointerTime < 2200 ? 0.35 : 1.0;
          const autoX = Math.sin(t * 0.65) * 0.85 * idleWeight;
          const autoY = Math.cos(t * 0.48) * 0.55 * idleWeight;
          motionState.targetX = autoX + motionState.pointerX * (1 - idleWeight * 0.45);
          motionState.targetY = autoY + motionState.pointerY * (1 - idleWeight * 0.45);
        } else {
          motionState.targetX = motionState.pointerX;
          motionState.targetY = motionState.pointerY;
        }

        motionState.currX += (motionState.targetX - motionState.currX) * 0.065;
        motionState.currY += (motionState.targetY - motionState.currY) * 0.065;
        currScrollY += ((window.scrollY || 0) - currScrollY) * 0.12;
        const clampedScroll = Math.min(window.innerHeight || 800, currScrollY);

        rootStyle.setProperty('--tilt-x', (motionState.currX * 4.5).toFixed(2) + 'deg');
        rootStyle.setProperty('--tilt-y', (-motionState.currY * 3.4).toFixed(2) + 'deg');
        rootStyle.setProperty('--shift-x', (motionState.currX * 12).toFixed(2) + 'px');
        rootStyle.setProperty('--shift-y', (motionState.currY * 9).toFixed(2) + 'px');
        rootStyle.setProperty('--scroll-shift', (clampedScroll * 0.55).toFixed(2) + 'px');

        updateScrollOpticalDepth();
        requestAnimationFrame(animate3DStage);
      }
      requestAnimationFrame(animate3DStage);

      document.querySelectorAll('[data-tilt-card]').forEach((card) => {
        card.addEventListener('mousemove', (e) => {
          if (motionModes[motionIdx] === 'calm') return;
          const rect = card.getBoundingClientRect();
          const x = (e.clientX - rect.left) / rect.width - 0.5;
          const y = (e.clientY - rect.top) / rect.height - 0.5;
          card.style.transform = `perspective(800px) rotateY(${(x * 10).toFixed(2)}deg) rotateX(${(-y * 10).toFixed(2)}deg) translateY(-3px)`;
        });
        card.addEventListener('mouseleave', () => {
          card.style.transform = 'perspective(800px) rotateY(0deg) rotateX(0deg) translateY(0px)';
        });
      });

      // Partikel Kelopak & Cahaya
      const canvas = document.getElementById('petalCanvas');
      if (canvas) {
        const ctx = canvas.getContext('2d');
        let petals = [];
        function resizeCanvas() {
          const shell = document.querySelector('.invitation-shell');
          canvas.width = shell ? shell.clientWidth : Math.min(window.innerWidth, 448);
          canvas.height = window.innerHeight;
        }
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        for (let i = 0; i < 24; i++) {
          const isSparkle = i % 3 === 0;
          const depth = 0.4 + Math.random() * 0.9;
          petals.push({
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height,
            size: isSparkle ? (1.5 + Math.random() * 2.5) * depth : (4.5 + Math.random() * 4.5) * depth,
            speedY: (0.28 + Math.random() * 0.55) * depth,
            speedX: (Math.random() - 0.5) * 0.45,
            rot: Math.random() * Math.PI * 2,
            rotSpeed: (Math.random() - 0.5) * 0.025,
            wobble: Math.random() * Math.PI * 2,
            depth,
            isSparkle,
            alpha: isSparkle ? 0.5 + Math.random() * 0.45 : 0.38 + Math.random() * 0.35
          });
        }

        function renderPetals() {
          ctx.clearRect(0, 0, canvas.width, canvas.height);
          for (let i = 0; i < petals.length; i++) {
            const p = petals[i];
            p.y += p.speedY;
            p.wobble += 0.02;
            p.x += p.speedX + Math.sin(p.wobble) * 0.35 + motionState.currX * p.depth * 0.4;
            p.rot += p.rotSpeed;
            if (p.y > canvas.height + 20) { p.y = -15; p.x = Math.random() * canvas.width; }
            if (p.x < -20) p.x = canvas.width + 15;
            if (p.x > canvas.width + 20) p.x = -15;

            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate(p.rot);
            ctx.globalAlpha = p.alpha;
            if (p.isSparkle) {
              const grad = ctx.createRadialGradient(0, 0, 0, 0, 0, p.size * 2.2);
              grad.addColorStop(0, 'rgba(255, 240, 195, 1)');
              grad.addColorStop(1, 'rgba(197, 155, 78, 0)');
              ctx.fillStyle = grad;
              ctx.beginPath();
              ctx.arc(0, 0, p.size * 2.2, 0, Math.PI * 2);
              ctx.fill();
            } else {
              ctx.fillStyle = i % 2 === 0 ? '#E8C5C8' : '#F4E5CE';
              ctx.beginPath();
              ctx.ellipse(0, 0, p.size, p.size * 0.58, 0, 0, Math.PI * 2);
              ctx.fill();
            }
            ctx.restore();
          }
          requestAnimationFrame(renderPetals);
        }
        requestAnimationFrame(renderPetals);
      }

      // Buka Undangan & Core Music Player
      const gateOverlay = document.getElementById('gateOverlay');
      const berandaEl = document.getElementById('beranda');
      const btnOpenInvitation = document.getElementById('btnOpenInvitation');
      const floatingControls = document.getElementById('floatingControls');
      const bottomNav = document.getElementById('bottomNav');

      if (btnOpenInvitation && gateOverlay && berandaEl) {
        btnOpenInvitation.addEventListener('click', () => {
          window.scrollTo({ top: 0, behavior: 'instant' });
          berandaEl.classList.remove('stage-opened');
          gateOverlay.classList.add('opening');
          window.musicPlayer?.play();
          document.body.classList.remove('locked');

          setTimeout(() => {
            gateOverlay.classList.add('opened');
          }, 480);
          setTimeout(() => {
            requestAnimationFrame(() => {
              berandaEl.classList.add('stage-opened');
              floatingControls?.classList.remove('opacity-0', 'pointer-events-none');
              bottomNav?.classList.remove('opacity-0', 'pointer-events-none');
            });
          }, 540);
        });
      }

      const btnReplayCover = document.getElementById('btnReplayCover');
      if (btnReplayCover && gateOverlay && berandaEl) {
        btnReplayCover.addEventListener('click', () => {
          berandaEl.classList.remove('stage-opened');
          gateOverlay.classList.remove('opened', 'opening');
          document.body.classList.add('locked');
          floatingControls?.classList.add('opacity-0', 'pointer-events-none');
          bottomNav?.classList.add('opacity-0', 'pointer-events-none');
          window.scrollTo({ top: 0, behavior: 'instant' });
        });
      }

      // Countdown Timer
      const countdownGrid = document.getElementById('countdownGrid');
      const cdDays = document.getElementById('cdDays');
      const cdHours = document.getElementById('cdHours');
      const cdMins = document.getElementById('cdMins');
      const cdSecs = document.getElementById('cdSecs');
      if (countdownGrid && cdDays && cdHours && cdMins && cdSecs) {
        const targetTime = new Date(countdownGrid.getAttribute('data-countdown')).getTime();
        function updateCountdown() {
          if (Number.isNaN(targetTime)) return;
          const diff = Math.max(0, targetTime - Date.now());
          cdDays.textContent = String(Math.floor(diff / (1000 * 60 * 60 * 24))).padStart(2, '0');
          cdHours.textContent = String(Math.floor((diff / (1000 * 60 * 60)) % 24)).padStart(2, '0');
          cdMins.textContent = String(Math.floor((diff / (1000 * 60)) % 60)).padStart(2, '0');
          cdSecs.textContent = String(Math.floor((diff / 1000) % 60)).padStart(2, '0');
        }
        updateCountdown();
        setInterval(updateCountdown, 1000);
      }

      // Scroll Reveal & Bottom Nav Active State
      const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
          } else if (entry.boundingClientRect.top > window.innerHeight * 0.9) {
            entry.target.classList.remove('is-visible');
          }
        });
      }, { threshold: 0.14 });
      document.querySelectorAll('.reveal-3d').forEach((el) => revealObserver.observe(el));

      const sections = ['beranda', 'mempelai', 'acara', 'galeri', 'hadiah', 'rsvp'];
      const navLinks = document.querySelectorAll('.nav-link');
      const navObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const id = entry.target.id;
            navLinks.forEach((link) => {
              const active = link.getAttribute('data-nav') === id;
              link.classList.toggle('text-gold-700', active);
              link.classList.toggle('bg-gold-500/15', active);
              link.classList.toggle('text-espresso/60', !active);
            });
          }
        });
      }, { threshold: 0.35 });
      sections.forEach((id) => {
        const el = document.getElementById(id);
        if (el) navObserver.observe(el);
      });

      // Modals (Map & Gallery)
      function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
      }
      function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
      }
      document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.getAttribute('data-close-modal')));
      });

      document.querySelectorAll('[data-open-map]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const v = btn.getAttribute('data-venue') || 'Lokasi Acara';
          const a = btn.getAttribute('data-address') || '';
          const m = btn.getAttribute('data-maps') || '#';
          const mv = document.getElementById('mapModalVenue');
          const ma = document.getElementById('mapModalAddress');
          const ml = document.getElementById('mapModalLink');
          const mc = document.getElementById('btnCopyAddress');
          if (mv) mv.textContent = v;
          if (ma) ma.textContent = a;
          if (ml) ml.setAttribute('href', m);
          if (mc) mc.setAttribute('data-copy', (v + ' ' + a).trim());
          openModal('mapModal');
        });
      });

      document.querySelectorAll('[data-gallery-src]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const img = document.getElementById('galleryModalImg');
          if (img) img.setAttribute('src', btn.getAttribute('data-gallery-src'));
          openModal('galleryModal');
        });
      });
    })();
  </script>

  @include('tema.partials.music', ['data' => $data])
</body>
</html>
