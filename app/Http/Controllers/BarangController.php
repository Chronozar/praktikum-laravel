<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;

class BarangController extends Controller
{
    // Menampilkan semua data barang
    public function index()
    {
        $data_barang = Barang::with('kategori')
                        ->latest()
                        ->get();

        $totalStok = Barang::sum('stok');

        return view('barang.index', compact('data_barang', 'totalStok'));
    }

    // Menampilkan barang berdasarkan kategori
    public function barangPerKategori($id)
    {
        $kategori = Kategori::with('barangs')->findOrFail($id);

        return view('barang.kategori', compact('kategori'));
    }

    // Form tambah barang
    public function create()
    {
        $kategori = Kategori::all();

        return view('barang.create', compact('kategori'));
    }

    // Simpan data barang
    public function store(Request $request)
    {
        $validate = $request->validate([
            'kategori_id' => 'required',
            'nama_barang' => 'required|min:3|unique:barangs,nama_barang',
            'harga' => 'required|numeric|min:1000',
            'stok' => 'required|integer',
        ]);

        Barang::create($validate);

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil ditambahkan.');
    }

    // Form edit barang
    public function edit(Barang $barang)
    {
        $kategori = Kategori::all();

        return view('barang.edit', compact('barang', 'kategori'));
    }

    // Update data barang
    public function update(Request $request, Barang $barang)
    {
        $validate = $request->validate([
            'kategori_id' => 'required',
            'nama_barang' => 'required|min:3|unique:barangs,nama_barang,' . $barang->id,
            'harga' => 'required|numeric|min:1000',
            'stok' => 'required|integer',
        ]);

        $barang->update($validate);

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil diperbarui.');
    }

    // Hapus data barang
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil dihapus.');
    }
}