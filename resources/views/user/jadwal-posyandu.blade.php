@extends('welcome')

@section('title', 'Jadwal Posyandu')

@section('content')
<section class="section">
    
    {{-- PERBAIKAN: Tambahkan margin-top (mt-5) atau style manual agar turun ke bawah --}}
    <div class="section-header mb-4" style="margin-top: 50px; background: transparent; box-shadow: none; border: none; padding-left: 0;">
        <h1 style="font-size: 28px; color: #34395e; font-weight: 700;">Jadwal Posyandu & Imunisasi</h1>
    </div>

    <div class="section-body">
        
        <p class="section-lead text-muted mb-4">
            Jangan lewatkan jadwal penimbangan dan imunisasi balita Anda bulan ini.
        </p>

        <div class="row">
            <div class="col-12 col-md-10 col-lg-8">
                
                @forelse($jadwal as $item)
                    @php
                        $date = \Carbon\Carbon::parse($item->tanggal);
                    @endphp

                    {{-- KARTU JADWAL --}}
                    <div class="card shadow-sm mb-4 border-0" style="border-radius: 15px; overflow: hidden; transition: transform 0.2s;">
                        <div class="card-body p-0">
                            <div class="d-flex align-items-stretch">
                                
                                {{-- 1. KOTAK TANGGAL (KIRI) --}}
                                <div class="date-box d-flex flex-column justify-content-center align-items-center text-white p-3" 
                                     style="width: 110px; min-width: 110px; background: linear-gradient(135deg, #6777ef 0%, #95a0f4 100%);">
                                    <span style="font-size: 32px; font-weight: 800; line-height: 1;">{{ $date->format('d') }}</span>
                                    <span style="font-size: 16px; font-weight: 600; text-transform: uppercase; margin-top: 5px;">{{ $date->format('M') }}</span>
                                </div>

                                {{-- 2. DETAIL INFORMASI (KANAN) --}}
                                <div class="p-4 w-100 bg-white">
                                    <h5 class="text-primary font-weight-bold mb-2" style="font-size: 18px;">
                                        Posyandu Balita & Ibu Hamil
                                    </h5>
                                    
                                    <div class="d-flex flex-wrap text-muted mb-3" style="font-size: 14px; gap: 15px;">
                                        <div>
                                            <i class="far fa-clock text-warning mr-1"></i> {{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }} WIB
                                        </div>
                                        <div>
                                            <i class="fas fa-map-marker-alt text-danger mr-1"></i> {{ $item->lokasi }}
                                        </div>
                                    </div>

                                    {{-- Badge Keterangan --}}
                                    @if($item->keterangan)
                                        <div class="pt-2 border-top">
                                            <span class="badge badge-light text-danger px-3 py-2 rounded-pill shadow-sm" style="font-size: 13px; border: 1px solid #ffecec;">
                                                <i class="fas fa-syringe mr-2"></i> {{ $item->keterangan }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>

                @empty
                    
                    {{-- TAMPILAN JIKA KOSONG --}}
                    <div class="card shadow-sm border-0" style="border-radius: 15px;">
                        <div class="card-body text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-calendar-times text-muted" style="font-size: 40px; opacity: 0.5;"></i>
                            </div>
                            <h5 class="text-dark">Belum Ada Jadwal</h5>
                            <p class="text-muted">Saat ini belum ada jadwal kegiatan posyandu yang akan datang.</p>
                        </div>
                    </div>

                @endforelse

            </div>
        </div>
    </div>
</section>

{{-- Style Tambahan --}}
<style>
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
</style>
@endsection