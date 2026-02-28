<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Pegawai::query()->latest()->get();
        return response()->json($items);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pegawai' => 'required|string|max:255',
            'no_hp' => 'required|string|max:255',
            'alamat_pegawai' => 'required|string|max:255',
            'jabatan' => 'required|in:kasir,owner,manajer',
        ]);

        $item = Pegawai::create($validated);
        return response()->json($item, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = Pegawai::findOrFail($id);
        return response()->json($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = Pegawai::findOrFail($id);

        $validated = $request->validate([
            'nama_pegawai' => 'sometimes|required|string|max:255',
            'no_hp' => 'sometimes|required|string|max:255',
            'alamat_pegawai' => 'sometimes|required|string|max:255',
            'jabatan' => 'sometimes|required|in:kasir,owner,manajer',
        ]);

        $item->update($validated);
        return response()->json($item);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Pegawai::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'deleted']);
    }
}
