@extends('welcome')

@section('title', 'Grafik Pertumbuhan Anak')

@section('content')
<section class="section">
    
    {{-- Header Halaman (Tanpa Tombol Kembali) --}}
    <div class="section-header mb-4" style="background: transparent; border: none; padding-left: 0; margin-top: 30px;">
        <h1 style="font-size: 28px; color: #34395e; font-weight: bold;">Grafik Pertumbuhan: {{ $anak->nama }}</h1>
    </div>

    <div class="section-body">
        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body p-4">
                
                {{-- Info Singkat Anak --}}
                <div class="row mb-4 align-items-center">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless mb-0" style="font-size: 15px;">
                            <tr>
                                <td width="130" class="text-muted">Nama Anak</td>
                                <td class="font-weight-bold text-dark">: {{ $anak->nama }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tanggal Lahir</td>
                                <td class="font-weight-bold text-dark">: {{ \Carbon\Carbon::parse($anak->tanggal_lahir)->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Nama Ibu</td>
                                <td class="font-weight-bold text-dark">: {{ $anak->ibu->nama ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6 text-md-right mt-3 mt-md-0">
                        @if($kms->last())
                            <div class="d-inline-block text-left bg-light p-3 rounded border">
                                <small class="d-block text-muted mb-1">Status Gizi Terakhir ({{ $kms->last()->usia_bulan }} Bln)</small>
                                <span class="h5 font-weight-bold {{ in_array($kms->last()->status_bb_u, ['gizi_buruk', 'gizi_kurang']) ? 'text-danger' : 'text-success' }}">
                                    {{ strtoupper(str_replace('_', ' ', $kms->last()->status_bb_u)) }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                <hr>

                {{-- AREA CANVAS GRAFIK --}}
                <div class="mt-4" style="position: relative; height: 450px; width: 100%;">
                    @if($kms->count() > 0)
                        <canvas id="grafikAnak"></canvas>
                    @else
                        <div class="d-flex justify-content-center align-items-center h-100 bg-light rounded" style="border: 2px dashed #ddd;">
                            <div class="text-center text-muted">
                                <i class="fas fa-chart-line fa-3x mb-3 opacity-50"></i>
                                <p>Belum ada data pengukuran (KMS) untuk ditampilkan.</p>
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    @if($kms->count() > 0)
    const ctx = document.getElementById('grafikAnak').getContext('2d');

    // Persiapan Data
    const labels = {!! json_encode($kms->pluck('usia_bulan')->map(fn($u) => 'Bln ' . $u)) !!};
    const dataBB = {!! json_encode($kms->pluck('berat_badan')) !!};
    const dataTB = {!! json_encode($kms->pluck('tinggi_badan')) !!};

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Berat Badan (kg)',
                    data: dataBB,
                    borderColor: '#6777ef', // Warna Biru
                    backgroundColor: 'rgba(103, 119, 239, 0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#6777ef',
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    tension: 0.4,
                    yAxisID: 'y',
                },
                {
                    label: 'Tinggi Badan (cm)',
                    data: dataTB,
                    borderColor: '#ffa426', // Warna Orange
                    backgroundColor: 'rgba(255, 164, 38, 0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#ffa426',
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    tension: 0.4,
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 12,
                    bodyFont: { size: 14 },
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += context.parsed.y;
                                label += (context.datasetIndex === 0) ? ' kg' : ' cm';
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: { display: true, text: 'Berat (kg)', color: '#6777ef', font: { weight: 'bold' } },
                    grid: { borderDash: [2, 2] }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: { display: true, text: 'Tinggi (cm)', color: '#ffa426', font: { weight: 'bold' } },
                    grid: { drawOnChartArea: false }
                },
                x: {
                    title: { display: true, text: 'Usia (Bulan)' },
                    grid: { display: false }
                }
            }
        }
    });
    @endif
</script>
@endpush
@endsection