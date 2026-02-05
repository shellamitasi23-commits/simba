<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Import Model
use App\Models\ArtikelKesehatan;
use App\Models\JadwalPosyandu;
use App\Models\Anak;
use App\Models\Warga;
use App\Models\KmsAnak;

class DashboardController extends Controller
{
    // =================================================================
    // 1. DASHBOARD UTAMA (VERSI RINGAN & BERSIH)
    // =================================================================
    public function index()
    {
        // Ambil Artikel Terbaru (Limit 3 agar ringan)
        $artikel = ArtikelKesehatan::where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        // Ambil 1 Jadwal Terdekat
        $jadwalTerdekat = JadwalPosyandu::whereDate('tanggal', '>=', now())
            ->orderBy('tanggal', 'asc')
            ->first();

        // CATATAN: Kita TIDAK memuat data warga/anak di sini agar dashboard cepat & bersih.
        // User akan diarahkan ke menu khusus untuk mencari data grafik.

        return view('user.dashboard', compact('artikel', 'jadwalTerdekat'));
    }

    // =================================================================
    // 2. FITUR JADWAL & ARTIKEL
    // =================================================================

    public function jadwalIndex()
    {
        $jadwal = JadwalPosyandu::whereDate('tanggal', '>=', now())
            ->orderBy('tanggal', 'asc')
            ->get();
        return view('user.jadwal-posyandu', compact('jadwal'));
    }

    public function artikelIndex()
    {
        $artikel = ArtikelKesehatan::where('status', 'published')
            ->latest()
            ->paginate(9);
        return view('user.artikel-index', compact('artikel'));
    }

    public function show($id)
    {
        $artikel = ArtikelKesehatan::where('status', 'published')->findOrFail($id);
        return view('user.artikel-show', compact('artikel'));
    }

    // =================================================================
    // 3. FITUR GRAFIK (SISTEM PENCARIAN / LOOKUP)
    // =================================================================

    /**
     * Halaman Pencarian & List Anak
     * User bisa mencari anak berdasarkan nama tanpa harus login NIK.
     */
    public function daftarAnak(Request $request)
    {
        $query = Anak::query(); // Query dasar

        // Jika ada input pencarian
        if ($request->has('cari')) {
            $keyword = $request->cari;
            $query->where('nama', 'like', "%{$keyword}%");
        }

        // Ambil data dengan pagination agar ringan (12 data per halaman)
        $anak = $query->latest()->paginate(12);

        return view('user.grafik.list-anak', compact('anak'));
    }

    /**
     * Halaman Detail Grafik Anak
     * Diakses setelah user memilih anak dari list.
     */
    public function grafikAnakShow($id)
    {
        // Cari anak berdasarkan ID (Public access read-only)
        $anak = Anak::with('ibu')->findOrFail($id);

        // Ambil data KMS (Grafik)
        $kms = KmsAnak::where('anak_id', $id)->orderBy('usia_bulan', 'asc')->get();

        return view('user.grafik.anak-show', compact('anak', 'kms'));
    }

    /**
     * Halaman Pencarian & List Ibu
     * User bisa mencari ibu berdasarkan nama atau NIK.
     */
    public function daftarIbu(Request $request)
    {
        $query = Warga::query();

        // Jika ada input pencarian
        if ($request->has('cari')) {
            $keyword = $request->cari;
            $query->where('nama', 'like', "%{$keyword}%")
                ->orWhere('nik', 'like', "%{$keyword}%");
        }

        // Ambil data ibu
        $ibu = $query->latest()->paginate(12);

        return view('user.grafik.list-ibu', compact('ibu'));
    }

    /**
     * Halaman Detail Grafik Ibu
     */
    public function grafikIbuShow($id)
    {
        $warga = Warga::with('kmsIbu')->findOrFail($id);
        return view('user.grafik.ibu', compact('warga'));
    }
}