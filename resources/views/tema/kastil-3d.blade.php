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
        ?? asset('tema/kastil-3d/images/bg-castle.webp');
    $thumbnailImage = ($thumbnailWa ?? null)?->thumbnail ?? $data->thumbnailWas?->thumbnail;
    $heroCoupleImage = $storageUrl($thumbnailImage)
        ?? $storageUrl($data->coverUndangan?->cover_dua)
        ?? $storageUrl($data->coverUndangan?->cover_satu)
        ?? asset('tema/kastil-3d/images/couple-hero.webp');
    $priaImage = $storageUrl($pria?->image) ?? asset('tema/kastil-3d/images/groom.webp');
    $wanitaImage = $storageUrl($wanita?->image) ?? asset('tema/kastil-3d/images/bride.webp');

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
    $eventTime = $primaryEvent?->jam_start ?: '09:00';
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
    $pageTitle = ($data->setting?->acara ?? 'The Royal Wedding') . ' ' . $coupleNames;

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
            cloud: '#F8FAFC',
            mist: '#EEF3F8',
            castle: {
              100: '#E3ECF5',
              400: '#7B9BB8',
              600: '#4B6B8A',
              800: '#2E455C',
              900: '#1D2D3E'
            },
            gold: {
              300: '#ECD59F',
              400: '#D9B66C',
              500: '#C69B4B',
              600: '#A47B30',
              700: '#7F5C1E'
            },
            rosefair: {
              100: '#FCEEF2',
              400: '#DF9CAE',
              500: '#C97E92',
              700: '#9B5468'
            },
            ink: '#24303C'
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
    }

    * {
      box-sizing: border-box;
      -webkit-tap-highlight-color: transparent;
    }

    body {
      background-color: #16202C;
      color: #24303C;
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
      filter: blur(22px) brightness(0.42) saturate(1.15);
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
      background: #F8FAFC;
      box-shadow: 0 25px 80px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(217, 182, 108, 0.3);
      overflow-x: hidden;
    }

    .stage-3d {
      perspective: 1150px;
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

    .layer-castle-bg {
      position: absolute;
      inset: -6%;
      transform: translate3d(calc(var(--shift-x) * -0.4), calc(var(--shift-y) * -0.4), -90px) scale(1.12);
      z-index: 1;
    }

    .layer-rays {
      position: absolute;
      inset: -10%;
      background:
        radial-gradient(circle at 50% 18%, rgba(255, 246, 210, 0.72), transparent 55%),
        conic-gradient(from 165deg at 50% 0%, transparent 0deg, rgba(255, 240, 195, 0.25) 24deg, transparent 52deg, rgba(227, 236, 245, 0.2) 84deg, transparent 118deg);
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
      transform: translate3d(calc(-50% + var(--shift-x) * 0.25), calc(-50% + var(--shift-y) * 0.25), 35px);
      z-index: 3;
      will-change: transform;
    }

    .castle-photo-card {
      position: relative;
      border-radius: 138px 138px 24px 24px;
      padding: 6px;
      background: linear-gradient(145deg, #F8E8C0 0%, #C69B4B 48%, #7F5C1E 100%);
      box-shadow:
        0 26px 46px rgba(29, 45, 62, 0.36),
        0 8px 20px rgba(164, 123, 48, 0.28),
        inset 0 1px 2px rgba(255, 255, 255, 0.78);
    }

    .castle-photo-inner {
      border-radius: 132px 132px 19px 19px;
      overflow: hidden;
      aspect-ratio: 3 / 4;
      position: relative;
      background: #E3ECF5;
    }

    .castle-photo-inner::after {
      content: '';
      position: absolute;
      inset: 0;
      border-radius: inherit;
      box-shadow: inset 0 0 22px rgba(29, 45, 62, 0.22);
      pointer-events: none;
    }

    .layer-arch {
      position: absolute;
      left: 50%;
      top: 50%;
      width: 109%;
      max-width: 492px;
      transform: translate3d(calc(-50% + var(--shift-x) * 0.72), calc(-50% + var(--shift-y) * 0.56), 68px);
      will-change: transform;
      pointer-events: none;
      filter: drop-shadow(0 16px 26px rgba(29, 45, 62, 0.28));
      z-index: 4;
    }

    .layer-fg-garden-back {
      position: absolute;
      left: -12%;
      right: -12%;
      bottom: 2%;
      width: 124%;
      transform: translate3d(calc(var(--shift-x) * 0.88), calc(var(--shift-y) * 0.72), 86px);
      will-change: transform;
      pointer-events: none;
      opacity: 0.88;
      filter: drop-shadow(0 -4px 12px rgba(29, 45, 62, 0.16));
      z-index: 5;
    }

    .layer-fg-garden-front {
      position: absolute;
      left: -10%;
      right: -10%;
      bottom: -4%;
      width: 120%;
      transform: translate3d(calc(var(--shift-x) * 1.24), calc(var(--shift-y) * 0.96), 118px);
      will-change: transform;
      pointer-events: none;
      filter: drop-shadow(0 -8px 20px rgba(29, 45, 62, 0.24));
      z-index: 6;
    }

    .layer-fg-top {
      position: absolute;
      left: -10%;
      right: -10%;
      top: -6%;
      width: 120%;
      transform: translate3d(calc(var(--shift-x) * 1.08), calc(var(--shift-y) * 0.82), 102px) rotate(180deg);
      will-change: transform;
      pointer-events: none;
      opacity: 0.92;
      filter: drop-shadow(0 8px 14px rgba(29, 45, 62, 0.18));
      z-index: 5;
    }

    .sway-slow { transform-origin: bottom center; animation: swayBreezeSlow 6.8s ease-in-out infinite; }
    .sway-mid { transform-origin: bottom center; animation: swayBreezeMid 8.2s ease-in-out infinite; }
    .sway-reverse { transform-origin: bottom center; animation: swayBreezeReverse 7.4s ease-in-out infinite; }

    @keyframes swayBreezeSlow {
      0%, 100% { transform: rotate(-2.1deg) skewX(-1.1deg) translateX(0px); }
      50% { transform: rotate(2.1deg) skewX(1.1deg) translateX(7px); }
    }
    @keyframes swayBreezeMid {
      0%, 100% { transform: rotate(1.8deg) skewX(0.9deg) translateX(4px) scale(1); }
      50% { transform: rotate(-1.9deg) skewX(-1deg) translateX(-6px) scale(1.015); }
    }
    @keyframes swayBreezeReverse {
      0%, 100% { transform: rotate(1.6deg) translateX(0px); }
      50% { transform: rotate(-1.8deg) translateX(-8px); }
    }

    .butterfly-stage {
      position: fixed;
      top: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 100%;
      max-width: 448px;
      height: 100vh;
      pointer-events: none;
      z-index: 65;
      perspective: 900px;
      overflow: hidden;
    }

    .butterfly {
      position: absolute;
      top: 0;
      left: 0;
      width: 34px;
      height: 34px;
      transform-style: preserve-3d;
      will-change: transform;
      filter: drop-shadow(0 8px 8px rgba(29, 45, 62, 0.22));
    }

    .butterfly-body-wrap {
      position: relative;
      width: 100%;
      height: 100%;
      transform-style: preserve-3d;
    }

    .bf-wing {
      position: absolute;
      top: 0;
      width: 50%;
      height: 100%;
      transform-style: preserve-3d;
    }

    .bf-wing-left {
      left: 0;
      transform-origin: right center;
      animation: flapLeft var(--flap-speed, 0.34s) ease-in-out infinite alternate;
    }

    .bf-wing-right {
      right: 0;
      transform-origin: left center;
      animation: flapRight var(--flap-speed, 0.34s) ease-in-out infinite alternate;
    }

    .bf-body {
      position: absolute;
      left: 50%;
      top: 24%;
      width: 3px;
      height: 50%;
      transform: translateX(-50%);
      border-radius: 99px;
      background: #2E455C;
    }

    @keyframes flapLeft {
      0% { transform: rotateY(14deg) rotateZ(-4deg); }
      100% { transform: rotateY(76deg) rotateZ(4deg); }
    }

    @keyframes flapRight {
      0% { transform: rotateY(-14deg) rotateZ(4deg); }
      100% { transform: rotateY(-76deg) rotateZ(-4deg); }
    }

    .hero-pop {
      opacity: 0;
      will-change: transform, opacity;
    }

    .hero-pop-bg {
      transform: scale(1.16);
      transition: transform 1.2s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.9s ease;
    }

    .hero-pop-photo {
      transform: perspective(900px) translate3d(0, 75px, -160px) rotateX(26deg) scale(0.72);
      transition: transform 1.05s cubic-bezier(0.22, 1.24, 0.36, 1) 0.14s, opacity 0.75s ease 0.14s;
    }

    .hero-pop-arch {
      transform: perspective(900px) translate3d(0, 55px, -120px) scale(0.76);
      transition: transform 1.0s cubic-bezier(0.22, 1.22, 0.36, 1) 0.28s, opacity 0.7s ease 0.28s;
    }

    .hero-pop-flora-top {
      transform: translate3d(0, -65px, 0) scale(0.9);
      transition: transform 0.95s cubic-bezier(0.22, 1.18, 0.36, 1) 0.38s, opacity 0.7s ease 0.38s;
    }

    .hero-pop-flora-back,
    .hero-pop-flora-front {
      transform: perspective(900px) translate3d(0, 110px, 0) rotateX(-38deg) scale(0.84);
      transform-origin: bottom center;
      transition: transform 1.05s cubic-bezier(0.22, 1.24, 0.36, 1) 0.44s, opacity 0.7s ease 0.44s;
    }

    .hero-pop-title {
      transform: translate3d(0, -34px, 0) scale(0.88);
      transition: transform 0.95s cubic-bezier(0.22, 1.2, 0.36, 1) 0.52s, opacity 0.7s ease 0.52s;
    }

    .hero-pop-card {
      transform: perspective(900px) translate3d(0, 85px, 0) rotateX(28deg) scale(0.86);
      transform-origin: bottom center;
      transition: transform 1.0s cubic-bezier(0.22, 1.22, 0.36, 1) 0.64s, opacity 0.75s ease 0.64s;
    }

    .stage-opened .hero-pop { opacity: 1; }
    .stage-opened .hero-pop-bg { transform: scale(1); }
    .stage-opened .hero-pop-photo,
    .stage-opened .hero-pop-arch,
    .stage-opened .hero-pop-flora-top,
    .stage-opened .hero-pop-flora-back,
    .stage-opened .hero-pop-flora-front,
    .stage-opened .hero-pop-title,
    .stage-opened .hero-pop-card {
      transform: perspective(900px) translate3d(0, 0, 0) rotateX(0deg) scale(1);
    }

    .gate-overlay {
      position: fixed;
      inset: 0;
      z-index: 60;
      display: flex;
      justify-content: center;
      background: radial-gradient(circle at center, rgba(46, 69, 92, 0.6), rgba(16, 25, 36, 0.94));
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
      background: #F8FAFC;
      transform-style: preserve-3d;
    }

    .gate-door-left,
    .gate-door-right {
      position: absolute;
      top: 0;
      bottom: 0;
      width: 50%;
      background: linear-gradient(160deg, rgba(248, 250, 252, 0.94), rgba(227, 236, 245, 0.92));
      backdrop-filter: blur(6px);
      border: 1px solid rgba(198, 155, 75, 0.45);
      transition: transform 1.05s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.9s ease;
      z-index: 20;
    }

    .gate-door-left { left: 0; transform-origin: left center; border-right: 1px solid rgba(198, 155, 75, 0.55); }
    .gate-door-right { right: 0; transform-origin: right center; border-left: 1px solid rgba(198, 155, 75, 0.55); }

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
      background: rgba(248, 250, 252, 0.86);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid rgba(198, 155, 75, 0.38);
      box-shadow: 0 12px 35px rgba(29, 45, 62, 0.09);
    }

    .btn-royal-shimmer {
      background: linear-gradient(120deg, #2E455C, #4B6B8A, #C69B4B, #2E455C);
      background-size: 230% 230%;
      animation: shimmerMove 5s ease infinite;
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
      background: linear-gradient(90deg, transparent, #C69B4B, transparent);
    }

    @media (prefers-reduced-motion: reduce) {
      .hero-pop, .reveal-3d, .reveal-3d .pop-photo, .reveal-3d .pop-flora, .reveal-3d .pop-badge {
        transition: none !important;
        opacity: 1 !important;
        transform: none !important;
      }
      .btn-royal-shimmer, .sway-slow, .sway-mid, .sway-reverse, .bf-wing-left, .bf-wing-right { animation: none !important; }
    }

    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: #EEF3F8; }
    ::-webkit-scrollbar-thumb { background: #C69B4B; border-radius: 99px; }
  </style>
</head>
<body class="locked antialiased selection:bg-gold-300/40 selection:text-ink">
  <div class="desktop-ambient" aria-hidden="true"></div>

  <!-- Layer Kupu-Kupu 3D -->
  <div id="butterflyStage" class="butterfly-stage" aria-hidden="true"></div>

  <!-- SAMPUL / COVER UNDANGAN KASTIL DENGAN EFEK PINTU 3D -->
  <div id="gateOverlay" class="gate-overlay" role="dialog" aria-modal="true" aria-label="Sampul Undangan Kastil">
    <div class="gate-container stage-3d flex flex-col items-center justify-between py-10 px-6 text-center">
      <div class="scene-3d absolute inset-0 pointer-events-none z-10">
        <div class="layer-castle-bg">
          <img src="{{ $coverBgImage }}" alt="Kastil Dongeng dan Taman Bunga" class="w-full h-full object-cover" />
        </div>
        <div class="layer-rays"></div>
        <div class="layer-arch">
          <img src="{{ asset('tema/kastil-3d/images/arch-castle.webp') }}" alt="Gerbang Kastil Berbunga" class="w-full h-auto" />
        </div>
        <div class="layer-fg-garden-front">
          <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="Taman Bunga Bergoyang" class="w-full h-auto sway-slow" />
        </div>
      </div>

      <div class="gate-door-left flex items-center justify-end pr-2">
        <div class="w-[88%] h-[92%] border border-gold-500/45 rounded-l-3xl"></div>
      </div>
      <div class="gate-door-right flex items-center justify-start pl-2">
        <div class="w-[88%] h-[92%] border border-gold-500/45 rounded-r-3xl"></div>
      </div>

      <div class="gate-content flex flex-col items-center justify-between h-full w-full py-4">
        <div class="space-y-1.5 mt-4">
          <span class="inline-block px-3.5 py-1 rounded-full bg-white/85 border border-gold-500/45 text-[11px] uppercase tracking-[0.26em] text-castle-800 font-semibold shadow-sm">
            {{ $data->setting?->acara ?? 'Royal Garden Wedding' }}
          </span>
          <h1 class="font-script italic text-5xl sm:text-6xl text-castle-900 drop-shadow-[0_2px_14px_rgba(255,255,255,0.96)] pt-2 leading-tight">
            {{ $coupleNames }}
          </h1>
          <p class="font-serif text-base tracking-[0.22em] text-castle-800 uppercase font-semibold drop-shadow-[0_1px_8px_rgba(255,255,255,0.95)]">
            {{ $coverDateText }}
          </p>
        </div>

        <div class="my-auto relative">
          <div class="w-36 h-36 rounded-full bg-white/90 border-2 border-gold-400 shadow-2xl flex flex-col items-center justify-center relative">
            <div class="absolute inset-1.5 rounded-full border border-dashed border-gold-500/60"></div>
            <i data-lucide="crown" class="w-4 h-4 text-gold-600 mb-0.5"></i>
            <span class="font-serif italic text-4xl text-castle-900 tracking-wider leading-none">{{ $initials }}</span>
            <span class="text-[9px] tracking-[0.24em] uppercase text-rosefair-700 mt-1 font-semibold">Castle 3D</span>
          </div>
        </div>

        <div class="w-full max-w-xs space-y-4 mb-4">
          <div class="glass-card rounded-2xl px-5 py-4">
            <p class="text-[11px] uppercase tracking-[0.2em] text-castle-600">Kepada Yth. Bapak/Ibu/Saudara/i</p>
            <p id="coverGuestName" class="font-serif text-2xl font-semibold text-castle-900 mt-1 truncate">
              {{ $guestName }}
            </p>
            @if (!empty($sesi))
              <p class="text-[11px] text-rosefair-700 font-medium mt-0.5">Sesi: {{ $sesi }}</p>
            @else
              <p class="text-[11px] text-ink/60 mt-0.5">Di Tempat</p>
            @endif
          </div>

          <button id="btnOpenInvitation" type="button" class="btn-royal-shimmer w-full py-3.5 px-6 rounded-full text-white font-medium text-sm tracking-wider uppercase shadow-lg shadow-castle-800/35 hover:brightness-110 active:scale-95 transition flex items-center justify-center gap-2.5">
            <i data-lucide="mail-open" class="w-4 h-4"></i>
            <span>Buka Undangan</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- KONTEN UTAMA UNDANGAN KASTIL & TAMAN BUNGA -->
  <main class="invitation-shell pb-24">
    <canvas id="petalCanvas" class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-[448px] h-full pointer-events-none z-40"></canvas>

    <div id="floatingControls" class="fixed top-4 right-4 sm:right-[max(1rem,calc(50%-212px))] z-50 flex flex-col gap-2 opacity-0 pointer-events-none transition-opacity duration-700">
      @if ($hasMusic)
        <button id="musicToggle" type="button" title="Putar / Jeda Musik" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-castle-800 hover:bg-white active:scale-95 transition">
          <i class="fa-solid fa-music text-sm"></i>
        </button>
      @endif
    </div>

    <!-- SECTION 1: HERO DIORAMA 3D KASTIL & TAMAN BUNGA -->
    <section id="beranda" class="stage-3d min-h-[100svh] flex flex-col justify-between relative">
      <div class="scene-3d absolute inset-0">
        <div class="layer-castle-bg">
          <div class="w-full h-full hero-pop hero-pop-bg">
            <img src="{{ $coverBgImage }}" alt="Kastil dan Taman Bunga" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-b from-cloud/55 via-transparent to-cloud"></div>
          </div>
        </div>

        <div class="layer-rays"></div>

        <div class="layer-couple-frame">
          <div class="hero-pop hero-pop-photo">
            <div class="castle-photo-card">
              <div class="castle-photo-inner">
                <img src="{{ $heroCoupleImage }}" alt="Foto {{ $coupleNames }}" class="w-full h-full object-cover object-top" />
              </div>
            </div>
          </div>
        </div>

        <div class="layer-arch">
          <div class="hero-pop hero-pop-arch">
            <img src="{{ asset('tema/kastil-3d/images/arch-castle.webp') }}" alt="Gerbang Kastil Berbunga" class="w-full h-auto" />
          </div>
        </div>

        <div class="layer-fg-top">
          <div class="hero-pop hero-pop-flora-top">
            <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="Bunga Atas Bergoyang" class="w-full h-auto sway-reverse" />
          </div>
        </div>

        <div class="layer-fg-garden-back">
          <div class="hero-pop hero-pop-flora-back">
            <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="Taman Bunga Lapisan Belakang" class="w-full h-auto sway-mid scale-x-[-1]" />
          </div>
        </div>

        <div class="layer-fg-garden-front">
          <div class="hero-pop hero-pop-flora-front">
            <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="Taman Bunga Depan Bergoyang" class="w-full h-auto sway-slow" />
          </div>
        </div>
      </div>

      <div class="relative z-20 pt-12 px-6 text-center hero-pop hero-pop-title">
        <p class="text-[11px] uppercase tracking-[0.28em] text-castle-800 font-semibold drop-shadow-sm">
          {{ $data->setting?->acara ?? 'The Royal Wedding Of' }}
        </p>
        <h2 class="font-script italic text-[50px] leading-tight text-castle-900 drop-shadow-[0_2px_14px_rgba(255,255,255,0.98)]">
          {{ $coupleNames }}
        </h2>
        <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-white/85 backdrop-blur-sm border border-gold-400/55 text-xs font-serif tracking-[0.2em] text-castle-900 uppercase shadow-sm">
          <span>{{ $eventDateText }}</span>
        </div>
      </div>

      <div class="relative z-20 px-5 pb-10 mt-auto hero-pop hero-pop-card">
        <div class="glass-card rounded-2xl p-4 text-center">
          <p class="text-[10px] uppercase tracking-[0.24em] text-castle-600 mb-2.5 font-medium">Menuju Hari Bahagia</p>
          <div class="grid grid-cols-4 gap-2" id="countdownGrid" data-countdown="{{ $countdownIso }}">
            <div class="bg-mist/90 rounded-xl py-2 border border-gold-400/35">
              <div id="cdDays" class="font-serif text-2xl font-bold text-castle-800 leading-none">00</div>
              <div class="text-[10px] text-ink/70 mt-1">Hari</div>
            </div>
            <div class="bg-mist/90 rounded-xl py-2 border border-gold-400/35">
              <div id="cdHours" class="font-serif text-2xl font-bold text-castle-800 leading-none">00</div>
              <div class="text-[10px] text-ink/70 mt-1">Jam</div>
            </div>
            <div class="bg-mist/90 rounded-xl py-2 border border-gold-400/35">
              <div id="cdMins" class="font-serif text-2xl font-bold text-castle-800 leading-none">00</div>
              <div class="text-[10px] text-ink/70 mt-1">Menit</div>
            </div>
            <div class="bg-mist/90 rounded-xl py-2 border border-gold-400/35">
              <div id="cdSecs" class="font-serif text-2xl font-bold text-castle-800 leading-none">00</div>
              <div class="text-[10px] text-ink/70 mt-1">Detik</div>
            </div>
          </div>

          <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
            @if (!empty($googleCalUrl))
              <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-castle-800 text-white text-xs font-medium hover:bg-castle-900 active:scale-95 transition">
                <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i>
                <span>Simpan ke Kalender</span>
              </a>
            @endif
            @if (!empty($icsDownloadUrl))
              <a href="{{ $icsDownloadUrl }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full border border-castle-400/50 bg-white/80 text-castle-800 text-xs font-medium hover:bg-mist transition">
                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                <span>.ICS</span>
              </a>
            @endif
          </div>
        </div>

        <p class="text-[10px] uppercase tracking-[0.24em] text-castle-900/80 text-center mt-3 flex items-center justify-center gap-1 animate-bounce">
          <i data-lucide="chevrons-down" class="w-3.5 h-3.5 text-gold-700"></i>
          <span>Gulir ke Bawah untuk Efek 3D</span>
        </p>
      </div>
    </section>

    <!-- SECTION 2: QUOTE CINTA -->
    @if ($data->qoute?->qoute)
      <section class="depth-section relative px-6 py-14 text-center bg-gradient-to-b from-cloud via-mist/70 to-cloud overflow-hidden">
        <img src="{{ asset('tema/kastil-3d/images/arch-castle.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.22" class="scroll-depth pointer-events-none select-none absolute -top-10 left-1/2 -translate-x-1/2 w-80 opacity-20" />

        <div class="reveal-3d glass-card rounded-3xl p-6 relative z-10">
          <div class="ornament-divider mb-3 pop-badge">
            <i data-lucide="crown" class="w-4 h-4 text-gold-600"></i>
          </div>
          @if ($data->qoute?->title)
            <p class="text-[11px] uppercase tracking-[0.2em] text-castle-600 font-semibold mb-2">{{ $data->qoute->title }}</p>
          @endif
          <p class="font-serif italic text-base leading-relaxed text-ink/90">
            &ldquo;{{ $data->qoute->qoute }}&rdquo;
          </p>
          @if ($data->qoute?->subtitle)
            <p class="mt-3 text-xs font-semibold tracking-[0.2em] uppercase text-castle-600 pop-badge">
              {{ $data->qoute->subtitle }}
            </p>
          @endif
        </div>

        <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.34" class="scroll-depth pointer-events-none select-none absolute -bottom-8 -left-16 w-64 opacity-50 z-20 sway-slow" />
      </section>
    @endif

    <!-- SECTION 3: MEMPELAI -->
    <section id="mempelai" class="depth-section relative px-6 py-14 overflow-hidden">
      <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.42" class="scroll-depth pointer-events-none select-none absolute top-4 -right-24 w-64 opacity-45 -rotate-12 z-20 sway-mid" />
      <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.18" class="scroll-depth pointer-events-none select-none absolute bottom-10 -left-24 w-72 opacity-30 rotate-12 z-0 sway-slow" />

      <div class="text-center reveal-3d mb-9 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-rosefair-700 font-semibold">Dengan Penuh Syukur</p>
        <h3 class="font-serif text-3xl font-semibold text-castle-900 mt-1">Mempelai Berbahagia</h3>
        <p class="text-xs text-ink/75 mt-2 leading-relaxed max-w-xs mx-auto">
          {{ $data->teksUndangan?->pembuka ?? 'Dengan memohon rahmat dan berkat Tuhan Yang Maha Esa, kami mengundang Bapak/Ibu/Saudara/i untuk merayakan hari bahagia kami:' }}
        </p>
      </div>

      @php
        $coupleCards = $isWanitaFirst
            ? [
                ['person' => $wanita, 'role' => 'Mempelai Wanita', 'img' => $wanitaImage, 'grad' => 'from-rosefair-500 via-gold-300 to-castle-400', 'badge' => 'bg-rosefair-100 text-rosefair-700', 'floraPos' => '-left-6 sway-slow'],
                ['person' => $pria, 'role' => 'Mempelai Pria', 'img' => $priaImage, 'grad' => 'from-castle-600 via-gold-400 to-castle-100', 'badge' => 'bg-castle-100 text-castle-800', 'floraPos' => '-right-6 scale-x-[-1] sway-mid'],
            ]
            : [
                ['person' => $pria, 'role' => 'Mempelai Pria', 'img' => $priaImage, 'grad' => 'from-castle-600 via-gold-400 to-castle-100', 'badge' => 'bg-castle-100 text-castle-800', 'floraPos' => '-left-6 sway-slow'],
                ['person' => $wanita, 'role' => 'Mempelai Wanita', 'img' => $wanitaImage, 'grad' => 'from-rosefair-500 via-gold-300 to-castle-400', 'badge' => 'bg-rosefair-100 text-rosefair-700', 'floraPos' => '-right-6 scale-x-[-1] sway-mid'],
            ];
      @endphp

      <div class="space-y-8 relative z-10">
        @foreach ($coupleCards as $idx => $card)
          @php $p = $card['person']; @endphp
          <article class="reveal-3d card-3d glass-card rounded-3xl p-6 pb-8 text-center relative" data-tilt-card>
            <div class="card-3d-inner">
              <div class="pop-photo relative w-44 h-52 mx-auto mb-5">
                <div class="w-full h-full rounded-t-[90px] rounded-b-2xl p-1.5 bg-gradient-to-tr {{ $card['grad'] }} shadow-xl">
                  <div class="w-full h-full rounded-t-[84px] rounded-b-xl overflow-hidden bg-mist">
                    <img src="{{ $card['img'] }}" alt="{{ $p?->nama_lengkap ?? $card['role'] }}" class="w-full h-full object-cover object-top" />
                  </div>
                </div>
                <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" class="pop-flora pointer-events-none select-none absolute -bottom-4 {{ $card['floraPos'] }} w-56 max-w-none drop-shadow-md" />
              </div>

              <span class="pop-badge inline-block px-3 py-0.5 rounded-full {{ $card['badge'] }} text-[10px] uppercase tracking-[0.24em] font-semibold">{{ $card['role'] }}</span>
              <h4 class="font-script italic text-4xl text-castle-900 mt-1.5">{{ $p?->nama_panggilan ?? $card['role'] }}</h4>
              @if ($p?->nama_lengkap)
                <p class="font-serif text-lg font-semibold text-castle-800">{{ $p->nama_lengkap }}</p>
              @endif
              @if ($p?->deskripsi)
                <p class="text-xs text-ink/70 mt-2 leading-relaxed">{!! nl2br(e($p->deskripsi)) !!}</p>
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
    <section id="acara" class="depth-section relative px-6 py-14 bg-mist/80 overflow-hidden">
      <img src="{{ asset('tema/kastil-3d/images/arch-castle.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.25" class="scroll-depth pointer-events-none select-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[112%] max-w-none opacity-25 z-0" />
      <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.45" class="scroll-depth pointer-events-none select-none absolute -bottom-6 left-0 w-full opacity-55 z-20 sway-slow" />

      <div class="text-center reveal-3d mb-8 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Save The Date</p>
        <h3 class="font-serif text-3xl font-semibold text-castle-900 mt-1">{{ $data->setting?->subacara ?? 'Rangkaian Acara' }}</h3>
        @if ($data->teksUndangan?->acara)
          <p class="text-xs text-ink/75 mt-2 max-w-xs mx-auto leading-relaxed">{{ $data->teksUndangan->acara }}</p>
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
              <div class="pop-badge w-12 h-12 mx-auto rounded-2xl {{ $idx % 2 === 0 ? 'bg-castle-100 text-castle-800' : 'bg-rosefair-100 text-rosefair-700' }} flex items-center justify-center mb-3 shadow-sm">
                <i data-lucide="{{ $idx % 2 === 0 ? 'sparkles' : 'crown' }}" class="w-5 h-5"></i>
              </div>
              <h4 class="font-serif text-2xl font-semibold text-castle-900">{{ $event->nama_acara ?? 'Acara Pernikahan' }}</h4>
              @if ($evDate)
                <p class="text-xs uppercase tracking-[0.2em] text-gold-700 font-semibold mt-1">{{ $evDate }}</p>
              @endif
              @if ($event->jam_start || $event->jam_end)
                <div class="my-3 py-2.5 border-y border-gold-400/30 text-sm text-ink/85 flex items-center justify-center gap-2">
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
                <p class="text-sm font-medium text-castle-800">{{ $event->vanue }}</p>
              @endif
              @if ($event->alamat)
                <p class="text-xs text-ink/70 mt-1">{{ $event->alamat }}</p>
              @endif
              @if ($event->maps)
                <div class="mt-4">
                  <button type="button"
                    data-open-map
                    data-venue="{{ $event->vanue ?? $event->nama_acara ?? 'Lokasi Acara' }}"
                    data-address="{{ $event->alamat ?? '' }}"
                    data-maps="{{ $event->maps }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full btn-royal-shimmer text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:brightness-110 active:scale-95 transition">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                    <span>Petunjuk Arah Lokasi</span>
                  </button>
                </div>
              @endif
            </div>
          </div>
        @empty
          <div class="reveal-3d glass-card rounded-3xl p-6 text-center">
            <p class="text-sm text-ink/75">Informasi jadwal acara akan segera diperbarui.</p>
          </div>
        @endforelse

        @if (!empty($guestQrUrl))
          <div class="reveal-3d glass-card rounded-3xl p-5 text-center space-y-2">
            <p class="text-[11px] uppercase tracking-[0.22em] text-castle-700 font-semibold">QR Check-In Tamu</p>
            <img src="{{ $guestQrUrl }}" alt="QR Tamu {{ $guestName }}" class="w-32 h-32 mx-auto rounded-xl bg-white p-2 border border-gold-400/40" />
            <p class="text-xs font-medium text-castle-900">{{ $guestName }}</p>
            @if (!empty($guestCheckInUrl))
              <a href="{{ $guestCheckInUrl }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-castle-800 text-white text-[10px] font-semibold uppercase tracking-wider hover:bg-castle-900 transition">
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
          <p class="text-[11px] uppercase tracking-[0.26em] text-castle-600 font-semibold">Susunan Acara</p>
          <h3 class="font-serif text-3xl font-semibold text-castle-900 mt-1">Rundown Acara</h3>
        </div>
        <div class="space-y-3 relative z-10">
          @foreach ($activeRundowns as $rd)
            <div class="reveal-3d glass-card rounded-2xl p-4 flex items-start gap-3">
              <div class="shrink-0 px-2.5 py-1 rounded-xl bg-castle-100 text-castle-800 text-xs font-semibold">
                {{ $rd->waktu ?? $rd->jam ?? '-' }}
              </div>
              <div class="min-w-0">
                <h4 class="font-serif text-lg font-semibold text-castle-900 leading-snug">{{ $rd->judul ?? $rd->nama_kegiatan ?? 'Agenda' }}</h4>
                @if (!empty($rd->keterangan ?? $rd->deskripsi))
                  <p class="text-xs text-ink/75 mt-0.5">{{ $rd->keterangan ?? $rd->deskripsi }}</p>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </section>
    @endif

    <!-- SECTION 4C: LIVE STREAMING -->
    @if ($hasStreaming)
      <section id="streaming" class="depth-section relative px-6 py-12 bg-mist/80 overflow-hidden text-center">
        <div class="reveal-3d glass-card rounded-3xl p-6 space-y-3 relative z-10">
          <div class="w-12 h-12 mx-auto rounded-2xl bg-castle-100 text-castle-800 flex items-center justify-center">
            <i data-lucide="video" class="w-5 h-5"></i>
          </div>
          <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Live Streaming</p>
          <h3 class="font-serif text-2xl font-semibold text-castle-900">Saksikan Secara Daring</h3>
          <p class="text-xs text-ink/75 leading-relaxed">
            Bagi Bapak/Ibu/Saudara/i yang berhalangan hadir langsung, dapat menyaksikan momen bahagia kami melalui siaran langsung.
          </p>
          <a href="{{ $data->streaming->link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-3 rounded-full btn-royal-shimmer text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:brightness-110 active:scale-95 transition">
            <i data-lucide="radio" class="w-4 h-4"></i>
            <span>Tonton Live Streaming</span>
          </a>
        </div>
      </section>
    @endif

    <!-- SECTION 5: KISAH CINTA -->
    @if ($hasStory)
      <section id="kisah" class="depth-section relative px-6 py-14 overflow-hidden">
        <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.38" class="scroll-depth pointer-events-none select-none absolute top-12 -left-24 w-60 opacity-40 rotate-45 z-20 sway-mid" />

        <div class="text-center reveal-3d mb-8 relative z-10">
          <p class="text-[11px] uppercase tracking-[0.26em] text-rosefair-700 font-semibold">Our Fairytale</p>
          <h3 class="font-serif text-3xl font-semibold text-castle-900 mt-1">Babak Kisah Cinta</h3>
        </div>

        <div class="relative pl-6 border-l-2 border-gold-400/50 space-y-6 z-10">
          @foreach ($data->kisah as $sIdx => $story)
            @php
              $dotColor = $sIdx % 3 === 0 ? 'bg-castle-600' : ($sIdx % 3 === 1 ? 'bg-rosefair-500' : 'bg-gold-500');
            @endphp
            <div class="reveal-3d relative glass-card rounded-2xl p-4 space-y-2">
              <span class="pop-badge absolute -left-[31px] top-4 w-4 h-4 rounded-full {{ $dotColor }} ring-4 ring-cloud"></span>
              @if ($story->image?->image)
                <div class="w-full h-40 rounded-xl overflow-hidden bg-mist">
                  <img src="{{ $storageUrl($story->image->image) }}" alt="{{ $story->title ?? 'Kisah Cinta' }}" class="w-full h-full object-cover" />
                </div>
              @endif
              <h4 class="font-serif text-xl font-semibold text-castle-900">{{ $story->title ?? 'Babak Kisah' }}</h4>
              @if ($story->deskripsi)
                <p class="text-xs text-ink/75 leading-relaxed">{!! nl2br(e($story->deskripsi)) !!}</p>
              @endif
            </div>
          @endforeach
        </div>
      </section>
    @endif

    <!-- SECTION 5B: GALERI FOTO & VIDEO -->
    @if ($hasGallery)
      <section id="galeri" class="depth-section relative px-6 py-14 bg-mist/60 overflow-hidden">
        <div class="text-center reveal-3d mb-8 relative z-10">
          <p class="text-[11px] uppercase tracking-[0.26em] text-castle-600 font-semibold">Royal Moments</p>
          <h3 class="font-serif text-3xl font-semibold text-castle-900 mt-1">Galeri Bahagia</h3>
        </div>

        @if (count($galleryPhotos) > 0)
          <div class="grid {{ count($galleryPhotos) === 1 ? 'grid-cols-1' : 'grid-cols-2' }} gap-3 relative z-10">
            @foreach ($galleryPhotos as $photo)
              @php $photoUrl = $storageUrl($photo); @endphp
              @if ($photoUrl)
                <button type="button" data-gallery-src="{{ $photoUrl }}" class="reveal-3d group relative aspect-[4/5] rounded-2xl overflow-hidden border border-gold-400/40 bg-mist shadow-md focus:outline-none">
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
                <div class="aspect-video w-full rounded-xl overflow-hidden bg-castle-100">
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
      <section id="hadiah" class="depth-section relative px-6 py-14 bg-mist/80 overflow-hidden">
        <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.35" class="scroll-depth pointer-events-none select-none absolute -top-6 -right-20 w-64 opacity-45 -rotate-12 z-20 sway-slow" />

        <div class="text-center reveal-3d mb-7 relative z-10">
          <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Wedding Gift</p>
          <h3 class="font-serif text-3xl font-semibold text-castle-900 mt-1">Tanda Kasih</h3>
          <p class="text-xs text-ink/75 mt-2 leading-relaxed max-w-xs mx-auto">
            Kehadiran dan doa restu Anda adalah hadiah terindah. Bila berkenan memberikan tanda kasih, dapat melalui rekening berikut:
          </p>
        </div>

        <div class="space-y-4 relative z-10">
          @foreach ($data->kado as $gIdx => $gift)
            @php
              $cardGradient = $gIdx % 2 === 0
                  ? 'from-[#1D2D3E] via-[#2E455C] to-[#1A2838]'
                  : 'from-[#7A4456] via-[#9B5468] to-[#693747]';
            @endphp
            <div class="reveal-3d card-3d rounded-2xl p-5 bg-gradient-to-br {{ $cardGradient }} text-white shadow-xl relative overflow-hidden" data-tilt-card>
              <div class="card-3d-inner">
                <div class="flex items-center justify-between gap-2">
                  <span class="text-xs uppercase tracking-[0.2em] text-gold-300 font-semibold">{{ $gift->giftPay?->nama_pay ?? 'Transfer' }}</span>
                  <i data-lucide="credit-card" class="w-5 h-5 text-gold-300/80"></i>
                </div>
                @if ($gift->nomorPay)
                  <p class="font-mono text-lg tracking-[0.14em] mt-4 font-medium break-all">{{ $gift->nomorPay }}</p>
                @endif
                @if ($gift->namaPay)
                  <p class="text-xs text-white/80 mt-1">a.n. {{ $gift->namaPay }}</p>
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
          <p class="text-[11px] uppercase tracking-[0.26em] text-castle-600 font-semibold">Konfirmasi Kehadiran</p>
          <h3 class="font-serif text-3xl font-semibold text-castle-900 mt-1">RSVP &amp; Ucapan Doa</h3>
        </div>

        <div class="reveal-3d grid grid-cols-3 gap-2.5 mb-6 text-center">
          <div class="glass-card rounded-2xl py-3 px-2">
            <div class="font-serif text-2xl font-bold text-castle-800">{{ $countHadir }}</div>
            <div class="text-[10px] uppercase tracking-wider text-ink/65">Hadir</div>
          </div>
          <div class="glass-card rounded-2xl py-3 px-2">
            <div class="font-serif text-2xl font-bold text-gold-700">{{ $countRagu }}</div>
            <div class="text-[10px] uppercase tracking-wider text-ink/65">Ragu</div>
          </div>
          <div class="glass-card rounded-2xl py-3 px-2">
            <div class="font-serif text-2xl font-bold text-rosefair-700">{{ $countTidak }}</div>
            <div class="text-[10px] uppercase tracking-wider text-ink/65">Berhalangan</div>
          </div>
        </div>

        <div id="rsvpSuccess" role="status" class="mb-4 px-4 py-2.5 rounded-2xl bg-castle-100/80 border border-castle-400/40 text-castle-900 text-xs font-medium text-center {{ session('message') ? '' : 'hidden' }}">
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
              <label for="inputName" class="block text-xs font-medium text-ink/80 mb-1">Nama Lengkap</label>
              <input id="inputName" name="nama" type="text" required value="{{ old('nama', !empty($kode) ? $guestName : '') }}" placeholder="Masukkan nama Anda" class="w-full rounded-xl bg-cloud border border-gold-400/40 px-3.5 py-2.5 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-castle-400/50" />
            </div>

            @if ($allEvents->isNotEmpty())
              <div>
                <label for="inputAcara" class="block text-xs font-medium text-ink/80 mb-1">Acara</label>
                <select id="inputAcara" name="acara_id" class="w-full rounded-xl bg-cloud border border-gold-400/40 px-3.5 py-2.5 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-castle-400/50">
                  <option value="">Umum / Semua Acara</option>
                  @foreach ($allEvents as $ev)
                    <option value="{{ $ev->id }}">{{ $ev->nama_acara }}</option>
                  @endforeach
                </select>
              </div>
            @endif

            <div>
              <label for="inputStatus" class="block text-xs font-medium text-ink/80 mb-1">Kehadiran</label>
              <select id="inputStatus" name="status" class="w-full rounded-xl bg-cloud border border-gold-400/40 px-3.5 py-2.5 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-castle-400/50">
                <option value="hadir">Hadir</option>
                <option value="ragu">Masih Ragu</option>
                <option value="tidak_hadir">Berhalangan</option>
              </select>
            </div>

            <div>
              <label for="inputMessage" class="block text-xs font-medium text-ink/80 mb-1">Ucapan &amp; Doa</label>
              <textarea id="inputMessage" name="ucapan" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..." class="w-full rounded-xl bg-cloud border border-gold-400/40 px-3.5 py-2.5 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-castle-400/50 resize-none">{{ old('ucapan') }}</textarea>
            </div>

            <button type="submit" class="btn-royal-shimmer w-full py-3 rounded-xl text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:brightness-110 active:scale-[0.98] transition flex items-center justify-center gap-2">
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
                    ? 'bg-castle-100 text-castle-900'
                    : ($st === 'ragu' ? 'bg-gold-300/35 text-gold-700' : 'bg-rosefair-100 text-rosefair-700');
                $stLabel = $st === 'hadir' ? 'Hadir' : ($st === 'ragu' ? 'Ragu' : 'Berhalangan');
              @endphp
              <div class="glass-card rounded-2xl p-4 space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                  <span class="font-semibold text-sm text-castle-900 truncate">{{ $item->nama ?? $item->tamu?->nama ?? 'Tamu Undangan' }}</span>
                  <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $badgeCls }}">
                    {{ $stLabel }}
                  </span>
                </div>
                <p class="text-xs text-ink/80 leading-relaxed">{{ $item->ucapan }}</p>
                @if ($item->created_at)
                  <p class="text-[10px] text-ink/45">{{ $item->created_at->diffForHumans() }}</p>
                @endif
              </div>
            @empty
              <div class="glass-card rounded-2xl p-4 text-center text-xs text-ink/60">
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
        <p class="text-xs text-ink/75 max-w-xs mx-auto leading-relaxed">
          {{ $data->teksUndangan?->penutup ?? 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.' }}
        </p>
        @if ($data->teksPenutup?->hormat_kami)
          <p class="text-[11px] uppercase tracking-[0.2em] text-castle-600 pt-2">{{ $data->teksPenutup->hormat_kami }}</p>
        @endif
        <p class="font-script italic text-4xl text-castle-800 pt-1">{{ $coupleNames }}</p>
        @if ($data->teksPenutup?->mengundang)
          <p class="text-xs text-ink/65">{{ $data->teksPenutup->mengundang }}</p>
        @endif
      </div>
      <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.28" class="scroll-depth sway-slow w-full max-w-sm mx-auto mt-4 opacity-90 pointer-events-none select-none" />
    </footer>

    <!-- BOTTOM FLOATING GLASS NAVIGATION -->
    <nav id="bottomNav" aria-label="Navigasi Undangan" class="fixed bottom-4 left-1/2 -translate-x-1/2 z-50 w-[calc(100%-2rem)] max-w-[400px] glass-card rounded-full px-2 py-2 flex items-center justify-around shadow-xl opacity-0 pointer-events-none transition-opacity duration-700">
      <a href="#beranda" data-nav="beranda" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-castle-800 transition">
        <i data-lucide="castle" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Kastil</span>
      </a>
      <a href="#mempelai" data-nav="mempelai" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-ink/60 hover:text-castle-800 transition">
        <i data-lucide="heart" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Mempelai</span>
      </a>
      <a href="#acara" data-nav="acara" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-ink/60 hover:text-castle-800 transition">
        <i data-lucide="calendar" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Acara</span>
      </a>
      @if ($hasGallery)
        <a href="#galeri" data-nav="galeri" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-ink/60 hover:text-castle-800 transition">
          <i data-lucide="images" class="w-4 h-4"></i>
          <span class="text-[10px] font-medium">Galeri</span>
        </a>
      @endif
      @if ($hasGift)
        <a href="#hadiah" data-nav="hadiah" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-ink/60 hover:text-castle-800 transition">
          <i data-lucide="gift" class="w-4 h-4"></i>
          <span class="text-[10px] font-medium">Hadiah</span>
        </a>
      @endif
      @if ($hasUcapanFeature)
        <a href="#rsvp" data-nav="rsvp" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-ink/60 hover:text-castle-800 transition">
          <i data-lucide="message-circle-heart" class="w-4 h-4"></i>
          <span class="text-[10px] font-medium">RSVP</span>
        </a>
      @endif
    </nav>
  </main>

  <!-- MODAL PETA LOKASI -->
  <div id="mapModal" class="fixed inset-0 z-[70] bg-black/55 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-cloud border border-gold-400/50 rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4 text-center">
      <div class="flex items-center justify-between">
        <h4 class="font-serif text-xl font-semibold text-castle-900">Lokasi Acara</h4>
        <button type="button" data-close-modal="mapModal" class="p-1.5 rounded-full hover:bg-mist text-ink/70">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <div class="rounded-2xl bg-mist p-4 border border-gold-400/30 space-y-1.5">
        <i data-lucide="map-pinned" class="w-8 h-8 text-castle-600 mx-auto"></i>
        <p id="mapModalVenue" class="font-serif text-lg font-semibold text-castle-900">{{ $primaryEvent?->vanue ?? 'Lokasi Acara' }}</p>
        <p id="mapModalAddress" class="text-xs text-ink/75">{{ $primaryEvent?->alamat ?? '' }}</p>
      </div>
      <div class="flex gap-2">
        <button id="btnCopyAddress" type="button" data-copy="{{ trim(($primaryEvent?->vanue ?? '') . ' ' . ($primaryEvent?->alamat ?? '')) }}" data-label="Alamat lokasi" class="flex-1 py-2.5 px-3 rounded-xl border border-castle-400/50 text-castle-800 text-xs font-semibold hover:bg-mist transition">
          Salin Alamat
        </button>
        <a id="mapModalLink" href="{{ $primaryEvent?->maps ?? '#' }}" target="_blank" rel="noopener noreferrer" class="flex-1 py-2.5 px-3 rounded-xl btn-royal-shimmer text-white text-xs font-semibold inline-flex items-center justify-center gap-1.5">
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

  <!-- TOAST -->
  <div id="toast" role="status" aria-live="polite" class="fixed top-5 left-1/2 -translate-x-1/2 z-[80] px-4 py-2.5 rounded-full bg-castle-900 text-white text-xs font-medium shadow-xl opacity-0 -translate-y-4 pointer-events-none transition-all duration-300 flex items-center gap-2">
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
                const badgeCls = st === 'hadir' ? 'bg-castle-100 text-castle-900' : (st === 'ragu' ? 'bg-gold-300/35 text-gold-700' : 'bg-rosefair-100 text-rosefair-700');
                const empty = list.querySelector('.text-center');
                if (empty) empty.remove();
                const card = document.createElement('div');
                card.className = 'glass-card rounded-2xl p-4 space-y-1.5';
                const head = document.createElement('div');
                head.className = 'flex items-center justify-between gap-2';
                const name = document.createElement('span');
                name.className = 'font-semibold text-sm text-castle-900 truncate';
                name.textContent = data.doa.nama || 'Tamu Undangan';
                const badge = document.createElement('span');
                badge.className = 'shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-semibold ' + badgeCls;
                badge.textContent = stLabel;
                head.append(name, badge);
                const msg = document.createElement('p');
                msg.className = 'text-xs text-ink/80 leading-relaxed';
                msg.textContent = data.doa.ucapan || '';
                const time = document.createElement('p');
                time.className = 'text-[10px] text-ink/45';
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

      // Kupu-Kupu 3D Terbang
      const butterflyStage = document.getElementById('butterflyStage');
      const butterflyPalettes = [
        { top: '#8DC4F0', bottom: '#C8E4FB', accent: '#4B6B8A' },
        { top: '#F0B6C8', bottom: '#FCE0E9', accent: '#B85D78' },
        { top: '#F3D68C', bottom: '#FFF1C8', accent: '#B3822B' },
        { top: '#C7B8EE', bottom: '#EAE3FC', accent: '#7661AD' }
      ];
      let butterfliesEnabled = true;
      const butterflies = [];

      function createButterflySVG(side, pal) {
        if (side === 'left') {
          return `<svg viewBox="0 0 24 40" class="w-full h-full overflow-visible">
            <path d="M23 19 C15 4, 1 3, 2 15 C3 22, 13 22, 23 21 Z" fill="${pal.top}" stroke="${pal.accent}" stroke-width="0.9"/>
            <path d="M23 21 C14 22, 4 28, 7 35 C11 40, 20 33, 23 23 Z" fill="${pal.bottom}" stroke="${pal.accent}" stroke-width="0.9"/>
            <circle cx="10" cy="13" r="1.8" fill="#ffffff" opacity="0.78"/>
            <circle cx="13" cy="29" r="1.3" fill="#ffffff" opacity="0.7"/>
          </svg>`;
        }
        return `<svg viewBox="0 0 24 40" class="w-full h-full overflow-visible">
          <path d="M1 19 C9 4, 23 3, 22 15 C21 22, 11 22, 1 21 Z" fill="${pal.top}" stroke="${pal.accent}" stroke-width="0.9"/>
          <path d="M1 21 C10 22, 20 28, 17 35 C13 40, 4 33, 1 23 Z" fill="${pal.bottom}" stroke="${pal.accent}" stroke-width="0.9"/>
          <circle cx="14" cy="13" r="1.8" fill="#ffffff" opacity="0.78"/>
          <circle cx="11" cy="29" r="1.3" fill="#ffffff" opacity="0.7"/>
        </svg>`;
      }

      if (butterflyStage) {
        const count = 7;
        for (let i = 0; i < count; i++) {
          const pal = butterflyPalettes[i % butterflyPalettes.length];
          const depth = 0.58 + (i / (count - 1)) * 0.72;
          const el = document.createElement('div');
          el.className = 'butterfly';
          el.style.setProperty('--flap-speed', (0.24 + Math.random() * 0.16).toFixed(2) + 's');
          el.innerHTML = `
            <div class="butterfly-body-wrap">
              <div class="bf-wing bf-wing-left">${createButterflySVG('left', pal)}</div>
              <div class="bf-body"></div>
              <div class="bf-wing bf-wing-right">${createButterflySVG('right', pal)}</div>
            </div>
          `;
          butterflyStage.appendChild(el);
          butterflies.push({
            el, depth, phase: Math.random() * Math.PI * 2,
            freqX: 0.24 + Math.random() * 0.22, freqY: 0.31 + Math.random() * 0.25,
            baseX: 0.15 + Math.random() * 0.7, baseY: 0.14 + Math.random() * 0.68,
            ampX: 0.18 + Math.random() * 0.22, ampY: 0.12 + Math.random() * 0.18,
            prevX: 0, prevY: 0, burst: 0
          });
        }
      }

      const btnButterflyToggle = document.getElementById('btnButterflyToggle');
      if (btnButterflyToggle && butterflyStage) {
        btnButterflyToggle.addEventListener('click', () => {
          butterfliesEnabled = !butterfliesEnabled;
          butterflyStage.style.opacity = butterfliesEnabled ? '1' : '0';
          showToast(butterfliesEnabled ? 'Kupu-kupu terbang aktif' : 'Kupu-kupu disembunyikan');
        });
      }

      // Engine Gerak 3D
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
          if (mode === 'calm') { el.style.transform = ''; continue; }
          const depth = parseFloat(el.getAttribute('data-scroll-depth')) || 0;
          const parent = el.parentElement;
          const rect = parent ? parent.getBoundingClientRect() : el.getBoundingClientRect();
          const centerOffset = (rect.top + rect.height * 0.5 - vh * 0.5) / vh;
          const clamped = Math.max(-1.4, Math.min(1.4, centerOffset));
          const translateY = (clamped * depth * -112).toFixed(2);
          const scale = (1 + Math.abs(depth) * 0.08 * (1 - Math.min(1, Math.abs(clamped)))).toFixed(3);
          const rotX = (clamped * depth * 12).toFixed(2);
          el.style.transform = `perspective(900px) translate3d(0, ${translateY}px, 0) rotateX(${rotX}deg) scale(${scale})`;
        }
      }

      function animateButterflies(t) {
        if (!butterfliesEnabled || !butterflyStage) return;
        const w = butterflyStage.clientWidth || 420;
        const h = butterflyStage.clientHeight || 760;
        for (let i = 0; i < butterflies.length; i++) {
          const b = butterflies[i];
          b.burst = Math.max(0, b.burst - 0.014);
          const tt = t * (1 + b.burst * 2.2) + b.phase;
          const nx = b.baseX + Math.sin(tt * b.freqX) * b.ampX + Math.cos(tt * b.freqX * 1.7) * 0.06;
          const ny = b.baseY + Math.cos(tt * b.freqY) * b.ampY + Math.sin(tt * b.freqY * 2.1) * 0.05 - b.burst * 0.14;
          const x = nx * w + motionState.currX * b.depth * 26;
          const y = ny * h + motionState.currY * b.depth * 18;
          const dx = x - b.prevX;
          const dy = y - b.prevY;
          b.prevX = x;
          b.prevY = y;
          const angleDeg = (Math.atan2(dy, dx) * 180 / Math.PI) + 90;
          const pitchDeg = (22 + Math.sin(tt * 2.2) * 14).toFixed(1);
          const scale = (b.depth * (0.95 + Math.sin(tt * 1.4) * 0.08)).toFixed(2);
          b.el.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0) rotateZ(${angleDeg.toFixed(1)}deg) rotateX(${pitchDeg}deg) scale(${scale})`;
        }
      }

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

        rootStyle.setProperty('--tilt-x', (motionState.currX * 7.8).toFixed(2) + 'deg');
        rootStyle.setProperty('--tilt-y', (-motionState.currY * 6.2).toFixed(2) + 'deg');
        rootStyle.setProperty('--shift-x', (motionState.currX * 24).toFixed(2) + 'px');
        rootStyle.setProperty('--shift-y', (motionState.currY * 18).toFixed(2) + 'px');

        updateScrollOpticalDepth();
        animateButterflies(t);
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

      // Canvas Kelopak & Debu Peri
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
          const isSparkle = i % 2 === 0;
          const depth = 0.4 + Math.random() * 0.9;
          petals.push({
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height,
            size: isSparkle ? (1.4 + Math.random() * 2.4) * depth : (4.2 + Math.random() * 4.4) * depth,
            speedY: (0.25 + Math.random() * 0.52) * depth,
            speedX: (Math.random() - 0.5) * 0.45,
            rot: Math.random() * Math.PI * 2,
            rotSpeed: (Math.random() - 0.5) * 0.024,
            wobble: Math.random() * Math.PI * 2,
            depth,
            isSparkle,
            alpha: isSparkle ? 0.55 + Math.random() * 0.4 : 0.38 + Math.random() * 0.35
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
              const grad = ctx.createRadialGradient(0, 0, 0, 0, 0, p.size * 2.4);
              grad.addColorStop(0, 'rgba(255, 248, 215, 1)');
              grad.addColorStop(1, 'rgba(217, 182, 108, 0)');
              ctx.fillStyle = grad;
              ctx.beginPath();
              ctx.arc(0, 0, p.size * 2.4, 0, Math.PI * 2);
              ctx.fill();
            } else {
              ctx.fillStyle = i % 3 === 0 ? '#C8E2FA' : '#F4C5D3';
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
          butterflies.forEach((b) => { b.burst = 1.0; });
          window.musicPlayer?.play();
          document.body.classList.remove('locked');

          setTimeout(() => berandaEl.classList.add('stage-opened'), 220);
          setTimeout(() => {
            gateOverlay.classList.add('opened');
            floatingControls?.classList.remove('opacity-0', 'pointer-events-none');
            bottomNav?.classList.remove('opacity-0', 'pointer-events-none');
          }, 900);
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
              link.classList.toggle('text-castle-800', active);
              link.classList.toggle('bg-castle-100/80', active);
              link.classList.toggle('text-ink/60', !active);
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
