@extends('adminlte::page')

@section('title', 'Monitoring Stok')

@section('content_header')
    <h1>Monitoring Stok</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalBarang }}</h3>
                <p>Total Barang</p>
            </div>
            <div class="icon"><i class="fas fa-boxes"></i></div>
            <a href="{{ route('monitoring-stok.index') }}" class="small-box-footer">Lihat Semua <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $barangTersedia }}</h3>
                <p>Stok Tersedia</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <a href="{{ route('monitoring-stok.index', ['filter' => 'tersedia']) }}" class="small-box-footer">Filter <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $barangHampirHabis }}</h3>
                <p>Hampir Habis</p>
            </div>
            <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
            <a href="{{ route('monitoring-stok.index', ['filter' => 'hampir_habis']) }}" class="small-box-footer">Filter <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $barangHabis }}</h3>
                <p>Stok Habis</p>
            </div>
            <div class="icon"><i class="fas fa-times-circle"></i></div>
            <a href="{{ route('monitoring-stok.index', ['filter' => 'habis']) }}" class="small-box-footer">Filter <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Barang</h3>
        <div class="card-tools">
            <form class="form-inline" method="GET">
                <select name="filter" class="form-control mr-2" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    <option value="tersedia" {{ request('filter') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="hampir_habis" {{ request('filter') == 'hampir_habis' ? 'selected' : '' }}>Hampir Habis</option>
                    <option value="habis" {{ request('filter') == 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </form>
        </div>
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
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Stok Min.</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barang as $brg)
                <tr>
                    <td>{{ $brg->kode_barang }}</td>
                    <td>{{ $brg->nama_barang }}</td>
                    <td>{{ $brg->stok }} {{ $brg->satuan }}</td>
                    <td>{{ $brg->stok_minimum }} {{ $brg->satuan }}</td>
                    <td>
                        @if($brg->isStokHabis())
                        <span class="badge badge-danger">Habis</span>
                        @elseif($brg->isStokMenipis())
                        <span class="badge badge-warning">Hampir Habis</span>
                        @else
                        <span class="badge badge-success">Tersedia</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('barang.show', $brg) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('stok-masuk.create', ['barang_id' => $brg->id]) }}" class="btn btn-sm btn-success">
                            <i class="fas fa-plus"></i> Tambah Stok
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
        language: {
            url: '//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json'
        }
    });
});
</script>
@stop
