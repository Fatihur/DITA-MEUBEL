@extends('adminlte::page')

@section('title', 'Detail Stok Masuk')

@section('content_header')
    <h1>Detail Stok Masuk</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">Kode Stok Masuk</th>
                <td>{{ $stokMasuk->kode_stok_masuk }}</td>
            </tr>
            <tr>
                <th>Tanggal Masuk</th>
                <td>{{ $stokMasuk->tanggal_masuk->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Barang</th>
                <td>{{ $stokMasuk->barang->kode_barang ?? '' }} - {{ $stokMasuk->barang->nama_barang ?? '-' }}</td>
            </tr>
            <tr>
                <th>Jumlah</th>
                <td>{{ $stokMasuk->jumlah }} {{ $stokMasuk->barang->satuan ?? '' }}</td>
            </tr>
            <tr>
                <th>Harga Beli</th>
                <td>Rp {{ number_format($stokMasuk->harga_beli, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Input Oleh</th>
                <td>{{ $stokMasuk->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tanggal Input</th>
                <td>{{ $stokMasuk->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <th>Keterangan</th>
                <td>{{ $stokMasuk->keterangan ?? '-' }}</td>
            </tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('stok-masuk.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@stop
