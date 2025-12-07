<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Stok</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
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
        .info td {
            padding: 3px 0;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.data th, table.data td {
            border: 1px solid #333;
            padding: 5px 6px;
            text-align: left;
        }
        table.data th {
            background: #333;
            color: #fff;
            font-weight: bold;
            font-size: 10px;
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
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-success {
            background: #28a745;
            color: #fff;
        }
        .badge-warning {
            background: #ffc107;
            color: #000;
        }
        .badge-danger {
            background: #dc3545;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>TOKO DITA ELEKTRONIK DAN MEUBEL</h1>
        <h2>LAPORAN STOK BARANG</h2>
        <p>Per Tanggal: {{ now()->format('d/m/Y') }}</p>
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
            <td style="width: 48%; padding: 10px; background: #cce5ff; border: 1px solid #b8daff; text-align: center;">
                <strong style="font-size: 11px; color: #004085;">TOTAL NILAI STOK (HARGA BELI)</strong><br>
                <span style="font-size: 14px; font-weight: bold;">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</span>
            </td>
            <td style="width: 4%;"></td>
            <td style="width: 48%; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; text-align: center;">
                <strong style="font-size: 11px; color: #155724;">TOTAL NILAI STOK (HARGA JUAL)</strong><br>
                <span style="font-size: 14px; font-weight: bold;">Rp {{ number_format($totalNilaiJual, 0, ',', '.') }}</span>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="30" class="text-center">No</th>
                <th width="70">Kode</th>
                <th>Nama Barang</th>
                <th class="text-center" width="50">Stok</th>
                <th class="text-center" width="40">Satuan</th>
                <th class="text-right" width="80">Harga Beli</th>
                <th class="text-right" width="80">Harga Jual</th>
                <th class="text-right" width="90">Nilai Stok</th>
                <th class="text-center" width="60">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barang as $index => $brg)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $brg->kode_barang }}</td>
                <td>{{ $brg->nama_barang }}</td>
                <td class="text-center">{{ $brg->stok }}</td>
                <td class="text-center">{{ $brg->satuan }}</td>
                <td class="text-right">Rp {{ number_format($brg->harga_beli, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($brg->harga_jual, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($brg->stok * $brg->harga_beli, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($brg->stok <= 0)
                    <span class="badge badge-danger">Habis</span>
                    @elseif($brg->stok <= $brg->stok_minimum)
                    <span class="badge badge-warning">Menipis</span>
                    @else
                    <span class="badge badge-success">Tersedia</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Tidak ada data barang</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="7" class="text-right">TOTAL NILAI STOK:</td>
                <td class="text-right">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 20px;">
        <h4 style="margin-bottom: 10px;">Ringkasan Status Stok:</h4>
        <table style="width: 50%;">
            <tr>
                <td><span class="badge badge-success">Tersedia</span></td>
                <td>: {{ $barang->filter(fn($b) => $b->stok > $b->stok_minimum)->count() }} barang</td>
            </tr>
            <tr>
                <td><span class="badge badge-warning">Menipis</span></td>
                <td>: {{ $barang->filter(fn($b) => $b->stok > 0 && $b->stok <= $b->stok_minimum)->count() }} barang</td>
            </tr>
            <tr>
                <td><span class="badge badge-danger">Habis</span></td>
                <td>: {{ $barang->filter(fn($b) => $b->stok <= 0)->count() }} barang</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh sistem.</p>
        <p>Toko Dita Elektronik dan Meubel &copy; {{ date('Y') }}</p>
    </div>
</body>
</html>
