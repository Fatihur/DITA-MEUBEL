@extends('adminlte::page')

@section('title', 'Stok Masuk')

@section('content_header')
    <h1>Stok Masuk</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('stok-masuk.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Input Stok Masuk
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
        @endif
        <table class="table table-bordered table-striped" id="dataTable">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Harga Beli</th>
                    <th>Input Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stokMasuk as $sm)
                <tr>
                    <td>{{ $sm->kode_stok_masuk }}</td>
                    <td>{{ $sm->tanggal_masuk->format('d/m/Y') }}</td>
                    <td>{{ $sm->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $sm->jumlah }} {{ $sm->barang->satuan ?? '' }}</td>
                    <td>Rp {{ number_format($sm->harga_beli, 0, ',', '.') }}</td>
                    <td>{{ $sm->user->name ?? '-' }}</td>
                    <td>
                        <a href="{{ route('stok-masuk.show', $sm) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@stop

@section('js')
<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        order: [[1, 'desc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json'
        }
    });
});
</script>
@stop
