<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan; //hubungkan Model Penjualan
use App\Models\Barang; //hubungkan Model Barang
class PenjualanController extends Controller
{
    //fungsi tampilan dan pemanggilan data penjualan
    public function penjualan(Request $request)
    {
        $query = Penjualan::with('barang')->latest();

        // Search optional by kode/nama barang
        if ($search = $request->query('search')) {
            $query->where('kode_penjualan', 'like', "%{$search}%")
                  ->orWhereHas('barang', fn($q) => $q->where('nama_barang', 'like', "%{$search}%"));
        }

        $penjualans = $query->paginate(10)->withQueryString();
        return view('penjualan.penjualan', compact('penjualans'));
    }

    //fungsi menampilkan halaman form penjualan
    public function create()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        return view('penjualan.create', compact('barangs'));
    }


    //fungsi menyimpan data penjualan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_penjualan'   => 'required|string|max:50|unique:penjualans,kode_penjualan',
            'tanggal_penjualan'=> 'required|date',
            'barang_id'        => 'required|exists:barangs,id',
            'jumlah_terjual'   => 'required|integer|min:1',
            'harga_satuan'     => 'required|integer|min:0',
            'keterangan'       => 'nullable|string|max:255',
        ]);

        // hitung total
        $validated['total_harga'] = $validated['jumlah_terjual'] * $validated['harga_satuan'];

        Penjualan::create($validated);

        return redirect()->route('penjualan')->with('message', 'Penjualan berhasil ditambahkan');
    }

    //fungsi menampilkan halaman edit penjualan
    public function edit(Penjualan $penjualan)
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        return view('penjualan.edit', compact('penjualan', 'barangs'));
    }

     //fungsi mengupdate data penjualan
    public function update(Request $request, Penjualan $penjualan)
    {
        $validated = $request->validate([
            'kode_penjualan'   => 'required|string|max:50|unique:penjualans,kode_penjualan,' . $penjualan->id,
            'tanggal_penjualan'=> 'required|date',
            'barang_id'        => 'required|exists:barangs,id',
            'jumlah_terjual'   => 'required|integer|min:1',
            'harga_satuan'     => 'required|integer|min:0',
            'keterangan'       => 'nullable|string|max:255',
        ]);

        $validated['total_harga'] = $validated['jumlah_terjual'] * $validated['harga_satuan'];

        $penjualan->update($validated);

        return redirect()->route('penjualan')->with('message', 'Penjualan berhasil diupdate');
    }

    //fungsi untuk menghapus data penjualan
    public function destroy(Penjualan $penjualan)
    {
        $penjualan->delete();
        return redirect()->route('penjualan')->with('message', 'Penjualan berhasil dihapus');
    }
}
