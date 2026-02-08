<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductExport implements FromCollection, WithHeadings
{
    public function headings(): array
    {
        return [
            'SKU',
            'Nama Produk',
            'Harga',
            'Jumlah Barang',
            'Tanggal'
        ];
    }

    public function collection()
    {
        return Product::select('sku', 'nama_produk', 'harga_beli_pokok', 'stok', 'created_at')
            ->get();
    }
}
