<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Buku
        $totalBuku = Buku::count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count();
        $bukuHabis = Buku::where('stok', '=', 0)->count();

        // 2. Statistik Anggota (Asumsi ada kolom 'status' berupa string/boolean)
        $totalAnggota = Anggota::count();
        $anggotaAktif = Anggota::where('status', 'aktif')->count(); 
        $anggotaNonaktif = Anggota::where('status', 'nonaktif')->count();

        // 3. List 5 Terbaru (Diurutkan berdasarkan tanggal dibuat paling baru)
        $bukuTerbaru = Buku::latest()->take(5)->get();
        $anggotaTerbaru = Anggota::latest()->take(5)->get();

        // Kirim semua data ke view 'dashboard'
        return view('dashboard', compact(
            'totalBuku', 'bukuTersedia', 'bukuHabis',
            'totalAnggota', 'anggotaAktif', 'anggotaNonaktif',
            'bukuTerbaru', 'anggotaTerbaru'
        ));
    }
}