<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Halaman utama: Hanya menampilkan 6 produk terbaru.
     * Biasanya untuk beranda.
     */
    public function index()
    {
        $informasi = Produk::latest()->take(6)->get();
        return view('produk.index', compact('informasi'));
    }

    /**
     * Halaman "Semua Menu": Menampilkan semua produk DAN menangani logika pencarian.
     */
    public function all(Request $request)
    {
        // Memulai query builder dari model Produk
        $query = Produk::query();

        // Cek jika ada input 'search' dari form dan nilainya tidak kosong
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            
            // Tambahkan kondisi 'where' untuk mencari kata kunci di kolom 'judul' ATAU 'deskripsi'
            $query->where('judul', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('deskripsi', 'LIKE', '%' . $searchTerm . '%');
        }

        // Eksekusi query untuk mendapatkan hasilnya, diurutkan dari yang terbaru
        $informasi = $query->latest()->get();

        // Kirim data (semua produk atau hasil pencarian) ke view 'produk.all'
        return view('produk.all', compact('informasi'));
    }

    /**
     * Halaman detail: Menampilkan satu produk berdasarkan ID.
     */
    public function show($id)
    {
        $item = Produk::findOrFail($id);
        // Variabel 'id' tidak perlu dikirim lagi karena sudah ada di dalam objek $item ($item->id)
        return view('produk.show', compact('item'));
    }
}
