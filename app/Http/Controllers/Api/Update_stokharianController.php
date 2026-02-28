<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UpdateStokharian;
use Illuminate\Http\Request;

class Update_stokharianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = UpdateStokharian::query()->latest()->get();
        return response()->json($items);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|integer|exists:menu,id',
            'jumlah_porsi' => 'required|integer|min:0',
            'tanggal_update' => 'required|date',
        ]);

        $item = UpdateStokharian::create($validated);
        return response()->json($item, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = UpdateStokharian::findOrFail($id);
        return response()->json($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = UpdateStokharian::findOrFail($id);

        $validated = $request->validate([
            'menu_id' => 'sometimes|required|integer|exists:menu,id',
            'jumlah_porsi' => 'sometimes|required|integer|min:0',
            'tanggal_update' => 'sometimes|required|date',
        ]);

        $item->update($validated);
        return response()->json($item);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = UpdateStokharian::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'deleted']);
    }
}
