<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\LogHarian;
use Carbon\Carbon;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        $userId = auth()->id();
        $userRole = auth()->user()->jabatan;

        // Untuk kepala_dinas, hanya tampilkan data verifikasi
        if ($userRole === 'kepala_dinas') {
            $logPendingVerifikasi = LogHarian::whereHas('user', function ($q) {
                $q->where('atasan_id', auth()->id());
            })->where('status', 'pending')->count();

            return view('livewire.dashboard', [
                'totalLogBulanIni' => null,
                'logPending' => null,
                'logDisetujui' => null,
                'logDitolak' => null,
                'logPendingVerifikasi' => $logPendingVerifikasi,
                'recentLogs' => null,
                'isKepalaDinas' => true,
            ]);
        }

        // Untuk staff dan kepala_bidang
        $totalLogBulanIni = LogHarian::where('user_id', $userId)
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->count();

        $logPending = LogHarian::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();

        $logDisetujui = LogHarian::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->count();

        $logDitolak = LogHarian::where('user_id', $userId)
            ->where('status', 'ditolak')
            ->count();

        // Pending verifikasi (untuk atasan)
        $logPendingVerifikasi = 0;
        if ($userRole !== 'staff') {
            $logPendingVerifikasi = LogHarian::whereHas('user', function ($q) {
                $q->where('atasan_id', auth()->id());
            })->where('status', 'pending')->count();
        }

        // Recent logs (5 terbaru)
        $recentLogs = LogHarian::where('user_id', $userId)
            ->orderBy('tanggal', 'desc')
            ->take(5)
            ->get();

        return view('livewire.dashboard', [
            'totalLogBulanIni' => $totalLogBulanIni,
            'logPending' => $logPending,
            'logDisetujui' => $logDisetujui,
            'logDitolak' => $logDitolak,
            'logPendingVerifikasi' => $logPendingVerifikasi,
            'recentLogs' => $recentLogs,
            'isKepalaDinas' => false,
        ]);
    }}
