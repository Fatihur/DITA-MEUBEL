@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalBarang }}</h3>
                <p>Total Barang</p>
            </div>
            <div class="icon">
                <i class="fas fa-boxes"></i>
            </div>
            @can('pemilik')
            <a href="{{ route('barang.index') }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            @endcan
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $barangHampirHabis }}</h3>
                <p>Barang Hampir Habis</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            @can('pemilik')
            <a href="{{ route('monitoring-stok.index', ['filter' => 'hampir_habis']) }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            @endcan
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $barangHabis }}</h3>
                <p>Barang Habis</p>
            </div>
            <div class="icon">
                <i class="fas fa-times-circle"></i>
            </div>
            @can('pemilik')
            <a href="{{ route('monitoring-stok.index', ['filter' => 'habis']) }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            @endcan
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $transaksiHariIni }}</h3>
                <p>Transaksi Hari Ini</p>
            </div>
            <div class="icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <a href="{{ route('transaksi.riwayat') }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-primary"><i class="fas fa-money-bill-wave"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pendapatan Hari Ini</span>
                <span class="info-box-number">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-secondary"><i class="fas fa-calendar-alt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pendapatan Bulan Ini</span>
                <span class="info-box-number">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line mr-1"></i>
                    Grafik Penjualan 7 Hari Terakhir
                </h3>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history mr-1"></i>
                    Transaksi Terakhir
                </h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($transaksiTerakhir as $trx)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $trx->no_transaksi }}</strong>
                                <br>
                                <small class="text-muted">{{ $trx->created_at->diffForHumans() }}</small>
                            </div>
                            <span class="badge badge-success">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
                        </div>
                    </li>
                    @empty
                    <li class="list-group-item text-center text-muted">Belum ada transaksi</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

@if($listBarangHampirHabis->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Peringatan Stok Menipis
                </h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Stok</th>
                            <th>Stok Min.</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($listBarangHampirHabis as $brg)
                        <tr>
                            <td>{{ $brg->kode_barang }}</td>
                            <td>{{ $brg->nama_barang }}</td>
                            <td>{{ $brg->stok }} {{ $brg->satuan }}</td>
                            <td>{{ $brg->stok_minimum }} {{ $brg->satuan }}</td>
                            <td>
                                @if($brg->stok <= 0)
                                <span class="badge badge-danger">Habis</span>
                                @else
                                <span class="badge badge-warning">Hampir Habis</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif
@stop

@section('js')
<script>
var ctx = document.getElementById('salesChart').getContext('2d');
var salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [{
            label: 'Penjualan (Rp)',
            data: {!! json_encode($data) !!},
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1,
            fill: true
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Rp ' + context.raw.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>
@stop
