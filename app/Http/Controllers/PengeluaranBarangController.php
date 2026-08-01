<?php

namespace App\Http\Controllers;

use App\Models\ItemPenerimaanBarang;
use App\Models\ItemPengeluaranBarang;
use App\Models\PengeluaranBarang;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class PengeluaranBarangController extends Controller
{
    public function index()
    {
        return view("pengeluaran-barang.index");
    }

    public function store(Request $request)
    {
        if (empty($request->produk)) {
            toast()->error('Tidak ada produk yang dipilih');
            return redirect()->back();
        }

        // Normalisasi nilai uang berformat Rupiah ("Rp. 50.000,00") menjadi angka murni
        if ($request->has('bayar')) {
            $request->merge(['bayar' => $this->parseRupiah($request->bayar)]);
        }

        // Normalisasi harga & sub_total pada item produk
        if ($request->has('produk')) {
            $produkNormalized = collect($request->produk)->map(function ($item) {
                if (isset($item['harga_jual'])) {
                    $item['harga_jual'] = $this->parseRupiah($item['harga_jual']);
                }
                if (isset($item['sub_total'])) {
                    $item['sub_total'] = $this->parseRupiah($item['sub_total']);
                }
                return $item;
            })->toArray();
            $request->merge(['produk' => $produkNormalized]);
        }

        $request->validate([
            'produk' => 'required|array|min:1',
            'bayar' => 'required|numeric|min:1',
        ], [
            'produk.required' => 'Produk harus dipilih',
            'bayar.required' => 'Jumlah bayar harus diisi',
            'bayar.numeric' => 'Bayar harus berupa angka',
            'bayar.min' => 'Bayar minimal 1',
        ]);

        $produk = collect($request->produk);

        // Gabungkan qty per produk (antisipasi duplikat) & validasi stok
        $qtyPerProduk = $produk->groupBy('produk_id')->map(function ($items) {
            return $items->sum(function ($item) {
                return intval($item['qty'] ?? 0);
            });
        });

        foreach ($qtyPerProduk as $produkId => $totalQty) {
            $product = Product::find($produkId);

            if (!$product) {
                toast()->error('Produk tidak ditemukan');
                return redirect()->back();
            }

            // Quantity minimal 1
            if ($totalQty < 1) {
                toast()->error('Quantity tidak boleh kurang dari 1');
                return redirect()->back();
            }

            // Stok tidak boleh minus
            if ($totalQty > $product->stok) {
                toast()->error('Stok ' . $product->nama_produk . ' tidak mencukupi');
                return redirect()->back();
            }
        }

        $bayar = $request->bayar;
        $total = $produk->sum('sub_total');
        $kembalian = intval($bayar) - intval($total);

        if ($bayar < $total) {
            toast()->error('Pembayaran Kurang');
            return redirect()->back()->withInput([
                'produk' => $produk,
                'bayar' => $bayar,
                'total' => $total,
                'kembalian' => $kembalian,
            ]);
        }

        $data = PengeluaranBarang::create([
            'nomor_pengeluaran' => PengeluaranBarang::nomorPengeluaran(),
            'nama_petugas' => Auth::user()->name,
            'total_harga' => $total,
            'bayar' => $bayar,
            'kembalian' => $kembalian,
        ]);

        foreach ($produk as $key => $item) {
            ItemPengeluaranBarang::create([
                'nomor_pengeluaran' => $data->nomor_pengeluaran,
                'nama_produk' => $item['nama_produk'],
                'qty' => $item['qty'],
                'harga' => $item['harga_jual'],
                'sub_total' => $item['sub_total'],
            ]);

            // Kurangi stok, pastikan tidak pernah minus (minimal 0)
            Product::where('id', $item['produk_id'])
                ->where('stok', '>=', intval($item['qty']))
                ->decrement('stok', intval($item['qty']));
        }

        toast()->success('Transaksi Tersimpan');
        return redirect()->route('pengeluaran-barang.index');
    }

    public function laporan()
    {
        $data = PengeluaranBarang::orderBy('created_at', 'desc')->get()->map(function ($item) {
            $item->tanggal_transaksi = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l, d F Y');
            return $item;
        });

        return view('pengeluaran-barang.laporan', compact('data'));
    }

    public function detailLaporan(String $nomor_pengeluaran)
    {
        $data = PengeluaranBarang::with('items')->where('nomor_pengeluaran', $nomor_pengeluaran)->first();
        $data->total_harga = $data->items->sum('sub_total');
        $data->tanggal_transaksi = Carbon::parse($data->created_at)->locale('id')->translatedFormat('l, d F Y');
        return view('pengeluaran-barang.detail', compact('data'));
    }
}
