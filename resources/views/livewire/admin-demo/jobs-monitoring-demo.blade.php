<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Queue &amp; Failed Jobs</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Pantau antrian pekerjaan latar belakang dan tangani job yang gagal.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" wire:click="retryAll" wire:confirm="Jadwalkan ulang semua job gagal?"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i> Retry Semua
            </button>
            <button type="button" wire:click="flushAll" wire:confirm="Hapus semua job gagal secara permanen?"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-rose-50 hover:bg-rose-100 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 text-xs font-bold rounded-xl transition">
                <i data-lucide="trash-2" class="w-4 h-4"></i> Bersihkan Semua
            </button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 rounded-xl border border-emerald-200 dark:border-emerald-700 flex items-center gap-3" role="alert">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>
            <span class="text-sm">{{ session('message') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="p-4 bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400 rounded-xl border border-rose-200 dark:border-rose-700 flex items-center gap-3" role="alert">
            <i data-lucide="alert-triangle" class="w-5 h-5 flex-shrink-0"></i>
            <span class="text-sm">{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex items-center gap-4">
            <div class="w-11 h-11 rounded-2xl bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 dark:text-amber-400 flex-shrink-0">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Antrian Pending</p>
                <p class="text-2xl font-black text-slate-800 dark:text-white">{{ $pendingJobs }}</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex items-center gap-4">
            <div class="w-11 h-11 rounded-2xl bg-rose-50 dark:bg-rose-900/30 flex items-center justify-center text-rose-600 dark:text-rose-400 flex-shrink-0">
                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Job Gagal</p>
                <p class="text-2xl font-black text-rose-600 dark:text-rose-400">{{ $totalFailed }}</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex items-center gap-4">
            <div class="w-11 h-11 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 flex-shrink-0">
                <i data-lucide="server" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Queue Driver</p>
                <p class="text-lg font-black text-slate-800 dark:text-white">{{ config('queue.default') }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        <div class="relative flex-1 max-w-md">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari UUID, queue, atau error..."
                class="w-full pl-9 pr-4 py-2.5 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
        </div>
        <select wire:model.live="queueFilter"
            class="px-4 py-2.5 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl text-xs text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="">Semua Queue</option>
            @foreach ($queues as $q)
                <option value="{{ $q }}">{{ $q }}</option>
            @endforeach
        </select>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-800">
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Job</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Queue</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Gagal Pada</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Error</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($failedJobs as $job)
                        @php
                            $payload = json_decode((string) $job->payload, true);
                            $displayName = $payload['displayName'] ?? 'Unknown Job';
                            $jobName = class_basename($displayName);
                            $exceptionFirstLine = strtok((string) $job->exception, "\n") ?: '';
                        @endphp
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors align-top">
                            <td class="px-5 py-4">
                                <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $jobName }}</p>
                                <p class="text-[10px] font-mono text-slate-400 mt-0.5">{{ $job->uuid }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-500/20">
                                    {{ $job->queue ?: 'default' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                {{ $job->failed_at ? \Carbon\Carbon::parse($job->failed_at)->diffForHumans() : '-' }}
                            </td>
                            <td class="px-5 py-4 max-w-md">
                                <p class="text-xs text-rose-600 dark:text-rose-400 truncate" title="{{ $exceptionFirstLine }}">{{ \Illuminate\Support\Str::limit($exceptionFirstLine, 120) }}</p>
                                <details class="mt-1">
                                    <summary class="text-[11px] font-semibold text-slate-400 cursor-pointer hover:text-slate-600">Lihat detail</summary>
                                    <pre class="mt-2 p-3 rounded-xl bg-slate-50 dark:bg-slate-950 text-[10px] text-slate-600 dark:text-slate-300 overflow-x-auto max-h-48 whitespace-pre-wrap">{{ $job->exception }}</pre>
                                </details>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <button type="button" wire:click="retryJob('{{ $job->uuid }}')"
                                    class="px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 text-xs font-bold rounded-lg transition" title="Retry">
                                    Retry
                                </button>
                                <button type="button" wire:click="forgetJob('{{ $job->uuid }}')" wire:confirm="Hapus job gagal ini?"
                                    class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 text-xs font-bold rounded-lg transition ml-1" title="Hapus">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="w-12 h-12 rounded-full bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 mx-auto mb-3">
                                    <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-700 dark:text-slate-300">Tidak ada job gagal</p>
                                <p class="text-xs text-slate-400 mt-1">Semua proses queue berjalan normal.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($failedJobs, 'hasPages') && $failedJobs->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                {{ $failedJobs->links('components.ui.pagination') }}
            </div>
        @endif
    </div>
</div>
