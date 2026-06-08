<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data buku dari database
        $bukus = Buku::latest()->get();
        
        // Statistik untuk card
        $totalBuku = Buku::count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count();
        $bukuHabis = Buku::where('stok', 0)->count();
        
        // --- TAMBAHKAN BARIS INI UNTUK DROPDOWN FILTER ---
        $listKategori = Buku::select('kategori')->distinct()->pluck('kategori');
        $listTahun = Buku::select('tahun_terbit')->distinct()->orderBy('tahun_terbit', 'desc')->pluck('tahun_terbit');
        
        // Return view dengan data
        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'listKategori', // <- tambahkan ini
            'listTahun'     // <- tambahkan ini
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Akan diimplementasi di pertemuan 12
        return view('buku.create');
    }
 
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Akan diimplementasi di pertemuan 12
    }
 
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Find buku by ID, throw 404 if not found
        $buku = Buku::findOrFail($id);
        
        // Return view detail buku
        return view('buku.show', compact('buku'));
    }
 
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Akan diimplementasi di pertemuan 12
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }
 
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Akan diimplementasi di pertemuan 12
    }
 
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Akan diimplementasi di pertemuan 12
    }
    
    /**
     * Filter buku berdasarkan kategori.
     */
    public function filterKategori($kategori)
    {
        $bukus = Buku::where('kategori', $kategori)->latest()->get();
        
        $totalBuku = $bukus->count();
        $bukuTersedia = $bukus->where('stok', '>', 0)->count();
        $bukuHabis = $bukus->where('stok', 0)->count();
        
        // --- TAMBAHKAN BARIS INI JUGA ---
        $listKategori = Buku::select('kategori')->distinct()->pluck('kategori');
        $listTahun = Buku::select('tahun_terbit')->distinct()->orderBy('tahun_terbit', 'desc')->pluck('tahun_terbit');
        
        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'kategori',
            'listKategori', // <- tambahkan ini
            'listTahun'     // <- tambahkan ini
        ));
    }

// ======================
// TUGAS 3 - Pertemuan 11
// ======================
    public function search(Request $request)
    {
        $query = Buku::query();

        // 1. Filter Berdasarkan Keyword (Judul, Pengarang, Penerbit)
        $query->when($request->filled('keyword'), function ($q) use ($request) {
            $keyword = $request->keyword;
            $q->where(function ($subQuery) use ($keyword) {
                $subQuery->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('pengarang', 'like', '%' . $keyword . '%')
                        ->orWhere('penerbit', 'like', '%' . $keyword . '%'); // Pastikan kolom 'penerbit' ada di migrasi kamu
            });
        });

        // 2. Filter Berdasarkan Kategori
        $query->when($request->filled('kategori'), function ($q) use ($request) {
            $q->where('kategori', $request->kategori);
        });

        // 3. Filter Berdasarkan Tahun Terbit
        $query->when($request->filled('tahun_terbit'), function ($q) use ($request) {
            $q->where('tahun_terbit', $request->tahun_terbit); // Pastikan kolom 'tahun' ada di migrasi kamu
        });

        // 4. Filter Berdasarkan Ketersediaan Stok
        $query->when($request->filled('status'), function ($q) use ($request) {
            if ($request->status === 'tersedia') {
                $q->where('stok', '>', 0);
            } elseif ($request->status === 'habis') {
                $q->where('stok', '=', 0);
            }
        });

        // Ambil hasil filter terbaru
        $bukus = $query->latest()->get();

        // Ambil data unik kategori dan tahun untuk mengisi opsi dropdown di view secara dinamis
        $listKategori = Buku::select('kategori')->distinct()->pluck('kategori');
        $listTahun = Buku::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');

        return view('buku.index', compact('bukus', 'listKategori', 'listTahun'));
    }
}