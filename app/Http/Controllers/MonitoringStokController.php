<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LogStok;
use Illuminate\Http\Request;

class MonitoringStokController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::where('is_active', true);

        if ($request->filled('filter')) {
            switch ($request->filter) {
                case 'hampir_habis':
                    $query->whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0);
                    break;
                case 'habis':
                    $query->where('stok', '<=', 0);
                    break;
                case 'tersedia':
                    $query->whereColumn('stok', '>', 'stok_minimum');
                    break;
            }
        }

        $barang = $query->orderBy('stok', 'asc')->get();
        
        $totalBarang = Barang::where('is_active', true)->count();
        $barangHampirHabis = Barang::where('is_active', true)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->where('stok', '>', 0)
            ->count();
        $barangHabis = Barang::where('is_active', true)->where('stok', '<=', 0)->count();
        $barangTersedia = Barang::where('is_active', true)
            ->whereColumn('stok', '>', 'stok_minimum')
            ->count();

        return view('monitoring-stok.index', compact(
            'barang', 'totalBarang', 'barangHampirHabis', 'barangHabis', 'barangTersedia'
        ));
    }

    public function logStok(Request $request)
    {
        $query = LogStok::with(['barang', 'user']);

        if ($request->filled('barang_id')) {
            $query->where('barang_id', $request->barang_id);
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('created_at', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_sampai);
        }

        $logStok = $query->orderBy('created_at', 'desc')->paginate(50);
        $barang = Barang::where('is_active', true)->get();

        return view('monitoring-stok.log', compact('logStok', 'barang'));
    }

    public function adjustStok(Request $request, Barang $barang)
    {
        $request->validate([
            'stok_baru' => 'required|integer|min:0',
            'keterangan' => 'required|string|max:255',
        ]);

        $stokSebelum = $barang->stok;
        $stokSesudah = $request->stok_baru;
        $selisih = $stokSesudah - $stokSebelum;

        $barang->update(['stok' => $stokSesudah]);

        LogStok::create([
            'barang_id' => $barang->id,
            'tipe' => 'penyesuaian',
            'jumlah' => abs($selisih),
            'stok_sebelum' => $stokSebelum,
            'stok_sesudah' => $stokSesudah,
            'keterangan' => $request->keterangan,
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()
            ->with('success', 'Stok berhasil disesuaikan.');
    }
}
