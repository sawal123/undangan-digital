<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Undangan Pernikahan Glasshouse 3D — Naira &amp; Keenan</title>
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
            alabaster: '#F9F7F2',
            linen: '#EFECE3',
            emeralddeep: {
              950: '#0E1F19',
              900: '#162E25',
              800: '#214235',
              600: '#356653',
              200: '#D4E4DC'
            },
            champagne: {
              200: '#F2E5C6',
              300: '#E5CFA0',
              400: '#D4B475',
              500: '#B8924A',
              600: '#947030'
            }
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
      background-color: #0E1F19;
      color: #162E25;
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    body.locked {
      overflow: hidden;
      height: 100vh;
    }

    .desktop-ambient {
      position: fixed;
      inset: 0;
      background-image: url("{{ asset('tema/glasshouse-3d/images/bg-conservatory.jpg') }}");
      background-size: cover;
      background-position: center;
      filter: blur(24px) brightness(0.38) saturate(1.1);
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
      background: #F9F7F2;
      box-shadow: 0 25px 80px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(212, 180, 117, 0.28);
      overflow-x: hidden;
    }

    /* =========================================================
       3D CAMERA DOLLY: ZOOM-OUT -> ZOOM-IN DENGAN ASSET 2D
       ========================================================= */
    .stage-3d {
      perspective: 1200px;
      transform-style: preserve-3d;
      overflow: hidden;
      position: relative;
    }

    .camera-dolly {
      position: relative;
      width: 100%;
      height: 100%;
      transform-style: preserve-3d;
      transform: scale(1.85) translate3d(0, -10px, 180px);
      opacity: 0;
      will-change: transform, opacity;
    }

    .stage-opened .camera-dolly {
      animation: dollyStageOut 4.2s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @keyframes dollyStageOut {
      0% { transform: scale(1.85) translate3d(0, -10px, 180px); opacity: 0; }
      15% { opacity: 1; }
      100% { transform: scale(1) translate3d(0, 0, 0); opacity: 1; }
    }

    .scene-3d {
      position: relative;
      width: 100%;
      height: 100%;
      transform-style: preserve-3d;
      transform: rotateY(var(--tilt-x)) rotateX(var(--tilt-y));
      transition: transform 0.2s ease-out;
      will-change: transform;
    }

    /* Plane 0: Far Background (bleed lebih besar agar sisi tidak terpotong saat goyang) */
    .plane-bg {
      position: absolute;
      inset: -16%;
      z-index: 1;
      transform: translate3d(calc(var(--shift-x) * -0.25), calc(var(--shift-y) * -0.25 + var(--scroll-shift) * 0.55), -140px);
    }
    .plane-bg > img {
      transform: scale(1.72);
      filter: blur(12px);
      will-change: transform, filter;
    }
    .stage-opened .plane-bg > img {
      animation: bgPullBack 4.4s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    @keyframes bgPullBack {
      0% { transform: scale(1.72); filter: blur(12px); }
      100% { transform: scale(1.16); filter: blur(0px); }
    }

    /* Plane 1: Sunbeams */
    .plane-rays {
      position: absolute;
      inset: -10%;
      z-index: 2;
      background:
        radial-gradient(circle at 50% 16%, rgba(255, 245, 212, 0.72), transparent 56%),
        conic-gradient(from 165deg at 50% 0%, transparent 0deg, rgba(255, 236, 188, 0.24) 22deg, transparent 50deg, rgba(242, 229, 198, 0.16) 80deg, transparent 115deg);
      mix-blend-mode: screen;
      pointer-events: none;
    }

    /* Plane 2: Victorian Glasshouse Arch (200% -> 100%, simetris tidak terpotong) */
    .plane-arch {
      position: absolute;
      left: 50%;
      top: 46%;
      width: 98%;
      max-width: 440px;
      z-index: 5;
      pointer-events: none;
      transform: translate3d(calc(-50% + var(--shift-x) * 0.55), calc(-50% + var(--shift-y) * 0.42 + var(--scroll-shift) * -0.35), 75px);
      filter: drop-shadow(0 16px 26px rgba(14, 31, 25, 0.28));
    }
    .plane-arch > img {
      opacity: 0;
      transform: scale(1.95) translateY(-16px);
      filter: blur(9px);
      will-change: transform, opacity, filter;
    }
    .stage-opened .plane-arch > img {
      animation: archPullBack 4.0s cubic-bezier(0.22, 1, 0.36, 1) 0.2s forwards;
    }
    @keyframes archPullBack {
      0% { opacity: 0; transform: scale(1.95) translateY(-16px); filter: blur(9px); }
      25% { opacity: 1; }
      100% { opacity: 1; transform: scale(1) translateY(0); filter: blur(0px); }
    }

    /* Plane 3: Couple Portrait Card (200% -> 100%, blur -> tajam) */
    .plane-couple {
      position: absolute;
      left: 50%;
      top: 47%;
      width: 55%;
      max-width: 238px;
      z-index: 4;
      transform: translate3d(calc(-50% + var(--shift-x) * 0.35), calc(-50% + var(--shift-y) * 0.28 + var(--scroll-shift) * 0.15), 38px);
    }

    .glasshouse-frame {
      position: relative;
      width: 100%;
      aspect-ratio: 3 / 4.35;
      border-radius: 999px 999px 22px 22px;
      padding: 6px;
      background: linear-gradient(145deg, #F5E6C4, #B8924A 48%, #735420 100%);
      box-shadow: 0 28px 55px rgba(14, 31, 25, 0.48), inset 0 1px 2px rgba(255, 255, 255, 0.85);
      opacity: 0;
      transform: perspective(900px) scale(1.75) translate3d(0, -18px, 140px);
      filter: blur(14px);
      will-change: transform, opacity, filter;
    }
    .stage-opened .glasshouse-frame {
      animation: couplePullBack 3.8s cubic-bezier(0.22, 1, 0.36, 1) 0.75s forwards;
    }
    @keyframes couplePullBack {
      0% {
        opacity: 0;
        transform: perspective(900px) scale(1.75) translate3d(0, -18px, 140px);
        filter: blur(14px);
      }
      30% {
        opacity: 0.85;
        filter: blur(5px);
      }
      100% {
        opacity: 1;
        transform: perspective(900px) scale(1) translate3d(0, 0, 0);
        filter: blur(0px);
      }
    }

    .glasshouse-frame-inner {
      width: 100%;
      height: 100%;
      border-radius: 999px 999px 17px 17px;
      overflow: hidden;
      background: #D4E4DC;
      position: relative;
    }

    /* Plane 4: Foreground Botanicals (200% -> 100%, blur -> tajam) */
    .plane-fg-bottom {
      position: absolute;
      left: -4%;
      right: -4%;
      bottom: -2%;
      width: 108%;
      z-index: 6;
      pointer-events: none;
      transform: translate3d(calc(var(--shift-x) * 1.05), calc(var(--shift-y) * 0.85 + var(--scroll-shift) * -0.75), 130px);
      filter: drop-shadow(0 -8px 20px rgba(14, 31, 25, 0.24));
    }
    .plane-fg-bottom > img {
      opacity: 0;
      transform: scale(1.95) translateY(20px);
      filter: blur(10px);
      will-change: transform, opacity, filter;
    }
    .stage-opened .plane-fg-bottom > img {
      animation: floraPullBack 3.8s cubic-bezier(0.22, 1, 0.36, 1) 0.35s forwards;
    }

    .plane-fg-top {
      position: absolute;
      top: -5%;
      left: 50%;
      width: 106%;
      z-index: 6;
      pointer-events: none;
      transform: translate3d(calc(-50% + var(--shift-x) * 0.85), calc(var(--shift-y) * 0.55), 100px) rotate(180deg);
      filter: drop-shadow(0 10px 18px rgba(14, 31, 25, 0.22));
    }
    .plane-fg-top > img {
      opacity: 0;
      transform: scale(1.95) translateY(20px);
      filter: blur(10px);
      will-change: transform, opacity, filter;
    }
    .stage-opened .plane-fg-top > img {
      animation: floraPullBack 3.8s cubic-bezier(0.22, 1, 0.36, 1) 0.35s forwards;
    }

    @keyframes floraPullBack {
      0% { opacity: 0; transform: scale(1.95) translateY(20px); filter: blur(10px); }
      30% { opacity: 1; }
      100% { opacity: 1; transform: scale(1) translateY(0); filter: blur(0px); }
    }

    /* Plane 4b: Dreamy Clouds at the base of the gapura (agar tidak mengambang) */
    .plane-clouds {
      position: absolute;
      left: -10%;
      right: -10%;
      top: 63%;
      width: 120%;
      height: 220px;
      z-index: 6;
      pointer-events: none;
      transform: translate3d(calc(var(--shift-x) * 0.8), calc(var(--shift-y) * 0.6 + var(--scroll-shift) * -0.52), 92px);
    }
    .cloud-layer {
      position: relative;
      width: 100%;
      height: 100%;
      opacity: 0;
      transform: scale(1.75) translateY(20px);
      filter: blur(10px);
      will-change: transform, opacity, filter;
    }
    .stage-opened .cloud-layer {
      animation: cloudPullBack 4.0s cubic-bezier(0.22, 1, 0.36, 1) 0.25s forwards;
    }
    @keyframes cloudPullBack {
      0% { opacity: 0; transform: scale(1.75) translateY(20px); filter: blur(10px); }
      30% { opacity: 0.95; }
      100% { opacity: 0.95; transform: scale(1) translateY(0); filter: blur(0px); }
    }
    .cloud-puff {
      position: absolute;
      border-radius: 9999px;
      background: radial-gradient(circle at 50% 42%, rgba(255, 253, 248, 0.98) 0%, rgba(249, 247, 242, 0.9) 48%, rgba(249, 247, 242, 0) 76%);
      filter: blur(6px);
      animation: cloudDrift 9s ease-in-out infinite alternate;
    }
    @keyframes cloudDrift {
      0% { transform: translateX(-8px) scale(1); }
      100% { transform: translateX(8px) scale(1.04); }
    }

    /* Hero Text & Card Zoom-In (muncul setelah pengantin diperlihatkan) */
    .hero-zoom-title {
      opacity: 0;
      transform: translate3d(0, -20px, 0) scale(0.88);
      will-change: transform, opacity;
    }
    .stage-opened .hero-zoom-title {
      animation: uiFadeZoomIn 1.6s cubic-bezier(0.22, 1, 0.36, 1) 2.9s forwards;
    }

    .hero-zoom-card {
      opacity: 0;
      transform: perspective(900px) translate3d(0, 36px, -40px) scale(0.88);
      will-change: transform, opacity;
    }
    .stage-opened .hero-zoom-card {
      animation: uiCardZoomIn 1.6s cubic-bezier(0.22, 1, 0.36, 1) 3.1s forwards;
    }

    @keyframes uiFadeZoomIn {
      0% { opacity: 0; transform: translate3d(0, -20px, 0) scale(0.88); }
      100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
    }
    @keyframes uiCardZoomIn {
      0% { opacity: 0; transform: perspective(900px) translate3d(0, 36px, -40px) scale(0.88); }
      100% { opacity: 1; transform: perspective(900px) translate3d(0, 0, 0) scale(1); }
    }

    /* =========================================================
       COVER GATE (PINTU KACA CONSERVATORY 3D)
       ========================================================= */
    .gate-overlay {
      position: fixed;
      inset: 0;
      z-index: 60;
      display: flex;
      justify-content: center;
      background: radial-gradient(circle at center, rgba(22, 46, 37, 0.72), rgba(10, 22, 17, 0.95));
      perspective: 1400px;
      transition: opacity 0.55s ease, visibility 0.55s ease;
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
      background: #F9F7F2;
      transform-style: preserve-3d;
    }

    .gate-content {
      position: relative;
      z-index: 30;
      transition: transform 0.85s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.65s ease;
    }
    .gate-overlay.opening .gate-content {
      transform: translateZ(110px) scale(1.12);
      opacity: 0;
    }

    /* Scroll Reveal 3D */
    .depth-section { perspective: 1000px; }
    .scroll-depth { will-change: transform; transition: transform 0.08s linear; }

    .reveal-3d {
      opacity: 0;
      transform: perspective(950px) translate3d(0, 48px, -60px) scale(0.9);
      transition: opacity 0.78s ease, transform 0.95s cubic-bezier(0.22, 1.2, 0.36, 1);
    }
    .reveal-3d.is-visible {
      opacity: 1;
      transform: perspective(950px) translate3d(0, 0, 0) scale(1);
    }

    .card-3d {
      transform-style: preserve-3d;
      transition: transform 0.22s ease-out;
      will-change: transform;
    }
    .card-3d-inner { transform: translateZ(18px); }

    .glass-card {
      background: rgba(249, 247, 242, 0.86);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid rgba(184, 146, 74, 0.36);
      box-shadow: 0 12px 35px rgba(14, 31, 25, 0.09);
    }

    .btn-emerald-shimmer {
      background: linear-gradient(120deg, #162E25, #214235, #B8924A, #162E25);
      background-size: 230% 230%;
      animation: shimmerMove 5s ease infinite;
    }

    @keyframes shimmerMove {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }

    @keyframes spinSlow {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    .spin-slow { animation: spinSlow 7s linear infinite; }

    @media (prefers-reduced-motion: reduce) {
      .camera-dolly, .plane-bg, .plane-arch, .plane-couple, .plane-fg-left, .plane-fg-right, .plane-fg-top, .hero-zoom-title, .hero-zoom-card, .reveal-3d {
        transition: none !important;
        opacity: 1 !important;
        transform: none !important;
      }
      .btn-emerald-shimmer, .spin-slow { animation: none !important; }
    }
  </style>
</head>
<body class="locked antialiased selection:bg-champagne-300/40 selection:text-emeralddeep-950">
  <div class="desktop-ambient" aria-hidden="true"></div>

  <!-- SAMPUL / COVER UNDANGAN GLASSHOUSE 3D -->
  <div id="gateOverlay" class="gate-overlay" role="dialog" aria-modal="true" aria-label="Sampul Undangan Glasshouse 3D">
    <div class="gate-container stage-3d flex flex-col items-center justify-between py-10 px-6 text-center">
      <div class="absolute inset-0 pointer-events-none z-10 overflow-hidden">
        <img src="{{ asset('tema/glasshouse-3d/images/bg-conservatory.jpg') }}" alt="Botanical Glasshouse" class="w-full h-full object-cover" />
        <img src="{{ asset('tema/glasshouse-3d/images/arch-glasshouse.webp') }}" alt="Gerbang Glasshouse" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[98%] max-w-[440px] opacity-85" />
        <div class="absolute left-[-10%] right-[-10%] top-[63%] h-[180px] pointer-events-none">
          <div class="cloud-puff" style="left: -4%; top: 10px; width: 48%; height: 130px;"></div>
          <div class="cloud-puff" style="left: 24%; top: 24px; width: 52%; height: 140px; animation-delay: -3s;"></div>
          <div class="cloud-puff" style="right: -4%; top: 8px; width: 48%; height: 130px; animation-delay: -5s;"></div>
        </div>
        <img src="{{ asset('tema/glasshouse-3d/images/flora-garland.webp') }}" alt="Rangkaian Bunga" class="absolute -bottom-3 left-1/2 -translate-x-1/2 w-[106%] max-w-none" />
        <div class="absolute inset-0 bg-gradient-to-b from-alabaster/55 via-transparent to-alabaster/65"></div>
      </div>

      <div class="gate-content flex flex-col items-center justify-between h-full w-full py-4">
        <div class="space-y-1.5 mt-4">
          <span class="inline-block px-3.5 py-1 rounded-full bg-alabaster/90 border border-champagne-500/45 text-[11px] uppercase tracking-[0.26em] text-emeralddeep-800 font-semibold shadow-sm">
            Glasshouse 3D Wedding
          </span>
          <h1 class="font-script italic text-5xl sm:text-6xl text-emeralddeep-950 drop-shadow-[0_2px_12px_rgba(249,247,242,0.96)] pt-2 leading-tight">
            Naira &amp; Keenan
          </h1>
          <p class="font-serif text-base tracking-[0.22em] text-emeralddeep-800 uppercase font-semibold">
            24 &bull; Januari &bull; 2027
          </p>
        </div>

        <div class="my-auto relative">
          <div class="w-36 h-36 rounded-full bg-alabaster/92 border-2 border-champagne-400 shadow-2xl flex flex-col items-center justify-center relative">
            <div class="absolute inset-1.5 rounded-full border border-dashed border-champagne-500/60"></div>
            <i data-lucide="flower-2" class="w-4 h-4 text-champagne-600 mb-0.5"></i>
            <span class="font-serif italic text-4xl text-emeralddeep-900 tracking-wider leading-none">N &amp; K</span>
            <span class="text-[9px] tracking-[0.24em] uppercase text-champagne-600 mt-1 font-semibold">3D Zoom</span>
          </div>
        </div>

        <div class="w-full max-w-xs space-y-4 mb-4">
          <div class="glass-card rounded-2xl px-5 py-4">
            <p class="text-[11px] uppercase tracking-[0.2em] text-emeralddeep-600">Kepada Yth. Bapak/Ibu/Saudara/i</p>
            <p id="coverGuestName" class="font-serif text-2xl font-semibold text-emeralddeep-950 mt-1 truncate">
              Tamu Undangan
            </p>
            <p class="text-[11px] text-emeralddeep-800/65 mt-0.5">Di Tempat</p>
          </div>

          <button id="btnOpenInvitation" type="button" class="btn-emerald-shimmer w-full py-3.5 px-6 rounded-full text-white font-medium text-sm tracking-wider uppercase shadow-lg shadow-emeralddeep-900/35 hover:brightness-110 active:scale-95 transition flex items-center justify-center gap-2.5">
            <i data-lucide="mail-open" class="w-4 h-4"></i>
            <span>Buka Undangan</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- KONTEN UTAMA -->
  <main class="invitation-shell pb-24">
    <canvas id="petalCanvas" class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-[448px] h-full pointer-events-none z-40"></canvas>

    <!-- Floating Music Button -->
    <div id="floatingControls" class="fixed top-4 right-4 sm:right-[max(1rem,calc(50%-212px))] z-50 flex flex-col gap-2 opacity-0 pointer-events-none transition-opacity duration-700">
      <button id="btnMusic" type="button" title="Putar / Jeda Musik" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-emeralddeep-800 hover:bg-white active:scale-95 transition">
        <i id="iconMusic" data-lucide="music" class="w-4 h-4"></i>
      </button>
    </div>

    <!-- SECTION 1: HERO 3D DIORAMA (ZOOM-OUT -> ZOOM-IN DENGAN ASSET 2D) -->
    <section id="beranda" class="stage-3d min-h-[100svh] flex flex-col justify-between relative">
      <div class="camera-dolly absolute inset-0">
        <div class="scene-3d">
          <!-- Plane 0: Far Glasshouse Background -->
          <div class="plane-bg">
            <img src="{{ asset('tema/glasshouse-3d/images/bg-conservatory.jpg') }}" alt="Conservatory Glasshouse" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-b from-alabaster/55 via-transparent to-alabaster"></div>
          </div>

          <!-- Plane 1: Sunbeams -->
          <div class="plane-rays"></div>

          <!-- Plane 2: Victorian Gold Conservatory Arch (Transparent WebP) -->
          <div class="plane-arch">
            <img src="{{ asset('tema/glasshouse-3d/images/arch-glasshouse.webp') }}" alt="Gerbang Glasshouse Berbunga" class="w-full h-auto" />
          </div>

          <!-- Plane 3: Couple Portrait Frame -->
          <div class="plane-couple">
            <div class="glasshouse-frame">
              <div class="glasshouse-frame-inner">
                <img src="{{ asset('tema/glasshouse-3d/images/couple-hero.jpg') }}" alt="Foto Naira dan Keenan" class="w-full h-full object-cover object-top" />
              </div>
            </div>
          </div>

          <!-- Plane 4a: Foreground Botanicals Top (Transparent WebP) -->
          <div class="plane-fg-top">
            <img src="{{ asset('tema/glasshouse-3d/images/flora-garland.webp') }}" alt="Bunga Atas" class="w-full h-auto" />
          </div>

          <!-- Plane 4b: Dreamy Clouds at base of gapura -->
          <div class="plane-clouds" aria-hidden="true">
            <div class="cloud-layer">
              <div class="cloud-puff" style="left: -6%; top: 6px; width: 46%; height: 140px;"></div>
              <div class="cloud-puff" style="left: 16%; top: 26px; width: 44%; height: 135px; animation-delay: -2.5s;"></div>
              <div class="cloud-puff" style="left: 38%; top: 18px; width: 46%; height: 145px; animation-delay: -4.5s;"></div>
              <div class="cloud-puff" style="right: -6%; top: 8px; width: 46%; height: 140px; animation-delay: -6.5s;"></div>
              <div class="cloud-puff" style="left: 8%; top: 55px; width: 84%; height: 130px; opacity: 0.92; animation-delay: -1.5s;"></div>
            </div>
          </div>

          <!-- Plane 4c: Foreground Botanicals Bottom (Transparent WebP) -->
          <div class="plane-fg-bottom">
            <img src="{{ asset('tema/glasshouse-3d/images/flora-garland.webp') }}" alt="Rangkaian Bunga Depan" class="w-full h-auto" />
          </div>
        </div>
      </div>

      <!-- Overlay Teks Hero -->
      <div class="relative z-20 pt-12 px-6 text-center hero-zoom-title">
        <p class="text-[11px] uppercase tracking-[0.28em] text-emeralddeep-800 font-semibold drop-shadow-sm">
          The Wedding Of
        </p>
        <h2 class="font-script italic text-[50px] leading-tight text-emeralddeep-950 drop-shadow-[0_2px_12px_rgba(249,247,242,0.96)]">
          Naira &amp; Keenan
        </h2>
        <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-alabaster/85 backdrop-blur-sm border border-champagne-400/55 text-xs font-serif tracking-[0.2em] text-emeralddeep-900 uppercase shadow-sm">
          <span>Minggu, 24 Januari 2027</span>
        </div>
      </div>

      <!-- Countdown & Calendar -->
      <div class="relative z-20 px-5 pb-24 mt-auto hero-zoom-card">
        <div class="glass-card rounded-2xl p-4 text-center">
          <p class="text-[10px] uppercase tracking-[0.24em] text-emeralddeep-600 mb-2.5 font-medium">Menuju Hari Bahagia</p>
          <div class="grid grid-cols-4 gap-2" id="countdownGrid">
            <div class="bg-linen/90 rounded-xl py-2 border border-champagne-400/35">
              <div id="cdDays" class="font-serif text-2xl font-bold text-emeralddeep-900 leading-none">00</div>
              <div class="text-[10px] text-emeralddeep-800/70 mt-1">Hari</div>
            </div>
            <div class="bg-linen/90 rounded-xl py-2 border border-champagne-400/35">
              <div id="cdHours" class="font-serif text-2xl font-bold text-emeralddeep-900 leading-none">00</div>
              <div class="text-[10px] text-emeralddeep-800/70 mt-1">Jam</div>
            </div>
            <div class="bg-linen/90 rounded-xl py-2 border border-champagne-400/35">
              <div id="cdMins" class="font-serif text-2xl font-bold text-emeralddeep-900 leading-none">00</div>
              <div class="text-[10px] text-emeralddeep-800/70 mt-1">Menit</div>
            </div>
            <div class="bg-linen/90 rounded-xl py-2 border border-champagne-400/35">
              <div id="cdSecs" class="font-serif text-2xl font-bold text-emeralddeep-900 leading-none">00</div>
              <div class="text-[10px] text-emeralddeep-800/70 mt-1">Detik</div>
            </div>
          </div>

          <div class="mt-3 flex items-center justify-center gap-2">
            <button id="btnSaveCalendar" type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-emeralddeep-800 text-white text-xs font-medium hover:bg-emeralddeep-900 active:scale-95 transition">
              <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i>
              <span>Simpan ke Kalender</span>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 2: QUOTE -->
    <section class="depth-section relative px-6 py-14 text-center bg-gradient-to-b from-alabaster via-linen/70 to-alabaster overflow-hidden">
      <img src="{{ asset('tema/glasshouse-3d/images/arch-glasshouse.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.35" class="scroll-depth pointer-events-none select-none absolute -top-10 left-1/2 -translate-x-1/2 w-80 opacity-25" />
      <div class="reveal-3d glass-card rounded-3xl p-6 relative z-10">
        <i data-lucide="sparkles" class="w-5 h-5 text-champagne-500 mx-auto mb-3"></i>
        <p class="font-serif italic text-base leading-relaxed text-emeralddeep-900/90">
          &ldquo;Dua jiwa yang dipertemukan oleh takdir, kini berjanji untuk saling menjaga dan bertumbuh bersama di setiap musim kehidupan.&rdquo;
        </p>
        <p class="mt-3 text-xs font-semibold tracking-[0.2em] uppercase text-champagne-600">
          Naira &amp; Keenan
        </p>
      </div>
      <img src="{{ asset('tema/glasshouse-3d/images/flora-garland.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.55" class="scroll-depth pointer-events-none select-none absolute -bottom-8 -left-12 w-72 opacity-65 rotate-6 z-20" />
    </section>

    <!-- SECTION 3: MEMPELAI -->
    <section id="mempelai" class="depth-section relative px-6 py-14 overflow-hidden">
      <img src="{{ asset('tema/glasshouse-3d/images/flora-garland.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.6" class="scroll-depth pointer-events-none select-none absolute top-4 -right-20 w-72 opacity-60 -rotate-12 z-20" />
      <img src="{{ asset('tema/glasshouse-3d/images/flora-garland.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.35" class="scroll-depth pointer-events-none select-none absolute bottom-10 -left-20 w-80 opacity-40 rotate-12 z-0" />
      <div class="text-center reveal-3d mb-9 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-champagne-600 font-semibold">Assalamu&rsquo;alaikum Wr. Wb.</p>
        <h3 class="font-serif text-3xl font-semibold text-emeralddeep-950 mt-1">Mempelai Berbahagia</h3>
        <p class="text-xs text-emeralddeep-800/75 mt-2 leading-relaxed max-w-xs mx-auto">
          Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri pernikahan kami:
        </p>
      </div>

      <div class="space-y-8 relative z-10">
        <article class="reveal-3d card-3d glass-card rounded-3xl p-6 pb-8 text-center" data-tilt-card>
          <div class="card-3d-inner">
            <div class="relative w-44 h-52 mx-auto mb-5">
              <div class="w-full h-full rounded-t-[90px] rounded-b-2xl p-1.5 bg-gradient-to-tr from-champagne-500 via-champagne-300 to-emeralddeep-200 shadow-xl">
                <div class="w-full h-full rounded-t-[84px] rounded-b-xl overflow-hidden bg-linen">
                  <img src="{{ asset('tema/glasshouse-3d/images/bride.jpg') }}" alt="Naira Azzahra" class="w-full h-full object-cover object-top" />
                </div>
              </div>
            </div>
            <span class="inline-block px-3 py-0.5 rounded-full bg-champagne-200/60 text-[10px] uppercase tracking-[0.24em] text-champagne-600 font-semibold">Mempelai Wanita</span>
            <h4 class="font-script italic text-4xl text-emeralddeep-950 mt-1.5">Naira Azzahra</h4>
            <p class="font-serif text-lg font-semibold text-emeralddeep-800">Naira Azzahra Putri, S.Ars.</p>
            <p class="text-xs text-emeralddeep-800/70 mt-2 leading-relaxed">
              Putri pertama dari Bapak H. Ahmad Fauzi<br />&amp; Ibu Hj. Ratna Kumala
            </p>
          </div>
        </article>

        <div class="flex items-center justify-center reveal-3d">
          <span class="font-script italic text-5xl text-champagne-500">&amp;</span>
        </div>

        <article class="reveal-3d card-3d glass-card rounded-3xl p-6 pb-8 text-center" data-tilt-card>
          <div class="card-3d-inner">
            <div class="relative w-44 h-52 mx-auto mb-5">
              <div class="w-full h-full rounded-t-[90px] rounded-b-2xl p-1.5 bg-gradient-to-tr from-emeralddeep-800 via-champagne-400 to-champagne-200 shadow-xl">
                <div class="w-full h-full rounded-t-[84px] rounded-b-xl overflow-hidden bg-linen">
                  <img src="{{ asset('tema/glasshouse-3d/images/groom.jpg') }}" alt="Keenan Pratama" class="w-full h-full object-cover object-top" />
                </div>
              </div>
            </div>
            <span class="inline-block px-3 py-0.5 rounded-full bg-emeralddeep-200/70 text-[10px] uppercase tracking-[0.24em] text-emeralddeep-900 font-semibold">Mempelai Pria</span>
            <h4 class="font-script italic text-4xl text-emeralddeep-950 mt-1.5">Keenan Pratama</h4>
            <p class="font-serif text-lg font-semibold text-emeralddeep-800">Keenan Pratama Putra, S.T.</p>
            <p class="text-xs text-emeralddeep-800/70 mt-2 leading-relaxed">
              Putra kedua dari Bapak Ir. Hendra Wijaya<br />&amp; Ibu Dewi Anggraini
            </p>
          </div>
        </article>
      </div>
    </section>

    <!-- SECTION 4: ACARA -->
    <section id="acara" class="depth-section relative px-6 py-14 bg-linen/75 overflow-hidden">
      <img src="{{ asset('tema/glasshouse-3d/images/arch-glasshouse.webp') }}" alt="" aria-hidden="true" data-scroll-depth="-0.4" class="scroll-depth pointer-events-none select-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[108%] max-w-none opacity-25 z-0" />
      <img src="{{ asset('tema/glasshouse-3d/images/flora-garland.webp') }}" alt="" aria-hidden="true" data-scroll-depth="0.62" class="scroll-depth pointer-events-none select-none absolute -bottom-6 left-0 w-full opacity-65 z-20" />
      <div class="text-center reveal-3d mb-8 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-champagne-600 font-semibold">Save The Date</p>
        <h3 class="font-serif text-3xl font-semibold text-emeralddeep-950 mt-1">Rangkaian Acara</h3>
      </div>

      <div class="space-y-6 relative z-10">
        <div class="reveal-3d card-3d glass-card rounded-3xl p-6 text-center" data-tilt-card>
          <div class="card-3d-inner">
            <h4 class="font-serif text-2xl font-semibold text-emeralddeep-950">Akad Nikah</h4>
            <p class="text-xs uppercase tracking-[0.2em] text-champagne-600 font-semibold mt-1">Minggu, 24 Januari 2027</p>
            <div class="my-3 py-2.5 border-y border-champagne-400/30 text-sm text-emeralddeep-900 flex items-center justify-center gap-2">
              <i data-lucide="clock" class="w-4 h-4 text-champagne-500"></i>
              <span>08.00 WIB &mdash; 10.00 WIB</span>
            </div>
            <p class="text-sm font-medium text-emeralddeep-800">Botanical Glasshouse Pavilion</p>
            <p class="text-xs text-emeralddeep-800/70 mt-1">Jl. Taman Anggrek No. 12, Jakarta Selatan</p>
          </div>
        </div>

        <div class="reveal-3d card-3d glass-card rounded-3xl p-6 text-center" data-tilt-card>
          <div class="card-3d-inner">
            <h4 class="font-serif text-2xl font-semibold text-emeralddeep-950">Resepsi Pernikahan</h4>
            <p class="text-xs uppercase tracking-[0.2em] text-champagne-600 font-semibold mt-1">Minggu, 24 Januari 2027</p>
            <div class="my-3 py-2.5 border-y border-champagne-400/30 text-sm text-emeralddeep-900 flex items-center justify-center gap-2">
              <i data-lucide="clock" class="w-4 h-4 text-champagne-500"></i>
              <span>11.00 WIB &mdash; 14.00 WIB</span>
            </div>
            <p class="text-sm font-medium text-emeralddeep-800">Emerald Conservatory Hall</p>
            <p class="text-xs text-emeralddeep-800/70 mt-1">Jl. Taman Anggrek No. 12, Jakarta Selatan</p>
          </div>
        </div>

        <div class="reveal-3d text-center pt-1">
          <button id="btnOpenMapModal" type="button" class="inline-flex items-center gap-2 px-6 py-3 rounded-full btn-emerald-shimmer text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:brightness-110 active:scale-95 transition">
            <i data-lucide="map-pin" class="w-4 h-4"></i>
            <span>Petunjuk Arah Lokasi</span>
          </button>
        </div>
      </div>
    </section>

    <!-- SECTION 5: GALERI -->
    <section id="galeri" class="depth-section relative px-6 py-14 overflow-hidden">
      <div class="text-center reveal-3d mb-8 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-champagne-600 font-semibold">Our Moments</p>
        <h3 class="font-serif text-3xl font-semibold text-emeralddeep-950 mt-1">Galeri Bahagia</h3>
      </div>
      <div class="grid grid-cols-2 gap-3 relative z-10">
        <button type="button" data-gallery-src="{{ asset('tema/glasshouse-3d/images/couple-hero.jpg') }}" class="reveal-3d aspect-[4/5] rounded-2xl overflow-hidden border border-champagne-400/40 shadow-md">
          <img src="{{ asset('tema/glasshouse-3d/images/couple-hero.jpg') }}" alt="Galeri 1" class="w-full h-full object-cover hover:scale-105 transition duration-500" />
        </button>
        <button type="button" data-gallery-src="{{ asset('tema/glasshouse-3d/images/bride.jpg') }}" class="reveal-3d aspect-[4/5] rounded-2xl overflow-hidden border border-champagne-400/40 shadow-md">
          <img src="{{ asset('tema/glasshouse-3d/images/bride.jpg') }}" alt="Galeri 2" class="w-full h-full object-cover hover:scale-105 transition duration-500" />
        </button>
        <button type="button" data-gallery-src="{{ asset('tema/glasshouse-3d/images/groom.jpg') }}" class="reveal-3d aspect-[4/5] rounded-2xl overflow-hidden border border-champagne-400/40 shadow-md">
          <img src="{{ asset('tema/glasshouse-3d/images/groom.jpg') }}" alt="Galeri 3" class="w-full h-full object-cover hover:scale-105 transition duration-500" />
        </button>
        <button type="button" data-gallery-src="{{ asset('tema/glasshouse-3d/images/bg-conservatory.jpg') }}" class="reveal-3d aspect-[4/5] rounded-2xl overflow-hidden border border-champagne-400/40 shadow-md">
          <img src="{{ asset('tema/glasshouse-3d/images/bg-conservatory.jpg') }}" alt="Galeri 4" class="w-full h-full object-cover hover:scale-105 transition duration-500" />
        </button>
      </div>
    </section>

    <!-- SECTION 6: HADIAH -->
    <section id="hadiah" class="depth-section relative px-6 py-14 bg-linen/75 overflow-hidden">
      <div class="text-center reveal-3d mb-7 relative z-10">
        <p class="text-[11px] uppercase tracking-[0.26em] text-champagne-600 font-semibold">Wedding Gift</p>
        <h3 class="font-serif text-3xl font-semibold text-emeralddeep-950 mt-1">Tanda Kasih</h3>
      </div>

      <div class="space-y-4 relative z-10">
        <div class="reveal-3d card-3d rounded-2xl p-5 bg-gradient-to-br from-[#0E1F19] via-[#162E25] to-[#214235] text-white shadow-xl" data-tilt-card>
          <div class="card-3d-inner">
            <div class="flex items-center justify-between">
              <span class="text-xs uppercase tracking-[0.2em] text-champagne-300 font-semibold">Bank BCA</span>
              <i data-lucide="credit-card" class="w-5 h-5 text-champagne-300/80"></i>
            </div>
            <p class="font-mono text-lg tracking-[0.16em] mt-4 font-medium">7710 2234 8890</p>
            <p class="text-xs text-white/80 mt-1">a.n. Naira Azzahra Putri</p>
            <button type="button" data-copy="771022348890" data-label="Nomor rekening BCA" class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-champagne-500/25 border border-champagne-300/40 text-champagne-200 text-xs hover:bg-champagne-500/40 transition">
              <i data-lucide="copy" class="w-3.5 h-3.5"></i>
              <span>Salin Nomor Rekening</span>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 7: RSVP -->
    <section id="rsvp" class="depth-section relative px-6 py-14 overflow-hidden">
      <div class="text-center reveal-3d mb-6">
        <p class="text-[11px] uppercase tracking-[0.26em] text-champagne-600 font-semibold">Konfirmasi Kehadiran</p>
        <h3 class="font-serif text-3xl font-semibold text-emeralddeep-950 mt-1">RSVP &amp; Ucapan Doa</h3>
      </div>

      <form id="rsvpForm" class="reveal-3d glass-card rounded-3xl p-5 space-y-3.5 mb-6">
        <div>
          <label for="inputName" class="block text-xs font-medium text-emeralddeep-900/80 mb-1">Nama Lengkap</label>
          <input id="inputName" type="text" required placeholder="Masukkan nama Anda" class="w-full rounded-xl bg-alabaster border border-champagne-400/40 px-3.5 py-2.5 text-sm text-emeralddeep-950 focus:outline-none focus:ring-2 focus:ring-champagne-500/50" />
        </div>
        <div>
          <label for="inputStatus" class="block text-xs font-medium text-emeralddeep-900/80 mb-1">Kehadiran</label>
          <select id="inputStatus" class="w-full rounded-xl bg-alabaster border border-champagne-400/40 px-3.5 py-2.5 text-sm text-emeralddeep-950 focus:outline-none focus:ring-2 focus:ring-champagne-500/50">
            <option value="Hadir">Hadir</option>
            <option value="Ragu">Masih Ragu</option>
            <option value="Berhalangan">Berhalangan</option>
          </select>
        </div>
        <div>
          <label for="inputMessage" class="block text-xs font-medium text-emeralddeep-900/80 mb-1">Ucapan &amp; Doa</label>
          <textarea id="inputMessage" rows="3" required placeholder="Tuliskan doa terbaik..." class="w-full rounded-xl bg-alabaster border border-champagne-400/40 px-3.5 py-2.5 text-sm text-emeralddeep-950 focus:outline-none focus:ring-2 focus:ring-champagne-500/50 resize-none"></textarea>
        </div>
        <button type="submit" class="btn-emerald-shimmer w-full py-3 rounded-xl text-white text-xs font-semibold uppercase tracking-wider shadow-md flex items-center justify-center gap-2">
          <i data-lucide="send" class="w-3.5 h-3.5"></i>
          <span>Kirim Ucapan</span>
        </button>
      </form>

      <div id="wishesList" class="space-y-3 max-h-72 overflow-y-auto pr-1"></div>
    </section>

    <footer class="px-6 pt-6 pb-12 text-center">
      <p class="font-script italic text-4xl text-emeralddeep-900">Naira &amp; Keenan</p>
      <p class="text-[11px] text-emeralddeep-800/55 tracking-widest uppercase mt-1">Glasshouse 3D Demo</p>
    </footer>

    <!-- Bottom Nav -->
    <nav id="bottomNav" aria-label="Navigasi Undangan" class="fixed bottom-4 left-1/2 -translate-x-1/2 z-50 w-[calc(100%-2rem)] max-w-[400px] glass-card rounded-full px-2 py-2 flex items-center justify-around shadow-xl opacity-0 pointer-events-none transition-opacity duration-700">
      <a href="#beranda" data-nav="beranda" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-emeralddeep-900 transition">
        <i data-lucide="home" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Beranda</span>
      </a>
      <a href="#mempelai" data-nav="mempelai" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-emeralddeep-800/60 transition">
        <i data-lucide="heart" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Mempelai</span>
      </a>
      <a href="#acara" data-nav="acara" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-emeralddeep-800/60 transition">
        <i data-lucide="calendar" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Acara</span>
      </a>
      <a href="#galeri" data-nav="galeri" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-emeralddeep-800/60 transition">
        <i data-lucide="images" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">Galeri</span>
      </a>
      <a href="#rsvp" data-nav="rsvp" class="nav-link flex flex-col items-center gap-0.5 px-2 py-1 rounded-full text-emeralddeep-800/60 transition">
        <i data-lucide="message-circle-heart" class="w-4 h-4"></i>
        <span class="text-[10px] font-medium">RSVP</span>
      </a>
    </nav>
  </main>

  <!-- Map Modal -->
  <div id="mapModal" class="fixed inset-0 z-[70] bg-black/55 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-alabaster border border-champagne-400/50 rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4 text-center">
      <div class="flex items-center justify-between">
        <h4 class="font-serif text-xl font-semibold text-emeralddeep-950">Lokasi Acara</h4>
        <button type="button" data-close-modal="mapModal" class="p-1.5 rounded-full hover:bg-linen text-emeralddeep-800">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <div class="rounded-2xl bg-linen p-4 border border-champagne-400/30 space-y-1.5">
        <i data-lucide="map-pinned" class="w-8 h-8 text-champagne-600 mx-auto"></i>
        <p class="font-serif text-lg font-semibold text-emeralddeep-950">Botanical Glasshouse Pavilion</p>
        <p class="text-xs text-emeralddeep-800/75">Jl. Taman Anggrek No. 12, Jakarta Selatan</p>
      </div>
      <a href="https://maps.google.com/?q=Jakarta+Selatan" target="_blank" rel="noopener noreferrer" class="w-full py-2.5 px-3 rounded-xl btn-emerald-shimmer text-white text-xs font-semibold inline-flex items-center justify-center gap-1.5">
        <span>Google Maps</span>
        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
      </a>
    </div>
  </div>

  <!-- Gallery Modal -->
  <div id="galleryModal" class="fixed inset-0 z-[75] bg-black/80 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="relative max-w-md w-full">
      <button type="button" data-close-modal="galleryModal" class="absolute -top-10 right-0 p-2 rounded-full bg-white/15 text-white">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
      <img id="galleryModalImg" src="" alt="Pratinjau Galeri" class="w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl" />
    </div>
  </div>

  <!-- Toast -->
  <div id="toast" role="status" aria-live="polite" class="fixed top-5 left-1/2 -translate-x-1/2 z-[80] px-4 py-2.5 rounded-full bg-emeralddeep-950 text-white text-xs font-medium shadow-xl opacity-0 -translate-y-4 pointer-events-none transition-all duration-300 flex items-center gap-2">
    <i data-lucide="check-circle-2" class="w-4 h-4 text-champagne-300"></i>
    <span id="toastText">Berhasil disalin</span>
  </div>

  <script>
    (function () {
      'use strict';

      if (window.lucide) window.lucide.createIcons();

      const params = new URLSearchParams(window.location.search);
      const guestName = (params.get('to') || '').trim() || 'Tamu Undangan';
      const coverGuestEl = document.getElementById('coverGuestName');
      const inputNameEl = document.getElementById('inputName');
      if (coverGuestEl) coverGuestEl.textContent = guestName;
      if (inputNameEl && guestName !== 'Tamu Undangan') inputNameEl.value = guestName;

      // Toast & Copy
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
        }, 2400);
      }

      document.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const text = btn.getAttribute('data-copy');
          const label = btn.getAttribute('data-label') || 'Teks';
          navigator.clipboard?.writeText(text).then(() => showToast(label + ' berhasil disalin'));
        });
      });

      // 3D Mouse/Gyro Parallax
      const motionState = { targetX: 0, targetY: 0, currX: 0, currY: 0, pointerX: 0, pointerY: 0, lastPointerTime: 0 };
      const rootStyle = document.documentElement.style;
      window.addEventListener('mousemove', (e) => {
        motionState.pointerX = Math.max(-1, Math.min(1, (e.clientX / window.innerWidth) * 2 - 1));
        motionState.pointerY = Math.max(-1, Math.min(1, (e.clientY / window.innerHeight) * 2 - 1));
        motionState.lastPointerTime = performance.now();
      }, { passive: true });
      window.addEventListener('deviceorientation', (e) => {
        if (typeof e.gamma === 'number' && typeof e.beta === 'number') {
          motionState.pointerX = Math.max(-1, Math.min(1, e.gamma / 28));
          motionState.pointerY = Math.max(-1, Math.min(1, (e.beta - 42) / 28));
          motionState.lastPointerTime = performance.now();
        }
      }, { passive: true });

      const scrollDepthEls = Array.from(document.querySelectorAll('[data-scroll-depth]'));
      let currScrollY = window.scrollY || 0;

      function updateScrollOpticalDepth() {
        const vh = window.innerHeight || 800;
        for (let i = 0; i < scrollDepthEls.length; i++) {
          const el = scrollDepthEls[i];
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

      document.querySelectorAll('[data-tilt-card]').forEach((card) => {
        card.addEventListener('mousemove', (e) => {
          const rect = card.getBoundingClientRect();
          const x = (e.clientX - rect.left) / rect.width - 0.5;
          const y = (e.clientY - rect.top) / rect.height - 0.5;
          card.style.transform = `perspective(800px) rotateY(${(x * 8).toFixed(2)}deg) rotateX(${(-y * 8).toFixed(2)}deg) translateY(-3px)`;
        });
        card.addEventListener('mouseleave', () => {
          card.style.transform = 'perspective(800px) rotateY(0deg) rotateX(0deg) translateY(0px)';
        });
      });

      function animateStage(now) {
        const t = now * 0.001;
        const idleWeight = now - motionState.lastPointerTime < 2200 ? 0.35 : 1.0;
        motionState.targetX = Math.sin(t * 0.6) * 0.8 * idleWeight + motionState.pointerX * (1 - idleWeight * 0.45);
        motionState.targetY = Math.cos(t * 0.45) * 0.5 * idleWeight + motionState.pointerY * (1 - idleWeight * 0.45);
        motionState.currX += (motionState.targetX - motionState.currX) * 0.065;
        motionState.currY += (motionState.targetY - motionState.currY) * 0.065;
        currScrollY += ((window.scrollY || 0) - currScrollY) * 0.12;
        const clampedScroll = Math.min(window.innerHeight || 800, currScrollY);
        rootStyle.setProperty('--tilt-x', (motionState.currX * 4.2).toFixed(2) + 'deg');
        rootStyle.setProperty('--tilt-y', (-motionState.currY * 3.2).toFixed(2) + 'deg');
        rootStyle.setProperty('--shift-x', (motionState.currX * 11).toFixed(2) + 'px');
        rootStyle.setProperty('--shift-y', (motionState.currY * 8).toFixed(2) + 'px');
        rootStyle.setProperty('--scroll-shift', (clampedScroll * 0.55).toFixed(2) + 'px');
        updateScrollOpticalDepth();
        requestAnimationFrame(animateStage);
      }
      requestAnimationFrame(animateStage);

      // Golden Dust & Petals Canvas
      const canvas = document.getElementById('petalCanvas');
      if (canvas) {
        const ctx = canvas.getContext('2d');
        function resize() {
          const shell = document.querySelector('.invitation-shell');
          canvas.width = shell ? shell.clientWidth : Math.min(window.innerWidth, 448);
          canvas.height = window.innerHeight;
        }
        resize();
        window.addEventListener('resize', resize);
        const particles = Array.from({ length: 22 }, (_, i) => ({
          x: Math.random() * canvas.width,
          y: Math.random() * canvas.height,
          r: 1.5 + Math.random() * 2.5,
          sy: 0.25 + Math.random() * 0.45,
          sx: (Math.random() - 0.5) * 0.35,
          sparkle: i % 2 === 0
        }));
        function draw() {
          ctx.clearRect(0, 0, canvas.width, canvas.height);
          for (const p of particles) {
            p.y += p.sy;
            p.x += p.sx + motionState.currX * 0.35;
            if (p.y > canvas.height + 10) { p.y = -10; p.x = Math.random() * canvas.width; }
            ctx.fillStyle = p.sparkle ? 'rgba(229, 207, 160, 0.72)' : 'rgba(255, 253, 248, 0.65)';
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fill();
          }
          requestAnimationFrame(draw);
        }
        requestAnimationFrame(draw);
      }

      // Soft Music Box (Demo)
      let audioCtx = null, isPlaying = false, musicTimer = null, step = 0;
      const notes = [261.63, 329.63, 392.00, 493.88, 523.25, 493.88, 392.00, 329.63];
      const btnMusic = document.getElementById('btnMusic');
      function playNote(f) {
        if (!audioCtx || audioCtx.state !== 'running') return;
        const o = audioCtx.createOscillator(), g = audioCtx.createGain(), now = audioCtx.currentTime;
        o.type = 'sine'; o.frequency.setValueAtTime(f, now);
        g.gain.setValueAtTime(0.0001, now);
        g.gain.exponentialRampToValueAtTime(0.035, now + 0.05);
        g.gain.exponentialRampToValueAtTime(0.0001, now + 1.4);
        o.connect(g); g.connect(audioCtx.destination); o.start(now); o.stop(now + 1.45);
      }
      function startMusic() {
        const AC = window.AudioContext || window.webkitAudioContext;
        if (!AC) return;
        if (!audioCtx) audioCtx = new AC();
        if (audioCtx.state === 'suspended') audioCtx.resume();
        isPlaying = true;
        btnMusic?.classList.add('spin-slow');
        if (musicTimer) clearInterval(musicTimer);
        musicTimer = setInterval(() => { if (isPlaying) playNote(notes[step++ % notes.length]); }, 550);
      }
      btnMusic?.addEventListener('click', () => {
        if (isPlaying) { isPlaying = false; btnMusic.classList.remove('spin-slow'); showToast('Musik dijeda'); }
        else { startMusic(); showToast('Musik diputar'); }
      });

      // Open Cover -> Trigger 3D Zoom-Out to Zoom-In Dolly!
      const gateOverlay = document.getElementById('gateOverlay');
      const berandaEl = document.getElementById('beranda');
      const floatingControls = document.getElementById('floatingControls');
      const bottomNav = document.getElementById('bottomNav');

      document.getElementById('btnOpenInvitation')?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'instant' });
        gateOverlay?.classList.add('opening');
        startMusic();
        document.body.classList.remove('locked');
        setTimeout(() => {
          gateOverlay?.classList.add('opened');
        }, 480);
        setTimeout(() => {
          requestAnimationFrame(() => {
            berandaEl?.classList.add('stage-opened');
            floatingControls?.classList.remove('opacity-0', 'pointer-events-none');
            bottomNav?.classList.remove('opacity-0', 'pointer-events-none');
          });
        }, 540);
      });

      // Countdown
      const target = new Date('2027-01-24T08:00:00+07:00').getTime();
      function updateCd() {
        const diff = Math.max(0, target - Date.now());
        document.getElementById('cdDays').textContent = String(Math.floor(diff / 86400000)).padStart(2, '0');
        document.getElementById('cdHours').textContent = String(Math.floor((diff / 3600000) % 24)).padStart(2, '0');
        document.getElementById('cdMins').textContent = String(Math.floor((diff / 60000) % 60)).padStart(2, '0');
        document.getElementById('cdSecs').textContent = String(Math.floor((diff / 1000) % 60)).padStart(2, '0');
      }
      updateCd(); setInterval(updateCd, 1000);

      // Reveal 3D
      const rev = new IntersectionObserver((entries) => {
        entries.forEach((e) => { if (e.isIntersecting) e.target.classList.add('is-visible'); });
      }, { threshold: 0.14 });
      document.querySelectorAll('.reveal-3d').forEach((el) => rev.observe(el));

      // Modals
      document.getElementById('btnOpenMapModal')?.addEventListener('click', () => {
        const m = document.getElementById('mapModal');
        m?.classList.remove('hidden'); m?.classList.add('flex');
      });
      document.querySelectorAll('[data-gallery-src]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const m = document.getElementById('galleryModal');
          const img = document.getElementById('galleryModalImg');
          if (img) img.src = btn.getAttribute('data-gallery-src');
          m?.classList.remove('hidden'); m?.classList.add('flex');
        });
      });
      document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const m = document.getElementById(btn.getAttribute('data-close-modal'));
          m?.classList.add('hidden'); m?.classList.remove('flex');
        });
      });

      // RSVP Demo
      const wishes = [{ name: 'Aulia & Rizky', status: 'Hadir', msg: 'Selamat menempuh hidup baru Naira & Keenan!' }];
      function renderWishes() {
        const list = document.getElementById('wishesList');
        if (!list) return;
        list.innerHTML = wishes.map((w) => `
          <div class="glass-card rounded-2xl p-4 space-y-1">
            <div class="flex items-center justify-between">
              <span class="font-semibold text-sm text-emeralddeep-950">${w.name}</span>
              <span class="px-2 py-0.5 rounded-full bg-emeralddeep-200 text-emeralddeep-900 text-[10px] font-semibold">${w.status}</span>
            </div>
            <p class="text-xs text-emeralddeep-800/80">${w.msg}</p>
          </div>
        `).join('');
      }
      renderWishes();
      document.getElementById('rsvpForm')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = inputNameEl.value.trim();
        const status = document.getElementById('inputStatus').value;
        const msg = document.getElementById('inputMessage').value.trim();
        if (!name || !msg) return;
        wishes.unshift({ name, status, msg });
        renderWishes();
        document.getElementById('inputMessage').value = '';
        showToast('Terima kasih atas ucapan & doa Anda!');
      });
    })();
  </script>
</body>
</html>
