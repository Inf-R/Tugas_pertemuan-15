<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi Perpustakaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px double #333;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #1a1a2e;
        }
        .header h2 {
            margin: 5px 0 0;
            font-size: 16px;
            font-weight: normal;
            color: #555;
        }
        .header p {
            margin: 5px 0 0;
            color: #777;
            font-size: 11px;
        }
        .summary {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .summary-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px 15px;
            display: inline-block;
            margin-right: 15px;
        }
        .summary-box .label {
            font-size: 11px;
            color: #666;
        }
        .summary-box .value {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #343a40;
            color: white;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .status-dipinjam {
            background: #ffc107;
            color: #333;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .status-dikembalikan {
            background: #28a745;
            color: white;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .text-danger {
            color: #dc3545;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
        }
        tfoot td {
            font-weight: bold;
            background-color: #e9ecef;
        }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 30px; background: #0d6efd; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
            🖨️ Print / Save as PDF
        </button>
    </div>

    <div class="header">
        <h1>📚 PERPUSTAKAAN</h1>
        <h2>Laporan Transaksi Peminjaman Buku</h2>
        <p>Tanggal cetak: {{ date('d F Y H:i:s') }}</p>
    </div>

    <div style="margin-bottom: 20px;">
        <div class="summary-box">
            <div class="label">Total Transaksi</div>
            <div class="value">{{ $totalTransaksi }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Total Denda</div>
            <div class="value {{ $totalDenda > 0 ? 'text-danger' : '' }}">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Tgl Dikembalikan</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $transaksi)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $transaksi->kode_transaksi }}</td>
                <td>{{ $transaksi->anggota->nama }}</td>
                <td>{{ $transaksi->buku->judul }}</td>
                <td>{{ $transaksi->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $transaksi->tanggal_kembali->format('d/m/Y') }}</td>
                <td>{{ $transaksi->tanggal_dikembalikan ? $transaksi->tanggal_dikembalikan->format('d/m/Y') : '-' }}</td>
                <td>
                    <span class="{{ $transaksi->status == 'Dipinjam' ? 'status-dipinjam' : 'status-dikembalikan' }}">
                        {{ $transaksi->status }}
                    </span>
                </td>
                <td>
                    @if($transaksi->denda > 0)
                        <span class="text-danger">Rp {{ number_format($transaksi->denda, 0, ',', '.') }}</span>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align: center; padding: 20px; color: #999;">Tidak ada data transaksi</td>
            </tr>
            @endforelse
        </tbody>
        @if($transaksis->count() > 0)
        <tfoot>
            <tr>
                <td colspan="8" style="text-align: right;">Total Denda:</td>
                <td class="text-danger">Rp {{ number_format($totalDenda, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        <p>Laporan ini di-generate otomatis oleh Sistem Perpustakaan | {{ date('d F Y') }}</p>
    </div>
</body>
</html>
