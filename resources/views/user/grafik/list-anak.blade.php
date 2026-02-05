@extends('welcome')

@section('title', 'Pilih Data Anak')

@section('content')
<section class="section">
    
    {{-- HEADER HALAMAN --}}
    {{-- Tambahkan margin-top agar judul turun dan terlihat jelas --}}
    <div class="section-header mb-4" style="background: transparent; border: none; padding-left: 0; margin-top: 30px;">
        <h1 style="font-size: 28px; color: #34395e; font-weight: bold;">Cari Data Anak</h1>
        {{-- Tombol Dashboard sudah DIHAPUS --}}
    </div>

    <div class="section-body">
        
        {{-- FORM PENCARIAN --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <form action="{{ route('user.grafik.anak.list') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="cari" class="form-control form-control-lg" 
                               placeholder="Masukkan Nama Anak..." 
                               value="{{ request('cari') }}"
                               style="height: 50px; font-size: 16px;">
                        <div class="input-group-append">
                            <button class="btn btn-primary px-4" type="submit" style="font-weight: bold;">
                                <i class="fas fa-search mr-2"></i> Cari
                            </button>
                        </div>
                    </div>
                    <small class="text-muted mt-2 d-block ml-1">
                        Ketik nama anak untuk melihat grafik pertumbuhan (berat & tinggi badan).
                    </small>
                </form>
            </div>
        </div>

        {{-- HASIL PENCARIAN (GRID CARD) --}}
        <div class="row">
            @forelse($anak as $item)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card shadow-sm border-0 h-100 hover-card" style="border-radius: 15px; transition: transform 0.2s;">
                    <div class="card-body text-center p-4 d-flex flex-column align-items-center">
                        
                        {{-- Icon Avatar Anak --}}
                        <div class="mb-3">
                            <div class="d-inline-flex justify-content-center align-items-center rounded-circle text-white shadow-sm {{ $item->jenis_kelamin == 'L' ? 'bg-primary' : 'bg-pink' }}" 
                                 style="width: 80px; height: 80px; background-color: {{ $item->jenis_kelamin == 'P' ? '#ff69b4' : '' }}">
                                <i class="fas {{ $item->jenis_kelamin == 'L' ? 'fa-baby' : 'fa-child' }} fa-3x"></i>
                            </div>
                        </div>
                        
                        {{-- Nama Anak --}}
                        <h6 class="font-weight-bold mb-1 text-dark" style="font-size: 16px;">{{ $item->nama }}</h6>
                        
                        {{-- Detail --}}
                        <p class="text-muted small mb-1">
                            {{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }} 
                        </p>
                        <p class="text-muted small mb-4">
                            Umur: {{ \Carbon\Carbon::parse($item->tanggal_lahir)->age }} Tahun
                        </p>

                        {{-- Tombol Lihat Grafik --}}
                        <a href="{{ route('user.grafik.anak.show', $item->id) }}" 
                           class="btn btn-outline-primary btn-sm rounded-pill btn-block mt-auto font-weight-bold py-2">
                            <i class="fas fa-chart-line mr-1"></i> Lihat Grafik
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="mb-3 text-muted opacity-50">
                        <i class="fas fa-search fa-4x"></i>
                    </div>
                    <h5 class="text-muted">Data anak tidak ditemukan</h5>
                    <p class="text-muted small">Silakan cari dengan kata kunci lain.</p>
                </div>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $anak->links() }}
        </div>
    </div>
</section>

{{-- Style Tambahan --}}
<style>
    .hover-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; 
    }
    /* Helper untuk warna pink perempuan */
    .bg-pink {
        background-color: #ff69b4 !important;
    }
</style>
@endsection