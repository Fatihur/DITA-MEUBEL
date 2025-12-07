@extends('adminlte::page')

@section('title', 'Log Perubahan Stok')

@section('content_header')
    <h1>Log Perubahan Stok</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <form class="form-inline" method="GET">
            <select name="barang_id" class="form-control mr-2 select2">
                <option value="">Semua Barang</option>
                @foreach($barang as $brg)
                <option value="{{ $brg->id }}" {{ request('barang_id') == $brg->id ? 'selected' : '' }}>
                    {{ $brg->kode_barang }} - {{ $brg->nama_barang }}
                </option>
                @endforeach
            </select>
            <select name="tipe" class="form-control mr-2">
                <option value="">Semua Tipe</option>
                <option value="masuk" {{ request('tipe') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                <option value="keluar" {{ request('tipe') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                <option value="penyesuaian" {{ request('tipe') == 'penyesuaian' ? 'selected' : '' }}>Penyesuaian</option>
            </select>
            <input type="date" name="tanggal_dari" class="form-control mr-2" value="{{ request('tanggal_dari') }}" placeholder="Dari">
            <input type="date" name="tanggal_sampai" class="form-control mr-2" value="{{ request('tanggal_sampai') }}" placeholder="Sampai">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('log-stok.index') }}" class="btn btn-secondary ml-2">Reset</a>
        </form>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Barang</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                    <th>Stok Sebelum</th>
                    <th>Stok Sesudah</th>
                    <th>Keterangan</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logStok as $log)
                <tr>
                    <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $log->barang->nama_barang ?? '-' }}</td>
                    <td>
                        @if($log->tipe == 'masuk')
                        <span class="badge badge-success">Masuk</span>
                        @elseif($log->tipe == 'keluar')
                        <span class="badge badge-danger">Keluar</span>
                        @else
                        <span class="badge badge-info">Penyesuaian</span>
                        @endif
                    </td>
                    <td>
                        @if($log->tipe == 'masuk')
                        <span class="text-success">+{{ $log->jumlah }}</span>
                        @elseif($log->tipe == 'keluar')
                        <span class="text-danger">-{{ $log->jumlah }}</span>
                        @else
                        {{ $log->jumlah }}
                        @endif
                    </td>
                    <td>{{ $log->stok_sebelum }}</td>
                    <td>{{ $log->stok_sesudah }}</td>
                    <td>{{ $log->keterangan ?? '-' }}</td>
                    <td>{{ $log->user->name ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        {{ $logStok->appends(request()->query())->links() }}
    </div>
</div>
@stop

@section('js')
<script>
$(document).ready(function() {
    $('.select2').select2();
});
</script>
@stop
