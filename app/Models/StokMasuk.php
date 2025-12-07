<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokMasuk extends Model
{
    use HasFactory;

    protected $table = 'stok_masuk';

    protected $fillable = [
        'kode_stok_masuk',
        'barang_id',
        'jumlah',
        'harga_beli',
        'tanggal_masuk',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'harga_beli' => 'decimal:2',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateKode(): string
    {
        $today = now()->format('Ymd');
        $lastStok = self::whereDate('created_at', today())->orderBy('id', 'desc')->first();
        $lastNumber = $lastStok ? intval(substr($lastStok->kode_stok_masuk, -4)) : 0;
        return 'SM' . $today . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    }
}
