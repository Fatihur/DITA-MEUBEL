<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Barang;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function penjualan(Request $request)
    {
        $tanggalDari = $request->tanggal_dari ?? now()->startOfMonth()->format('Y-m-d');
        $tanggalSampai = $request->tanggal_sampai ?? now()->format('Y-m-d');

        $transaksi = Transaksi::with(['user', 'detailTransaksi.barang'])
            ->whereBetween('tanggal_transaksi', [$tanggalDari, $tanggalSampai])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        $totalPenjualan = $transaksi->sum('total_harga');
        $jumlahTransaksi = $transaksi->count();

        $penjualanPerHari = Transaksi::select(
                DB::raw('DATE(tanggal_transaksi) as tanggal'),
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(total_harga) as total')
            )
            ->whereBetween('tanggal_transaksi', [$tanggalDari, $tanggalSampai])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $barangTerlaris = DetailTransaksi::select(
                'barang_id',
                DB::raw('SUM(jumlah) as total_terjual'),
                DB::raw('SUM(subtotal) as total_pendapatan')
            )
            ->whereHas('transaksi', function ($q) use ($tanggalDari, $tanggalSampai) {
                $q->whereBetween('tanggal_transaksi', [$tanggalDari, $tanggalSampai]);
            })
            ->groupBy('barang_id')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->with('barang')
            ->get();

        return view('laporan.penjualan', compact(
            'transaksi', 'totalPenjualan', 'jumlahTransaksi',
            'penjualanPerHari', 'barangTerlaris', 'tanggalDari', 'tanggalSampai'
        ));
    }

    public function stok(Request $request)
    {
        $barang = Barang::orderBy('nama_barang')->get();

        $totalNilaiStok = $barang->sum(function ($item) {
            return $item->stok * $item->harga_beli;
        });

        $totalNilaiJual = $barang->sum(function ($item) {
            return $item->stok * $item->harga_jual;
        });

        return view('laporan.stok', compact('barang', 'totalNilaiStok', 'totalNilaiJual'));
    }

    public function penjualanPdf(Request $request)
    {
        $tanggalDari = $request->tanggal_dari ?? now()->startOfMonth()->format('Y-m-d');
        $tanggalSampai = $request->tanggal_sampai ?? now()->format('Y-m-d');

        $transaksi = Transaksi::with(['user', 'detailTransaksi.barang'])
            ->whereBetween('tanggal_transaksi', [$tanggalDari, $tanggalSampai])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        $totalPenjualan = $transaksi->sum('total_harga');
        $jumlahTransaksi = $transaksi->count();

        $barangTerlaris = DetailTransaksi::select(
                'barang_id',
                DB::raw('SUM(jumlah) as total_terjual'),
                DB::raw('SUM(subtotal) as total_pendapatan')
            )
            ->whereHas('transaksi', function ($q) use ($tanggalDari, $tanggalSampai) {
                $q->whereBetween('tanggal_transaksi', [$tanggalDari, $tanggalSampai]);
            })
            ->groupBy('barang_id')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->with('barang')
            ->get();

        $pdf = Pdf::loadView('laporan.pdf.penjualan', compact(
            'transaksi', 'totalPenjualan', 'jumlahTransaksi',
            'barangTerlaris', 'tanggalDari', 'tanggalSampai'
        ));

        $pdf->setPaper('A4', 'portrait');

        $filename = 'laporan-penjualan-' . $tanggalDari . '-' . $tanggalSampai . '.pdf';
        return $pdf->download($filename);
    }

    public function stokPdf()
    {
        $barang = Barang::orderBy('nama_barang')->get();

        $totalNilaiStok = $barang->sum(function ($item) {
            return $item->stok * $item->harga_beli;
        });

        $totalNilaiJual = $barang->sum(function ($item) {
            return $item->stok * $item->harga_jual;
        });

        $pdf = Pdf::loadView('laporan.pdf.stok', compact('barang', 'totalNilaiStok', 'totalNilaiJual'));
        $pdf->setPaper('A4', 'landscape');

        $filename = 'laporan-stok-' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }
}
