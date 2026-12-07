<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title>Undangan Pernikahan 3D Kastil &amp; Taman Bunga — Clarissa &amp; Adrian</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />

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
            script: ['"Great Vibes"', '"Cormorant Garamond"', 'Georgia', 'serif'],
            sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif']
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
      font-family: 'Plus Jakarta Sans', sans-serif;
      overflow-x: hidden;
    }

    body.locked {
      overflow: hidden;
      height: 100vh;
    }

    /* Ambient desktop backdrop */
    .desktop-ambient {
      position: fixed;
      inset: 0;
      background-image: url("{{ asset('tema/kastil-3d/images/bg-castle.webp') }}");
      background-size: cover;
      background-position: center;
      filter: blur(22px) brightness(0.42) saturate(1.15);
      transform: scale(1.12);
      z-index: 0;
      pointer-events: none;
    }

    /* Main mobile-first invitation frame */
    .invitation-shell {
      position: relative;
      z-index: 10;
      width: 100%;
      max-width: 448px;
      min-height: 100vh;
      margin: 0 auto;
      background: #F8FAFC;
      box-shadow: 0 28px 85px rgba(8, 16, 28, 0.6), 0 0 0 1px rgba(217, 182, 108, 0.3);
      overflow-x: hidden;
    }

    /* =========================================================
       2.5D PERSPECTIVE STAGE (KASTIL + GERBANG + FOTO + BUNGA)
       ========================================================= */
    .stage-3d {
      perspective: 1150px;
      perspective-origin: 50% 50%;
      overflow: hidden;
      position: relative;
    }

    .scene-3d {
      position: relative;
      width: 100%;
      height: 100%;
      transform-style: preserve-3d;
      transform: rotateX(var(--tilt-y)) rotateY(var(--tilt-x));
      transition: transform 0.14s ease-out;
      will-change: transform;
    }

    /* Layer 0: Kastil Dongeng (Paling Jauh) */
    .layer-castle-bg {
      position: absolute;
      inset: -10%;
      transform: translate3d(calc(var(--shift-x) * -0.45), calc(var(--shift-y) * -0.45), -115px) scale(1.22);
      will-change: transform;
    }

    /* Layer 1: Cahaya Peri & Langit Emas */
    .layer-rays {
      position: absolute;
      inset: -15%;
      background: radial-gradient(circle at 52% 20%, rgba(255, 245, 210, 0.62) 0%, rgba(214, 232, 255, 0.24) 40%, transparent 72%);
      transform: translate3d(calc(var(--shift-x) * -0.2), calc(var(--shift-y) * -0.2), -55px);
      mix-blend-mode: screen;
      pointer-events: none;
      animation: pulseGlow 5.5s ease-in-out infinite;
    }

    /* Layer 2: Foto Pengantin Realistis dalam Bingkai Kubah Kastil */
    .layer-couple-frame {
      position: absolute;
      left: 50%;
      top: 52%;
      width: 60%;
      max-width: 256px;
      transform: translate3d(calc(-50% + var(--shift-x) * 0.28), calc(-50% + var(--shift-y) * 0.22), 20px);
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
      animation: floatGentle 6s ease-in-out infinite;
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

    /* Layer 3: Gerbang Batu & Emas Kastil Berbunga (Depan Foto) */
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
    }

    /* Layer 4: Taman Bunga Depan Bergoyang Pelan (3 lapisan goyangan berbeda) */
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
    }

    /* Animasi Bunga Bergoyang Pelan (Organik tertiup angin taman) */
    .sway-slow {
      transform-origin: bottom center;
      animation: swayBreezeSlow 6.8s ease-in-out infinite;
    }

    .sway-mid {
      transform-origin: bottom center;
      animation: swayBreezeMid 8.2s ease-in-out infinite;
    }

    .sway-reverse {
      transform-origin: bottom center;
      animation: swayBreezeReverse 7.4s ease-in-out infinite;
    }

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

    /* =========================================================
       KUPU-KUPU 3D BERGERAK & TERBANG (ARTICULATED WINGS)
       ========================================================= */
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

    /* =========================================================
       SENI TIMBUL 3D SAAT COVER DIBUKA (POP-UP DIORAMA)
       ========================================================= */
    .hero-pop {
      opacity: 0;
      transition-property: transform, opacity, filter;
      transition-timing-function: cubic-bezier(0.22, 1.16, 0.36, 1);
      will-change: transform, opacity;
    }

    .hero-pop-bg {
      transform: scale(1.4) translateY(26px);
      filter: blur(5px);
      transition-duration: 1.25s;
      transition-delay: 0.05s;
    }

    .hero-pop-photo {
      transform-origin: 50% 95%;
      transform: perspective(1000px) rotateX(56deg) translateY(88px) scale(0.66);
      transition-duration: 1.15s;
      transition-delay: 0.28s;
    }

    .hero-pop-arch {
      transform-origin: 50% 85%;
      transform: perspective(1000px) rotateX(40deg) translateY(58px) scale(1.26);
      transition-duration: 1.15s;
      transition-delay: 0.48s;
    }

    .hero-pop-flora-back {
      transform-origin: 50% 100%;
      transform: perspective(900px) rotateX(68deg) translateY(85px) scale(0.84);
      transition-duration: 1.05s;
      transition-delay: 0.58s;
    }

    .hero-pop-flora-front {
      transform-origin: 50% 100%;
      transform: perspective(900px) rotateX(74deg) translateY(96px) scale(0.84);
      transition-duration: 1.15s;
      transition-delay: 0.68s;
    }

    .hero-pop-flora-top {
      transform-origin: 50% 0%;
      transform: perspective(900px) rotateX(-68deg) translateY(-76px) scale(0.86);
      transition-duration: 1.1s;
      transition-delay: 0.56s;
    }

    .hero-pop-title {
      transform: perspective(900px) translateY(-36px) scale(0.88);
      transition-duration: 0.95s;
      transition-delay: 0.8s;
    }

    .hero-pop-card {
      transform-origin: 50% 100%;
      transform: perspective(900px) rotateX(44deg) translateY(60px) scale(0.84);
      transition-duration: 1.05s;
      transition-delay: 0.94s;
    }

    #beranda.stage-opened .hero-pop {
      opacity: 1;
      transform: none;
      filter: blur(0px);
    }

    /* =========================================================
       3D OPENING GATE DOORS (SAMPUL KASTIL)
       ========================================================= */
    .gate-overlay {
      position: fixed;
      inset: 0;
      z-index: 60;
      display: flex;
      justify-content: center;
      pointer-events: auto;
      transition: opacity 0.9s ease, visibility 0.9s ease;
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
      perspective: 1400px;
      overflow: hidden;
      background: #F8FAFC;
    }

    .gate-door-left,
    .gate-door-right {
      position: absolute;
      top: 0;
      bottom: 0;
      width: 50.5%;
      background: linear-gradient(180deg, rgba(248, 250, 252, 0.58) 0%, rgba(238, 243, 248, 0.18) 48%, rgba(248, 250, 252, 0.68) 100%);
      backdrop-filter: blur(1.5px);
      border-top: 2px solid rgba(198, 155, 75, 0.55);
      border-bottom: 2px solid rgba(198, 155, 75, 0.55);
      transition: transform 1.2s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.95s ease;
      z-index: 15;
      backface-visibility: hidden;
    }

    .gate-door-left {
      left: 0;
      transform-origin: left center;
      border-right: 1px solid rgba(198, 155, 75, 0.55);
      box-shadow: inset -12px 0 30px rgba(75, 107, 138, 0.14);
    }

    .gate-door-right {
      right: 0;
      transform-origin: right center;
      border-left: 1px solid rgba(198, 155, 75, 0.55);
      box-shadow: inset 12px 0 30px rgba(75, 107, 138, 0.14);
    }

    .gate-overlay.opening .gate-door-left {
      transform: rotateY(-114deg);
      opacity: 0.15;
    }

    .gate-overlay.opening .gate-door-right {
      transform: rotateY(114deg);
      opacity: 0.15;
    }

    .gate-content {
      position: relative;
      z-index: 30;
      transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.65s ease;
    }

    .gate-overlay.opening .gate-content {
      transform: scale(1.2) translateZ(90px);
      opacity: 0;
    }

    /* =========================================================
       SCROLL-TRIGGERED 3D POP-UP & OPTICAL DEPTH
       ========================================================= */
    .depth-section {
      perspective: 1150px;
      transform-style: preserve-3d;
    }

    .reveal-3d {
      opacity: 0;
      transform-origin: 50% 100%;
      transform: perspective(1000px) translateY(58px) rotateX(44deg) scale(0.88);
      transition:
        opacity 0.85s cubic-bezier(0.22, 1.12, 0.36, 1),
        transform 0.95s cubic-bezier(0.22, 1.15, 0.36, 1);
      will-change: transform, opacity;
    }

    .reveal-3d.is-visible {
      opacity: 1;
      transform: perspective(1000px) translateY(0) rotateX(0deg) scale(1);
    }

    .reveal-3d .pop-photo {
      opacity: 0;
      transform: perspective(800px) translateY(28px) rotateX(34deg) scale(0.82);
      transition:
        opacity 0.8s cubic-bezier(0.22, 1.18, 0.36, 1) 0.18s,
        transform 0.95s cubic-bezier(0.22, 1.2, 0.36, 1) 0.18s;
    }

    .reveal-3d.is-visible .pop-photo {
      opacity: 1;
      transform: perspective(800px) translateY(0) rotateX(0deg) scale(1);
    }

    .reveal-3d .pop-badge {
      opacity: 0;
      transform: translateY(18px) scale(0.76);
      transition:
        opacity 0.75s cubic-bezier(0.22, 1.2, 0.36, 1) 0.32s,
        transform 0.85s cubic-bezier(0.22, 1.22, 0.36, 1) 0.32s;
    }

    .reveal-3d.is-visible .pop-badge {
      opacity: 1;
      transform: translateY(0) scale(1);
    }

    .reveal-3d .pop-flora {
      opacity: 0;
      transform-origin: bottom center;
      transform: perspective(800px) rotateX(55deg) translateY(34px) scale(0.75);
      transition:
        opacity 0.9s cubic-bezier(0.22, 1.15, 0.36, 1) 0.28s,
        transform 1.05s cubic-bezier(0.22, 1.18, 0.36, 1) 0.28s;
    }

    .reveal-3d.is-visible .pop-flora {
      opacity: 1;
      transform: perspective(800px) rotateX(0deg) translateY(0) scale(1);
    }

    .scroll-depth {
      will-change: transform;
      transition: transform 0.08s linear;
    }

    .card-3d {
      transform-style: preserve-3d;
      transition: transform 0.22s ease-out, box-shadow 0.22s ease-out;
      will-change: transform;
    }

    .card-3d-inner {
      transform: translateZ(26px);
    }

    @keyframes floatGentle {
      0%, 100% { transform: translateY(0px) scale(1); }
      50% { transform: translateY(-6px) scale(1.01); }
    }

    @keyframes pulseGlow {
      0%, 100% { opacity: 0.72; }
      50% { opacity: 1; }
    }

    @keyframes shimmerBtn {
      0% { background-position: -200% center; }
      100% { background-position: 200% center; }
    }

    .btn-royal-shimmer {
      background: linear-gradient(110deg, #3B5978 0%, #587B9D 38%, #D9B66C 50%, #4B6B8A 62%, #2E455C 100%);
      background-size: 230% auto;
      animation: shimmerBtn 4.6s linear infinite;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.84);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(198, 155, 75, 0.36);
      box-shadow: 0 16px 38px rgba(29, 45, 62, 0.11), 0 2px 6px rgba(198, 155, 75, 0.1);
    }

    .ornament-divider {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .ornament-divider::before,
    .ornament-divider::after {
      content: '';
      height: 1px;
      width: 48px;
      background: linear-gradient(90deg, transparent, #C69B4B, transparent);
    }

    @keyframes spinSlow {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    .spin-slow {
      animation: spinSlow 6s linear infinite;
    }

    ::-webkit-scrollbar {
      width: 5px;
    }
    ::-webkit-scrollbar-track {
      background: #EEF3F8;
    }
    ::-webkit-scrollbar-thumb {
      background: #7B9BB8;
      border-radius: 99px;
    }
  </style>
</head>
<body class="locked antialiased selection:bg-gold-300/40 selection:text-ink">
  <!-- Ambient Desktop Backdrop -->
  <div class="desktop-ambient" aria-hidden="true"></div>

  <!-- Layer Kupu-Kupu 3D Terbang di Atas Seluruh Taman & Kastil -->
  <div id="butterflyStage" class="butterfly-stage" aria-hidden="true"></div>

  <!-- =========================================================
       SAMPUL / COVER UNDANGAN KASTIL DENGAN EFEK PINTU 3D
       ========================================================= -->
  <div id="gateOverlay" class="gate-overlay" role="dialog" aria-modal="true" aria-label="Sampul Undangan Kastil">
    <div class="gate-container stage-3d flex flex-col items-center justify-between py-10 px-6 text-center">
      <!-- Lapisan 2.5D Kastil & Taman Bunga di Sampul -->
      <div class="scene-3d absolute inset-0 pointer-events-none z-10">
        <div class="layer-castle-bg">
          <img src="{{ asset('tema/kastil-3d/images/bg-castle.webp') }}" alt="Kastil Dongeng dan Taman Bunga" class="w-full h-full object-cover" />
        </div>
        <div class="layer-rays"></div>
        <div class="layer-arch">
          <img src="{{ asset('tema/kastil-3d/images/arch-castle.webp') }}" alt="Gerbang Kastil Berbunga" class="w-full h-auto" />
        </div>
        <div class="layer-fg-garden-front">
          <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="Taman Bunga Bergoyang" class="w-full h-auto sway-slow" />
        </div>
      </div>

      <!-- Daun Pintu Istana 3D Kiri & Kanan -->
      <div class="gate-door-left flex items-center justify-end pr-2">
        <div class="w-[88%] h-[92%] border border-gold-500/45 rounded-l-3xl"></div>
      </div>
      <div class="gate-door-right flex items-center justify-start pl-2">
        <div class="w-[88%] h-[92%] border border-gold-500/45 rounded-r-3xl"></div>
      </div>

      <!-- Konten Sampul -->
      <div class="gate-content flex flex-col items-center justify-between h-full w-full py-4">
        <div class="space-y-1.5 mt-4">
          <span class="inline-block px-3.5 py-1 rounded-full bg-white/85 border border-gold-500/45 text-[11px] uppercase tracking-[0.26em] text-castle-800 font-semibold shadow-sm">
            Royal Garden Wedding
          </span>
          <h1 class="font-script italic text-5xl sm:text-6xl text-castle-900 drop-shadow-[0_2px_14px_rgba(255,255,255,0.96)] pt-2 leading-tight">
            Clarissa &amp; Adrian
          </h1>
          <p class="font-serif text-base tracking-[0.22em] text-castle-800 uppercase font-semibold drop-shadow-[0_1px_8px_rgba(255,255,255,0.95)]">
            27 &bull; Desember &bull; 2026
          </p>
        </div>

        <!-- Medallion Mahkota & Inisial 3D -->
        <div class="my-auto relative">
          <div class="w-36 h-36 rounded-full bg-white/90 border-2 border-gold-400 shadow-2xl flex flex-col items-center justify-center relative">
            <div class="absolute inset-1.5 rounded-full border border-dashed border-gold-500/60"></div>
            <i data-lucide="crown" class="w-4 h-4 text-gold-600 mb-0.5"></i>
            <span class="font-serif italic text-4xl text-castle-900 tracking-wider leading-none">C &amp; A</span>
            <span class="text-[9px] tracking-[0.24em] uppercase text-rosefair-700 mt-1 font-semibold">Castle 3D</span>
          </div>
        </div>

        <!-- Kartu Nama Tamu (?to=Nama Tamu) & Tombol Buka -->
        <div class="w-full max-w-xs space-y-4 mb-4">
          <div class="glass-card rounded-2xl px-5 py-4">
            <p class="text-[11px] uppercase tracking-[0.2em] text-castle-600">Kepada Yth. Bapak/Ibu/Saudara/i</p>
            <p id="coverGuestName" class="font-serif text-2xl font-semibold text-castle-900 mt-1 truncate">
              Nama Tamu
            </p>
            <p class="text-[11px] text-ink/60 mt-0.5">Di Tempat</p>
          </div>

          <button id="btnOpenInvitation" type="button" class="btn-royal-shimmer w-full py-3.5 px-6 rounded-full text-white font-medium text-sm tracking-wider uppercase shadow-lg shadow-castle-800/35 hover:brightness-110 active:scale-95 transition flex items-center justify-center gap-2.5">
            <i data-lucide="mail-open" class="w-4 h-4"></i>
            <span>Buka Undangan</span>
          </button>

          <p class="text-[11px] text-castle-900 bg-white/75 backdrop-blur-sm rounded-full py-1 px-3 inline-flex items-center justify-center gap-1.5">
            <i data-lucide="sparkles" class="w-3.5 h-3.5 text-gold-600"></i>
            <span>Kastil 3D, bunga bergoyang &amp; kupu-kupu terbang</span>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- =========================================================
       KONTEN UTAMA UNDANGAN KASTIL & TAMAN BUNGA
       ========================================================= -->
  <main class="invitation-shell pb-24">
    <!-- Canvas Kelopak Mawar & Debu Peri -->
    <canvas id="petalCanvas" class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-[448px] h-full pointer-events-none z-40"></canvas>

    <!-- Floating Controls Top Right -->
    <div id="floatingControls" class="fixed top-4 right-4 sm:right-[max(1rem,calc(50%-212px))] z-50 flex flex-col gap-2 opacity-0 pointer-events-none transition-opacity duration-700">
      <button id="btnMusic" type="button" title="Putar / Jeda Musik" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-castle-800 hover:bg-white active:scale-95 transition">
        <i id="iconMusic" data-lucide="music" class="w-4 h-4"></i>
      </button>
    </div>

    <!-- =======================================================
         SECTION 1: HERO DIORAMA 3D KASTIL & TAMAN BUNGA
         ======================================================= -->
    <section id="beranda" class="stage-3d min-h-[100svh] flex flex-col justify-between relative">
      <div class="scene-3d absolute inset-0">
        <!-- Layer 0: Kastil Dongeng (Paling Jauh) -->
        <div class="layer-castle-bg">
          <div class="w-full h-full hero-pop hero-pop-bg">
            <img src="{{ asset('tema/kastil-3d/images/bg-castle.webp') }}" alt="Kastil dan Taman Bunga" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-b from-cloud/55 via-transparent to-cloud"></div>
          </div>
        </div>

        <!-- Layer 1: Sinar Peri & Bokeh -->
        <div class="layer-rays"></div>

        <!-- Layer 2: Foto Pengantin Asli (Background Taman Istana Asli) dalam Bingkai Kubah Emas -->
        <div class="layer-couple-frame">
          <div class="hero-pop hero-pop-photo">
            <div class="castle-photo-card">
              <div class="castle-photo-inner">
                <img src="{{ asset('tema/kastil-3d/images/couple-hero.webp') }}" alt="Foto Pengantin Clarissa dan Adrian" class="w-full h-full object-cover object-top" />
              </div>
            </div>
          </div>
        </div>

        <!-- Layer 3: Gerbang Batu & Emas Kastil Berbunga -->
        <div class="layer-arch">
          <div class="hero-pop hero-pop-arch">
            <img src="{{ asset('tema/kastil-3d/images/arch-castle.webp') }}" alt="Gerbang Kastil Berbunga" class="w-full h-auto" />
          </div>
        </div>

        <!-- Layer 4a: Bunga Atas Bergoyang Pelan -->
        <div class="layer-fg-top">
          <div class="hero-pop hero-pop-flora-top">
            <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="Bunga Atas Bergoyang" class="w-full h-auto sway-reverse" />
          </div>
        </div>

        <!-- Layer 4b: Taman Bunga Lapisan Tengah-Depan Bergoyang -->
        <div class="layer-fg-garden-back">
          <div class="hero-pop hero-pop-flora-back">
            <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="Taman Bunga Lapisan Belakang" class="w-full h-auto sway-mid scale-x-[-1]" />
          </div>
        </div>

        <!-- Layer 4c: Taman Bunga Lapisan Paling Depan Bergoyang Pelan -->
        <div class="layer-fg-garden-front">
          <div class="hero-pop hero-pop-flora-front">
            <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="Taman Bunga Depan Bergoyang" class="w-full h-auto sway-slow" />
          </div>
        </div>
      </div>

      <!-- Overlay Teks Hero (Atas) -->
      <div class="relative z-20 pt-12 px-6 text-center hero-pop hero-pop-title">
        <p class="text-[11px] uppercase tracking-[0.28em] text-castle-800 font-semibold drop-shadow-sm">
          The Royal Wedding Of
        </p>
        <h2 class="font-script italic text-[50px] leading-tight text-castle-900 drop-shadow-[0_2px_14px_rgba(255,255,255,0.98)]">
          Clarissa &amp; Adrian
        </h2>
        <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-white/85 backdrop-blur-sm border border-gold-400/55 text-xs font-serif tracking-[0.2em] text-castle-900 uppercase shadow-sm">
          <span>Minggu, 27 Desember 2026</span>
        </div>
      </div>

      <!-- Overlay Countdown & Scroll Cue (Bawah) -->
      <div class="relative z-20 px-5 pb-10 mt-auto hero-pop hero-pop-card">
        <div class="glass-card rounded-2xl p-4 text-center">
          <p class="text-[10px] uppercase tracking-[0.24em] text-castle-600 mb-2.5 font-medium">Menuju Hari Bahagia</p>
          <div class="grid grid-cols-4 gap-2" id="countdownGrid">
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

          <div class="mt-3 flex items-center justify-center gap-2">
            <button id="btnSaveCalendar" type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-castle-800 text-white text-xs font-medium hover:bg-castle-900 active:scale-95 transition">
              <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i>
              <span>Simpan ke Kalender</span>
            </button>
          </div>
        </div>

        <p class="text-[10px] uppercase tracking-[0.24em] text-castle-900/80 text-center mt-3 flex items-center justify-center gap-1 animate-bounce">
          <i data-lucide="chevrons-down" class="w-3.5 h-3.5 text-gold-700"></i>
          <span>Gulir ke Bawah untuk Efek 3D</span>
        </p>
      </div>
    </section>

    <!-- =======================================================
         SECTION 2: QUOTE CINTA DONGENG (SCROLL OPTICAL 3D)
         ======================================================= -->
    <section class="depth-section relative px-6 py-14 text-center bg-gradient-to-b from-cloud via-mist/70 to-cloud overflow-hidden">
      <img src="{{ asset('tema/kastil-3d/images/arch-castle.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.22" class="scroll-depth pointer-events-none select-none absolute -top-10 left-1/2 -translate-x-1/2 w-80 opacity-20" />

      <div class="reveal-3d glass-card rounded-3xl p-6 relative z-10">
        <div class="ornament-divider mb-3 pop-badge">
          <i data-lucide="crown" class="w-4 h-4 text-gold-600"></i>
        </div>
        <p class="font-serif italic text-base leading-relaxed text-ink/90">
          &ldquo;Cinta sejati bukanlah kisah dongeng yang hanya ada di dalam buku, melainkan janji tulus untuk saling menjaga dan bertumbuh bersama di setiap musim kehidupan.&rdquo;
        </p>
        <p class="mt-3 text-xs font-semibold tracking-[0.2em] uppercase text-castle-600 pop-badge">
          Clarissa &amp; Adrian
        </p>
      </div>

      <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.34" class="scroll-depth pointer-events-none select-none absolute -bottom-8 -left-16 w-64 opacity-50 z-20 sway-slow" />
    </section>

    <!-- =======================================================
         SECTION 3: MEMPELAI (FOTO ASLI + BUNGA BERGOYANG 3D)
         ======================================================= -->
    <section id="mempelai" class="depth-section relative px-6 py-14 overflow-hidden">
      <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.42" class="scroll-depth pointer-events-none select-none absolute top-4 -right-24 w-64 opacity-45 -rotate-12 z-20 sway-mid" />
      <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.18" class="scroll-depth pointer-events-none select-none absolute bottom-10 -left-24 w-72 opacity-30 rotate-12 z-0 sway-slow" />

      <div class="text-center reveal-3d mb-9 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-rosefair-700 font-semibold">Dengan Penuh Syukur</p>
        <h3 class="font-serif text-3xl font-semibold text-castle-900 mt-1">Mempelai Berbahagia</h3>
        <p class="text-xs text-ink/75 mt-2 leading-relaxed max-w-xs mx-auto">
          Dengan memohon rahmat dan berkat Tuhan Yang Maha Esa, kami mengundang Bapak/Ibu/Saudara/i untuk merayakan hari bahagia kami:
        </p>
      </div>

      <div class="space-y-8 relative z-10">
        <!-- Mempelai Wanita -->
        <article class="reveal-3d card-3d glass-card rounded-3xl p-6 pb-8 text-center relative" data-tilt-card>
          <div class="card-3d-inner">
            <div class="pop-photo relative w-44 h-52 mx-auto mb-5">
              <div class="w-full h-full rounded-t-[90px] rounded-b-2xl p-1.5 bg-gradient-to-tr from-rosefair-500 via-gold-300 to-castle-400 shadow-xl">
                <div class="w-full h-full rounded-t-[84px] rounded-b-xl overflow-hidden bg-mist">
                  <img src="{{ asset('tema/kastil-3d/images/bride.webp') }}" alt="Foto Clarissa Aurelia" class="w-full h-full object-cover object-top" />
                </div>
              </div>
              <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" class="pop-flora sway-slow pointer-events-none select-none absolute -bottom-4 -left-6 w-56 max-w-none drop-shadow-md" />
            </div>

            <span class="pop-badge inline-block px-3 py-0.5 rounded-full bg-rosefair-100 text-[10px] uppercase tracking-[0.24em] text-rosefair-700 font-semibold">Mempelai Wanita</span>
            <h4 class="font-script italic text-4xl text-castle-900 mt-1.5">Clarissa Aurelia</h4>
            <p class="font-serif text-lg font-semibold text-castle-800">Clarissa Aurelia Putri, S.Ars.</p>
            <p class="text-xs text-ink/70 mt-2 leading-relaxed">
              Putri pertama dari Bapak Gunawan Halim<br />&amp; Ibu Melati Kusuma
            </p>
          </div>
        </article>

        <div class="flex items-center justify-center reveal-3d">
          <span class="font-script italic text-5xl text-gold-600 drop-shadow-sm">&amp;</span>
        </div>

        <!-- Mempelai Pria -->
        <article class="reveal-3d card-3d glass-card rounded-3xl p-6 pb-8 text-center relative" data-tilt-card>
          <div class="card-3d-inner">
            <div class="pop-photo relative w-44 h-52 mx-auto mb-5">
              <div class="w-full h-full rounded-t-[90px] rounded-b-2xl p-1.5 bg-gradient-to-tr from-castle-600 via-gold-400 to-castle-100 shadow-xl">
                <div class="w-full h-full rounded-t-[84px] rounded-b-xl overflow-hidden bg-mist">
                  <img src="{{ asset('tema/kastil-3d/images/groom.webp') }}" alt="Foto Adrian Mahendra" class="w-full h-full object-cover object-top" />
                </div>
              </div>
              <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" class="pop-flora sway-mid pointer-events-none select-none absolute -bottom-4 -right-6 w-56 max-w-none scale-x-[-1] drop-shadow-md" />
            </div>

            <span class="pop-badge inline-block px-3 py-0.5 rounded-full bg-castle-100 text-[10px] uppercase tracking-[0.24em] text-castle-800 font-semibold">Mempelai Pria</span>
            <h4 class="font-script italic text-4xl text-castle-900 mt-1.5">Adrian Mahendra</h4>
            <p class="font-serif text-lg font-semibold text-castle-800">Adrian Mahendra Pratama, M.B.A.</p>
            <p class="text-xs text-ink/70 mt-2 leading-relaxed">
              Putra kedua dari Bapak Hendra Mahendra<br />&amp; Ibu Anggraini Lestari
            </p>
          </div>
        </article>
      </div>
    </section>

    <!-- =======================================================
         SECTION 4: RANGKAIAN ACARA (ROYAL GARDEN CEREMONY)
         ======================================================= -->
    <section id="acara" class="depth-section relative px-6 py-14 bg-mist/80 overflow-hidden">
      <img src="{{ asset('tema/kastil-3d/images/arch-castle.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.25" class="scroll-depth pointer-events-none select-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[112%] max-w-none opacity-25 z-0" />
      <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.45" class="scroll-depth pointer-events-none select-none absolute -bottom-6 left-0 w-full opacity-55 z-20 sway-slow" />

      <div class="text-center reveal-3d mb-8 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Save The Date</p>
        <h3 class="font-serif text-3xl font-semibold text-castle-900 mt-1">Rangkaian Acara</h3>
        <div class="ornament-divider mt-2">
          <i data-lucide="calendar-heart" class="w-4 h-4 text-gold-600"></i>
        </div>
      </div>

      <div class="space-y-6 relative z-10">
        <!-- Pemberkatan / Akad -->
        <div class="reveal-3d card-3d glass-card rounded-3xl p-6 text-center" data-tilt-card>
          <div class="card-3d-inner">
            <div class="pop-badge w-12 h-12 mx-auto rounded-2xl bg-castle-100 text-castle-800 flex items-center justify-center mb-3 shadow-sm">
              <i data-lucide="sparkles" class="w-5 h-5"></i>
            </div>
            <h4 class="font-serif text-2xl font-semibold text-castle-900">Holy Matrimony / Akad</h4>
            <p class="text-xs uppercase tracking-[0.2em] text-gold-700 font-semibold mt-1">Minggu, 27 Desember 2026</p>
            <div class="my-3 py-2.5 border-y border-gold-400/30 text-sm text-ink/85 flex items-center justify-center gap-2">
              <i data-lucide="clock" class="w-4 h-4 text-gold-600"></i>
              <span>09.00 WIB &mdash; 11.00 WIB</span>
            </div>
            <p class="text-sm font-medium text-castle-800">Glass Chapel &amp; Rose Garden</p>
            <p class="text-xs text-ink/70 mt-1">Château Royal Heritage Park, Medan</p>
          </div>
        </div>

        <!-- Resepsi -->
        <div class="reveal-3d card-3d glass-card rounded-3xl p-6 text-center" data-tilt-card>
          <div class="card-3d-inner">
            <div class="pop-badge w-12 h-12 mx-auto rounded-2xl bg-rosefair-100 text-rosefair-700 flex items-center justify-center mb-3 shadow-sm">
              <i data-lucide="crown" class="w-5 h-5"></i>
            </div>
            <h4 class="font-serif text-2xl font-semibold text-castle-900">Royal Garden Reception</h4>
            <p class="text-xs uppercase tracking-[0.2em] text-gold-700 font-semibold mt-1">Minggu, 27 Desember 2026</p>
            <div class="my-3 py-2.5 border-y border-gold-400/30 text-sm text-ink/85 flex items-center justify-center gap-2">
              <i data-lucide="clock" class="w-4 h-4 text-gold-600"></i>
              <span>18.00 WIB &mdash; 21.00 WIB</span>
            </div>
            <p class="text-sm font-medium text-castle-800">Grand Castle Ballroom</p>
            <p class="text-xs text-ink/70 mt-1">Château Royal Heritage Park, Medan</p>
            <div class="mt-4 flex flex-wrap justify-center gap-2 pop-badge">
              <span class="px-3 py-1 rounded-full bg-castle-100 text-castle-900 text-[11px] font-medium">
                Dresscode: Pastel Blue / Blush / Champagne
              </span>
            </div>
          </div>
        </div>

        <div class="reveal-3d text-center pt-1 pb-4">
          <button id="btnOpenMapModal" type="button" class="inline-flex items-center gap-2 px-6 py-3 rounded-full btn-royal-shimmer text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:brightness-110 active:scale-95 transition">
            <i data-lucide="map-pin" class="w-4 h-4"></i>
            <span>Petunjuk Arah Lokasi</span>
          </button>
        </div>
      </div>
    </section>

    <!-- =======================================================
         SECTION 5: KISAH CINTA (FAIRYTALE CHAPTERS)
         ======================================================= -->
    <section id="kisah" class="depth-section relative px-6 py-14 overflow-hidden">
      <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.38" class="scroll-depth pointer-events-none select-none absolute top-12 -left-24 w-60 opacity-40 rotate-45 z-20 sway-mid" />

      <div class="text-center reveal-3d mb-8 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-rosefair-700 font-semibold">Our Fairytale</p>
        <h3 class="font-serif text-3xl font-semibold text-castle-900 mt-1">Babak Kisah Cinta</h3>
      </div>

      <div class="relative pl-6 border-l-2 border-gold-400/50 space-y-6 z-10">
        <div class="reveal-3d relative glass-card rounded-2xl p-4">
          <span class="pop-badge absolute -left-[31px] top-4 w-4 h-4 rounded-full bg-castle-600 ring-4 ring-cloud"></span>
          <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-castle-600">Bab I &bull; 2022</span>
          <h4 class="font-serif text-xl font-semibold text-castle-900 mt-0.5">Pertemuan di Taman Kota</h4>
          <p class="text-xs text-ink/75 mt-1 leading-relaxed">
            Di bawah langit sore yang hangat, sebuah sapaan sederhana menjadi awal cerita indah yang tak pernah kami duga sebelumnya.
          </p>
        </div>

        <div class="reveal-3d relative glass-card rounded-2xl p-4">
          <span class="pop-badge absolute -left-[31px] top-4 w-4 h-4 rounded-full bg-rosefair-500 ring-4 ring-cloud"></span>
          <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-rosefair-700">Bab II &bull; 2024</span>
          <h4 class="font-serif text-xl font-semibold text-castle-900 mt-0.5">Tumbuh Bersama</h4>
          <p class="text-xs text-ink/75 mt-1 leading-relaxed">
            Menyusuri hari demi hari penuh tawa dan doa, kami belajar bahwa rumah terbaik adalah bersama orang yang tepat.
          </p>
        </div>

        <div class="reveal-3d relative glass-card rounded-2xl p-4">
          <span class="pop-badge absolute -left-[31px] top-4 w-4 h-4 rounded-full bg-gold-500 ring-4 ring-cloud"></span>
          <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-700">Bab III &bull; Desember 2026</span>
          <h4 class="font-serif text-xl font-semibold text-castle-900 mt-0.5">Janji Suci Selamanya</h4>
          <p class="text-xs text-ink/75 mt-1 leading-relaxed">
            Kini kami siap membuka lembaran baru untuk membangun istana kecil penuh kasih sayang dan kebahagiaan selamanya.
          </p>
        </div>
      </div>
    </section>

    <!-- =======================================================
         SECTION 6: AMPLOP DIGITAL (WEDDING GIFT)
         ======================================================= -->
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
        <div class="reveal-3d card-3d rounded-2xl p-5 bg-gradient-to-br from-[#1D2D3E] via-[#2E455C] to-[#1A2838] text-white shadow-xl relative overflow-hidden" data-tilt-card>
          <div class="card-3d-inner">
            <div class="flex items-center justify-between">
              <span class="text-xs uppercase tracking-[0.2em] text-gold-300 font-semibold">Bank BCA</span>
              <i data-lucide="credit-card" class="w-5 h-5 text-gold-300/80"></i>
            </div>
            <p class="font-mono text-lg tracking-[0.16em] mt-4 font-medium">5420 8891 3340</p>
            <p class="text-xs text-white/80 mt-1">a.n. Clarissa Aurelia Putri</p>
            <button type="button" data-copy="542088913340" data-label="Nomor rekening BCA" class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-gold-500/25 border border-gold-300/40 text-gold-300 text-xs hover:bg-gold-500/40 active:scale-95 transition">
              <i data-lucide="copy" class="w-3.5 h-3.5"></i>
              <span>Salin Nomor Rekening</span>
            </button>
          </div>
        </div>

        <div class="reveal-3d card-3d rounded-2xl p-5 bg-gradient-to-br from-[#7A4456] via-[#9B5468] to-[#693747] text-white shadow-xl relative overflow-hidden" data-tilt-card>
          <div class="card-3d-inner">
            <div class="flex items-center justify-between">
              <span class="text-xs uppercase tracking-[0.2em] text-white/90 font-semibold">Bank Mandiri</span>
              <i data-lucide="wallet" class="w-5 h-5 text-white/80"></i>
            </div>
            <p class="font-mono text-lg tracking-[0.16em] mt-4 font-medium">1050 0246 8135 7</p>
            <p class="text-xs text-white/85 mt-1">a.n. Adrian Mahendra Pratama</p>
            <button type="button" data-copy="1050024681357" data-label="Nomor rekening Mandiri" class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs hover:bg-white/25 active:scale-95 transition">
              <i data-lucide="copy" class="w-3.5 h-3.5"></i>
              <span>Salin Nomor Rekening</span>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- =======================================================
         SECTION 7: RSVP & BUKU UCAPAN
         ======================================================= -->
    <section id="rsvp" class="depth-section relative px-6 py-14 overflow-hidden">
      <div class="text-center reveal-3d mb-6">
        <p class="text-[11px] uppercase tracking-[0.26em] text-castle-600 font-semibold">Konfirmasi Kehadiran</p>
        <h3 class="font-serif text-3xl font-semibold text-castle-900 mt-1">RSVP &amp; Ucapan Doa</h3>
      </div>

      <div class="reveal-3d grid grid-cols-3 gap-2.5 mb-6 text-center">
        <div class="glass-card rounded-2xl py-3 px-2">
          <div id="statHadir" class="font-serif text-2xl font-bold text-castle-800">2</div>
          <div class="text-[10px] uppercase tracking-wider text-ink/65">Hadir</div>
        </div>
        <div class="glass-card rounded-2xl py-3 px-2">
          <div id="statRagu" class="font-serif text-2xl font-bold text-gold-700">1</div>
          <div class="text-[10px] uppercase tracking-wider text-ink/65">Ragu</div>
        </div>
        <div class="glass-card rounded-2xl py-3 px-2">
          <div id="statTidak" class="font-serif text-2xl font-bold text-rosefair-700">0</div>
          <div class="text-[10px] uppercase tracking-wider text-ink/65">Berhalangan</div>
        </div>
      </div>

      <form id="rsvpForm" class="reveal-3d glass-card rounded-3xl p-5 space-y-3.5 mb-6">
        <div>
          <label for="inputName" class="block text-xs font-medium text-ink/80 mb-1">Nama Lengkap</label>
          <input id="inputName" type="text" required placeholder="Masukkan nama Anda" class="w-full rounded-xl bg-cloud border border-gold-400/40 px-3.5 py-2.5 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-castle-400/50" />
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label for="inputStatus" class="block text-xs font-medium text-ink/80 mb-1">Kehadiran</label>
            <select id="inputStatus" class="w-full rounded-xl bg-cloud border border-gold-400/40 px-3.5 py-2.5 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-castle-400/50">
              <option value="Hadir">Hadir</option>
              <option value="Ragu">Masih Ragu</option>
              <option value="Berhalangan">Berhalangan</option>
            </select>
          </div>
          <div>
            <label for="inputCount" class="block text-xs font-medium text-ink/80 mb-1">Jumlah Tamu</label>
            <select id="inputCount" class="w-full rounded-xl bg-cloud border border-gold-400/40 px-3.5 py-2.5 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-castle-400/50">
              <option value="1">1 Orang</option>
              <option value="2">2 Orang</option>
              <option value="3">3 Orang</option>
              <option value="4">4 Orang</option>
            </select>
          </div>
        </div>

        <div>
          <label for="inputMessage" class="block text-xs font-medium text-ink/80 mb-1">Ucapan &amp; Doa</label>
          <textarea id="inputMessage" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..." class="w-full rounded-xl bg-cloud border border-gold-400/40 px-3.5 py-2.5 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-castle-400/50 resize-none"></textarea>
        </div>

        <button type="submit" class="btn-royal-shimmer w-full py-3 rounded-xl text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:brightness-110 active:scale-[0.98] transition flex items-center justify-center gap-2">
          <i data-lucide="send" class="w-3.5 h-3.5"></i>
          <span>Kirim Ucapan</span>
        </button>
      </form>

      <div id="wishesList" class="space-y-3 max-h-80 overflow-y-auto pr-1"></div>
    </section>

    <!-- =======================================================
         FOOTER PENUTUP DENGAN TAMAN BUNGA BERGOYANG
         ======================================================= -->
    <footer class="depth-section relative px-6 pt-8 pb-12 text-center overflow-hidden">
      <div class="reveal-3d space-y-2 relative z-10">
        <p class="text-xs text-ink/75 max-w-xs mx-auto leading-relaxed">
          Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.
        </p>
        <p class="font-script italic text-4xl text-castle-800 pt-2">Clarissa &amp; Adrian</p>
        <p class="text-[11px] text-ink/55 tracking-widest uppercase">Tema Kastil &amp; Taman Bunga 3D &bull; HTML, Tailwind &amp; JS</p>
      </div>
      <img src="{{ asset('tema/kastil-3d/images/flora-garden.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.28" class="scroll-depth sway-slow w-full max-w-sm mx-auto mt-4 opacity-90 pointer-events-none select-none" />
    </footer>

    <!-- =======================================================
         BOTTOM FLOATING GLASS NAVIGATION
         ======================================================= -->
    <nav id="bottomNav" aria-label="Navigasi Undangan" class="fixed bottom-4 left-1/2 -translate-x-1/2 z-50 w-[calc(100%-2rem)] max-w-[400px] glass-card rounded-full px-3 py-2 flex items-center justify-around shadow-xl opacity-0 pointer-events-none transition-opacity duration-700">
      <a href="#beranda" data-nav="beranda" class="nav-link flex flex-col items-center gap-0.5 px-2.5 py-1 rounded-full text-castle-800 transition">
        <i data-lucide="castle" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Kastil</span>
      </a>
      <a href="#mempelai" data-nav="mempelai" class="nav-link flex flex-col items-center gap-0.5 px-2.5 py-1 rounded-full text-ink/60 hover:text-castle-800 transition">
        <i data-lucide="heart" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Mempelai</span>
      </a>
      <a href="#acara" data-nav="acara" class="nav-link flex flex-col items-center gap-0.5 px-2.5 py-1 rounded-full text-ink/60 hover:text-castle-800 transition">
        <i data-lucide="calendar" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Acara</span>
      </a>
      <a href="#hadiah" data-nav="hadiah" class="nav-link flex flex-col items-center gap-0.5 px-2.5 py-1 rounded-full text-ink/60 hover:text-castle-800 transition">
        <i data-lucide="gift" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Hadiah</span>
      </a>
      <a href="#rsvp" data-nav="rsvp" class="nav-link flex flex-col items-center gap-0.5 px-2.5 py-1 rounded-full text-ink/60 hover:text-castle-800 transition">
        <i data-lucide="message-circle-heart" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">RSVP</span>
      </a>
    </nav>
  </main>

  <!-- MODAL UJI TAMU (?to=...) & ULANGI ANIMASI 3D -->
  <div id="guestModal" class="fixed inset-0 z-[70] bg-black/55 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-cloud border border-gold-400/50 rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4">
      <div class="flex items-center justify-between">
        <h4 class="font-serif text-xl font-semibold text-castle-900">Uji Tamu &amp; Ulangi 3D</h4>
        <button type="button" data-close-modal="guestModal" class="p-1.5 rounded-full hover:bg-mist text-ink/70">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <p class="text-xs text-ink/75 leading-relaxed">
        Template otomatis membaca parameter <code class="px-1.5 py-0.5 rounded bg-mist text-castle-800">?to=Nama%20Tamu</code>. Ubah nama tamu untuk melihat ulang efek timbul 3D kastil &amp; kupu-kupu:
      </p>
      <input id="guestTestInput" type="text" placeholder="Contoh: Putri &amp; Keluarga" class="w-full rounded-xl bg-white border border-gold-400/50 px-3.5 py-2.5 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-castle-400/50" />
      <button id="btnApplyGuest" type="button" class="w-full btn-royal-shimmer py-2.5 rounded-xl text-white text-xs font-semibold uppercase tracking-wider">
        Terapkan &amp; Ulangi Sampul 3D
      </button>
    </div>
  </div>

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
        <p class="font-serif text-lg font-semibold text-castle-900">Château Royal Heritage Park</p>
        <p class="text-xs text-ink/75">Jl. Taman Istana No. 27, Medan Polonia, Kota Medan</p>
      </div>
      <div class="flex gap-2">
        <button type="button" data-copy="Château Royal Heritage Park, Jl. Taman Istana No. 27, Medan Polonia, Kota Medan" data-label="Alamat lokasi" class="flex-1 py-2.5 px-3 rounded-xl border border-castle-400/50 text-castle-800 text-xs font-semibold hover:bg-mist transition">
          Salin Alamat
        </button>
        <a href="https://maps.google.com/?q=Medan+Polonia+Kota+Medan" target="_blank" rel="noopener noreferrer" class="flex-1 py-2.5 px-3 rounded-xl btn-royal-shimmer text-white text-xs font-semibold inline-flex items-center justify-center gap-1.5">
          <span>Google Maps</span>
          <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
        </a>
      </div>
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

      // =======================================================
      // 1. PARAMETER TAMU (?to=Nama%20Tamu)
      // =======================================================
      const params = new URLSearchParams(window.location.search);
      let currentGuest = (params.get('to') || '').trim() || 'Nama Tamu';

      const coverGuestNameEl = document.getElementById('coverGuestName');
      const inputNameEl = document.getElementById('inputName');
      const guestTestInputEl = document.getElementById('guestTestInput');

      function applyGuestName(name) {
        currentGuest = (name || '').trim() || 'Nama Tamu';
        coverGuestNameEl.textContent = currentGuest;
        if (currentGuest !== 'Nama Tamu') {
          inputNameEl.value = currentGuest;
        }
        guestTestInputEl.value = currentGuest;
      }
      applyGuestName(currentGuest);

      // =======================================================
      // 2. TOAST & COPY HELPER
      // =======================================================
      const toastEl = document.getElementById('toast');
      const toastTextEl = document.getElementById('toastText');
      let toastTimer = null;

      function showToast(msg) {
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
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(text).then(() => {
            showToast(label + ' berhasil disalin');
          }).catch(() => fallbackCopy(text, label));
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

      // =======================================================
      // 3. KUPU-KUPU 3D TERBANG BEBAS (ARTICULATED SVG + PHYSICS)
      // =======================================================
      const butterflyStage = document.getElementById('butterflyStage');
      const butterflyPalettes = [
        { top: '#8DC4F0', bottom: '#C8E4FB', accent: '#4B6B8A' }, // Biru dongeng
        { top: '#F0B6C8', bottom: '#FCE0E9', accent: '#B85D78' }, // Merah muda mawar
        { top: '#F3D68C', bottom: '#FFF1C8', accent: '#B3822B' }, // Emas sampanye
        { top: '#C7B8EE', bottom: '#EAE3FC', accent: '#7661AD' }  // Lavender taman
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

      function spawnButterflies() {
        butterflyStage.innerHTML = '';
        butterflies.length = 0;
        const count = 7;
        for (let i = 0; i < count; i++) {
          const pal = butterflyPalettes[i % butterflyPalettes.length];
          const depth = 0.58 + (i / (count - 1)) * 0.72; // 0.58 jauh -> 1.30 dekat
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
            el,
            depth,
            phase: Math.random() * Math.PI * 2,
            freqX: 0.24 + Math.random() * 0.22,
            freqY: 0.31 + Math.random() * 0.25,
            baseX: 0.15 + Math.random() * 0.7,
            baseY: 0.14 + Math.random() * 0.68,
            ampX: 0.18 + Math.random() * 0.22,
            ampY: 0.12 + Math.random() * 0.18,
            prevX: 0,
            prevY: 0,
            burst: 0
          });
        }
      }
      spawnButterflies();

      function triggerButterflyBurst() {
        butterflies.forEach((b) => {
          b.burst = 1.0;
        });
      }

      const btnButterflyToggleEl = document.getElementById('btnButterflyToggle');
      if (btnButterflyToggleEl) {
        btnButterflyToggleEl.addEventListener('click', () => {
          butterfliesEnabled = !butterfliesEnabled;
          butterflyStage.style.opacity = butterfliesEnabled ? '1' : '0';
          showToast(butterfliesEnabled ? 'Kupu-kupu terbang aktif' : 'Kupu-kupu disembunyikan');
        });
      }

      // =======================================================
      // 4. ENGINE GERAK 2.5D / 3D (AUTO + MOUSE + GYRO + SCROLL OPTIK)
      // =======================================================
      const motionModes = ['auto', 'interactive', 'calm'];
      const motionLabels = { auto: '3D', interactive: 'GYR', calm: 'OFF' };
      const motionNames = {
        auto: 'Mode 3D Otomatis + Kursor aktif',
        interactive: 'Mode Kursor / Sensor Gerak aktif',
        calm: 'Mode Tenang (paralaks minimal)'
      };
      let motionIdx = 0;

      const motionState = {
        targetX: 0,
        targetY: 0,
        currX: 0,
        currY: 0,
        pointerX: 0,
        pointerY: 0,
        lastPointerTime: 0
      };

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
          const translateY = (clamped * depth * -112).toFixed(2);
          const scale = (1 + Math.abs(depth) * 0.08 * (1 - Math.min(1, Math.abs(clamped)))).toFixed(3);
          const rotX = (clamped * depth * 12).toFixed(2);
          el.style.transform = `perspective(900px) translate3d(0, ${translateY}px, 0) rotateX(${rotX}deg) scale(${scale})`;
        }
      }

      function animateButterflies(t) {
        if (!butterfliesEnabled) return;
        const w = butterflyStage.clientWidth || 420;
        const h = butterflyStage.clientHeight || 760;

        for (let i = 0; i < butterflies.length; i++) {
          const b = butterflies[i];
          b.burst = Math.max(0, b.burst - 0.014);
          const speedBoost = 1 + b.burst * 2.2;
          const tt = t * speedBoost + b.phase;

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

      // 3D Tilt Kartu Interaktif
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

      // =======================================================
      // 5. KELOPAK MAWAR & DEBU PERI (CANVAS)
      // =======================================================
      const canvas = document.getElementById('petalCanvas');
      const ctx = canvas.getContext('2d');
      let petals = [];

      function resizeCanvas() {
        const shell = document.querySelector('.invitation-shell');
        canvas.width = shell ? shell.clientWidth : Math.min(window.innerWidth, 448);
        canvas.height = window.innerHeight;
      }
      resizeCanvas();
      window.addEventListener('resize', resizeCanvas);

      function initPetals() {
        petals = [];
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
      }
      initPetals();

      function renderPetals() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        for (let i = 0; i < petals.length; i++) {
          const p = petals[i];
          p.y += p.speedY;
          p.wobble += 0.02;
          p.x += p.speedX + Math.sin(p.wobble) * 0.35 + motionState.currX * p.depth * 0.4;
          p.rot += p.rotSpeed;

          if (p.y > canvas.height + 20) {
            p.y = -15;
            p.x = Math.random() * canvas.width;
          }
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

      // =======================================================
      // 6. MUSIK KOTAK MUSIK DONGENG (WEB AUDIO API)
      // =======================================================
      let audioCtx = null;
      let isMusicPlaying = false;
      let musicInterval = null;
      let noteStep = 0;

      // Arpeggio kotak musik romantis (F major -> Dm -> Bb -> C)
      const melodyHz = [
        349.23, 440.00, 523.25, 659.25, 698.46, 659.25, 523.25, 440.00,
        293.66, 349.23, 440.00, 523.25, 587.33, 523.25, 440.00, 349.23,
        233.08, 293.66, 349.23, 440.00, 466.16, 440.00, 349.23, 293.66,
        261.63, 329.63, 392.00, 466.16, 523.25, 466.16, 392.00, 329.63
      ];

      function playMusicBoxNote(freq) {
        if (!audioCtx || audioCtx.state !== 'running') return;
        const now = audioCtx.currentTime;
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = 'triangle';
        osc.frequency.setValueAtTime(freq, now);

        gain.gain.setValueAtTime(0.0001, now);
        gain.gain.exponentialRampToValueAtTime(0.036, now + 0.04);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + 1.55);

        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start(now);
        osc.stop(now + 1.6);
      }

      const btnMusic = document.getElementById('btnMusic');
      function setMusicUI(playing) {
        if (playing) {
          btnMusic.classList.add('spin-slow', 'bg-castle-100');
        } else {
          btnMusic.classList.remove('spin-slow', 'bg-castle-100');
        }
      }

      function startMusic() {
        try {
          const AudioContextClass = window.AudioContext || window.webkitAudioContext;
          if (!AudioContextClass) return;
          if (!audioCtx) audioCtx = new AudioContextClass();
          if (audioCtx.state === 'suspended') audioCtx.resume();
          if (musicInterval) clearInterval(musicInterval);
          isMusicPlaying = true;
          setMusicUI(true);
          playMusicBoxNote(melodyHz[noteStep % melodyHz.length]);
          noteStep++;
          musicInterval = setInterval(() => {
            if (!isMusicPlaying) return;
            playMusicBoxNote(melodyHz[noteStep % melodyHz.length]);
            noteStep++;
          }, 520);
        } catch (e) {
          isMusicPlaying = false;
        }
      }

      function stopMusic() {
        isMusicPlaying = false;
        setMusicUI(false);
        if (musicInterval) {
          clearInterval(musicInterval);
          musicInterval = null;
        }
      }

      btnMusic.addEventListener('click', () => {
        if (isMusicPlaying) {
          stopMusic();
          showToast('Musik dijeda');
        } else {
          startMusic();
          showToast('Musik diputar');
        }
      });

      // =======================================================
      // 7. BUKA UNDANGAN (PINTU ISTANA 3D + POP-UP + KUPU-KUPU)
      // =======================================================
      const gateOverlay = document.getElementById('gateOverlay');
      const berandaEl = document.getElementById('beranda');
      const btnOpenInvitation = document.getElementById('btnOpenInvitation');
      const floatingControls = document.getElementById('floatingControls');
      const bottomNav = document.getElementById('bottomNav');

      btnOpenInvitation.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'instant' });
        berandaEl.classList.remove('stage-opened');
        gateOverlay.classList.add('opening');
        startMusic();
        triggerButterflyBurst();
        document.body.classList.remove('locked');

        setTimeout(() => {
          berandaEl.classList.add('stage-opened');
        }, 220);

        setTimeout(() => {
          gateOverlay.classList.add('opened');
          floatingControls.classList.remove('opacity-0', 'pointer-events-none');
          bottomNav.classList.remove('opacity-0', 'pointer-events-none');
        }, 900);
      });

      // =======================================================
      // 8. COUNTDOWN & SIMPAN KE KALENDER (.ICS)
      // =======================================================
      const weddingDate = new Date('2026-12-27T09:00:00+07:00').getTime();
      const cdDays = document.getElementById('cdDays');
      const cdHours = document.getElementById('cdHours');
      const cdMins = document.getElementById('cdMins');
      const cdSecs = document.getElementById('cdSecs');

      function updateCountdown() {
        const diff = Math.max(0, weddingDate - Date.now());
        const d = Math.floor(diff / (1000 * 60 * 60 * 24));
        const h = Math.floor((diff / (1000 * 60 * 60)) % 24);
        const m = Math.floor((diff / (1000 * 60)) % 60);
        const s = Math.floor((diff / 1000) % 60);
        cdDays.textContent = String(d).padStart(2, '0');
        cdHours.textContent = String(h).padStart(2, '0');
        cdMins.textContent = String(m).padStart(2, '0');
        cdSecs.textContent = String(s).padStart(2, '0');
      }
      updateCountdown();
      setInterval(updateCountdown, 1000);

      document.getElementById('btnSaveCalendar').addEventListener('click', () => {
        const ics = [
          'BEGIN:VCALENDAR',
          'VERSION:2.0',
          'PRODID:-//UndanganKastil3D//ClarissaAdrian//ID',
          'BEGIN:VEVENT',
          'DTSTART:20261227T020000Z',
          'DTEND:20261227T140000Z',
          'SUMMARY:Pernikahan Clarissa & Adrian',
          'LOCATION:Chateau Royal Heritage Park, Medan',
          'DESCRIPTION:Holy Matrimony & Royal Garden Reception Clarissa Aurelia Putri & Adrian Mahendra Pratama.',
          'END:VEVENT',
          'END:VCALENDAR'
        ].join('\r\n');
        const blob = new Blob([ics], { type: 'text/calendar;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'Pernikahan-Clarissa-Adrian.ics';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(url), 1000);
        showToast('File kalender (.ics) diunduh');
      });

      // =======================================================
      // 9. SCROLL POP-UP 3D & ACTIVE NAV
      // =======================================================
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

      const sections = ['beranda', 'mempelai', 'acara', 'hadiah', 'rsvp'];
      const navLinks = document.querySelectorAll('.nav-link');

      const navObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const id = entry.target.id;
            navLinks.forEach((link) => {
              const active = link.getAttribute('data-nav') === id;
              link.classList.toggle('text-castle-800', active);
              link.classList.toggle('bg-castle-100', active);
              link.classList.toggle('text-ink/60', !active);
            });
          }
        });
      }, { threshold: 0.35 });

      sections.forEach((id) => {
        const el = document.getElementById(id);
        if (el) navObserver.observe(el);
      });

      // =======================================================
      // 10. RSVP & BUKU UCAPAN
      // =======================================================
      const STORAGE_KEY = 'undangan_kastil_3d_wishes_v1';
      const defaultWishes = [
        {
          id: 'c1',
          name: 'Evelyn & Kevin',
          status: 'Hadir',
          count: '2',
          message: 'Selamat menempuh hidup baru Clarissa & Adrian! Tema kastil dan kupu-kupunya romantis sekali seperti negeri dongeng.',
          time: '1 jam yang lalu'
        },
        {
          id: 'c2',
          name: 'Budi Hartono',
          status: 'Hadir',
          count: '2',
          message: 'Semoga pernikahan kalian selalu dipenuhi kasih, tawa, dan kebahagiaan abadi. Sampai jumpa di resepsi!',
          time: '4 jam yang lalu'
        },
        {
          id: 'c3',
          name: 'Michelle Tan',
          status: 'Ragu',
          count: '1',
          message: 'Happy wedding untuk kalian berdua! Semoga lancar hingga hari H dan langgeng selamanya.',
          time: '1 hari yang lalu'
        }
      ];

      function loadWishes() {
        try {
          const raw = localStorage.getItem(STORAGE_KEY);
          if (raw) {
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed) && parsed.length > 0) return parsed;
          }
        } catch (e) {}
        return defaultWishes.slice();
      }

      function saveWishes(list) {
        try {
          localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
        } catch (e) {}
      }

      let wishes = loadWishes();
      const wishesListEl = document.getElementById('wishesList');
      const statHadir = document.getElementById('statHadir');
      const statRagu = document.getElementById('statRagu');
      const statTidak = document.getElementById('statTidak');

      function escapeHtml(str) {
        return String(str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;');
      }

      function renderWishes() {
        let cHadir = 0, cRagu = 0, cTidak = 0;
        wishes.forEach((w) => {
          if (w.status === 'Hadir') cHadir++;
          else if (w.status === 'Ragu') cRagu++;
          else cTidak++;
        });
        statHadir.textContent = cHadir;
        statRagu.textContent = cRagu;
        statTidak.textContent = cTidak;

        wishesListEl.innerHTML = wishes.map((w) => {
          const badgeCls = w.status === 'Hadir'
            ? 'bg-castle-100 text-castle-900'
            : (w.status === 'Ragu' ? 'bg-gold-300/35 text-gold-700' : 'bg-rosefair-100 text-rosefair-700');
          return `
            <div class="glass-card rounded-2xl p-4 space-y-1.5">
              <div class="flex items-center justify-between gap-2">
                <span class="font-semibold text-sm text-castle-900 truncate">${escapeHtml(w.name)}</span>
                <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-semibold ${badgeCls}">
                  ${escapeHtml(w.status)}${w.status === 'Hadir' ? ' (' + escapeHtml(w.count) + ')' : ''}
                </span>
              </div>
              <p class="text-xs text-ink/80 leading-relaxed">${escapeHtml(w.message)}</p>
              <p class="text-[10px] text-ink/45">${escapeHtml(w.time)}</p>
            </div>
          `;
        }).join('');
      }
      renderWishes();

      document.getElementById('rsvpForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = inputNameEl.value.trim();
        const status = document.getElementById('inputStatus').value;
        const count = document.getElementById('inputCount').value;
        const message = document.getElementById('inputMessage').value.trim();
        if (!name || !message) return;

        wishes.unshift({
          id: 'c_' + Date.now(),
          name,
          status,
          count,
          message,
          time: 'Baru saja'
        });
        saveWishes(wishes);
        renderWishes();
        document.getElementById('inputMessage').value = '';
        showToast('Terima kasih atas ucapan & doa Anda!');
      });

      // =======================================================
      // 11. MODALS
      // =======================================================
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

      const btnGuestModalEl = document.getElementById('btnGuestModal');
      if (btnGuestModalEl) {
        btnGuestModalEl.addEventListener('click', () => openModal('guestModal'));
      }
      document.getElementById('btnOpenMapModal').addEventListener('click', () => openModal('mapModal'));

      document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.getAttribute('data-close-modal')));
      });

      document.getElementById('btnApplyGuest').addEventListener('click', () => {
        const val = guestTestInputEl.value.trim();
        applyGuestName(val);
        closeModal('guestModal');
        berandaEl.classList.remove('stage-opened');
        gateOverlay.classList.remove('opened', 'opening');
        document.body.classList.add('locked');
        floatingControls.classList.add('opacity-0', 'pointer-events-none');
        bottomNav.classList.add('opacity-0', 'pointer-events-none');
        window.scrollTo({ top: 0, behavior: 'instant' });
        showToast('Nama tamu diperbarui: ' + currentGuest);
      });
    })();
  </script>
</body>
</html>