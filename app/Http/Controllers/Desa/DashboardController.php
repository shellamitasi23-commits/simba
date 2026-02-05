<?php

namespace App\Http\Controllers\Desa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data statistik asli
        $totalIbu = \App\Models\Warga::count();
        $totalBalita = \App\Models\Anak::count();

        // PERBAIKAN: Jika kolom 'status_hamil' tidak ada, kita bisa hitung 
        // total pemeriksaan di KMS Ibu sebagai indikator sementara atau set ke 0
        $ibuHamil = \App\Models\KmsIbu::distinct('warga_id')->count();

        // Menghitung jumlah yang perlu perhatian (Status Gizi Kurang/Sangat Kurang)
        $perluPerhatian = \App\Models\KmsAnak::whereIn('status_bb_u', ['Sangat Kurang', 'Kurang'])->count();

        // Mengambil riwayat penimbangan terbaru
        $riwayatPenimbangan = \App\Models\KmsAnak::with('anak')
            ->latest('tanggal_pemeriksaan')
            ->take(5)
            ->get();

        return view('desa.dashboard', compact(
            'totalIbu',
            'totalBalita',
            'ibuHamil',
            'perluPerhatian',
            'riwayatPenimbangan'
        ));
    }
}
