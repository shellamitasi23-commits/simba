@extends('welcome')

@section('title', 'Grafik Kesehatan Ibu')

@section('content')
<section class="section">
    
    {{-- Header Halaman (Tanpa Tombol Kembali) --}}
    <div class="section-header mb-4" style="background: transparent; border: none; padding-left: 0; margin-top: 30px;">
        <h1 style="font-size: 28px; color: #34395e; font-weight: bold;">Grafik Kesehatan Ibu</h1>
    </div>

    <div class="section-body">
        
        {{-- Info Nama Ibu --}}
        <div class="alert alert-light shadow-sm border-0 mb-4 d-flex align-items-center" style="border-radius: 12px;">
            <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center mr-3" style="width: 40px; height: 40px;">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <span class="text-muted small d-block">Data Riwayat Kesehatan</span>
                <strong class="text-dark" style="font-size: 16px;">{{ $warga->nama }}</strong>
            </div>
        </div>

        <div class="row">
            {{-- GRAFIK 1: Berat Badan --}}
            <div class="col-12 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100" style="border-radius: 15px;">
                    <div class="card-header bg-white pt-4 px-4 border-0">
                        <h5 class="text-primary font-weight-bold" style="font-size: 18px;">
                            <i class="fas fa-weight mr-2"></i> Riwayat Berat Badan
                        </h5>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div style="height: 300px;">
                            @if($warga->kmsIbu->count() > 0)
                                <canvas id="grafikBerat"></canvas>
                            @else
                                <div class="h-100 d-flex align-items-center justify-content-center text-muted">
                                    <small>Belum ada data berat badan.</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- GRAFIK 2: IMT --}}
            <div class="col-12 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100" style="border-radius: 15px;">
                    <div class="card-header bg-white pt-4 px-4 border-0">
                        <h5 class="text-danger font-weight-bold" style="font-size: 18px;">
                            <i class="fas fa-heartbeat mr-2"></i> Riwayat IMT
                        </h5>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div style="height: 300px;">
                            @if($warga->kmsIbu->count() > 0)
                                <canvas id="grafikIMT"></canvas>
                            @else
                                <div class="h-100 d-flex align-items-center justify-content-center text-muted">
                                    <small>Belum ada data IMT.</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    @if($warga->kmsIbu->count() > 0)
        // Format tanggal
        const labels = {!! json_encode($warga->kmsIbu->pluck('tanggal_pemeriksaan')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M Y'))) !!};
        const dataBerat = {!! json_encode($warga->kmsIbu->pluck('berat_badan')) !!};
        const dataIMT = {!! json_encode($warga->kmsIbu->pluck('imt')) !!};

        // --- Chart Berat Badan ---
        new Chart(document.getElementById('grafikBerat'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Berat Badan (kg)',
                    data: dataBerat,
                    borderColor: '#6777ef',
                    backgroundColor: 'rgba(103, 119, 239, 0.1)',
                    borderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: { 
                    y: { 
                        beginAtZero: false,
                        title: { display: true, text: 'Berat (Kg)' },
                        grid: { borderDash: [2, 2] }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // --- Chart IMT ---
        new Chart(document.getElementById('grafikIMT'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'IMT Score',
                    data: dataIMT,
                    borderColor: '#fc544b',
                    backgroundColor: 'rgba(252, 84, 75, 0.1)',
                    borderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: { 
                    y: { 
                        beginAtZero: false,
                        title: { display: true, text: 'Skor IMT' },
                        grid: { borderDash: [2, 2] }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    @endif
</script>
@endpush
@endsection