<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Barang;
use App\Models\LogStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $barang = Barang::where('is_active', true)->where('stok', '>', 0)->get();
        $noTransaksi = Transaksi::generateNoTransaksi();
        return view('transaksi.index', compact('barang', 'noTransaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_transaksi' => 'required|string|unique:transaksi,no_transaksi',
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barang,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'bayar' => 'required|numeric|min:0',
            'nama_pelanggan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $transaksi = DB::transaction(function () use ($request) {
            $totalHarga = 0;
            $items = [];

            foreach ($request->items as $item) {
                $barang = Barang::findOrFail($item['barang_id']);
                
                if ($barang->stok < $item['jumlah']) {
                    throw new \Exception("Stok {$barang->nama_barang} tidak mencukupi.");
                }

                $subtotal = $barang->harga_jual * $item['jumlah'];
                $totalHarga += $subtotal;

                $items[] = [
                    'barang' => $barang,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $barang->harga_jual,
                    'subtotal' => $subtotal,
                ];
            }

            if ($request->bayar < $totalHarga) {
                throw new \Exception("Pembayaran kurang dari total harga.");
            }

            $transaksi = Transaksi::create([
                'no_transaksi' => $request->no_transaksi,
                'tanggal_transaksi' => now(),
                'user_id' => auth()->id(),
                'total_harga' => $totalHarga,
                'bayar' => $request->bayar,
                'kembalian' => $request->bayar - $totalHarga,
                'nama_pelanggan' => $request->nama_pelanggan,
                'keterangan' => $request->keterangan,
            ]);

            foreach ($items as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'barang_id' => $item['barang']->id,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                ]);

                $stokSebelum = $item['barang']->stok;
                $stokSesudah = $stokSebelum - $item['jumlah'];

                $item['barang']->update(['stok' => $stokSesudah]);

                LogStok::create([
                    'barang_id' => $item['barang']->id,
                    'tipe' => 'keluar',
                    'jumlah' => $item['jumlah'],
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'referensi_tipe' => 'transaksi',
                    'referensi_id' => $transaksi->id,
                    'keterangan' => 'Penjualan: ' . $transaksi->no_transaksi,
                    'user_id' => auth()->id(),
                ]);
            }

            return $transaksi;
        });

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil disimpan.',
            'transaksi' => $transaksi->load('detailTransaksi.barang'),
        ]);
    }

    public function riwayat()
    {
        $transaksi = Transaksi::with(['user', 'detailTransaksi'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('transaksi.riwayat', compact('transaksi'));
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['user', 'detailTransaksi.barang']);
        return view('transaksi.show', compact('transaksi'));
    }

    public function cetak(Transaksi $transaksi)
    {
        $transaksi->load(['user', 'detailTransaksi.barang']);
        return view('transaksi.cetak', compact('transaksi'));
    }

    public function getBarang(Barang $barang)
    {
        return response()->json([
            'id' => $barang->id,
            'kode_barang' => $barang->kode_barang,
            'nama_barang' => $barang->nama_barang,
            'harga_jual' => $barang->harga_jual,
            'stok' => $barang->stok,
            'satuan' => $barang->satuan,
        ]);
    }
}
