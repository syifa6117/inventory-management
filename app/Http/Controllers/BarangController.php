<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Menampilkan semua data barang
     */
    public function index()
    {
        $barang = Barang::latest()->get();
        return view('barang.index', compact('barang'));
    }

    /**
     * Menampilkan form tambah barang
     */
    public function create()
    {
        $supplier = Supplier::all();
        return view('barang.create', compact('supplier'));
    }

    /**
     * Menyimpan data barang baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_barang'   => 'required|unique:barang,id_barang',
            'kategori'    => 'required',
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'supplier'    => 'required'
        ]);

        Barang::create([
            'id_barang'   => $request->id_barang,
            'kategori'    => $request->kategori,
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'supplier'    => $request->supplier,
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Menampilkan form edit barang
     */
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $supplier = Supplier::all();

        return view('barang.edit', compact('barang', 'supplier'));
    }

    /**
     * Update data barang
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori'    => 'required',
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'supplier'    => 'required'
        ]);

        $barang = Barang::findOrFail($id);

        $barang->update([
            'kategori'    => $request->kategori,
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'supplier'    => $request->supplier,
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Hapus data barang
     */
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
