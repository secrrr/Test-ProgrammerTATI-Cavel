<?php

namespace App\Livewire\LogHarian;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\LogHarian;
use App\Models\User;
use Illuminate\Container\Attributes\Log;

#[Layout('layouts.app')]
class Index extends Component
{
    public $showModal = false;
    public $tanggal, $deskripsi;

    public function store(){
        LogHarian::create([
            'user_id' => auth()->id(),
            'tanggal' => $this->tanggal,
            'deskripsi' => $this->deskripsi,
            'status' => 'pending',
        ]);

        $this->reset(['tanggal','deskripsi']);
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.log-harian.index', [
            'logs' => LogHarian::where(
                'user_id', auth()->id())
                ->latest()->get(),
        ]);
    }
}