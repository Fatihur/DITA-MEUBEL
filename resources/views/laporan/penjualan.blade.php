@extends('adminlte::page')

@section('title', 'Laporan Penjualan')

@section('content_header')
    <h1>Laporan Penjualan</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <form class="form-inline" method="GET" id="filterForm">
            <label class="mr-2">Periode:</label>
            <input type="date" name="tanggal_dari" id="tanggal_dari" class="form-control mr-2" value="{{ $tanggalDari }}">
            <span class="mr-2">s/d</span>
            <input type="date" name="tanggal_sampai" id="tanggal_sampai" class="form-control mr-2" value="{{ $tanggalSampai }}">
            <button type="submit" class="btn btn-primary mr-2">
                <i class="fas fa-filter"></i> Filter
            </button>
            <a href="{{ route('laporan.penjualan.pdf', ['tanggal_dari' => $tanggalDari, 'tanggal_sampai' => $tanggalSampai]) }}" class="btn btn-danger" id="btnPdf">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Penjualan</span>
                <span class="info-box-number">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box bg-info">
            <span class="info-box-icon"><i class="fas fa-receipt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Jumlah Transaksi</span>
                <span class="info-box-number">{{ $jumlahTransaksi }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box bg-warning">
            <span class="info-box-icon"><i class="fas fa-calculator"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Rata-rata per Transaksi</span>
                <span class="info-box-number">Rp {{ $jumlahTransaksi > 0 ? number_format($totalPenjualan / $jumlahTransaksi, 0, ',', '.') : 0 }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Grafik Penjualan Harian</h3>
            </div>
            <div class="card-body">
                <canvas id="chartPenjualan" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Barang Terlaris</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangTerlaris as $item)
                        <tr>
                            <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $item->total_terjual }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Transaksi</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped" id="dataTable">
            <thead>
                <tr>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Kasir</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi as $trx)
                <tr>
                    <td>{{ $trx->no_transaksi }}</td>
                    <td>{{ $trx->tanggal_transaksi->format('d/m/Y') }}</td>
                    <td>{{ $trx->nama_pelanggan ?? '-' }}</td>
                    <td>{{ $trx->user->name ?? '-' }}</td>
                    <td>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-right">Total:</th>
                    <th>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</th>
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
        order: [[1, 'desc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json'
        }
    });
    
    var ctx = document.getElementById('chartPenjualan').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($penjualanPerHari->pluck('tanggal')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))) !!},
            datasets: [{
                label: 'Penjualan (Rp)',
                data: {!! json_encode($penjualanPerHari->pluck('total')) !!},
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderColor: 'rgb(75, 192, 192)',
                borderWidth: 1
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
            }
        }
    });

    // Update PDF link when date changes
    function updatePdfLink() {
        var tanggalDari = $('#tanggal_dari').val();
        var tanggalSampai = $('#tanggal_sampai').val();
        var baseUrl = '{{ route("laporan.penjualan.pdf") }}';
        $('#btnPdf').attr('href', baseUrl + '?tanggal_dari=' + tanggalDari + '&tanggal_sampai=' + tanggalSampai);
    }

    $('#tanggal_dari, #tanggal_sampai').on('change', updatePdfLink);
});
</script>
@stop
