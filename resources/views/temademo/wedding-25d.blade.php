<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title>Undangan Pernikahan 2.5D — Aisyah &amp; Rayhan</title>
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
      --scroll-shift: 0px;
    }

    * {
      box-sizing: border-box;
      -webkit-tap-highlight-color: transparent;
    }

    body {
      background-color: #1F1B16;
      color: #2F2821;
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
      background-image: url("{{ asset('tema/wedding-25d/images/bg-garden.webp') }}");
      background-size: cover;
      background-position: center;
      filter: blur(22px) brightness(0.45) saturate(1.1);
      transform: scale(1.12);
      z-index: 0;
      pointer-events: none;
    }

    /* Main phone/invitation frame */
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

    /* =========================================================
       2.5D PERSPECTIVE STAGE & HERO POP-UP 3D CHOREOGRAPHY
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

    /* Base 2D depth layers inside Hero & Cover */
    .layer-bg {
      position: absolute;
      inset: -16%;
      transform: translate3d(calc(var(--shift-x) * -0.25), calc(var(--shift-y) * -0.25 + var(--scroll-shift) * 0.55), -110px) scale(1.16);
      will-change: transform;
    }

    .layer-rays {
      position: absolute;
      inset: -15%;
      background: radial-gradient(circle at 50% 24%, rgba(255, 241, 199, 0.58) 0%, rgba(255, 232, 179, 0.2) 38%, transparent 72%);
      transform: translate3d(calc(var(--shift-x) * -0.2), calc(var(--shift-y) * -0.2), -55px);
      mix-blend-mode: screen;
      pointer-events: none;
      animation: pulseGlow 6s ease-in-out infinite;
    }

    /* Foto Pengantin Realistis (dengan background asli) dalam Bingkai Arch 3D */
    .layer-couple-frame {
      position: absolute;
      left: 50%;
      top: 50%;
      width: 62%;
      max-width: 268px;
      transform: translate3d(calc(-50% + var(--shift-x) * 0.28), calc(-51% + var(--shift-y) * 0.22 + var(--scroll-shift) * 0.15), 18px);
      will-change: transform;
    }

    .arch-photo-card {
      position: relative;
      border-radius: 140px 140px 24px 24px;
      padding: 6px;
      background: linear-gradient(145deg, #F4E0B0 0%, #C59B4E 45%, #8F6824 100%);
      box-shadow:
        0 26px 46px rgba(47, 40, 33, 0.34),
        0 8px 18px rgba(166, 124, 51, 0.25),
        inset 0 1px 2px rgba(255, 255, 255, 0.7);
      animation: floatGentle 5.8s ease-in-out infinite;
    }

    .arch-photo-inner {
      border-radius: 134px 134px 19px 19px;
      overflow: hidden;
      aspect-ratio: 3 / 4;
      position: relative;
      background: #E8DEC8;
    }

    .arch-photo-inner::after {
      content: '';
      position: absolute;
      inset: 0;
      border-radius: inherit;
      box-shadow: inset 0 0 22px rgba(47, 40, 33, 0.24);
      pointer-events: none;
    }

    .layer-arch {
      position: absolute;
      left: 50%;
      top: 50%;
      width: 108%;
      max-width: 485px;
      transform: translate3d(calc(-50% + var(--shift-x) * 0.65), calc(-50% + var(--shift-y) * 0.5 + var(--scroll-shift) * -0.35), 65px);
      will-change: transform;
      pointer-events: none;
      filter: drop-shadow(0 16px 24px rgba(47, 40, 33, 0.28));
    }

    .layer-fg-bottom {
      position: absolute;
      left: -8%;
      right: -8%;
      bottom: -3%;
      width: 116%;
      transform: translate3d(calc(var(--shift-x) * 1.05), calc(var(--shift-y) * 0.85 + var(--scroll-shift) * -0.75), 112px);
      will-change: transform;
      pointer-events: none;
      filter: drop-shadow(0 -8px 18px rgba(47, 40, 33, 0.25));
    }

    .layer-fg-bottom img {
      transform-origin: bottom center;
      animation: swayFlora 7s ease-in-out infinite;
    }

    .layer-fg-top {
      position: absolute;
      left: -10%;
      right: -10%;
      top: -6%;
      width: 120%;
      transform: translate3d(calc(var(--shift-x) * 0.95), calc(var(--shift-y) * 0.75 + var(--scroll-shift) * -0.25), 100px) rotate(180deg);
      will-change: transform;
      pointer-events: none;
      opacity: 0.94;
      filter: drop-shadow(0 8px 14px rgba(47, 40, 33, 0.2));
    }

    .layer-fg-top img {
      transform-origin: bottom center;
      animation: swayFloraReverse 8s ease-in-out infinite;
    }

    /* =========================================================
       KEYFRAME 3D CAMERA PULL-BACK (200% -> 100%, BLUR -> TAJAM)
       ========================================================= */
    .hero-pop {
      opacity: 0;
      will-change: transform, opacity, filter;
    }

    .hero-pop-bg {
      transform: scale(1.75);
      filter: blur(12px);
    }
    #beranda.stage-opened .hero-pop-bg {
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
    #beranda.stage-opened .hero-pop-photo {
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
    #beranda.stage-opened .hero-pop-arch {
      animation: w25dArchPullBack 4.0s cubic-bezier(0.22, 1, 0.36, 1) 0.2s forwards;
    }
    @keyframes w25dArchPullBack {
      0% { opacity: 0; transform: scale(1.95) translateY(-16px); filter: blur(9px); }
      25% { opacity: 1; }
      100% { opacity: 1; transform: scale(1) translateY(0); filter: blur(0px); }
    }

    .hero-pop-flora-bottom,
    .hero-pop-flora-top {
      transform: scale(1.95) translateY(20px);
      filter: blur(10px);
    }
    #beranda.stage-opened .hero-pop-flora-bottom,
    #beranda.stage-opened .hero-pop-flora-top {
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
    #beranda.stage-opened .hero-pop-title {
      animation: w25dUiFadeIn 1.6s cubic-bezier(0.22, 1, 0.36, 1) 2.9s forwards;
    }
    @keyframes w25dUiFadeIn {
      0% { opacity: 0; transform: translate3d(0, -20px, 0) scale(0.88); }
      100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
    }

    .hero-pop-card {
      transform: perspective(900px) translate3d(0, 36px, -40px) scale(0.88);
    }
    #beranda.stage-opened .hero-pop-card {
      animation: w25dCardFadeIn 1.6s cubic-bezier(0.22, 1, 0.36, 1) 3.1s forwards;
    }
    @keyframes w25dCardFadeIn {
      0% { opacity: 0; transform: perspective(900px) translate3d(0, 36px, -40px) scale(0.88); }
      100% { opacity: 1; transform: perspective(900px) translate3d(0, 0, 0) scale(1); }
    }

    /* =========================================================
       3D OPENING GATE DOORS (SAMPUL)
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
      background: #FAF6EF;
    }

    .gate-door-left,
    .gate-door-right {
      position: absolute;
      top: 0;
      bottom: 0;
      width: 50.5%;
      background: linear-gradient(180deg, rgba(250, 246, 239, 0.64) 0%, rgba(250, 246, 239, 0.22) 48%, rgba(250, 246, 239, 0.7) 100%);
      backdrop-filter: blur(1.5px);
      border-top: 2px solid rgba(197, 155, 78, 0.55);
      border-bottom: 2px solid rgba(197, 155, 78, 0.55);
      transition: transform 1.2s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.95s ease;
      z-index: 15;
      backface-visibility: hidden;
    }

    .gate-door-left {
      left: 0;
      transform-origin: left center;
      border-right: 1px solid rgba(197, 155, 78, 0.55);
      box-shadow: inset -12px 0 30px rgba(166, 124, 51, 0.12);
    }

    .gate-door-right {
      right: 0;
      transform-origin: right center;
      border-left: 1px solid rgba(197, 155, 78, 0.55);
      box-shadow: inset 12px 0 30px rgba(166, 124, 51, 0.12);
    }

    .gate-overlay.opening .gate-door-left {
      transform: rotateY(-112deg);
      opacity: 0.15;
    }

    .gate-overlay.opening .gate-door-right {
      transform: rotateY(112deg);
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
       SCROLL-TRIGGERED 3D POP-UP BOOK & OPTICAL DEPTH
       ========================================================= */
    .depth-section {
      perspective: 1150px;
      transform-style: preserve-3d;
    }

    /* Elemen timbul berdiri 3D saat di-scroll ke bawah */
    .reveal-3d {
      opacity: 0;
      transform-origin: 50% 100%;
      transform: perspective(1000px) translateY(56px) rotateX(42deg) scale(0.88);
      transition:
        opacity 0.85s cubic-bezier(0.22, 1.12, 0.36, 1),
        transform 0.95s cubic-bezier(0.22, 1.14, 0.36, 1),
        box-shadow 0.95s ease;
      will-change: transform, opacity;
    }

    .reveal-3d.is-visible {
      opacity: 1;
      transform: perspective(1000px) translateY(0) rotateX(0deg) scale(1);
    }

    /* Variasi Pop-Up Bertingkat (Staggered 3D Child Pop-Out) */
    .reveal-3d .pop-photo {
      opacity: 0;
      transform: perspective(800px) translateY(28px) rotateX(32deg) scale(0.82);
      transition:
        opacity 0.8s cubic-bezier(0.22, 1.18, 0.36, 1) 0.18s,
        transform 0.95s cubic-bezier(0.22, 1.2, 0.36, 1) 0.18s;
      will-change: transform, opacity;
    }

    .reveal-3d.is-visible .pop-photo {
      opacity: 1;
      transform: perspective(800px) translateY(0) rotateX(0deg) scale(1);
    }

    .reveal-3d .pop-badge {
      opacity: 0;
      transform: translateY(18px) scale(0.76);
      transition:
        opacity 0.75s cubic-bezier(0.22, 1.2, 0.36, 1) 0.34s,
        transform 0.85s cubic-bezier(0.22, 1.22, 0.36, 1) 0.34s;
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
        opacity 0.9s cubic-bezier(0.22, 1.15, 0.36, 1) 0.3s,
        transform 1.05s cubic-bezier(0.22, 1.18, 0.36, 1) 0.3s;
    }

    .reveal-3d.is-visible .pop-flora {
      opacity: 1;
      transform: perspective(800px) rotateX(0deg) translateY(0) scale(1);
    }

    /* Continuous optical scroll parallax layer */
    .scroll-depth {
      will-change: transform;
      transition: transform 0.08s linear;
    }

    /* Interactive 3D Hover/Tilt Cards */
    .card-3d {
      transform-style: preserve-3d;
      transition: transform 0.22s ease-out, box-shadow 0.22s ease-out;
      will-change: transform;
    }

    .card-3d-inner {
      transform: translateZ(26px);
    }

    /* Keyframe Animations */
    @keyframes floatGentle {
      0%, 100% { transform: translateY(0px) scale(1); }
      50% { transform: translateY(-6px) scale(1.01); }
    }

    @keyframes swayFlora {
      0%, 100% { transform: rotate(-1.5deg) translateX(0px); }
      50% { transform: rotate(1.5deg) translateX(7px); }
    }

    @keyframes swayFloraReverse {
      0%, 100% { transform: rotate(1.4deg) translateX(0px); }
      50% { transform: rotate(-1.4deg) translateX(-7px); }
    }

    @keyframes pulseGlow {
      0%, 100% { opacity: 0.72; }
      50% { opacity: 1; }
    }

    @keyframes shimmerBtn {
      0% { background-position: -200% center; }
      100% { background-position: 200% center; }
    }

    .btn-gold-shimmer {
      background: linear-gradient(110deg, #A67C33 0%, #D4B06A 45%, #F2DCAA 52%, #C59B4E 60%, #9E742B 100%);
      background-size: 220% auto;
      animation: shimmerBtn 4.2s linear infinite;
    }

    .glass-card {
      background: rgba(255, 252, 246, 0.85);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(197, 155, 78, 0.35);
      box-shadow: 0 16px 38px rgba(47, 40, 33, 0.11), 0 2px 6px rgba(166, 124, 51, 0.08);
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
      background: linear-gradient(90deg, transparent, #C59B4E, transparent);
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
      background: #F3EBDD;
    }
    ::-webkit-scrollbar-thumb {
      background: #C59B4E;
      border-radius: 99px;
    }
  </style>
</head>
<body class="locked antialiased selection:bg-gold-300/40 selection:text-espresso">
  <!-- Ambient Blurred Backdrop for Desktop -->
  <div class="desktop-ambient" aria-hidden="true"></div>

  <!-- =========================================================
       SAMPUL / COVER UNDANGAN DENGAN EFEK PINTU 3D TERBUKA
       ========================================================= -->
  <div id="gateOverlay" class="gate-overlay" role="dialog" aria-modal="true" aria-label="Sampul Undangan Pernikahan">
    <div class="gate-container stage-3d flex flex-col items-center justify-between py-10 px-6 text-center">
      <!-- Lapisan 2.5D di Sampul -->
      <div class="scene-3d absolute inset-0 pointer-events-none z-10">
        <div class="layer-bg">
          <img src="{{ asset('tema/wedding-25d/images/bg-garden.webp') }}" alt="Taman Pernikahan" class="w-full h-full object-cover" />
        </div>
        <div class="layer-rays"></div>
        <div class="layer-arch">
          <img src="{{ asset('tema/wedding-25d/images/arch-gold.webp') }}" alt="Gerbang Bunga Emas" class="w-full h-auto" />
        </div>
        <div class="layer-fg-bottom">
          <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="Rangkaian Bunga Depan" class="w-full h-auto" />
        </div>
      </div>

      <!-- Daun Pintu 3D Kiri & Kanan -->
      <div class="gate-door-left flex items-center justify-end pr-2">
        <div class="w-[88%] h-[92%] border border-gold-500/40 rounded-l-3xl"></div>
      </div>
      <div class="gate-door-right flex items-center justify-start pl-2">
        <div class="w-[88%] h-[92%] border border-gold-500/40 rounded-r-3xl"></div>
      </div>

      <!-- Konten Sampul -->
      <div class="gate-content flex flex-col items-center justify-between h-full w-full py-4">
        <div class="space-y-1.5 mt-4">
          <span class="inline-block px-3.5 py-1 rounded-full bg-ivory/85 border border-gold-500/40 text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold shadow-sm">
            The Wedding Of
          </span>
          <h1 class="font-script italic text-5xl sm:text-6xl text-espresso drop-shadow-[0_2px_12px_rgba(250,246,239,0.96)] pt-2 leading-tight">
            Aisyah &amp; Rayhan
          </h1>
          <p class="font-serif text-base tracking-[0.22em] text-sage-900 uppercase font-semibold drop-shadow-[0_1px_6px_rgba(250,246,239,0.9)]">
            20 &bull; Desember &bull; 2026
          </p>
        </div>

        <!-- Medallion Inisial 3D -->
        <div class="my-auto relative">
          <div class="w-36 h-36 rounded-full bg-ivory/92 border-2 border-gold-400 shadow-2xl flex flex-col items-center justify-center relative">
            <div class="absolute inset-1.5 rounded-full border border-dashed border-gold-500/60"></div>
            <span class="font-serif italic text-4xl text-gold-700 tracking-wider">A &amp; R</span>
            <span class="text-[10px] tracking-[0.25em] uppercase text-sage-700 mt-0.5">3D Pop-Up</span>
          </div>
        </div>

        <!-- Kartu Nama Tamu (?to=Nama Tamu) & Tombol Buka -->
        <div class="w-full max-w-xs space-y-4 mb-4">
          <div class="glass-card rounded-2xl px-5 py-4">
            <p class="text-[11px] uppercase tracking-[0.2em] text-sage-700">Kepada Yth. Bapak/Ibu/Saudara/i</p>
            <p id="coverGuestName" class="font-serif text-2xl font-semibold text-espresso mt-1 truncate">
              Nama Tamu
            </p>
            <p class="text-[11px] text-espresso/60 mt-0.5">Di Tempat</p>
          </div>

          <button id="btnOpenInvitation" type="button" class="btn-gold-shimmer w-full py-3.5 px-6 rounded-full text-white font-medium text-sm tracking-wider uppercase shadow-lg shadow-gold-600/35 hover:brightness-105 active:scale-95 transition flex items-center justify-center gap-2.5">
            <i data-lucide="mail-open" class="w-4 h-4"></i>
            <span>Buka Undangan</span>
          </button>

          <p class="text-[11px] text-espresso/75 bg-ivory/70 backdrop-blur-sm rounded-full py-1 px-3 inline-flex items-center justify-center gap-1.5">
            <i data-lucide="sparkles" class="w-3.5 h-3.5 text-gold-600"></i>
            <span>Klik untuk melihat semua elemen timbul 3D</span>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- =========================================================
       KONTEN UTAMA UNDANGAN (MOBILE-FIRST FRAME)
       ========================================================= -->
  <main class="invitation-shell pb-24">
    <!-- Canvas Partikel Kelopak & Cahaya 3D -->
    <canvas id="petalCanvas" class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-[448px] h-full pointer-events-none z-40"></canvas>

    <!-- Floating Controls Top Right (Musik, Mode 3D, Ubah Nama Tamu / Ulang Animasi) -->
    <div id="floatingControls" class="fixed top-4 right-4 sm:right-[max(1rem,calc(50%-212px))] z-50 flex flex-col gap-2 opacity-0 pointer-events-none transition-opacity duration-700">
      <button id="btnMusic" type="button" title="Putar / Jeda Musik" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-gold-700 hover:bg-ivory active:scale-95 transition">
        <i id="iconMusic" data-lucide="music" class="w-4 h-4"></i>
      </button>
      <button id="btnMotionMode" type="button" title="Ubah Mode Gerak 3D" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-sage-700 hover:bg-ivory active:scale-95 transition relative">
        <i data-lucide="box" class="w-4 h-4"></i>
        <span id="motionBadge" class="absolute -bottom-1 -left-1 px-1.5 py-0.5 rounded-full bg-gold-600 text-white text-[8px] font-semibold tracking-wider">3D</span>
      </button>
      <button id="btnGuestModal" type="button" title="Uji Parameter ?to=Nama Tamu &amp; Ulangi Sampul 3D" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-espresso/80 hover:bg-ivory active:scale-95 transition">
        <i data-lucide="user-pen" class="w-4 h-4"></i>
      </button>
    </div>

    <!-- =======================================================
         SECTION 1: HERO 2.5D POP-UP DIORAMA (TIMBUL SAAT DIBUKA)
         ======================================================= -->
    <section id="beranda" class="stage-3d min-h-[100svh] flex flex-col justify-between relative">
      <!-- Multi-Layer 2D Assets + Foto Asli Pengantin dalam Ruang 3D -->
      <div class="scene-3d absolute inset-0">
        <!-- Layer 0: Background Taman (Paling Jauh, timbul pertama) -->
        <div class="layer-bg">
          <div class="w-full h-full hero-pop hero-pop-bg">
            <img src="{{ asset('tema/wedding-25d/images/bg-garden.webp') }}" alt="Latar Taman Pernikahan" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-b from-ivory/55 via-transparent to-ivory"></div>
          </div>
        </div>

        <!-- Layer 1: Cahaya Matahari & Bokeh -->
        <div class="layer-rays"></div>

        <!-- Layer 2: Foto Pengantin Asli (dengan background taman alami) dalam Bingkai Kubah Emas 3D -->
        <div class="layer-couple-frame">
          <div class="hero-pop hero-pop-photo">
            <div class="arch-photo-card">
              <div class="arch-photo-inner">
                <img src="{{ asset('tema/wedding-25d/images/couple-hero.webp') }}" alt="Foto Pengantin Aisyah dan Rayhan" class="w-full h-full object-cover object-top" />
              </div>
            </div>
          </div>
        </div>

        <!-- Layer 3: Gerbang Emas & Bunga 2D (Timbul di depan bingkai foto) -->
        <div class="layer-arch">
          <div class="hero-pop hero-pop-arch">
            <img src="{{ asset('tema/wedding-25d/images/arch-gold.webp') }}" alt="Gerbang Bunga Emas" class="w-full h-auto" />
          </div>
        </div>

        <!-- Layer 4a: Bunga Atas Depan (Timbul dari atas) -->
        <div class="layer-fg-top">
          <div class="hero-pop hero-pop-flora-top">
            <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="Bunga Atas" class="w-full h-auto" />
          </div>
        </div>

        <!-- Layer 4b: Rangkaian Bunga Bawah Depan (Timbul berdiri dari bawah) -->
        <div class="layer-fg-bottom">
          <div class="hero-pop hero-pop-flora-bottom">
            <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="Bunga Depan" class="w-full h-auto" />
          </div>
        </div>
      </div>

      <!-- Overlay Teks Hero (Atas — timbul melayang) -->
      <div class="relative z-20 pt-12 px-6 text-center hero-pop hero-pop-title">
        <p class="text-[11px] uppercase tracking-[0.28em] text-gold-700 font-semibold drop-shadow-sm">
          Walimatul Ursy
        </p>
        <h2 class="font-script italic text-[50px] leading-tight text-espresso drop-shadow-[0_2px_12px_rgba(250,246,239,0.96)]">
          Aisyah &amp; Rayhan
        </h2>
        <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-ivory/85 backdrop-blur-sm border border-gold-400/55 text-xs font-serif tracking-[0.2em] text-sage-900 uppercase shadow-sm">
          <span>Minggu, 20 Desember 2026</span>
        </div>
      </div>

      <!-- Overlay Countdown & Scroll Cue (Bawah — timbul berdiri 3D) -->
      <div class="relative z-20 px-5 pb-10 mt-auto hero-pop hero-pop-card">
        <div class="glass-card rounded-2xl p-4 text-center">
          <p class="text-[10px] uppercase tracking-[0.24em] text-sage-700 mb-2.5 font-medium">Menuju Hari Bahagia</p>
          <div class="grid grid-cols-4 gap-2" id="countdownGrid">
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

          <div class="mt-3 flex items-center justify-center gap-2">
            <button id="btnSaveCalendar" type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-sage-700 text-ivory text-xs font-medium hover:bg-sage-900 active:scale-95 transition">
              <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i>
              <span>Simpan ke Kalender</span>
            </button>
          </div>
        </div>

        <p class="text-[10px] uppercase tracking-[0.24em] text-espresso/70 text-center mt-3 flex items-center justify-center gap-1 animate-bounce">
          <i data-lucide="chevrons-down" class="w-3.5 h-3.5 text-gold-700"></i>
          <span>Gulir ke Bawah untuk Efek 3D</span>
        </p>
      </div>
    </section>

    <!-- =======================================================
         SECTION 2: AYAT / QUOTE PEMBUKA (SCROLL OPTICAL 3D)
         ======================================================= -->
    <section class="depth-section relative px-6 py-14 text-center bg-gradient-to-b from-ivory via-parchment/60 to-ivory overflow-hidden">
      <!-- Lapisan Optik Belakang (Bergerak lebih lambat saat scroll) -->
      <img src="{{ asset('tema/wedding-25d/images/arch-gold.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.22" class="scroll-depth pointer-events-none select-none absolute -top-10 left-1/2 -translate-x-1/2 w-80 opacity-20" />

      <div class="reveal-3d glass-card rounded-3xl p-6 relative z-10">
        <div class="ornament-divider mb-3 pop-badge">
          <i data-lucide="heart" class="w-4 h-4 text-gold-600"></i>
        </div>
        <p class="font-serif italic text-base leading-relaxed text-espresso/90">
          &ldquo;Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan-pasangan dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya, dan dijadikan-Nya di antaramu rasa kasih dan sayang.&rdquo;
        </p>
        <p class="mt-3 text-xs font-semibold tracking-[0.2em] uppercase text-gold-700 pop-badge">
          QS. Ar-Rum : 21
        </p>
      </div>

      <!-- Lapisan Bunga Depan (Bergerak lebih cepat saat scroll untuk ilusi optik 3D) -->
      <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.32" class="scroll-depth pointer-events-none select-none absolute -bottom-8 -left-16 w-60 opacity-45 rotate-6 z-20" />
    </section>

    <!-- =======================================================
         SECTION 3: MEMPELAI (FOTO ASLI + LAYER BUNGA TIMBUL 3D)
         ======================================================= -->
    <section id="mempelai" class="depth-section relative px-6 py-14 overflow-hidden">
      <!-- Lapisan Bunga Optik Kanan & Kiri (Berbeda kecepatan scroll) -->
      <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.42" class="scroll-depth pointer-events-none select-none absolute top-4 -right-24 w-64 opacity-45 -rotate-12 z-20" />
      <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.18" class="scroll-depth pointer-events-none select-none absolute bottom-10 -left-24 w-72 opacity-30 rotate-12 z-0" />

      <div class="text-center reveal-3d mb-9 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Assalamu&rsquo;alaikum Wr. Wb.</p>
        <h3 class="font-serif text-3xl font-semibold text-espresso mt-1">Mempelai Berbahagia</h3>
        <p class="text-xs text-espresso/75 mt-2 leading-relaxed max-w-xs mx-auto">
          Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri pernikahan putra-putri kami:
        </p>
      </div>

      <div class="space-y-8 relative z-10">
        <!-- Kartu Mempelai Wanita (Foto Realistis + Bunga 2D Timbul di Depan Bingkai) -->
        <article class="reveal-3d card-3d glass-card rounded-3xl p-6 pb-8 text-center relative" data-tilt-card>
          <div class="card-3d-inner">
            <div class="pop-photo relative w-44 h-52 mx-auto mb-5">
              <div class="w-full h-full rounded-t-[90px] rounded-b-2xl p-1.5 bg-gradient-to-tr from-gold-600 via-gold-300 to-blush shadow-xl">
                <div class="w-full h-full rounded-t-[84px] rounded-b-xl overflow-hidden bg-parchment">
                  <img src="{{ asset('tema/wedding-25d/images/bride.webp') }}" alt="Foto Aisyah Putri Maharani" class="w-full h-full object-cover object-top" />
                </div>
              </div>
              <!-- Ornamen Bunga 2D Timbul di Depan Bawah Foto -->
              <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" class="pop-flora pointer-events-none select-none absolute -bottom-4 -left-6 w-56 max-w-none drop-shadow-md" />
            </div>

            <span class="pop-badge inline-block px-3 py-0.5 rounded-full bg-gold-500/15 text-[10px] uppercase tracking-[0.24em] text-gold-700 font-semibold">Mempelai Wanita</span>
            <h4 class="font-script italic text-4xl text-espresso mt-1.5">Aisyah Putri</h4>
            <p class="font-serif text-lg font-semibold text-sage-900">Aisyah Putri Maharani, S.Ds.</p>
            <p class="text-xs text-espresso/70 mt-2 leading-relaxed">
              Putri kedua dari Bapak H. Hendra Kusuma<br />&amp; Ibu Hj. Siti Rahmawati
            </p>
          </div>
        </article>

        <div class="flex items-center justify-center reveal-3d">
          <span class="font-script italic text-5xl text-gold-600 drop-shadow-sm">&amp;</span>
        </div>

        <!-- Kartu Mempelai Pria (Foto Realistis + Bunga 2D Timbul di Depan Bingkai) -->
        <article class="reveal-3d card-3d glass-card rounded-3xl p-6 pb-8 text-center relative" data-tilt-card>
          <div class="card-3d-inner">
            <div class="pop-photo relative w-44 h-52 mx-auto mb-5">
              <div class="w-full h-full rounded-t-[90px] rounded-b-2xl p-1.5 bg-gradient-to-tr from-sage-700 via-gold-400 to-gold-300 shadow-xl">
                <div class="w-full h-full rounded-t-[84px] rounded-b-xl overflow-hidden bg-parchment">
                  <img src="{{ asset('tema/wedding-25d/images/groom.webp') }}" alt="Foto Rayhan Pratama Wijaya" class="w-full h-full object-cover object-top" />
                </div>
              </div>
              <!-- Ornamen Bunga 2D Timbul di Depan Bawah Foto -->
              <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" class="pop-flora pointer-events-none select-none absolute -bottom-4 -right-6 w-56 max-w-none scale-x-[-1] drop-shadow-md" />
            </div>

            <span class="pop-badge inline-block px-3 py-0.5 rounded-full bg-sage-100 text-[10px] uppercase tracking-[0.24em] text-sage-900 font-semibold">Mempelai Pria</span>
            <h4 class="font-script italic text-4xl text-espresso mt-1.5">Rayhan Pratama</h4>
            <p class="font-serif text-lg font-semibold text-sage-900">Rayhan Pratama Wijaya, S.T.</p>
            <p class="text-xs text-espresso/70 mt-2 leading-relaxed">
              Putra pertama dari Bapak Ir. Bambang Wijaya<br />&amp; Ibu Ratna Dewi Sari
            </p>
          </div>
        </article>
      </div>
    </section>

    <!-- =======================================================
         SECTION 4: RANGKAIAN ACARA (AKAD & RESEPSI — 3D POP-UP)
         ======================================================= -->
    <section id="acara" class="depth-section relative px-6 py-14 bg-parchment/75 overflow-hidden">
      <!-- Background Arch Parallax Optik -->
      <img src="{{ asset('tema/wedding-25d/images/arch-gold.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.25" class="scroll-depth pointer-events-none select-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[110%] max-w-none opacity-25 z-0" />
      <!-- Foreground Flower Sweep -->
      <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.46" class="scroll-depth pointer-events-none select-none absolute -bottom-6 left-0 w-full opacity-55 z-20" />

      <div class="text-center reveal-3d mb-8 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Save The Date</p>
        <h3 class="font-serif text-3xl font-semibold text-espresso mt-1">Rangkaian Acara</h3>
        <div class="ornament-divider mt-2">
          <i data-lucide="calendar-heart" class="w-4 h-4 text-gold-600"></i>
        </div>
      </div>

      <div class="space-y-6 relative z-10">
        <!-- Akad Nikah -->
        <div class="reveal-3d card-3d glass-card rounded-3xl p-6 text-center" data-tilt-card>
          <div class="card-3d-inner">
            <div class="pop-badge w-12 h-12 mx-auto rounded-2xl bg-gold-500/15 text-gold-700 flex items-center justify-center mb-3 shadow-sm">
              <i data-lucide="sparkles" class="w-5 h-5"></i>
            </div>
            <h4 class="font-serif text-2xl font-semibold text-espresso">Akad Nikah</h4>
            <p class="text-xs uppercase tracking-[0.2em] text-gold-700 font-semibold mt-1">Minggu, 20 Desember 2026</p>
            <div class="my-3 py-2.5 border-y border-gold-400/30 text-sm text-espresso/85 flex items-center justify-center gap-2">
              <i data-lucide="clock" class="w-4 h-4 text-gold-600"></i>
              <span>08.00 WIB &mdash; 10.00 WIB</span>
            </div>
            <p class="text-sm font-medium text-sage-900">Pendopo Taman Sari Heritage</p>
            <p class="text-xs text-espresso/70 mt-1">Jl. Melati Indah No. 18, Medan Baru, Kota Medan</p>
          </div>
        </div>

        <!-- Resepsi -->
        <div class="reveal-3d card-3d glass-card rounded-3xl p-6 text-center" data-tilt-card>
          <div class="card-3d-inner">
            <div class="pop-badge w-12 h-12 mx-auto rounded-2xl bg-sage-700/15 text-sage-700 flex items-center justify-center mb-3 shadow-sm">
              <i data-lucide="gem" class="w-5 h-5"></i>
            </div>
            <h4 class="font-serif text-2xl font-semibold text-espresso">Resepsi Pernikahan</h4>
            <p class="text-xs uppercase tracking-[0.2em] text-gold-700 font-semibold mt-1">Minggu, 20 Desember 2026</p>
            <div class="my-3 py-2.5 border-y border-gold-400/30 text-sm text-espresso/85 flex items-center justify-center gap-2">
              <i data-lucide="clock" class="w-4 h-4 text-gold-600"></i>
              <span>11.00 WIB &mdash; 14.30 WIB</span>
            </div>
            <p class="text-sm font-medium text-sage-900">Grand Ballroom Taman Sari Heritage</p>
            <p class="text-xs text-espresso/70 mt-1">Jl. Melati Indah No. 18, Medan Baru, Kota Medan</p>
            <div class="mt-4 flex flex-wrap justify-center gap-2 pop-badge">
              <span class="px-3 py-1 rounded-full bg-sage-100 text-sage-900 text-[11px] font-medium">
                Dresscode: Ivory / Sage / Pastel
              </span>
            </div>
          </div>
        </div>

        <!-- Tombol Peta Lokasi -->
        <div class="reveal-3d text-center pt-1 pb-4">
          <button id="btnOpenMapModal" type="button" class="inline-flex items-center gap-2 px-6 py-3 rounded-full btn-gold-shimmer text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:brightness-105 active:scale-95 transition">
            <i data-lucide="map-pin" class="w-4 h-4"></i>
            <span>Petunjuk Arah Lokasi</span>
          </button>
        </div>
      </div>
    </section>

    <!-- =======================================================
         SECTION 5: KISAH CINTA (LOVE STORY — SCROLL TIMBUL 3D)
         ======================================================= -->
    <section id="kisah" class="depth-section relative px-6 py-14 overflow-hidden">
      <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.38" class="scroll-depth pointer-events-none select-none absolute top-12 -left-24 w-60 opacity-35 rotate-45 z-20" />

      <div class="text-center reveal-3d mb-8 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Our Journey</p>
        <h3 class="font-serif text-3xl font-semibold text-espresso mt-1">Kisah Cinta Kami</h3>
      </div>

      <div class="relative pl-6 border-l-2 border-gold-400/50 space-y-6 z-10">
        <div class="reveal-3d relative glass-card rounded-2xl p-4">
          <span class="pop-badge absolute -left-[31px] top-4 w-4 h-4 rounded-full bg-gold-500 ring-4 ring-ivory"></span>
          <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-700">Oktober 2022</span>
          <h4 class="font-serif text-xl font-semibold text-espresso mt-0.5">Pertemuan Pertama</h4>
          <p class="text-xs text-espresso/75 mt-1 leading-relaxed">
            Berawal dari sebuah pameran desain arsitektur di kota kami, percakapan singkat tentang seni dan kopi menjadi awal cerita yang tak terduga.
          </p>
        </div>

        <div class="reveal-3d relative glass-card rounded-2xl p-4">
          <span class="pop-badge absolute -left-[31px] top-4 w-4 h-4 rounded-full bg-gold-500 ring-4 ring-ivory"></span>
          <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-700">Juni 2024</span>
          <h4 class="font-serif text-xl font-semibold text-espresso mt-0.5">Menyatukan Langkah</h4>
          <p class="text-xs text-espresso/75 mt-1 leading-relaxed">
            Melewati berbagai musim bersama mengajarkan kami arti saling mendengar, bertumbuh, dan menjaga komitmen dengan tulus.
          </p>
        </div>

        <div class="reveal-3d relative glass-card rounded-2xl p-4">
          <span class="pop-badge absolute -left-[31px] top-4 w-4 h-4 rounded-full bg-sage-700 ring-4 ring-ivory"></span>
          <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-sage-700">Agustus 2026 &rarr; Desember 2026</span>
          <h4 class="font-serif text-xl font-semibold text-espresso mt-0.5">Lamaran &amp; Menuju Halal</h4>
          <p class="text-xs text-espresso/75 mt-1 leading-relaxed">
            Dengan restu kedua keluarga besar, kami melangkah menuju ikatan suci pernikahan untuk membangun rumah tangga yang sakinah, mawaddah, warahmah.
          </p>
        </div>
      </div>
    </section>

    <!-- =======================================================
         SECTION 6: AMPLOP DIGITAL (WEDDING GIFT)
         ======================================================= -->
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
        <!-- Kartu Bank 1 -->
        <div class="reveal-3d card-3d rounded-2xl p-5 bg-gradient-to-br from-[#2B372A] via-[#3A4A38] to-[#232D22] text-ivory shadow-xl relative overflow-hidden" data-tilt-card>
          <div class="card-3d-inner">
            <div class="flex items-center justify-between">
              <span class="text-xs uppercase tracking-[0.2em] text-gold-300 font-semibold">Bank BCA</span>
              <i data-lucide="credit-card" class="w-5 h-5 text-gold-300/80"></i>
            </div>
            <p class="font-mono text-lg tracking-[0.16em] mt-4 font-medium" id="rekBca">8290 4412 0987</p>
            <p class="text-xs text-ivory/80 mt-1">a.n. Aisyah Putri Maharani</p>
            <button type="button" data-copy="829044120987" data-label="Nomor rekening BCA" class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-gold-500/25 border border-gold-300/40 text-gold-300 text-xs hover:bg-gold-500/40 active:scale-95 transition">
              <i data-lucide="copy" class="w-3.5 h-3.5"></i>
              <span>Salin Nomor Rekening</span>
            </button>
          </div>
        </div>

        <!-- Kartu Bank 2 -->
        <div class="reveal-3d card-3d rounded-2xl p-5 bg-gradient-to-br from-[#6B5022] via-[#8F6C2F] to-[#57401A] text-ivory shadow-xl relative overflow-hidden" data-tilt-card>
          <div class="card-3d-inner">
            <div class="flex items-center justify-between">
              <span class="text-xs uppercase tracking-[0.2em] text-ivory/90 font-semibold">Bank Mandiri</span>
              <i data-lucide="wallet" class="w-5 h-5 text-ivory/80"></i>
            </div>
            <p class="font-mono text-lg tracking-[0.16em] mt-4 font-medium">1050 0198 7654 3</p>
            <p class="text-xs text-ivory/85 mt-1">a.n. Rayhan Pratama Wijaya</p>
            <button type="button" data-copy="1050019876543" data-label="Nomor rekening Mandiri" class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs hover:bg-white/25 active:scale-95 transition">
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
        <p class="text-[11px] uppercase tracking-[0.26em] text-gold-700 font-semibold">Konfirmasi Kehadiran</p>
        <h3 class="font-serif text-3xl font-semibold text-espresso mt-1">RSVP &amp; Ucapan Doa</h3>
      </div>

      <!-- Ringkasan Kehadiran -->
      <div class="reveal-3d grid grid-cols-3 gap-2.5 mb-6 text-center">
        <div class="glass-card rounded-2xl py-3 px-2">
          <div id="statHadir" class="font-serif text-2xl font-bold text-sage-700">2</div>
          <div class="text-[10px] uppercase tracking-wider text-espresso/65">Hadir</div>
        </div>
        <div class="glass-card rounded-2xl py-3 px-2">
          <div id="statRagu" class="font-serif text-2xl font-bold text-gold-700">1</div>
          <div class="text-[10px] uppercase tracking-wider text-espresso/65">Ragu</div>
        </div>
        <div class="glass-card rounded-2xl py-3 px-2">
          <div id="statTidak" class="font-serif text-2xl font-bold text-blush">0</div>
          <div class="text-[10px] uppercase tracking-wider text-espresso/65">Berhalangan</div>
        </div>
      </div>

      <!-- Form Ucapan -->
      <form id="rsvpForm" class="reveal-3d glass-card rounded-3xl p-5 space-y-3.5 mb-6">
        <div>
          <label for="inputName" class="block text-xs font-medium text-espresso/80 mb-1">Nama Lengkap</label>
          <input id="inputName" type="text" required placeholder="Masukkan nama Anda" class="w-full rounded-xl bg-ivory border border-gold-400/40 px-3.5 py-2.5 text-sm text-espresso focus:outline-none focus:ring-2 focus:ring-gold-500/50" />
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label for="inputStatus" class="block text-xs font-medium text-espresso/80 mb-1">Kehadiran</label>
            <select id="inputStatus" class="w-full rounded-xl bg-ivory border border-gold-400/40 px-3.5 py-2.5 text-sm text-espresso focus:outline-none focus:ring-2 focus:ring-gold-500/50">
              <option value="Hadir">Hadir</option>
              <option value="Ragu">Masih Ragu</option>
              <option value="Berhalangan">Berhalangan</option>
            </select>
          </div>
          <div>
            <label for="inputCount" class="block text-xs font-medium text-espresso/80 mb-1">Jumlah Tamu</label>
            <select id="inputCount" class="w-full rounded-xl bg-ivory border border-gold-400/40 px-3.5 py-2.5 text-sm text-espresso focus:outline-none focus:ring-2 focus:ring-gold-500/50">
              <option value="1">1 Orang</option>
              <option value="2">2 Orang</option>
              <option value="3">3 Orang</option>
              <option value="4">4 Orang</option>
            </select>
          </div>
        </div>

        <div>
          <label for="inputMessage" class="block text-xs font-medium text-espresso/80 mb-1">Ucapan &amp; Doa</label>
          <textarea id="inputMessage" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..." class="w-full rounded-xl bg-ivory border border-gold-400/40 px-3.5 py-2.5 text-sm text-espresso focus:outline-none focus:ring-2 focus:ring-gold-500/50 resize-none"></textarea>
        </div>

        <button type="submit" class="btn-gold-shimmer w-full py-3 rounded-xl text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:brightness-105 active:scale-[0.98] transition flex items-center justify-center gap-2">
          <i data-lucide="send" class="w-3.5 h-3.5"></i>
          <span>Kirim Ucapan</span>
        </button>
      </form>

      <!-- Daftar Ucapan -->
      <div id="wishesList" class="space-y-3 max-h-80 overflow-y-auto pr-1"></div>
    </section>

    <!-- =======================================================
         FOOTER PENUTUP DENGAN BUNGA 2D TIMBUL
         ======================================================= -->
    <footer class="depth-section relative px-6 pt-8 pb-12 text-center overflow-hidden">
      <div class="reveal-3d space-y-2 relative z-10">
        <p class="text-xs text-espresso/75 max-w-xs mx-auto leading-relaxed">
          Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.
        </p>
        <p class="font-script italic text-4xl text-gold-700 pt-2">Aisyah &amp; Rayhan</p>
        <p class="text-[11px] text-espresso/55 tracking-widest uppercase">Template Undangan 2.5D &bull; HTML, Tailwind &amp; JS</p>
      </div>
      <img src="{{ asset('tema/wedding-25d/images/flora-fg.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.28" class="scroll-depth w-full max-w-sm mx-auto mt-4 opacity-90 pointer-events-none select-none" />
    </footer>

    <!-- =======================================================
         BOTTOM FLOATING GLASS NAVIGATION
         ======================================================= -->
    <nav id="bottomNav" aria-label="Navigasi Undangan" class="fixed bottom-4 left-1/2 -translate-x-1/2 z-50 w-[calc(100%-2rem)] max-w-[400px] glass-card rounded-full px-3 py-2 flex items-center justify-around shadow-xl opacity-0 pointer-events-none transition-opacity duration-700">
      <a href="#beranda" data-nav="beranda" class="nav-link flex flex-col items-center gap-0.5 px-2.5 py-1 rounded-full text-gold-700 transition">
        <i data-lucide="home" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Beranda</span>
      </a>
      <a href="#mempelai" data-nav="mempelai" class="nav-link flex flex-col items-center gap-0.5 px-2.5 py-1 rounded-full text-espresso/60 hover:text-gold-700 transition">
        <i data-lucide="heart" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Mempelai</span>
      </a>
      <a href="#acara" data-nav="acara" class="nav-link flex flex-col items-center gap-0.5 px-2.5 py-1 rounded-full text-espresso/60 hover:text-gold-700 transition">
        <i data-lucide="calendar" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Acara</span>
      </a>
      <a href="#hadiah" data-nav="hadiah" class="nav-link flex flex-col items-center gap-0.5 px-2.5 py-1 rounded-full text-espresso/60 hover:text-gold-700 transition">
        <i data-lucide="gift" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Hadiah</span>
      </a>
      <a href="#rsvp" data-nav="rsvp" class="nav-link flex flex-col items-center gap-0.5 px-2.5 py-1 rounded-full text-espresso/60 hover:text-gold-700 transition">
        <i data-lucide="message-circle-heart" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">RSVP</span>
      </a>
    </nav>
  </main>

  <!-- =========================================================
       MODAL UJI NAMA TAMU (?to=...) & ULANGI ANIMASI SAMPUL
       ========================================================= -->
  <div id="guestModal" class="fixed inset-0 z-[70] bg-black/55 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-ivory border border-gold-400/50 rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4">
      <div class="flex items-center justify-between">
        <h4 class="font-serif text-xl font-semibold text-espresso">Uji Tamu &amp; Ulangi 3D</h4>
        <button type="button" data-close-modal="guestModal" class="p-1.5 rounded-full hover:bg-parchment text-espresso/70">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <p class="text-xs text-espresso/75 leading-relaxed">
        Template ini otomatis membaca parameter URL <code class="px-1.5 py-0.5 rounded bg-parchment text-gold-700">?to=Nama%20Tamu</code>. Ubah nama tamu dan ulangi animasi timbul 3D saat membuka sampul:
      </p>
      <input id="guestTestInput" type="text" placeholder="Contoh: Budi Santoso &amp; Keluarga" class="w-full rounded-xl bg-white border border-gold-400/50 px-3.5 py-2.5 text-sm text-espresso focus:outline-none focus:ring-2 focus:ring-gold-500/50" />
      <div class="flex gap-2">
        <button id="btnApplyGuest" type="button" class="flex-1 btn-gold-shimmer py-2.5 rounded-xl text-white text-xs font-semibold uppercase tracking-wider">
          Terapkan &amp; Ulangi Sampul 3D
        </button>
      </div>
    </div>
  </div>

  <!-- =========================================================
       MODAL PETA LOKASI
       ========================================================= -->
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
        <p class="font-serif text-lg font-semibold text-espresso">Pendopo Taman Sari Heritage</p>
        <p class="text-xs text-espresso/75">Jl. Melati Indah No. 18, Medan Baru, Kota Medan, Sumatera Utara</p>
      </div>
      <div class="flex gap-2">
        <button type="button" data-copy="Pendopo Taman Sari Heritage, Jl. Melati Indah No. 18, Medan Baru, Kota Medan" data-label="Alamat lokasi" class="flex-1 py-2.5 px-3 rounded-xl border border-gold-500/40 text-gold-700 text-xs font-semibold hover:bg-parchment transition">
          Salin Alamat
        </button>
        <a href="https://maps.google.com/?q=Medan+Baru+Kota+Medan" target="_blank" rel="noopener noreferrer" class="flex-1 py-2.5 px-3 rounded-xl btn-gold-shimmer text-white text-xs font-semibold inline-flex items-center justify-center gap-1.5">
          <span>Google Maps</span>
          <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
        </a>
      </div>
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

      // =======================================================
      // 1. INISIALISASI IKON & PARAMETER TAMU (?to=Nama%20Tamu)
      // =======================================================
      if (window.lucide) {
        window.lucide.createIcons();
      }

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
      // 2. TOAST NOTIFICATION & COPY HELPER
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
      // 3. ENGINE GERAK 2.5D / PSEUDO-3D (AUTO + MOUSE + GYRO + SCROLL OPTIK)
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

      btnMotionMode.addEventListener('click', () => {
        motionIdx = (motionIdx + 1) % motionModes.length;
        const mode = motionModes[motionIdx];
        motionBadge.textContent = motionLabels[mode];
        showToast(motionNames[mode]);
      });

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
          // Progress -1 (di bawah layar) sampai +1 (di atas layar)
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

        const tiltX = (motionState.currX * 4.5).toFixed(2) + 'deg';
        const tiltY = (-motionState.currY * 3.4).toFixed(2) + 'deg';
        const shiftX = (motionState.currX * 12).toFixed(2) + 'px';
        const shiftY = (motionState.currY * 9).toFixed(2) + 'px';

        rootStyle.setProperty('--tilt-x', tiltX);
        rootStyle.setProperty('--tilt-y', tiltY);
        rootStyle.setProperty('--shift-x', shiftX);
        rootStyle.setProperty('--shift-y', shiftY);
        rootStyle.setProperty('--scroll-shift', (clampedScroll * 0.55).toFixed(2) + 'px');

        updateScrollOpticalDepth();
        requestAnimationFrame(animate3DStage);
      }
      requestAnimationFrame(animate3DStage);

      // Efek 3D Tilt Interaktif pada Kartu Mempelai, Acara & Hadiah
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
      // 4. PARTIKEL KELOPAK BUNGA & CAHAYA EMAS 2.5D (CANVAS)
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

      // =======================================================
      // 5. MUSIK ROMANTIS (WEB AUDIO API HARP / PIANO SYNTH)
      // =======================================================
      let audioCtx = null;
      let isMusicPlaying = false;
      let musicInterval = null;
      let noteStep = 0;

      const melodyHz = [
        261.63, 329.63, 392.00, 493.88, 587.33, 493.88, 392.00, 329.63,
        220.00, 261.63, 329.63, 392.00, 493.88, 392.00, 329.63, 261.63,
        174.61, 220.00, 261.63, 329.63, 392.00, 329.63, 261.63, 220.00,
        196.00, 246.94, 293.66, 329.63, 392.00, 329.63, 293.66, 246.94
      ];

      function playSoftNote(freq) {
        if (!audioCtx || audioCtx.state !== 'running') return;
        const now = audioCtx.currentTime;
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(freq, now);

        gain.gain.setValueAtTime(0.0001, now);
        gain.gain.exponentialRampToValueAtTime(0.045, now + 0.06);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + 1.65);

        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start(now);
        osc.stop(now + 1.7);
      }

      const btnMusic = document.getElementById('btnMusic');
      function setMusicUI(playing) {
        if (playing) {
          btnMusic.classList.add('spin-slow', 'bg-gold-500/20');
        } else {
          btnMusic.classList.remove('spin-slow', 'bg-gold-500/20');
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
          playSoftNote(melodyHz[noteStep % melodyHz.length]);
          noteStep++;
          musicInterval = setInterval(() => {
            if (!isMusicPlaying) return;
            playSoftNote(melodyHz[noteStep % melodyHz.length]);
            noteStep++;
          }, 560);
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
      // 6. BUKA UNDANGAN (PINTU 3D TERBUKA + SEMUA ELEMEN TIMBUL)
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
        document.body.classList.remove('locked');

        // Tutup pintu terlebih dahulu lalu picu keyframe 200% -> 100%
        setTimeout(() => {
          gateOverlay.classList.add('opened');
        }, 480);

        setTimeout(() => {
          requestAnimationFrame(() => {
            berandaEl.classList.add('stage-opened');
            floatingControls.classList.remove('opacity-0', 'pointer-events-none');
            bottomNav.classList.remove('opacity-0', 'pointer-events-none');
          });
        }, 540);
      });

      // =======================================================
      // 7. COUNTDOWN TIMER & SIMPAN KE KALENDER (.ICS)
      // =======================================================
      const weddingDate = new Date('2026-12-20T08:00:00+07:00').getTime();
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
          'PRODID:-//Undangan2.5D//AisyahRayhan//ID',
          'BEGIN:VEVENT',
          'DTSTART:20261220T010000Z',
          'DTEND:20261220T073000Z',
          'SUMMARY:Pernikahan Aisyah & Rayhan',
          'LOCATION:Pendopo Taman Sari Heritage, Jl. Melati Indah No. 18, Medan',
          'DESCRIPTION:Akad Nikah & Resepsi Pernikahan Aisyah Putri Maharani & Rayhan Pratama Wijaya.',
          'END:VEVENT',
          'END:VCALENDAR'
        ].join('\r\n');
        const blob = new Blob([ics], { type: 'text/calendar;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'Pernikahan-Aisyah-Rayhan.ics';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(url), 1000);
        showToast('File kalender (.ics) diunduh');
      });

      // =======================================================
      // 8. SCROLL POP-UP 3D REVEAL (TIMBUL & LIPAT ULANG HALUS)
      // =======================================================
      const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
          } else if (entry.boundingClientRect.top > window.innerHeight * 0.9) {
            // Reset saat elemen kembali ke bawah viewport agar efek timbul 3D terasa lagi saat scroll ulang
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

      // =======================================================
      // 9. RSVP & BUKU UCAPAN (IN-MEMORY + LOCALSTORAGE SAFE)
      // =======================================================
      const STORAGE_KEY = 'undangan_25d_wishes_v1';
      const defaultWishes = [
        {
          id: 'w1',
          name: 'Nadia & Dimas',
          status: 'Hadir',
          count: '2',
          message: 'Barakallahu lakuma wa baraka alaikuma! Semoga menjadi keluarga yang sakinah, mawaddah, warahmah sampai Jannah.',
          time: '2 jam yang lalu'
        },
        {
          id: 'w2',
          name: 'dr. Fajar Pratama',
          status: 'Hadir',
          count: '2',
          message: 'Selamat menempuh hidup baru Aisyah dan Rayhan. InsyaAllah hadir di acara resepsi!',
          time: '5 jam yang lalu'
        },
        {
          id: 'w3',
          name: 'Rina Marlina',
          status: 'Ragu',
          count: '1',
          message: 'MasyaAllah, efek timbul 3D-nya mewah sekali! Doa terbaik untuk kelancaran acara kalian berdua.',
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
            ? 'bg-sage-100 text-sage-900'
            : (w.status === 'Ragu' ? 'bg-gold-300/35 text-gold-700' : 'bg-blush/20 text-espresso');
          return `
            <div class="glass-card rounded-2xl p-4 space-y-1.5">
              <div class="flex items-center justify-between gap-2">
                <span class="font-semibold text-sm text-espresso truncate">${escapeHtml(w.name)}</span>
                <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-semibold ${badgeCls}">
                  ${escapeHtml(w.status)}${w.status === 'Hadir' ? ' (' + escapeHtml(w.count) + ')' : ''}
                </span>
              </div>
              <p class="text-xs text-espresso/80 leading-relaxed">${escapeHtml(w.message)}</p>
              <p class="text-[10px] text-espresso/45">${escapeHtml(w.time)}</p>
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
          id: 'w_' + Date.now(),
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
      // 10. MODALS (UJI TAMU & PETA LOKASI)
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

      document.getElementById('btnGuestModal').addEventListener('click', () => openModal('guestModal'));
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