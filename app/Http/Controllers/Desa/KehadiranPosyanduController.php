<?php

namespace App\Http\Controllers\Desa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalPosyandu;
use App\Models\KmsAnak; // Asumsi kehadiran dihitung dari input KMS pada tanggal tersebut
use Carbon\Carbon;

class KehadiranPosyanduController extends Controller
{
    public function rekapBulanan(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $jadwal = JadwalPosyandu::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal', 'asc')
            ->get();

        foreach ($jadwal as $j) {
            $j->total_hadir = KmsAnak::whereDate('tanggal_pemeriksaan', $j->tanggal)->count();
        }

        // === TAMBAHAN BARU: AMBIL DATA BIDAN ===
        // Mengambil 1 user pertama yang role-nya 'bidan'
        $bidan = \App\Models\User::where('role', 'bidan')->first();

        if ($request->has('cetak') && $request->cetak == 'true') {
            // Kirim variabel $bidan ke view cetak
            return view('desa.rekap-kehadiran.cetak', compact('jadwal', 'bulan', 'tahun', 'bidan'));
        }

        return view('desa.rekap-kehadiran.rekap', compact('jadwal', 'bulan', 'tahun', 'bidan'));
    }
}