<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'harga_beli',
        'harga_jual',
        'satuan',
        'stok',
        'stok_minimum',
        'foto',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($barang) {
            if (empty($barang->kode_barang)) {
                $barang->kode_barang = self::generateKode();
            }
        });
    }

    public function stokMasuk(): HasMany
    {
        return $this->hasMany(StokMasuk::class);
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function logStok(): HasMany
    {
        return $this->hasMany(LogStok::class);
    }

    public function isStokMenipis(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }

    public function isStokHabis(): bool
    {
        return $this->stok <= 0;
    }

    public static function generateKode(): string
    {
        $lastBarang = self::orderBy('id', 'desc')->first();
        $lastNumber = $lastBarang ? intval(substr($lastBarang->kode_barang, 3)) : 0;
        return 'BRG' . str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
    }
}
