@extends('adminlte::page')

@section('title', 'Detail Transaksi')

@section('content_header')
    <h1>Detail Transaksi</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Transaksi</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th>No. Transaksi</th>
                                <td>: {{ $transaksi->no_transaksi }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td>: {{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <th>Kasir</th>
                                <td>: {{ $transaksi->user->name ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th>Pelanggan</th>
                                <td>: {{ $transaksi->nama_pelanggan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Waktu Input</th>
                                <td>: {{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <hr>
                
                <h5>Detail Barang</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi->detailTransaksi as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $detail->barang->kode_barang ?? '-' }}</td>
                            <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                            <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-right">Total:</th>
                            <th>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="5" class="text-right">Bayar:</th>
                            <th>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="5" class="text-right">Kembalian:</th>
                            <th>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
                
                @if($transaksi->keterangan)
                <p><strong>Keterangan:</strong> {{ $transaksi->keterangan }}</p>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('transaksi.riwayat') }}" class="btn btn-secondary">Kembali</a>
                <a href="{{ route('transaksi.cetak', $transaksi) }}" class="btn btn-info" target="_blank">
                    <i class="fas fa-print"></i> Cetak Struk
                </a>
            </div>
        </div>
    </div>
</div>
@stop
