<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'no_transaksi',
        'tanggal_transaksi',
        'user_id',
        'total_harga',
        'bayar',
        'kembalian',
        'nama_pelanggan',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'total_harga' => 'decimal:2',
        'bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public static function generateNoTransaksi(): string
    {
        $today = now()->format('Ymd');
        $lastTransaksi = self::whereDate('tanggal_transaksi', today())->orderBy('id', 'desc')->first();
        $lastNumber = $lastTransaksi ? intval(substr($lastTransaksi->no_transaksi, -4)) : 0;
        return 'TRX' . $today . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    }
}
