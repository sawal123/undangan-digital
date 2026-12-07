<div class="space-y-6">
    <!-- Quick Navigation Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a href="{{ route('dashboard.undangan.kelola', $invitation->uid) }}" wire:navigate
            class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Kelola Undangan</span>
        </a>

        <div class="flex items-center gap-2.5">
            <button type="button" wire:click="exportAttendance"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 text-xs font-bold transition-all shadow-sm">
                <i data-lucide="download" class="w-4 h-4 text-slate-500"></i>
                <span>Download Rekap Hadir (CSV)</span>
            </button>
            <a href="{{ route('dashboard.undangan.tamu', $invitation->uid) }}" wire:navigate
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-all shadow-sm">
                <i data-lucide="users" class="w-4 h-4"></i>
                <span>Kelola Tamu & RSVP</span>
            </a>
        </div>
    </div>

    <!-- Alert / Notification Message -->
    @if ($alertMessage)
        <div class="p-4 rounded-2xl flex items-center justify-between gap-3 shadow-sm transition-all {{ $alertType === 'success' ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-200 border border-emerald-200 dark:border-emerald-800' : ($alertType === 'warning' ? 'bg-amber-50 dark:bg-amber-950/40 text-amber-800 dark:text-amber-200 border border-amber-200 dark:border-amber-800' : 'bg-rose-50 dark:bg-rose-950/40 text-rose-800 dark:text-rose-200 border border-rose-200 dark:border-rose-800') }}">
            <div class="flex items-center gap-3">
                @if ($alertType === 'success')
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0"></i>
                @elseif($alertType === 'warning')
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600 dark:text-amber-400 flex-shrink-0"></i>
                @else
                    <i data-lucide="x-circle" class="w-5 h-5 text-rose-600 dark:text-rose-400 flex-shrink-0"></i>
                @endif
                <div>
                    <p class="text-sm font-bold">{{ $alertMessage }}</p>
                    @if ($lastCheckedIn)
                        <p class="text-xs opacity-80 mt-0.5">Tamu: <strong>{{ $lastCheckedIn['nama'] }}</strong> | Kode: #{{ $lastCheckedIn['kode'] }} | Jam: {{ $lastCheckedIn['waktu'] }} WIB</p>
                    @endif
                </div>
            </div>
            <button type="button" wire:click="dismissAlert" class="text-xs font-bold opacity-70 hover:opacity-100 p-1">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    <!-- Live Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <!-- Total Tamu -->
        <div class="bg-white dark:bg-slate-900 p-5 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Diundang</span>
                <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-slate-800 dark:text-white">{{ $totalTamu }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Daftar tamu terdata</p>
        </div>

        <!-- Sudah Check-in (Hadir) -->
        <div class="bg-white dark:bg-slate-900 p-5 rounded-3xl border border-emerald-500/30 bg-emerald-500/5 shadow-sm cursor-pointer"
            wire:click="setFilter('hadir')">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-widest">Sudah Hadir (Check-In)</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                    <i data-lucide="user-check" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400">{{ $totalCheckedIn }}</p>
            <p class="text-[11px] text-emerald-600/70 font-semibold mt-1">{{ $persenHadir }}% dari total undangan</p>
        </div>

        <!-- Belum Check-in -->
        <div class="bg-white dark:bg-slate-900 p-5 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm cursor-pointer"
            wire:click="setFilter('belum')">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Belum Hadir</span>
                <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-slate-700 dark:text-slate-300">{{ $totalBelumCheckIn }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Belum melakukan scan</p>
        </div>

        <!-- Persentase Kehadiran -->
        <div class="bg-white dark:bg-slate-900 p-5 rounded-3xl border border-indigo-500/30 bg-indigo-500/5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-widest">Tingkat Kehadiran</span>
                <div class="w-8 h-8 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                    <i data-lucide="percent" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-indigo-600 dark:text-indigo-400">{{ $persenHadir }}%</p>
            <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-1.5 mt-2 overflow-hidden">
                <div class="bg-indigo-600 h-1.5 rounded-full transition-all" style="width: {{ $persenHadir }}%"></div>
            </div>
        </div>
    </div>

    <!-- Quick Check-in & Scanner Bar -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm space-y-4"
        x-data="{
            scannerOpen: false,
            scanner: null,
            initScanner() {
                if (typeof Html5QrcodeScanner === 'undefined') {
                    const script = document.createElement('script');
                    script.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
                    script.onload = () => { this.startScanner(); };
                    document.head.appendChild(script);
                } else {
                    this.startScanner();
                }
            },
            startScanner() {
                this.scannerOpen = true;
                this.$nextTick(() => {
                    const qrRegionId = 'qr-reader';
                    const html5QrCode = new Html5Qrcode(qrRegionId);
                    this.scanner = html5QrCode;
                    html5QrCode.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 250, height: 250 } },
                        (decodedText) => {
                            // Extract code jika decodedText berupa full URL: /u/slug/KODE
                            let guestCode = decodedText;
                            if (decodedText.includes('/')) {
                                const parts = decodedText.split('/');
                                guestCode = parts[parts.length - 1];
                            }
                            $wire.checkInByCode(guestCode);
                            // Audio feedback
                            try {
                                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                                const osc = ctx.createOscillator();
                                const gain = ctx.createGain();
                                osc.connect(gain);
                                gain.connect(ctx.destination);
                                osc.frequency.value = 880;
                                osc.start();
                                gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.2);
                                osc.stop(ctx.currentTime + 0.2);
                            } catch(e){}
                        },
                        (errorMessage) => {}
                    ).catch(err => {
                        console.error('Kamera tidak dapat diakses:', err);
                        alert('Tidak dapat mengakses kamera: ' + err);
                    });
                });
            },
            stopScanner() {
                if (this.scanner) {
                    this.scanner.stop().then(() => {
                        this.scanner.clear();
                        this.scanner = null;
                        this.scannerOpen = false;
                    }).catch(e => {
                        this.scannerOpen = false;
                    });
                } else {
                    this.scannerOpen = false;
                }
            }
        }">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-black text-slate-800 dark:text-white flex items-center gap-2">
                    <i data-lucide="qr-code" class="w-5 h-5 text-indigo-600 dark:text-indigo-400"></i>
                    <span>Scanner Meja Penerima Tamu</span>
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">Scan QR Code tamu di hari-H atau masukkan kode tamu secara manual.</p>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" @click="initScanner()" x-show="!scannerOpen"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold text-xs shadow-md shadow-indigo-600/20 transition-all">
                    <i data-lucide="camera" class="w-4 h-4"></i>
                    <span>Buka Kamera QR Scanner</span>
                </button>
                <button type="button" @click="stopScanner()" x-show="scannerOpen"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition-all">
                    <i data-lucide="camera-off" class="w-4 h-4"></i>
                    <span>Tutup Kamera Scanner</span>
                </button>
            </div>
        </div>

        <!-- Camera Scanner Viewport (Alpine.js controlled) -->
        <div x-show="scannerOpen" x-cloak class="p-4 bg-slate-950 rounded-2xl border border-slate-800 text-center space-y-3">
            <p class="text-xs text-slate-300 font-medium">Arahkan kamera ke QR Code pada undangan digital tamu</p>
            <div id="qr-reader" class="max-w-sm mx-auto overflow-hidden rounded-xl border border-indigo-500/50"></div>
            <p class="text-[11px] text-slate-500">Scanner akan otomatis mendeteksi dan melakukan check-in saat QR Code terbaca.</p>
        </div>

        <!-- Manual Input Check-in Form -->
        <form wire:submit="checkInByCode" class="flex flex-col sm:flex-row items-center gap-2 pt-2 border-t border-slate-100 dark:border-slate-800/80">
            <div class="relative w-full sm:flex-1">
                <i data-lucide="hash" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" wire:model="qrInput" placeholder="Masukkan Kode Tamu (contoh: a7b8c9 atau nomor WhatsApp)..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:border-indigo-600">
            </div>
            <button type="submit"
                class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-all flex items-center justify-center gap-2">
                <i data-lucide="check" class="w-4 h-4"></i>
                <span>Check-in Manual</span>
            </button>
        </form>
    </div>

    <!-- Attendance Table & Filters -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
        <!-- Filter Header -->
        <div class="p-5 border-b border-slate-100 dark:border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <!-- Filter Pills -->
            <div class="flex items-center gap-2">
                <button type="button" wire:click="setFilter('all')"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ $filter === 'all' ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-sm' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    Semua Tamu ({{ $totalTamu }})
                </button>
                <button type="button" wire:click="setFilter('hadir')"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ $filter === 'hadir' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $filter === 'hadir' ? 'bg-white' : 'bg-emerald-500' }}"></span>
                    Sudah Hadir ({{ $totalCheckedIn }})
                </button>
                <button type="button" wire:click="setFilter('belum')"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ $filter === 'belum' ? 'bg-amber-600 text-white shadow-sm' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $filter === 'belum' ? 'bg-white' : 'bg-amber-500' }}"></span>
                    Belum Hadir ({{ $totalBelumCheckIn }})
                </button>
            </div>

            <!-- Search Input -->
            <div class="relative w-full md:w-64">
                <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama / kode tamu..."
                    class="w-full pl-9 pr-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:border-indigo-600">
            </div>
        </div>

        <!-- Table Content -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-3.5">Nama Tamu & Kode</th>
                        <th class="px-6 py-3.5">Sesi Acara</th>
                        <th class="px-6 py-3.5">RSVP Online</th>
                        <th class="px-6 py-3.5">Status Hadir Hari-H</th>
                        <th class="px-6 py-3.5">Waktu Check-In</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($tamuList as $tamu)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors {{ $tamu->waktu_kehadiran ? 'bg-emerald-500/[0.02]' : '' }}">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $tamu->nama }}</p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-[11px] font-mono text-slate-400">#{{ $tamu->kode }}</span>
                                    @if ($tamu->nomor)
                                        <span class="text-[11px] text-slate-400">• {{ $tamu->nomor }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-lg {{ $tamu->sesi ? 'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-900' : 'text-slate-400' }}">
                                    {{ $tamu->sesi ?: 'Umum / All' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($tamu->ucapan)
                                    @php
                                        $rsvpStatus = strtolower($tamu->ucapan->status ?? '');
                                    @endphp
                                    @if (in_array($rsvpStatus, ['hadir', 'yes']))
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300">
                                            Hadir ({{ $tamu->ucapan->jumlah_hadir ?: 1 }})
                                        </span>
                                    @elseif(in_array($rsvpStatus, ['tidak hadir', 'tidak_hadir', 'tidak', 'no']))
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300">
                                            Tidak Hadir
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300">
                                            {{ ucfirst($tamu->ucapan->status) }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-[11px] text-slate-400 italic">Belum RSVP</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($tamu->waktu_kehadiran)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Hadir di Lokasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-500">
                                        Belum Check-In
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($tamu->waktu_kehadiran)
                                    <p class="text-xs font-bold text-slate-700 dark:text-slate-200">
                                        {{ \Carbon\Carbon::parse($tamu->waktu_kehadiran)->format('H:i') }} WIB
                                    </p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">
                                        Oleh: {{ $tamu->check_in_by ?: 'Panitia' }}
                                    </p>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if ($tamu->waktu_kehadiran)
                                    <button type="button" wire:click="cancelCheckIn({{ $tamu->id }})"
                                        class="px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 text-slate-500 text-xs font-semibold transition-all">
                                        Batalkan
                                    </button>
                                @else
                                    <button type="button" wire:click="checkIn({{ $tamu->id }})"
                                        class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-all">
                                        Check-In
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 mx-auto mb-3">
                                    <i data-lucide="user-x" class="w-6 h-6"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-700 dark:text-slate-300">Tidak ada data tamu</p>
                                <p class="text-xs text-slate-400 mt-1">Gunakan kata kunci lain atau tambahkan tamu terlebih dahulu.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tamuList->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                {{ $tamuList->links('components.ui.pagination') }}
            </div>
        @endif
    </div>
</div>
