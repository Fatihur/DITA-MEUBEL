<!DOCTYPE html>
<html>
<head>
    <title>Struk - {{ $transaksi->no_transaksi }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            width: 280px;
            margin: 0 auto;
            padding: 10px;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .header {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        .info {
            margin-bottom: 10px;
        }
        .items {
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 10px 0;
        }
        .item {
            margin-bottom: 5px;
        }
        .item-name {
            font-weight: bold;
        }
        .item-detail {
            display: flex;
            justify-content: space-between;
        }
        .total-section {
            padding: 10px 0;
            border-bottom: 1px dashed #000;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 10px;
        }
        @media print {
            body { width: 100%; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>TOKO DITA</h1>
        <p>Elektronik dan Meubel</p>
        <p>Jl. Contoh Alamat No. 123</p>
        <p>Telp: 0812-3456-7890</p>
    </div>
    
    <div class="info">
        <div class="total-row">
            <span>No:</span>
            <span>{{ $transaksi->no_transaksi }}</span>
        </div>
        <div class="total-row">
            <span>Tanggal:</span>
            <span>{{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }}</span>
        </div>
        <div class="total-row">
            <span>Kasir:</span>
            <span>{{ $transaksi->user->name ?? '-' }}</span>
        </div>
        @if($transaksi->nama_pelanggan)
        <div class="total-row">
            <span>Pelanggan:</span>
            <span>{{ $transaksi->nama_pelanggan }}</span>
        </div>
        @endif
    </div>
    
    <div class="items">
        @foreach($transaksi->detailTransaksi as $detail)
        <div class="item">
            <div class="item-name">{{ $detail->barang->nama_barang ?? '-' }}</div>
            <div class="item-detail">
                <span>{{ $detail->jumlah }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
                <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="total-section">
        <div class="total-row bold">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>BAYAR:</span>
            <span>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
        </div>
        <div class="total-row bold">
            <span>KEMBALI:</span>
            <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
        </div>
    </div>
    
    <div class="footer">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>Barang yang sudah dibeli</p>
        <p>tidak dapat ditukar/dikembalikan</p>
    </div>
    
    <div class="center no-print" style="margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">
            Cetak Struk
        </button>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
