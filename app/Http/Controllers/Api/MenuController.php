<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::query()->latest()->get();
        return response()->json($menus);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga_menu' => 'required|integer|min:0',
            'stok_menu' => 'required|string|max:255',
            'status_menu' => 'required|in:tersedia,habis',
            'gambar_menu' => 'nullable|string|max:500',
            'deskripsi' => 'nullable|string|max:255',
            'kategori_id' => 'required|integer|exists:kategori,id',
        ]);

        $menu = Menu::create($validated);

        return response()->json($menu, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $menu = Menu::findOrFail($id);
        return response()->json($menu);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'nama_menu' => 'sometimes|required|string|max:255',
            'harga_menu' => 'sometimes|required|integer|min:0',
            'stok_menu' => 'sometimes|required|integer|min:0',
            'status_menu' => 'sometimes|required|in:tersedia,habis',
            'gambar_menu' => 'nullable|string|max:500',
            'deskripsi' => 'nullable|string|max:255',
            'kategori_id' => 'sometimes|required|integer|exists:kategori,id',
        ]);

        $menu->update($validated);

        return response()->json($menu);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return response()->json(['message' => 'deleted']);
    }
}
