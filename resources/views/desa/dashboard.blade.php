@extends('welcome')

@section('title', 'Dashboard Petugas Desa')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Dashboard Petugas Desa</h1>
    </div>

    {{-- Widget Statistik --}}
    <div class="row">
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1 shadow-sm">
                <div class="card-icon bg-primary">
                    <i class="fas fa-female"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Total Ibu</h4></div>
                    <div class="card-body">{{ $totalIbu }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1 shadow-sm">
                <div class="card-icon bg-warning">
                    <i class="fas fa-child"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Total Balita</h4></div>
                    <div class="card-body">{{ $totalBalita }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1 shadow-sm">
                <div class="card-icon bg-success">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Ibu Hamil</h4></div>
                    <div class="card-body">{{ $ibuHamil }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1 shadow-sm">
                <div class="card-icon bg-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Perlu Perhatian</h4></div>
                    <div class="card-body">{{ $perluPerhatian }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Riwayat Penimbangan --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h4><i class="fas fa-history mr-2 text-primary"></i> Riwayat Penimbangan Terakhir</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>TANGGAL</th>
                                    <th>NAMA ANAK</th>
                                    <th>BB (KG)</th>
                                    <th>TB (CM)</th>
                                    <th>STATUS GIZI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayatPenimbangan as $row)
                                <tr>
                                    <td>{{ $row->tanggal_pemeriksaan }}</td>
                                    <td class="font-weight-bold">{{ $row->anak->nama ?? '-' }}</td>
                                    <td>{{ $row->berat_badan }} kg</td>
                                    <td>{{ $row->tinggi_badan }} cm</td>
                                    <td>
                                        @if(in_array($row->status_bb_u, ['Sangat Kurang', 'Kurang']))
                                            <div class="badge badge-danger">{{ $row->status_bb_u }}</div>
                                        @else
                                            <div class="badge badge-success">BAIK</div>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">Belum ada data riwayat penimbangan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection