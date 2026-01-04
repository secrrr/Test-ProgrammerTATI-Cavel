<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Province;

class ProvinceController extends Controller
{
    public function lihatdataAPI()
    {
        $response = Http::get('https://wilayah.id/api/provinces.json');
        $data = $response->json();

        return response()->json($data);
    }

    public function saveToDatabase()
    {
        $response = Http::get('https://wilayah.id/api/provinces.json');
        $data = $response->json();

        foreach ($data['data'] as $prov) {
            if (!isset($prov['code'], $prov['name'])) {
                continue;
            }

            Province::updateOrCreate(
                ['code' => $prov['code']],
                ['name' => $prov['name']]
            );
        }

        return response()->json([
            'message' => 'Data provinsi berhasil disimpan ke database',
            'data' => $data['data']
        ], 201);
    }

    public function index()
    {
        $provinces = Province::all();
        return response()->json($provinces, 200);
    }

    public function show($id)
    {
        $province = Province::find($id);

        if ($province) {
            return response()->json($province, 200);
        } else {
            return response()->json(['message' => 'Provinsi tidak ditemukan'], 404);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:provinces,code',
            'name' => 'required'
        ]);

        $province = Province::create($request->all());

        return response()->json($province, 201);
    }

    public function update(Request $request, $id)
    {
        $province = Province::find($id);

        if (!$province) {
            return response()->json(['message' => 'Provinsi tidak ditemukan'], 404);
        }

        $request->validate([
            'code' => 'required|unique:provinces,code,' . $id,
            'name' => 'required'
        ]);

        $province->update($request->all());

        return response()->json($province, 200);
    }

    public function destroy($id)
    {
        $province = Province::find($id);

        if (!$province) {
            return response()->json(['message' => 'Provinsi tidak ditemukan'], 404);
        }

        $province->delete();

        return response()->json(['message' => 'Provinsi berhasil dihapus'], 200);
    }

}
