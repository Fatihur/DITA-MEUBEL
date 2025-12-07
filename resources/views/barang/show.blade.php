@extends('adminlte::page')

@section('title', 'Detail Barang')

@section('content_header')
    <h1>Detail Barang</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Barang</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="200">Kode Barang</th>
                        <td>{{ $barang->kode_barang }}</td>
                    </tr>
                    <tr>
                        <th>Nama Barang</th>
                        <td>{{ $barang->nama_barang }}</td>
                    </tr>
                    <tr>
                        <th>Harga Beli</th>
                        <td>Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Harga Jual</th>
                        <td>Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Satuan</th>
                        <td>{{ $barang->satuan }}</td>
                    </tr>
                    <tr>
                        <th>Stok Saat Ini</th>
                        <td>
                            {{ $barang->stok }} {{ $barang->satuan }}
                            @if($barang->isStokHabis())
                            <span class="badge badge-danger">Habis</span>
                            @elseif($barang->isStokMenipis())
                            <span class="badge badge-warning">Menipis</span>
                            @else
                            <span class="badge badge-success">Tersedia</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Stok Minimum</th>
                        <td>{{ $barang->stok_minimum }} {{ $barang->satuan }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($barang->is_active)
                            <span class="badge badge-success">Aktif</span>
                            @else
                            <span class="badge badge-secondary">Nonaktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $barang->deskripsi ?? '-' }}</td>
                    </tr>
                </table>
            </div>
            <div class="card-footer">
                <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
                <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        @if($barang->foto)
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Foto Barang</h3>
            </div>
            <div class="card-body text-center">
                <img src="{{ Storage::url($barang->foto) }}" alt="{{ $barang->nama_barang }}" class="img-fluid">
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Penyesuaian Stok</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('barang.adjust-stok', $barang) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Stok Saat Ini: <strong>{{ $barang->stok }} {{ $barang->satuan }}</strong></label>
                    </div>
                    <div class="form-group">
                        <label for="stok_baru">Stok Baru</label>
                        <input type="number" name="stok_baru" id="stok_baru" class="form-control" min="0" value="{{ $barang->stok }}" required>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan <span class="text-danger">*</span></label>
                        <input type="text" name="keterangan" id="keterangan" class="form-control" placeholder="Alasan penyesuaian" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Simpan Penyesuaian</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop
