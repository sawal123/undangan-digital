<div class="space-y-6">
    <!-- Back & Quick Action -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <a href="{{ route('dashboard.undangan.kelola', ['id' => $data->uid]) }}" wire:navigate
            class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-indigo-600 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Kelola Undangan
        </a>
        <a href="{{ url('/u/' . $data->slug) }}" target="_blank"
            class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all shadow-sm">
            <i data-lucide="external-link" class="w-4 h-4"></i>
            Lihat Undangan
        </a>
    </div>

    <!-- Title -->
    <div>
        <h2 class="text-xl font-black text-slate-800 dark:text-white">Analytics Undangan</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Pantau performa kunjungan undangan, sumber trafik, perangkat tamu, dan konversi RSVP.</p>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-slate-900 p-5 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex items-center gap-3 mb-3">
                <span class="w-10 h-10 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center flex-shrink-0">
                    <i data-lucide="eye" class="w-5 h-5"></i>
                </span>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total View</p>
            </div>
            <p class="text-2xl font-black text-slate-800 dark:text-white">{{ number_format($summary['total_views'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-400 mt-1">{{ number_format($summary['today_views'], 0, ',', '.') }} view hari ini</p>
        </div>

        <div class="bg-white dark:bg-slate-900 p-5 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex items-center gap-3 mb-3">
                <span class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center flex-shrink-0">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </span>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Pengunjung Unik</p>
            </div>
            <p class="text-2xl font-black text-slate-800 dark:text-white">{{ number_format($summary['unique_visitors'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-400 mt-1">{{ number_format($summary['period_visitors'], 0, ',', '.') }} dalam 30 hari terakhir</p>
        </div>

        <div class="bg-white dark:bg-slate-900 p-5 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex items-center gap-3 mb-3">
                <span class="w-10 h-10 rounded-2xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center flex-shrink-0">
                    <i data-lucide="send" class="w-5 h-5"></i>
                </span>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Tamu Membuka Link</p>
            </div>
            <p class="text-2xl font-black text-slate-800 dark:text-white">{{ number_format($summary['guests_opened'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-400 mt-1">dari {{ number_format($summary['total_tamu'], 0, ',', '.') }} tamu diundang</p>
        </div>

        <div class="bg-white dark:bg-slate-900 p-5 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex items-center gap-3 mb-3">
                <span class="w-10 h-10 rounded-2xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 flex items-center justify-center flex-shrink-0">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </span>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Konversi RSVP</p>
            </div>
            <p class="text-2xl font-black text-slate-800 dark:text-white">{{ $summary['conversion'] }}%</p>
            <p class="text-[11px] text-slate-400 mt-1">{{ number_format($summary['rsvp_responded'], 0, ',', '.') }} dari {{ number_format($summary['total_tamu'], 0, ',', '.') }} tamu merespon</p>
        </div>
    </div>

    <!-- Daily Chart 30 Days -->
    <div class="bg-white dark:bg-slate-900 p-5 sm:p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="text-base font-black text-slate-800 dark:text-white">Kunjungan 30 Hari Terakhir</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Total {{ number_format($summary['period_views'], 0, ',', '.') }} view dari {{ number_format($summary['period_visitors'], 0, ',', '.') }} pengunjung unik.</p>
            </div>
            <div class="flex items-center gap-4 text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-indigo-500"></span> View</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-emerald-500"></span> Pengunjung unik</span>
            </div>
        </div>

        @if ($summary['period_views'] > 0)
            <div class="flex items-end gap-1 h-44">
                @foreach ($dailySeries as $index => $day)
                    @php
                        $viewHeight = max($day['views'] > 0 ? 4 : 0, (int) round(($day['views'] / $maxViews) * 100));
                        $visitorHeight = max($day['visitors'] > 0 ? 4 : 0, (int) round(($day['visitors'] / $maxViews) * 100));
                    @endphp
                    <div class="flex-1 min-w-[6px] flex flex-col justify-end items-center h-full group" title="{{ $day['full_label'] }}: {{ $day['views'] }} view, {{ $day['visitors'] }} pengunjung">
                        <div class="flex items-end gap-[2px] w-full h-full justify-center">
                            <div class="w-1/2 max-w-[8px] rounded-t bg-indigo-500/85 group-hover:bg-indigo-600 transition-all" style="height: {{ $viewHeight }}%"></div>
                            <div class="w-1/2 max-w-[8px] rounded-t bg-emerald-500/80 group-hover:bg-emerald-600 transition-all" style="height: {{ $visitorHeight }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex items-start gap-1 mt-2">
                @foreach ($dailySeries as $index => $day)
                    <div class="flex-1 min-w-[6px] text-center text-[9px] text-slate-400 leading-tight">
                        @if ($index % 5 === 0 || $index === count($dailySeries) - 1)
                            <span>{{ \Illuminate\Support\Carbon::parse($day['date'])->format('d/m') }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-12 text-center text-slate-400 dark:text-slate-500 text-sm">
                Belum ada kunjungan dalam 30 hari terakhir.
            </div>
        @endif
    </div>

    <!-- Traffic Source & Device -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-slate-900 p-5 sm:p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <h3 class="text-base font-black text-slate-800 dark:text-white mb-4">Sumber Trafik</h3>
            @forelse ($referrers as $item)
                <div class="mb-3 last:mb-0">
                    <div class="flex items-center justify-between text-xs font-semibold mb-1">
                        <span class="text-slate-700 dark:text-slate-200">{{ $item['label'] }}</span>
                        <span class="text-slate-500 dark:text-slate-400">{{ number_format($item['views'], 0, ',', '.') }} view · {{ $item['percent'] }}%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                        <div class="h-full rounded-full bg-indigo-500" style="width: {{ max(2, $item['percent']) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">Belum ada data sumber trafik.</p>
            @endforelse
        </div>

        <div class="bg-white dark:bg-slate-900 p-5 sm:p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <h3 class="text-base font-black text-slate-800 dark:text-white mb-4">Perangkat Pengunjung</h3>
            @php
                $deviceIcons = ['mobile' => 'smartphone', 'tablet' => 'tablet', 'desktop' => 'monitor'];
            @endphp
            @forelse ($devices as $item)
                <div class="mb-3 last:mb-0">
                    <div class="flex items-center justify-between text-xs font-semibold mb-1">
                        <span class="inline-flex items-center gap-1.5 text-slate-700 dark:text-slate-200">
                            <i data-lucide="{{ $deviceIcons[$item['device']] ?? 'monitor' }}" class="w-3.5 h-3.5 text-slate-400"></i>
                            {{ $item['label'] }}
                        </span>
                        <span class="text-slate-500 dark:text-slate-400">{{ number_format($item['views'], 0, ',', '.') }} view · {{ $item['percent'] }}%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-500" style="width: {{ max(2, $item['percent']) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">Belum ada data perangkat.</p>
            @endforelse
        </div>
    </div>

    <!-- Contributors -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 dark:border-slate-800">
            <h3 class="text-base font-black text-slate-800 dark:text-white">Kontributor Teratas</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Tamu yang link undangannya paling banyak dibagikan / dibuka.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-800">
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">#</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama Tamu</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Link Dibuka</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Hari Aktif</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Kunjungan Terakhir</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status RSVP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($contributors as $index => $row)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-5 py-4 text-xs font-bold text-slate-400">{{ $index + 1 }}</td>
                            <td class="px-5 py-4">
                                <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $row['nama'] }}</p>
                                @if ($row['kode'])
                                    <p class="text-[10px] font-mono text-slate-400 mt-0.5">#{{ $row['kode'] }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-sm font-black text-indigo-600 dark:text-indigo-400">{{ number_format($row['views'], 0, ',', '.') }}×</td>
                            <td class="px-5 py-4 text-xs text-slate-600 dark:text-slate-300">{{ $row['active_days'] }} hari</td>
                            <td class="px-5 py-4 text-xs text-slate-500 dark:text-slate-400">
                                {{ $row['last_visit'] ? \Illuminate\Support\Carbon::parse($row['last_visit'])->translatedFormat('d F Y') : '-' }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $row['rsvp'] === 'Hadir' ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400' : ($row['rsvp'] === 'Belum Respon' ? 'bg-slate-100 dark:bg-slate-800 text-slate-500' : ($row['rsvp'] === 'Ragu' ? 'bg-amber-500/15 text-amber-600 dark:text-amber-400' : 'bg-rose-500/15 text-rose-600 dark:text-rose-400')) }}">
                                    {{ $row['rsvp'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 mx-auto mb-3">
                                    <i data-lucide="bar-chart-3" class="w-6 h-6"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-700 dark:text-slate-300">Belum ada kontributor</p>
                                <p class="text-xs text-slate-400 mt-1">Data tamu yang membuka link pribadinya akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
