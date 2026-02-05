@extends('welcome')

@section('content')
<section class="section">
    <div class="section-header"><h1>Dashboard Bidan</h1></div>

    <div class="row">
        {{-- Statistik Riil --}}
        <div class="col-lg-3 col-md-6">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary"><i class="fas fa-female"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Ibu Hamil</h4></div>
                    <div class="card-body">{{ $totalIbu }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success"><i class="fas fa-child"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Total Balita</h4></div>
                    <div class="card-body">{{ $totalAnak }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Notifikasi Otomatis Input Gizi --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-bell mr-2"></i> Aktivitas Input Gizi Terbaru</h4>
                </div>
                <div class="card-body">
                    @forelse($notifikasiGizi as $notif)
                        <div class="alert alert-light border shadow-none mb-3" style="border-left: 5px solid {{ $notif->status_bb_u == 'Normal' ? '#47c363' : '#fc544b' }} !important;">
                            <div class="alert-title font-weight-bold {{ $notif->status_bb_u == 'Normal' ? 'text-success' : 'text-danger' }}">
                                {{ $notif->anak->nama }} (Usia: {{ $notif->usia_bulan }} Bln)
                            </div>
                            <p class="mb-0 text-muted">
                                Baru saja diperiksa pada {{ $notif->tanggal_pemeriksaan }}. 
                                Status BB/U: <strong>{{ $notif->status_bb_u }}</strong>. 
                                BB: {{ $notif->berat_badan }}kg, TB: {{ $notif->tinggi_badan }}cm.
                            </p>
                        </div>
                    @empty
                        <p class="text-center">Belum ada aktivitas input gizi terbaru.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Jadwal Riil --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h4>Jadwal Bulan Ini</h4></div>
                <div class="card-body">
                    <ul class="list-unstyled list-unstyled-border">
                        @foreach($jadwal as $j)
                            <li class="media">
                                <div class="mr-3 text-primary font-weight-bold" style="border-left: 3px solid #6777ef; padding-left: 10px;">
                                    {{ \Carbon\Carbon::parse($j->tanggal)->format('d M') }}
                                </div>
                                <div class="media-body">
                                    <div class="media-title">{{ $j->lokasi }}</div>
                                    <div class="text-small text-muted">{{ $j->keterangan }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection