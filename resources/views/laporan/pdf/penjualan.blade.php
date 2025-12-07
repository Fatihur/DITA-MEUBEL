<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 14px;
            font-weight: normal;
        }
        .info {
            margin-bottom: 15px;
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 3px 0;
        }
        .summary {
            margin-bottom: 20px;
        }
        .summary-box {
            display: inline-block;
            width: 30%;
            padding: 10px;
            background: #f5f5f5;
            border: 1px solid #ddd;
            text-align: center;
            margin-right: 2%;
        }
        .summary-box h3 {
            margin: 0;
            font-size: 11px;
            color: #666;
        }
        .summary-box p {
            margin: 5px 0 0;
            font-size: 14px;
            font-weight: bold;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.data th, table.data td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
        }
        table.data th {
            background: #333;
            color: #fff;
            font-weight: bold;
        }
        table.data tr:nth-child(even) {
            background: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .total-row {
            font-weight: bold;
            background: #e9e9e9 !important;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>TOKO DITA ELEKTRONIK DAN MEUBEL</h1>
        <h2>LAPORAN PENJUALAN</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($tanggalDari)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($tanggalSampai)->format('d/m/Y') }}</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td width="150">Tanggal Cetak</td>
                <td>: {{ now()->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td>Dicetak Oleh</td>
                <td>: {{ auth()->user()->name }}</td>
            </tr>
        </table>
    </div>

    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td style="width: 32%; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; text-align: center;">
                <strong style="font-size: 11px; color: #155724;">TOTAL PENJUALAN</strong><br>
                <span style="font-size: 14px; font-weight: bold;">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</span>
            </td>
            <td style="width: 2%;"></td>
            <td style="width: 32%; padding: 10px; background: #cce5ff; border: 1px solid #b8daff; text-align: center;">
                <strong style="font-size: 11px; color: #004085;">JUMLAH TRANSAKSI</strong><br>
                <span style="font-size: 14px; font-weight: bold;">{{ $jumlahTransaksi }}</span>
            </td>
            <td style="width: 2%;"></td>
            <td style="width: 32%; padding: 10px; background: #fff3cd; border: 1px solid #ffeeba; text-align: center;">
                <strong style="font-size: 11px; color: #856404;">RATA-RATA/TRANSAKSI</strong><br>
                <span style="font-size: 14px; font-weight: bold;">Rp {{ $jumlahTransaksi > 0 ? number_format($totalPenjualan / $jumlahTransaksi, 0, ',', '.') : 0 }}</span>
            </td>
        </tr>
    </table>

    <h3 style="margin-bottom: 10px;">Detail Transaksi</h3>
    <table class="data">
        <thead>
            <tr>
                <th width="40" class="text-center">No</th>
                <th>No. Transaksi</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $index => $trx)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $trx->no_transaksi }}</td>
                <td>{{ $trx->tanggal_transaksi->format('d/m/Y') }}</td>
                <td>{{ $trx->nama_pelanggan ?? '-' }}</td>
                <td>{{ $trx->user->name ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data transaksi</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL:</td>
                <td class="text-right">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @if($barangTerlaris->count() > 0)
    <h3 style="margin-bottom: 10px;">Barang Terlaris</h3>
    <table class="data">
        <thead>
            <tr>
                <th width="40" class="text-center">No</th>
                <th>Nama Barang</th>
                <th class="text-right">Qty Terjual</th>
                <th class="text-right">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangTerlaris as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                <td class="text-right">{{ $item->total_terjual }}</td>
                <td class="text-right">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh sistem.</p>
        <p>Toko Dita Elektronik dan Meubel &copy; {{ date('Y') }}</p>
    </div>
</body>
</html>
