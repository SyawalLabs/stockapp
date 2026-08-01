<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        confirmDelete('Hapus Data', 'Apakah anda yakin ingin menghapus data ini?');
        return view('product.index', compact('products'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        // Normalisasi nilai uang berformat Rupiah menjadi angka murni
        if ($request->has('harga_jual')) {
            $request->merge(['harga_jual' => $this->parseRupiah($request->harga_jual)]);
        }
        if ($request->has('harga_beli_pokok')) {
            $request->merge(['harga_beli_pokok' => $this->parseRupiah($request->harga_beli_pokok)]);
        }

        $request->validate(
            [
                'nama_produk'      => 'required|unique:products,nama_produk,' . $id,
                'harga_jual'       => 'required|numeric|min:0',
                'harga_beli_pokok' => 'required|numeric|min:0',
                'kategori_id'      => 'required|exists:kategoris,id',
                'stok'             => 'required|numeric|min:0',
                // 'stok_minimal'     => 'required|numeric|min:0',
            ],
            [
                'nama_produk.required' => 'Nama produk harus diisi',
                'nama_produk.unique'   => 'Nama produk sudah ada',

                'harga_jual.required'   => 'Harga jual harus diisi',
                'harga_jual.numeric'    => 'Harga jual harus berupa angka',
                'harga_jual.min'        => 'Harga jual minimal 0',

                'harga_beli_pokok.required' => 'Harga beli pokok harus diisi',
                'harga_beli_pokok.numeric'  => 'Harga beli pokok harus berupa angka',
                'harga_beli_pokok.min'      => 'Harga beli pokok minimal 0',

                'kategori_id.required' => 'Kategori harus diisi',
                'kategori_id.exists'   => 'Kategori tidak valid',

                'stok.required'        => 'Stok harus diisi',
                'stok.numeric'         => 'Stok harus berupa angka',
            ]
        );

        $newRequest = [
            'nama_produk'      => $request->nama_produk,
            'harga_jual'       => $request->harga_jual,
            'harga_beli_pokok' => $request->harga_beli_pokok,
            'kategori_id'      => $request->kategori_id,
            'stok'             => $request->stok,
            // 'stok_minimal'     => $request->stok_minimal,
            'is_active'        => $request->is_active ? true : false,
        ];

        if (!$id) {
            $newRequest['sku'] = Product::nomorSku();
            Product::create($newRequest);   // buat baru
        } else {
            Product::where('id', $id)->update($newRequest); // update
        }

        toast()->success('Data berhasil disimpan');
        return redirect()->route('master-data.product.index');
    }

    public function destroy(String $id)
    {
        $product = Product::find($id);
        $product->delete();
        toast()->success('Data berhasil dihapus');
        return redirect()->route('master-data.product.index');
    }

    public function getData()
    {
        $search = request()->query('search');
        // Mencari data sesuai query yg di cari oleh user/pengguna
        $query = Product::query();
        $product = $query->where('nama_produk', 'LIKE', '%' . $search . '%')->get();
        return response()->json($product);
    }

    public function cekStok()
    {
        $id = request()->query('id');
        $stok = Product::find($id)->stok;
        return response()->json($stok);
    }

    public function cekHarga()
    {
        $id = request()->query('id');
        $harga = Product::find($id)->harga_jual;
        return response()->json($harga);
    }
}
