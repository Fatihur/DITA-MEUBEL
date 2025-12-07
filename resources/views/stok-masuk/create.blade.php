@extends('adminlte::page')

@section('title', 'Input Stok Masuk')

@section('content_header')
    <h1>Input Stok Masuk</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('stok-masuk.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="kode_stok_masuk">Kode Stok Masuk <span class="text-danger">*</span></label>
                        <input type="text" name="kode_stok_masuk" id="kode_stok_masuk" class="form-control @error('kode_stok_masuk') is-invalid @enderror" value="{{ old('kode_stok_masuk', $kodeStokMasuk) }}" readonly>
                        @error('kode_stok_masuk')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tanggal_masuk">Tanggal Masuk <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-control @error('tanggal_masuk') is-invalid @enderror" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required>
                        @error('tanggal_masuk')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="barang_id">Barang <span class="text-danger">*</span></label>
                <select name="barang_id" id="barang_id" class="form-control select2 @error('barang_id') is-invalid @enderror" required>
                    <option value="">Pilih Barang</option>
                    @foreach($barang as $brg)
                    <option value="{{ $brg->id }}" data-harga="{{ $brg->harga_beli }}" data-satuan="{{ $brg->satuan }}" {{ old('barang_id') == $brg->id ? 'selected' : '' }}>
                        {{ $brg->kode_barang }} - {{ $brg->nama_barang }} (Stok: {{ $brg->stok }})
                    </option>
                    @endforeach
                </select>
                @error('barang_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="jumlah">Jumlah <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="jumlah" id="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', 1) }}" min="1" required>
                            <div class="input-group-append">
                                <span class="input-group-text" id="satuan-text">pcs</span>
                            </div>
                        </div>
                        @error('jumlah')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="harga_beli">Harga Beli <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number" name="harga_beli" id="harga_beli" class="form-control @error('harga_beli') is-invalid @enderror" value="{{ old('harga_beli', 0) }}" min="0" required>
                        </div>
                        @error('harga_beli')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <a href="{{ route('stok-masuk.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@stop

@section('js')
<script>
$(document).ready(function() {
    $('.select2').select2();
    
    $('#barang_id').on('change', function() {
        var selected = $(this).find('option:selected');
        var harga = selected.data('harga') || 0;
        var satuan = selected.data('satuan') || 'pcs';
        
        $('#harga_beli').val(harga);
        $('#satuan-text').text(satuan);
    });
});
</script>
@stop
