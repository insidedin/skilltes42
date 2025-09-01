<?php

namespace App\Http\Controllers;

use App\Models\Barang; //hubungkan Model Barang
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function barang()
    {
        $barangs = Barang::latest()->paginate(10);
        return view('barang.barang', compact('barangs'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang'   => 'required|string|max:50|unique:barangs,kode_barang',
            'nama_barang'   => 'required|string|max:100',
            'jenis_barang'  => 'required|string|max:100',
            'suplier'       => 'required|string|max:100',
            'foto'          => 'nullable|image|max:2048', // <= 2MB
            'stok_awal'     => 'required|integer|min:0',
            'tanggal_masuk' => 'required|date',
        ]);

        // simpan file jika diupload
        if ($request->hasFile('foto')) {
            // disimpan ke storage/app/public/barang
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        Barang::create($validated);

        return redirect()->route('barang')->with('message', 'Barang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }
    
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
    
        $validated = $request->validate([
            'kode_barang'   => 'required|string|max:50|unique:barangs,kode_barang,' . $id,
            'nama_barang'   => 'required|string|max:100',
            'jenis_barang'  => 'required|string|max:100',
            'suplier'       => 'required|string|max:100',
            'foto'          => 'nullable|image|max:2048',
            'stok_awal'     => 'required|integer|min:0',
            'tanggal_masuk' => 'required|date',
        ]);
    
        if ($request->hasFile('foto')) {
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }
    
        $barang->update($validated);
    
        return redirect()->route('barang')->with('message', 'Barang berhasil diupdate');
    }
    

    public function destroy(Barang $barang)
    {
        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }
        $barang->delete();

        return redirect()->route('barang.barang')->with('message', 'Barang berhasil dihapus');
    }
}
