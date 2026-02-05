@extends('welcome')

@section('title', 'Dashboard User')

@section('content')
<section class="section">
    
    {{-- 1. HERO SECTION (Selamat Datang) --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-hero border-0 shadow-sm text-white" 
                 style="background: #95a0f4; border-radius: 15px; overflow: hidden;">
                <div class="card-body p-5">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h2 class="font-weight-bold mb-2" style="font-size: 28px;">Halo, {{ Auth::user()->name }}! 👋</h2>
                            <p class="mb-0" style="opacity: 0.9; font-size: 16px; line-height: 1.6;">
                                Selamat datang di Sistem Informasi Posyandu. <br>
                                Pantau jadwal kegiatan dan data kesehatan keluarga dengan mudah.
                            </p>
                        </div>
                        <div class="d-none d-md-block">
                            <i class="fas fa-heartbeat fa-6x" style="opacity: 0.15; transform: rotate(-15deg);"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. MENU UTAMA (GRID SYSTEM) --}}
    <div class="row">
        
        {{-- Menu 1: Cek Jadwal --}}
        <div class="col-lg-4 col-md-6 col-12 mb-4">
            <a href="{{ route('user.jadwal.index') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100 card-menu border-0" style="border-radius: 15px;">
                    <div class="card-body text-center p-4">
                        <div class="icon-shape bg-light text-primary rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-calendar-alt fa-2x"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark">Jadwal Posyandu</h5>
                        <p class="text-muted small mb-0">Lihat agenda kegiatan bulan ini.</p>
                        
                        @if($jadwalTerdekat)
                            <div class="mt-3 badge badge-primary px-3 py-2 fw-normal" style="border-radius: 30px;">
                                <i class="far fa-clock mr-1"></i> {{ \Carbon\Carbon::parse($jadwalTerdekat->tanggal)->format('d M Y') }}
                            </div>
                        @endif
                    </div>
                </div>
            </a>
        </div>

        {{-- Menu 2: Grafik Anak (Pencarian) --}}
        <div class="col-lg-4 col-md-6 col-12 mb-4">
            <a href="{{ route('user.grafik.anak.list') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100 card-menu border-0" style="border-radius: 15px;">
                    <div class="card-body text-center p-4">
                        <div class="icon-shape bg-light text-success rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-child fa-2x"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark">Data Grafik Anak</h5>
                        <p class="text-muted small mb-0">Cari data pertumbuhan & perkembangan anak.</p>
                        <div class="mt-3">
                            <span class="btn btn-outline-success btn-sm rounded-pill px-4">Cari Data <i class="fas fa-search ml-1"></i></span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Menu 3: Grafik Ibu (Pencarian) --}}
        <div class="col-lg-4 col-md-6 col-12 mb-4">
            <a href="{{ route('user.grafik.ibu.list') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100 card-menu border-0" style="border-radius: 15px;">
                    <div class="card-body text-center p-4">
                        <div class="icon-shape bg-light text-warning rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-female fa-2x"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark">Data Grafik Ibu</h5>
                        <p class="text-muted small mb-0">Pantau riwayat kesehatan & kehamilan ibu.</p>
                        <div class="mt-3">
                            <span class="btn btn-outline-warning btn-sm rounded-pill px-4">Cari Data <i class="fas fa-search ml-1"></i></span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>

    {{-- 3. ARTIKEL TERBARU --}}
    <div class="d-flex justify-content-between align-items-center mt-2 mb-3">
        <h2 style="font-size: 20px; color: #34395e; font-weight: 700;">Artikel Kesehatan Terbaru</h2>
        <a href="{{ route('user.artikel.index') }}" class="text-primary small font-weight-bold text-decoration-none">
            Lihat Semua <i class="fas fa-chevron-right ml-1"></i>
        </a>
    </div>

    <div class="row">
        @forelse ($artikel as $item)
            <div class="col-12 col-sm-6 col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100 card-artikel hover-card" style="border-radius: 12px; overflow: hidden;">
                    {{-- Gambar Artikel --}}
                    <div class="card-img-top position-relative" 
                         style="height: 180px; 
                                background-image: url('{{ $item->gambar ? asset('storage/' . $item->gambar) : 'https://via.placeholder.com/300x200?text=Artikel' }}'); 
                                background-size: cover; background-position: center;">
                        <div class="position-absolute w-100 h-100" style="background: linear-gradient(to bottom, transparent 60%, rgba(0,0,0,0.6));"></div>
                        <span class="position-absolute text-white small px-3 py-2" style="bottom: 0; left: 0;">
                            <i class="far fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($item->published_at)->format('d M Y') }}
                        </span>
                    </div>
                    
                    <div class="card-body d-flex flex-column p-4">
                        <h6 class="font-weight-bold mb-2" style="line-height: 1.4;">
                            <a href="{{ route('user.artikel.show', $item->id) }}" class="text-dark text-decoration-none hover-primary">
                                {{ Str::limit($item->judul, 50) }}
                            </a>
                        </h6>
                        <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.6;">
                            {{ Str::limit(strip_tags($item->konten), 70) }}
                        </p>
                        <div class="text-right mt-auto">
                            <a href="{{ route('user.artikel.show', $item->id) }}" class="text-primary font-weight-bold small text-decoration-none">
                                Baca Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-light">
                    <div class="card-body text-center text-muted py-5">
                        <i class="fas fa-newspaper fa-3x mb-3 text-secondary" style="opacity: 0.5;"></i>
                        <h6 class="mb-0">Belum ada artikel terbaru.</h6>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

</section>

{{-- Style Tambahan untuk Interaksi Halus --}}
<style>
    .card-menu {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    .card-menu:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
    .hover-primary:hover {
        color: #6777ef !important;
    }
</style>
@endsection