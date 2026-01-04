<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\HelloWorldService;
use Illuminate\Http\Request;

class HelloWorldController extends Controller
{
    public function helloworld(Request $request, HelloWorldService $service)
    {
        // Validasi input
        $request->validate([
            'angka' => 'required|integer|min:1'
        ]);

        // Panggil service
        $result = $service->generate($request->angka);
        // Response API
        return response()->json([
            'input' => $request->angka,
            'output' => implode(' ', $result)
        ]);
    }
}
