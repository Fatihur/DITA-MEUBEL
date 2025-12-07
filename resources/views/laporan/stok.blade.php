@extends('adminlte::page')

@section('title', 'Laporan Stok')

@section('content_header')
    <h1>Laporan Stok</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="info-box bg-info">
            <span class="info-box-icon"><i class="fas fa-warehouse"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Nilai Stok (Harga Beli)</span>
                <span class="info-box-number">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-tags"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Nilai Stok (Harga Jual)</span>
                <span class="info-box-number">Rp {{ number_format($totalNilaiJual, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Stok Barang</h3>
        <div class="card-tools">
            <a href="{{ route('laporan.stok.pdf') }}" class="btn btn-sm btn-danger">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped" id="dataTable">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Nilai Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barang as $brg)
                <tr>
                    <td>{{ $brg->kode_barang }}</td>
                    <td>{{ $brg->nama_barang }}</td>
                    <td>{{ $brg->stok }}</td>
                    <td>{{ $brg->satuan }}</td>
                    <td>Rp {{ number_format($brg->harga_beli, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($brg->harga_jual, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($brg->stok * $brg->harga_beli, 0, ',', '.') }}</td>
                    <td>
                        @if($brg->isStokHabis())
                        <span class="badge badge-danger">Habis</span>
                        @elseif($brg->isStokMenipis())
                        <span class="badge badge-warning">Menipis</span>
                        @else
                        <span class="badge badge-success">Tersedia</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" class="text-right">Total Nilai Stok:</th>
                    <th>Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@stop

@section('js')
<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json'
        }
    });
});
</script>
@stop
