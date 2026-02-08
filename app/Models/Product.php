<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'sku',
        'nama_produk',
        'harga_jual',
        'harga_beli_pokok',
        'kategori_id',
        'stok',
        // 'stok_minimal',
        'is_active',
    ];

    // Event "creating" → dipanggil otomatis sebelum insert
    protected static function booted()
    {
        static::creating(function ($product) {
            if (empty($product->sku)) {
                $product->sku = self::nomorSKU();
            }
        });
    }

    public static function nomorSKU()
    {
        $prefix = 'SKU-';
        $maxId = self::max('id') ?? 0; // kalau tabel masih kosong, default 0
        $sku = $prefix . str_pad($maxId + 1, 5, '0', STR_PAD_LEFT);

        return $sku;
    }
}
