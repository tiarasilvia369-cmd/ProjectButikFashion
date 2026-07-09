<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // 1. Menampilkan Daftar Produk (Katalog)
    public function index(Request $request)
    {
        $query = Produk::query();

        if ($request->has('filter') && $request->filter == 'stok_aman') {
            $query->where('stok', '>', 0);
        }
        
        if ($request->has('filter') && $request->filter == 'kategori') {
            $query->orderBy('nama_produk', 'asc');
        }

        $produks = $query->get();
        return view('produk.index', compact('produks'));
    }

    // 2. Menampilkan Form Tambah Produk
    public function create()
    {
        return view('produk.create');
    }

    // 3. Menyimpan Data Produk Baru (+ Validasi)
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
        ], [
            'nama_produk.required' => 'Nama koleksi busana tidak boleh dikosongkan!',
            'harga.required'       => 'Harga retail produk wajib diisi!',
            'harga.numeric'        => 'Harga harus diisi menggunakan format angka bersih!',
            'stok.required'         => 'Jumlah stok baju wajib ditentukan!',
            'stok.integer'          => 'Kuantitas stok harus berupa angka bulat!',
        ]);

        Produk::create($request->all());

        return redirect()->route('produk.index')->with('success', 'Koleksi busana baru berhasil ditambahkan ke katalog!');
    }

    // 4. Menampilkan Form Edit
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    // 5. Memperbarui Data
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
        ], [
            'nama_produk.required' => 'Nama koleksi busana tidak boleh dikosongkan!',
            'harga.required'       => 'Harga retail produk wajib diisi!',
            'harga.numeric'        => 'Harga harus diisi menggunakan format angka bersih!',
            'stok.required'         => 'Jumlah stok baju wajib ditentukan!',
            'stok.integer'          => 'Kuantitas stok harus berupa angka bulat!',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update($request->all());

        return redirect()->route('produk.index')->with('success', 'Detail data pakaian sukses diperbarui!');
    }

    // 6. Menghapus Data
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Koleksi busana berhasil dihapus dari katalog!');
    }
}