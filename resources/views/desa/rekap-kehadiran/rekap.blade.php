@extends('welcome')

@section('title', 'Rekap Kehadiran Bulanan')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Rekap Kehadiran Bulanan</h1>
    </div>

    <div class="section-body">
        
        {{-- Card Filter --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="text-primary"><i class="fas fa-filter mr-2"></i> Filter Laporan</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('desa.jadwal-posyandu.rekap') }}" method="GET">
                    <div class="row align-items-end"> {{-- align-items-end agar tombol sejajar bawah --}}
                        <div class="col-md-3 col-12">
                            <div class="form-group mb-md-0">
                                <label class="font-weight-bold">Bulan</label>
                                <select name="bulan" class="form-control select2">
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="form-group mb-md-0">
                                <label class="font-weight-bold">Tahun</label>
                                <select name="tahun" class="form-control select2">
                                    @for ($y = date('Y'); $y >= 2020; $y--)
                                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group mb-0">
                                {{-- Tombol Tampilkan --}}
                                <button type="submit" class="btn btn-primary mr-2">
                                    <i class="fas fa-search mr-1"></i> Tampilkan
                                </button>
                                
                                {{-- Tombol Cetak --}}
                                <a href="{{ route('desa.jadwal-posyandu.rekap', ['bulan' => $bulan, 'tahun' => $tahun, 'cetak' => 'true']) }}" 
                                   class="btn btn-danger" target="_blank">
                                    <i class="fas fa-print mr-1"></i> Cetak PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Card Tabel --}}
        <div class="card mt-4 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        {{-- Header Tabel: Teks Putih agar kontras --}}
                        <thead class="bg-primary text-white">
                            <tr>
                                <th class="text-white text-center" width="5%">No</th>
                                <th class="text-white" width="20%">Tanggal Pelaksanaan</th>
                                <th class="text-white">Lokasi Posyandu</th>
                                <th class="text-white">Waktu</th>
                                <th class="text-white text-center">Jumlah Hadir</th>
                                <th class="text-white">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jadwal as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    <i class="fas fa-calendar-alt text-primary mr-1"></i>
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d F Y') }}
                                </td>
                                <td class="font-weight-bold text-dark">{{ $item->lokasi }}</td>
                                <td>{{ $item->waktu }}</td>
                                <td class="text-center">
                                    <span class="badge badge-success px-3 py-1">
                                        {{ $item->total_hadir }} Anak
                                    </span>
                                </td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                            </tr>
                            @empty
                            {{-- Tampilan Kosong yang Lebih Bersih --}}
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-folder-open fa-3x mb-3 text-black-50"></i>
                                        <p class="h5">Tidak ada jadwal ditemukan</p>
                                        <span class="small">Coba pilih bulan atau tahun lain pada filter di atas.</span>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        
                        {{-- Footer Total --}}
                        @if($jadwal->count() > 0)
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="4" class="text-right font-weight-bold text-uppercase">Total Kehadiran Bulan Ini:</td>
                                <td class="text-center font-weight-bold text-primary" style="font-size: 16px;">
                                    {{ $jadwal->sum('total_hadir') }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection