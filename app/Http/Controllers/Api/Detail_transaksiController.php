<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;

class Detail_transaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index(Request $request)
    {
        $query = DetailTransaksi::query();

    
        if ($request->has('transaksi_id')) {
            $query->where('transaksi_id', $request->transaksi_id);
        }

        $details = $query->with('menu')->get();

        return response()->json([
            'success' => true,
            'data' => $details
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jumlah_pesanan' => 'required|integer|min:0',
            'metode_pesanan' => 'required|in:TA,DI',
            'catatan' => 'nullable|string',
            'status_detail' => 'required|in:dibatalkan,sedang diproses,selesai',
            'transaksi_id' => 'required|integer|exists:transaksi,id',
            'menu_id' => 'required|integer|exists:menu,id',
        ]);

        $item = DetailTransaksi::create($validated);
        return response()->json($item, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = DetailTransaksi::findOrFail($id);
        return response()->json($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = DetailTransaksi::findOrFail($id);

        $validated = $request->validate([
            'jumlah_pesanan' => 'sometimes|required|integer|min:0',
            'metode_pesanan' => 'sometimes|required|in:TA,DI',
            'catatan' => 'nullable|string',
            'transaksi_id' => 'sometimes|required|integer|exists:transaksi,id',
            'menu_id' => 'sometimes|required|integer|exists:menu,id',
        ]);

        $item->update($validated);
        return response()->json($item);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = DetailTransaksi::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'deleted']);
    }
}
