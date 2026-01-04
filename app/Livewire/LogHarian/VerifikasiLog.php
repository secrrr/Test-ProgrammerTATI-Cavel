<?php

namespace App\Livewire\LogHarian;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\LogHarian;

use function Symfony\Component\Clock\now;

#[Layout('layouts.app')]
class VerifikasiLog extends Component
{
    public $showModal = false;
    public $selectedLogId;
    public $catatan;


    public function approve($id)
    {
        $log = LogHarian::findorFail($id);
        $this->authorizeAtasan($log);
        
        $log->update([
            'status' => 'disetujui',
            'diverifikasi_oleh' => auth()->id(),
            'catatan_verifikasi' => null,
            'created_at' => now(),
        ]);

        // Kirim status agar warna notifikasi sesuai
        $this->dispatch('log-notification', status: 'disetujui', message: 'Log harian disetujui.');
    }

    public function openreject($id){
        $this->selectedLogId = $id;
        $this->catatan = '';
        $this->showModal = true;
    }

    public function reject()
    {
        $log = LogHarian::findorFail($this->selectedLogId);
        $this->authorizeAtasan($log);

        $this->validate([
            'catatan' => 'required|string|max:255',
        ]);

        $log->update([
            'status' => 'ditolak',
            'diverifikasi_oleh' => auth()->id(),
            'catatan_verifikasi' => $this->catatan,
            'created_at' => now(),
        ]);

        // Kirim status agar warna notifikasi sesuai
        $this->dispatch('log-notification', status: 'ditolak', message: 'Log harian ditolak.');

        $this->reset(['selectedLogId', 'catatan']);
        $this->showModal = false;
    }

    private function authorizeAtasan($log)
    {
        if ($log->user->atasan_id !== auth()->id()) {
            abort(403, 'Anda tidak berwenang untuk memverifikasi log ini.');
        }
    }

    public function render()
    {
        return view('livewire.log-harian.verifikasi-log', [
            'logs' => LogHarian::whereHas('user', function ($q) {
                $q->where('atasan_id', auth()->id());
            })->where('status','pending')->get()
        ]);
    }
}
