@extends('adminlte::page')

@section('title', 'Transaksi Penjualan')

@section('content_header')
    <h1>Transaksi Penjualan</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pilih Barang</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Cari Barang</label>
                    <select id="pilih-barang" class="form-control select2" style="width: 100%">
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $brg)
                        <option value="{{ $brg->id }}" data-kode="{{ $brg->kode_barang }}" data-nama="{{ $brg->nama_barang }}" data-harga="{{ $brg->harga_jual }}" data-stok="{{ $brg->stok }}" data-satuan="{{ $brg->satuan }}">
                            {{ $brg->kode_barang }} - {{ $brg->nama_barang }} (Stok: {{ $brg->stok }} {{ $brg->satuan }}) - Rp {{ number_format($brg->harga_jual, 0, ',', '.') }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <table class="table table-bordered" id="tabel-keranjang">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th width="80">Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                            <th width="50">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-right">Total:</th>
                            <th id="total-harga">Rp 0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title">Pembayaran</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>No. Transaksi</label>
                    <input type="text" id="no-transaksi" class="form-control" value="{{ $noTransaksi }}" readonly>
                </div>
                <div class="form-group">
                    <label>Nama Pelanggan</label>
                    <input type="text" id="nama-pelanggan" class="form-control" placeholder="Opsional">
                </div>
                <hr>
                <div class="form-group">
                    <label>Total Belanja</label>
                    <h3 id="display-total" class="text-primary">Rp 0</h3>
                </div>
                <div class="form-group">
                    <label>Bayar</label>
                    <input type="number" id="bayar" class="form-control form-control-lg" min="0" value="0">
                </div>
                <div class="form-group">
                    <label>Kembalian</label>
                    <h3 id="display-kembalian" class="text-success">Rp 0</h3>
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea id="keterangan" class="form-control" rows="2" placeholder="Opsional"></textarea>
                </div>
                <button type="button" id="btn-simpan" class="btn btn-success btn-lg btn-block" disabled>
                    <i class="fas fa-save"></i> Simpan Transaksi
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-sukses" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h5 class="modal-title text-white">Transaksi Berhasil</h5>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-check-circle text-success fa-5x mb-3"></i>
                <h4>Transaksi berhasil disimpan!</h4>
                <p>No. Transaksi: <strong id="success-no-transaksi"></strong></p>
                <p>Total: <strong id="success-total"></strong></p>
                <p>Kembalian: <strong id="success-kembalian"></strong></p>
            </div>
            <div class="modal-footer">
                <a href="#" id="btn-cetak" class="btn btn-info" target="_blank">
                    <i class="fas fa-print"></i> Cetak Struk
                </a>
                <button type="button" class="btn btn-primary" id="btn-transaksi-baru">
                    <i class="fas fa-plus"></i> Transaksi Baru
                </button>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
var keranjang = [];
var total = 0;

$(document).ready(function() {
    $('.select2').select2();
    
    $('#pilih-barang').on('change', function() {
        var option = $(this).find('option:selected');
        var id = option.val();
        
        if (!id) return;
        
        var existing = keranjang.find(item => item.id == id);
        if (existing) {
            if (existing.jumlah < option.data('stok')) {
                existing.jumlah++;
                updateKeranjang();
            } else {
                Swal.fire('Peringatan', 'Stok tidak mencukupi!', 'warning');
            }
        } else {
            keranjang.push({
                id: id,
                kode: option.data('kode'),
                nama: option.data('nama'),
                harga: option.data('harga'),
                stok: option.data('stok'),
                satuan: option.data('satuan'),
                jumlah: 1
            });
            updateKeranjang();
        }
        
        $(this).val('').trigger('change');
    });
    
    $('#bayar').on('input', function() {
        updateKembalian();
    });
    
    $('#btn-simpan').on('click', function() {
        if (keranjang.length === 0) {
            Swal.fire('Peringatan', 'Keranjang kosong!', 'warning');
            return;
        }
        
        var bayar = parseFloat($('#bayar').val()) || 0;
        if (bayar < total) {
            Swal.fire('Peringatan', 'Pembayaran kurang!', 'warning');
            return;
        }
        
        var data = {
            _token: '{{ csrf_token() }}',
            no_transaksi: $('#no-transaksi').val(),
            items: keranjang.map(item => ({
                barang_id: item.id,
                jumlah: item.jumlah
            })),
            bayar: bayar,
            nama_pelanggan: $('#nama-pelanggan').val(),
            keterangan: $('#keterangan').val()
        };
        
        $.ajax({
            url: '{{ route("transaksi.store") }}',
            method: 'POST',
            data: data,
            success: function(response) {
                if (response.success) {
                    $('#success-no-transaksi').text(response.transaksi.no_transaksi);
                    $('#success-total').text(formatRupiah(response.transaksi.total_harga));
                    $('#success-kembalian').text(formatRupiah(response.transaksi.kembalian));
                    $('#btn-cetak').attr('href', '/transaksi/' + response.transaksi.id + '/cetak');
                    $('#modal-sukses').modal('show');
                }
            },
            error: function(xhr) {
                var message = xhr.responseJSON?.message || 'Terjadi kesalahan!';
                Swal.fire('Error', message, 'error');
            }
        });
    });
    
    $('#btn-transaksi-baru').on('click', function() {
        location.reload();
    });
});

function updateKeranjang() {
    var tbody = $('#tabel-keranjang tbody');
    tbody.empty();
    total = 0;
    
    keranjang.forEach(function(item, index) {
        var subtotal = item.harga * item.jumlah;
        total += subtotal;
        
        var row = '<tr>' +
            '<td>' + item.kode + '</td>' +
            '<td>' + item.nama + '</td>' +
            '<td>' +
                '<input type="number" class="form-control form-control-sm jumlah-input" data-index="' + index + '" value="' + item.jumlah + '" min="1" max="' + item.stok + '">' +
            '</td>' +
            '<td>' + formatRupiah(item.harga) + '</td>' +
            '<td>' + formatRupiah(subtotal) + '</td>' +
            '<td>' +
                '<button type="button" class="btn btn-sm btn-danger btn-hapus" data-index="' + index + '">' +
                    '<i class="fas fa-trash"></i>' +
                '</button>' +
            '</td>' +
        '</tr>';
        
        tbody.append(row);
    });
    
    $('#total-harga').text(formatRupiah(total));
    $('#display-total').text(formatRupiah(total));
    $('#btn-simpan').prop('disabled', keranjang.length === 0);
    
    updateKembalian();
    bindEvents();
}

function bindEvents() {
    $('.jumlah-input').off('change').on('change', function() {
        var index = $(this).data('index');
        var jumlah = parseInt($(this).val()) || 1;
        var max = keranjang[index].stok;
        
        if (jumlah > max) {
            jumlah = max;
            $(this).val(max);
            Swal.fire('Peringatan', 'Stok tidak mencukupi!', 'warning');
        }
        
        keranjang[index].jumlah = jumlah;
        updateKeranjang();
    });
    
    $('.btn-hapus').off('click').on('click', function() {
        var index = $(this).data('index');
        keranjang.splice(index, 1);
        updateKeranjang();
    });
}

function updateKembalian() {
    var bayar = parseFloat($('#bayar').val()) || 0;
    var kembalian = bayar - total;
    $('#display-kembalian').text(formatRupiah(Math.max(0, kembalian)));
    
    if (kembalian < 0) {
        $('#display-kembalian').removeClass('text-success').addClass('text-danger');
    } else {
        $('#display-kembalian').removeClass('text-danger').addClass('text-success');
    }
}

function formatRupiah(angka) {
    return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
}
</script>
@stop
