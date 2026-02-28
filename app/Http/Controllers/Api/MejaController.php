<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use Illuminate\Http\Request;

class MejaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Meja::query()->latest()->get();
        return response()->json($items);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_meja' => 'required|string|max:50',
            'kapasitas_meja' => 'required|integer|min:1',
            'status_meja' => 'required|in:available,booking',
        ]);

        $item = Meja::create($validated);
        return response()->json($item, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = Meja::findOrFail($id);
        return response()->json($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = Meja::findOrFail($id);

        $validated = $request->validate([
            'no_meja' => 'sometimes|required|string|max:50',
            'kapasitas_meja' => 'sometimes|required|integer|min:1',
            'status_meja' => 'sometimes|required|in:available,booking',
        ]);

        $item->update($validated);
        return response()->json($item);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Meja::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'deleted']);
    }
}
