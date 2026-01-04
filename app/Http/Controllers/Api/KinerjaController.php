<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PredikatKinerjaService;
use Illuminate\Http\Request;

class KinerjaController extends Controller
{
    public function hitung(Request $request, PredikatKinerjaService $service)
    {
        $request->validate([
            'hasil_kerja' => 'required|string',
            'perilaku'    => 'required|string',
        ]);

        $predikat = $service->tentukan(
            strtolower($request->hasil_kerja),
            strtolower($request->perilaku)
        );

        return response()->json([
            'hasil_kerja' => $request->hasil_kerja,
            'perilaku' => $request->perilaku,
            'predikat_kinerja' => $predikat
        ]);
    }
}
