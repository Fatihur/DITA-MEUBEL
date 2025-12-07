<?php

namespace App\Http\Controllers;

use App\Models\StokMasuk;
use App\Models\Barang;
use App\Models\LogStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index()
    {
        $stokMasuk = StokMasuk::with(['barang', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('stok-masuk.index', compact('stokMasuk'));
    }

    public function create()
    {
        $barang = Barang::where('is_active', true)->get();
        $kodeStokMasuk = StokMasuk::generateKode();
        return view('stok-masuk.create', compact('barang', 'kodeStokMasuk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_stok_masuk' => 'required|string|unique:stok_masuk,kode_stok_masuk',
            'barang_id' => 'required|exists:barang,id',
            'jumlah' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $barang = Barang::findOrFail($request->barang_id);
            $stokSebelum = $barang->stok;
            $stokSesudah = $stokSebelum + $request->jumlah;

            $stokMasuk = StokMasuk::create([
                'kode_stok_masuk' => $request->kode_stok_masuk,
                'barang_id' => $request->barang_id,
                'jumlah' => $request->jumlah,
                'harga_beli' => $request->harga_beli,
                'tanggal_masuk' => $request->tanggal_masuk,
                'keterangan' => $request->keterangan,
                'user_id' => auth()->id(),
            ]);

            $barang->update([
                'stok' => $stokSesudah,
                'harga_beli' => $request->harga_beli,
            ]);

            LogStok::create([
                'barang_id' => $barang->id,
                'tipe' => 'masuk',
                'jumlah' => $request->jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'referensi_tipe' => 'stok_masuk',
                'referensi_id' => $stokMasuk->id,
                'keterangan' => 'Stok masuk: ' . $request->kode_stok_masuk,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->route('stok-masuk.index')
            ->with('success', 'Stok masuk berhasil ditambahkan.');
    }

    public function show(StokMasuk $stokMasuk)
    {
        $stokMasuk->load(['barang', 'user']);
        return view('stok-masuk.show', compact('stokMasuk'));
    }
}
