<?php

namespace App\Services;

class PredikatKinerjaService
{
    public function tentukan($hasilKerja, $perilaku)
    {
        $matrix = [
            'diatas ekspektasi' => [
                'dibawah ekspektasi' => 'Kurang / Misconduct',
                'sesuai ekspektasi'  => 'Baik',
                'diatas ekspektasi'  => 'Sangat Baik',
            ],
            'sesuai ekspektasi' => [
                'dibawah ekspektasi' => 'Kurang / Misconduct',
                'sesuai ekspektasi'  => 'Baik',
                'diatas ekspektasi'  => 'Baik',
            ],
            'dibawah ekspektasi' => [
                'dibawah ekspektasi' => 'Sangat Kurang',
                'sesuai ekspektasi'  => 'Butuh Perbaikan',
                'diatas ekspektasi'  => 'Butuh Perbaikan',
            ],
        ];

        return $matrix[$hasilKerja][$perilaku] ?? null;
    }
}
