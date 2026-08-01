<?php

namespace App\Http\Controllers;

use App\Models\ItemPengeluaranBarang;
use App\Models\PengeluaranBarang;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $totalUsers = User::count();
        $totalProduk = Product::count();

        $totalOrder = PengeluaranBarang::whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->count();

        $totalPendapatan = PengeluaranBarang::whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->sum('total_harga');

        $totalPendapatan = "Rp." . number_format($totalPendapatan, 2, ',', '.');

        $latestOrder = PengeluaranBarang::latest()->take(5)->get()->map(function ($item) {
            $item->tanggal_transaksi = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l, d-m-Y');
            return $item;
        });

        $produkTerlaris = ItemPengeluaranBarang::select('nama_produk')
            ->selectRaw('SUM(qty) as total_terjual')
            ->whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->groupBy('nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();


        // Produk dengan stok habis
        $stokHabis = Product::where('stok', 0)->get();

        // Produk dengan stok menipis, contoh < 5
        $stokMenipis = Product::where('stok', '<', 5)
            ->where('stok', '>', 0)
            ->get();

        return view(
            'dashboard.index',
            compact(
                'totalUsers',
                'totalProduk',
                'totalOrder',
                'totalPendapatan',
                'latestOrder',
                'produkTerlaris',
                'stokHabis',
                'stokMenipis'
            )
        );
    }
}
