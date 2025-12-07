<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\Kategori;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::where('is_active', true)->count();
        $barangHampirHabis = Barang::where('is_active', true)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->where('stok', '>', 0)
            ->count();
        $barangHabis = Barang::where('is_active', true)->where('stok', '<=', 0)->count();
        
        $transaksiHariIni = Transaksi::whereDate('tanggal_transaksi', today())->count();
        $pendapatanHariIni = Transaksi::whereDate('tanggal_transaksi', today())->sum('total_harga');
        $pendapatanBulanIni = Transaksi::whereMonth('tanggal_transaksi', now()->month)
            ->whereYear('tanggal_transaksi', now()->year)
            ->sum('total_harga');

        // Data untuk grafik penjualan 7 hari terakhir
        $penjualan7Hari = Transaksi::select(
                DB::raw('DATE(tanggal_transaksi) as tanggal'),
                DB::raw('SUM(total_harga) as total')
            )
            ->where('tanggal_transaksi', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $labels = [];
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('d/m');
            $found = $penjualan7Hari->firstWhere('tanggal', $date);
            $data[] = $found ? (float) $found->total : 0;
        }

        // Aktivitas terakhir
        $transaksiTerakhir = Transaksi::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Barang hampir habis list
        $listBarangHampirHabis = Barang::where('is_active', true)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalBarang',
            'barangHampirHabis',
            'barangHabis',
            'transaksiHariIni',
            'pendapatanHariIni',
            'pendapatanBulanIni',
            'labels',
            'data',
            'transaksiTerakhir',
            'listBarangHampirHabis'
        ));
    }
}
