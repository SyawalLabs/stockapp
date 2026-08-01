<?php

namespace App\Http\Controllers;

use App\Models\PenerimaanBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ItemPenerimaanBarang;
use App\Models\Product;
use Illuminate\Support\Carbon;

class PenerimaanBarangController extends Controller
{
    public function index()
    {
        return view("penerimaan-barang.index");
    }

    public function store(Request $request)
    {
        // Normalisasi harga_beli & sub_total pada item produk
        if ($request->has('produk')) {
            $produkNormalized = collect($request->produk)->map(function ($item) {
                if (isset($item['harga_beli'])) {
                    $item['harga_beli'] = $this->parseRupiah($item['harga_beli']);
                }
                if (isset($item['sub_total'])) {
                    $item['sub_total'] = $this->parseRupiah($item['sub_total']);
                }
                return $item;
            })->toArray();
            $request->merge(['produk' => $produkNormalized]);
        }

        $request->validate([
            'distributor'   => 'required',
            'nomor_faktur'  => 'required',
            'produk'        => 'required',
        ], [
            'distributor.required'  => 'Distributor harus diisi',
            'nomor_faktur.required' => 'Nomor Faktur harus diisi',
            'produk.required'       => 'Produk harus diisi',
        ]);

        $newData = PenerimaanBarang::create([
            'nomor_penerimaan' => PenerimaanBarang::nomorPenerimaan(),
            'distributor'      => $request->distributor,
            'nomor_faktur'     => $request->nomor_faktur,
            'petugas_penerima' => Auth::user()->name,

        ]);

        $produk = $request->produk;

        // Validasi quantity minimal 1 untuk setiap item
        foreach ($produk as $item) {
            if (intval($item['qty'] ?? 0) < 1) {
                toast()->error('Quantity tidak boleh kurang dari 1');
                return redirect()->back();
            }
        }

        foreach ($produk as $item) {
            ItemPenerimaanBarang::create([
                'nomor_penerimaan' => $newData->nomor_penerimaan,
                'nama_produk'      => $item['nama_produk'],
                'qty'              => $item['qty'],
                'harga_beli'       => $item['harga_beli'],
                'sub_total'        => $item['sub_total'],
            ]);

            Product::where('id', $item['produk_id'])->increment('stok', $item['qty']);
        }

        toast()->success('Data berhasil ditambahkan');
        return redirect()->route('penerimaan-barang.index');
    }

    public function laporan()
    {
        $penerimaanBarang = PenerimaanBarang::orderBy('created_at', 'desc')->get()->map(function ($item) {
            $item->tanggal_penerimaan = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l, d F Y');
            return $item;
        });
        return view('laporan.penerimaan-barang.laporan', compact('penerimaanBarang'));
    }

    public function detailLaporan(string $nomorPenerimaan)
    {
        $data = PenerimaanBarang::with('items')->where('nomor_penerimaan', $nomorPenerimaan)->first();
        $data->tanggal_penerimaan = Carbon::parse($data->created_at)->locale('id')->translatedFormat('l, d F Y');
        $data->total = $data->items->sum('sub_total');
        return view('laporan.penerimaan-barang.detail', compact('data'));
    }
}
