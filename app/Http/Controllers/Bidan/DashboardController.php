<?php

namespace App\Http\Controllers\Bidan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil total data master
        $totalIbu = \App\Models\Warga::count();
        $totalAnak = \App\Models\Anak::count();

        // Mengambil 5 pemeriksaan KMS Anak terbaru sebagai notifikasi
        $notifikasiGizi = \App\Models\KmsAnak::with('anak')
            ->latest('tanggal_pemeriksaan')
            ->take(5)
            ->get();

        // Mengambil jadwal terdekat
        $jadwal = \App\Models\JadwalPosyandu::where('tanggal', '>=', now())
            ->orderBy('tanggal', 'asc')
            ->take(3)
            ->get();

        return view('bidan.dashboard', compact('totalIbu', 'totalAnak', 'notifikasiGizi', 'jadwal'));
    }
}
