<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Pembayaran SPP</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2 { margin: 0; padding: 0; color: #1e3a8a; }
        .header p { margin: 5px 0 0 0; font-size: 11px; color: #666; }
        .meta-info { margin-bottom: 20px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #1e3a8a; color: white; padding: 10px; text-align: left; font-weight: bold; border: 1px solid #ddd; }
        td { padding: 10px; border: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .total-row { font-weight: bold; background-color: #e2e8f0 !important; }
        .footer { margin-top: 40px; text-align: right; font-size: 11px; }
        .signature { margin-top: 60px; font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN REKAPITULASI PEMBAYARAN SPP</h2>
        <p>Aplikasi SchoolPay — SMKN 7 Baleendah</p>
    </div>

    <div class="meta-info">
        <strong>Tanggal Cetak:</strong> {{ now()->format('d F Y') }}<br>
        <strong>Dicetak Oleh:</strong> {{ auth()->user()->name ?? 'Admin Utama' }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Tanggal Bayar</th>
                <th style="width: 15%;">NISN</th>
                <th>Nama Siswa</th>
                <th style="width: 15%;">Kelas</th>
                <th style="width: 15%;">Bulan/Tahun</th>
                <th style="width: 15%;">Jumlah Bayar</th>
            </tr>
        </thead>
        <tbody>
            @php $totalSemua = 0; @endphp
            @forelse($laporan as $index => $row)
                @php $totalSemua += $row->jumlah_bayar; @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->tgl_bayar)->format('d/m/Y') }}</td>
                    <td>{{ $row->nisn }}</td>
                    <td>{{ $row->nama_siswa }}</td>
                    <td>{{ $row->nama_kelas ?? 'RPL' }}</td>
                    <td>{{ $row->bulan_dibayar }} {{ $row->tahun_dibayar }}</td>
                    <td>Rp {{ number_format($row->jumlah_bayar, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #666;">Belum ada data transaksi pembayaran.</td>
                </tr>
            @endforelse
            
            <tr class="total-row">
                <td colspan="6" style="text-align: right;">TOTAL PENDAPATAN :</td>
                <td>Rp {{ number_format($totalSemua, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Bandung, {{ now()->format('d F Y') }}</p>
        <p>Mengetahui,</p>
        <p>Kepala Tata Usaha</p>
        <div class="signature">____________________</div>
    </div>

</body>
</html>