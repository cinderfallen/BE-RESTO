<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\Meja;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class transaksiController extends Controller
{

  public function storeOrder(Request $request)
{
    // Validasi input dari React
    $request->validate([
        'meja_id' => 'required_if:metode_pesanan,DI|nullable|integer',
        'total_bayar' => 'required|numeric',
        'tanggal_transaksi' => 'required|date',
        'metode_pembayaran' => 'required|in:cash,qris',
        'catatan' => 'nullable|string',
        'cart' => 'required|array', 
        'cart.*.menu_id' => 'required|integer',
        'cart.*.jumlah' => 'required|integer|min:1',
    ]);


    DB::beginTransaction();

    try {
        // 1. Simpan ke tabel resto_transaksi
        $transaksi = Transaksi::create([
            'total_bayar' => $request->total_bayar,
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'status_transaksi' => 'sedang diproses',
            'metode_pembayaran' => $request->metode_pembayaran,
            'meja_id' => $request->meja_id,
        ]);

       if ($transaksi->meja_id != null) {
            Meja::where('id', $transaksi->meja_id)->update(['status_meja' => 'booking']);
        }


        // 2. Simpan ke tabel resto_detail_transaksi 
        foreach ($request->cart as $item) {
            DetailTransaksi::create([
                'jumlah_pesanan' => $item['jumlah'],
                'metode_pesanan' => $request->metode_pesanan,
                'catatan' => $request->catatan,
                'transaksi_id' => $transaksi->id,
                'menu_id' => $item['menu_id'],
            ]);
        }

        // Jika semua berhasil, simpan permanen ke database!
        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat!',
            'data' => $transaksi
        ], 201);

    } catch (\Exception $e) {
       
        DB::rollBack();
        
        return response()->json([
            'success' => false,
            'message' => 'Gagal membuat pesanan: ' . $e->getMessage()
        ], 500);
    }
}


    public function index()
    {
        $items = Transaksi::query()->latest()->get();
        return response()->json($items);
    }

    

    public function store(Request $request)
    {
        $validated = $request->validate([
            'total_bayar' => 'required|integer|min:0',
            'tanggal_transaksi' => 'required|date',
            'status_transaksi' => 'required|in:menu,sedang diproses,selesai',
            'metode_pembayaran' => 'required|in:menu,cash,qris',
            'meja_id' => 'required|integer|exists:meja,id',
        ]);

        

        $item = Transaksi::create($validated);
        return response()->json($item, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = Transaksi::findOrFail($id);
        return response()->json($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
      try {
            $item = Transaksi::findOrFail($id);
            $newStatus = $request->input('status_transaksi');

            // Kosongkan meja JIKA status selesai dan pesanan punya meja (bukan TA)
            if ($newStatus === 'selesai' && !empty($item->meja_id)) {
                Meja::where('id', $item->meja_id)->update(['status_meja' => 'available']);
            }

            // Update transaksi
            $item->update([
                'status_transaksi' => $newStatus
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diupdate',
                'data' => $item
            ]);

        } catch (\Exception $e) {
            // Ini yang akan ditangkap oleh React di langkah 1
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() 
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Transaksi::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'deleted']);
    }
}
