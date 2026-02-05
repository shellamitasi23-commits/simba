<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Bulanan</title>
    <style>
        body { font-family: sans-serif; padding: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 15px; }
        .header h2 { margin: 0; text-transform: uppercase; font-size: 18px; }
        .header p { margin: 5px 0; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; }
        th { background-color: #f0f0f0; text-align: center; }
        .text-center { text-align: center; }
        
        /* Area Tanda Tangan */
        .ttd-container {
            margin-top: 50px;
            width: 100%;
            display: flex; /* Jika ingin 2 kolom ttd, gunakan flex. Disini kita pakai float kanan simple */
        }
        .ttd {
            float: right;
            text-align: center;
            width: 250px;
        }
        .ttd p { margin: 5px 0; }
        .ttd .nama {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 70px; /* Jarak untuk tanda tangan */
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h2>POSYANDU MELATI DESA SUKAMAJU</h2>
        <p>Jl. Raya Desa No. 123, Kecamatan Sejahtera, Kabupaten Makmur</p>
        <p><strong>LAPORAN REKAPITULASI KEHADIRAN BULANAN</strong></p>
    </div>

    <p>
        <strong>Bulan:</strong> {{ DateTime::createFromFormat('!m', $bulan)->format('F') }} <br>
        <strong>Tahun:</strong> {{ $tahun }}
    </p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Tanggal</th>
                <th>Lokasi</th>
                <th width="15%">Jml Hadir</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jadwal as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                <td>{{ $item->lokasi }}</td>
                <td class="text-center">{{ $item->total_hadir }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada jadwal pada bulan ini.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL:</td>
                <td class="text-center" style="font-weight: bold;">{{ $jadwal->sum('total_hadir') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="ttd-container">
        <div class="ttd">
            <p>Sukamaju, {{ date('d F Y') }}</p>
            <p>Mengetahui,</p>
            <p>Bidan Desa</p>
            
            {{-- Menampilkan Nama Bidan dari Database --}}
            <p class="nama">{{ $bidan->name ?? '(Belum ada data Bidan)' }}</p>
            @if(isset($bidan->nip))
                <p>NIP. {{ $bidan->nip }}</p>
            @endif
        </div>
    </div>

</body>
</html>