<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Check-in Kehadiran — {{ $coupleNames }}</title>
  <meta name="robots" content="noindex, nofollow" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    .serif { font-family: 'Cormorant Garamond', Georgia, serif; }
  </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 flex items-center justify-center p-4">
  <div class="w-full max-w-sm bg-white rounded-3xl border border-slate-200 shadow-xl p-7 text-center space-y-5">
    <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
      <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
    </div>

    <div>
      <p class="text-xs uppercase tracking-[0.22em] text-slate-400 font-semibold">Check-in Kehadiran</p>
      <h1 class="serif text-3xl font-semibold text-slate-900 mt-1">{{ $coupleNames }}</h1>
    </div>

    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4 text-left space-y-1">
      <p class="text-xs text-slate-400">Nama Tamu</p>
      <p class="text-lg font-bold text-slate-800">{{ $tamu->nama }}</p>
      @if ($tamu->sesi)
        <p class="text-xs text-slate-500">Sesi: {{ $tamu->sesi }}</p>
      @endif
    </div>

    @if (session('checkin_status') === 'success')
      <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3">
        Check-in berhasil! Terima kasih telah hadir.
      </div>
    @endif

    @if ($tamu->waktu_kehadiran)
      <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3">
        Anda sudah tercatat hadir pada {{ \Carbon\Carbon::parse($tamu->waktu_kehadiran)->translatedFormat('d F Y, H:i') }} WIB.
      </div>
    @else
      <form method="POST" action="{{ $checkInUrl }}">
        @csrf
        <button type="submit" class="w-full py-3.5 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold transition">
          Konfirmasi Check-in Sekarang
        </button>
      </form>
      <p class="text-[11px] text-slate-400">Tekan tombol di atas saat Anda tiba di lokasi acara.</p>
    @endif

    <a href="{{ url('/u/' . $data->slug) }}" class="inline-block text-xs font-semibold text-slate-500 hover:text-slate-800">
      Buka Undangan
    </a>
  </div>
</body>
</html>
