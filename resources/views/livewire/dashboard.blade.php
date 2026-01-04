<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
        
        <!-- Welcome Card -->
        <div class="rounded-xl border border-gray-200 bg-gradient-to-r from-indigo-500 to-purple-600 shadow-lg dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-8 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold">Selamat Datang, {{ auth()->user()->nama }}! 👋</h1>
                        <p class="text-indigo-100 mt-2">{{ ucfirst(str_replace('_', ' ', auth()->user()->jabatan)) }}</p>
                    </div>
                    <div class="hidden md:block text-8xl opacity-10">
                        📋
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards Grid -->
        @if(!$isKepalaDinas)
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Total Log -->
                <div class="rounded-xl border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Log Bulan Ini</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalLogBulanIni }}</p>
                        </div>
                        <div class="bg-blue-100 dark:bg-blue-900/40 rounded-lg p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Pending -->
                <div class="rounded-xl border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Menunggu Verifikasi</p>
                            <p class="text-3xl font-bold text-amber-600 dark:text-amber-400 mt-2">{{ $logPending }}</p>
                        </div>
                        <div class="bg-amber-100 dark:bg-amber-900/40 rounded-lg p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Approved -->
                <div class="rounded-xl border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Disetujui</p>
                            <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">{{ $logDisetujui }}</p>
                        </div>
                        <div class="bg-emerald-100 dark:bg-emerald-900/40 rounded-lg p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Rejected -->
                <div class="rounded-xl border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Ditolak</p>
                            <p class="text-3xl font-bold text-rose-600 dark:text-rose-400 mt-2">{{ $logDitolak }}</p>
                        </div>
                        <div class="bg-rose-100 dark:bg-rose-900/40 rounded-lg p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l-2-2m0 0l-2-2m2 2l2-2m-2 2l-2 2m8-2l2 2m0 0l2 2m-2-2l-2-2m2 2l2 2M3 12a9 9 0 1118 0 9 9 0 01-18 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                @if(auth()->user()->jabatan !== 'staff')
                    <!-- Pending Verifikasi (Atasan) -->
                    <div class="rounded-xl border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800 p-6 md:col-span-4 lg:col-span-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Log Pending Verifikasi</p>
                                <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400 mt-2">{{ $logPendingVerifikasi }}</p>
                            </div>
                            <div class="bg-indigo-100 dark:bg-indigo-900/40 rounded-lg p-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @else
            <!-- Dashboard untuk Kepala Dinas -->
            <div class="grid grid-cols-1 gap-6">
                <div class="rounded-xl border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Log Pending Verifikasi</p>
                            <p class="text-5xl font-bold text-indigo-600 dark:text-indigo-400 mt-2">{{ $logPendingVerifikasi }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Log harian dari semua bawahan yang menunggu persetujuan Anda</p>
                        </div>
                        <div class="bg-indigo-100 dark:bg-indigo-900/40 rounded-lg p-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Chart & Recent Activity -->
        <!-- Chart & Recent Activity (Hanya untuk non-kepala_dinas) -->
        @if(!$isKepalaDinas)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Chart -->
                <div class="lg:col-span-2 rounded-xl border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Status Log - Bulan Ini</h3>
                    <div class="relative h-64">
                        <canvas id="statusChart" class="max-h-64"></canvas>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="rounded-xl border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Log Terbaru</h3>
                    <div class="space-y-3 max-h-64 overflow-y-auto">
                        @forelse($recentLogs as $log)
                            <div class="flex items-start gap-3 pb-3 border-b border-gray-200 dark:border-gray-700 last:border-0">
                                <div class="mt-1 flex-shrink-0">
                                    @php
                                        $badgeColor = [
                                            'pending' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
                                            'disetujui' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200',
                                            'ditolak' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-200',
                                        ][$log->status] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $badgeColor }}">
                                        {{ ucfirst($log->status) }}
                                    </span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $log->tanggal }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ substr($log->deskripsi, 0, 40) }}...</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-8">Belum ada log.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif

        <!-- Quick Actions -->
        @if(!$isKepalaDinas)
            <div class="flex gap-4 flex-wrap">
                <a href="{{ route('log-harian.index') }}" wire:navigate class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Log Harian
                </a>
                @if(auth()->user()->jabatan !== 'staff')
                    <a href="{{ route('verifikasi-log.index') }}" wire:navigate class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        Verifikasi Log
                    </a>
                @endif
            </div>
        @else
            <!-- Quick Action untuk Kepala Dinas -->
            <div class="flex gap-4 flex-wrap">
                <a href="{{ route('verifikasi-log.index') }}" wire:navigate class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    Verifikasi Log Bawahan
                </a>
            </div>
        @endif

    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Disetujui', 'Ditolak'],
                datasets: [{
                    data: [{{ $logPending }}, {{ $logDisetujui }}, {{ $logDitolak }}],
                    backgroundColor: ['#FBBF24', '#34D399', '#F87171'],
                    borderColor: ['#F59E0B', '#10B981', '#EF4444'],
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: { size: 12 }
                        }
                    }
                }
            }
        });
    });
</script>
