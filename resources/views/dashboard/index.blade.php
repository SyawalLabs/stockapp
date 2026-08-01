@extends('layouts.app')
@section('content_title', 'Dashboard StockApp')
@section('content')
    <div class="row">
        <x-dashboard-card type="bg-danger" icon="fas fa-user-circle" label="Total User" value="{{ $totalUsers }}" />
        <x-dashboard-card type="bg-warning" icon="fas fa-tags" label="Total Produk" value="{{ $totalProduk }}" />
        <x-dashboard-card type="bg-success" icon="fas fa-shopping-cart" label="Total Order" value="{{ $totalOrder }}" />
        <x-dashboard-card type="bg-primary" icon="fas fa-coins" label="Total Pendapatan" value="{{ $totalPendapatan }}" />
    </div>

    {{-- Alert Jika Stok Habis --}}
    @if ($stokHabis->count() > 0)
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start p-3 rounded-3 shadow-sm position-relative"
            role="alert" style="background:#ffc0c0; border-left:6px solid #d9534f;">

            {{-- Icon Besar --}}
            <div class="me-3">
                <i class="fas fa-exclamation-circle text-danger" style="font-size: 32px;"></i>
            </div>

            {{-- Isi Alert --}}
            <div class="flex-grow-1">
                <strong class="fs-5 text-danger">Stok Produk Habis!</strong>
                <ul class="mt-2 mb-1 ps-4">
                    @foreach ($stokHabis as $p)
                        <li class="text-dark">{{ $p->nama_produk }} — stok: {{ $p->stok }}</li>
                    @endforeach
                </ul>
            </div>

        </div>
    @endif



    <div class="row">
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Transaksi Terakhir</h4>
                </div>
                <div class="card-body">
                    <table class="table table-md table-striped">
                        <thead>
                            <tr>
                                <th>Tanggal Transaksi</th>
                                <th>Nomor Transaksi</th>
                                <th>Jumlah Item</th>
                                <th>Total Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestOrder as $item)
                                <tr>
                                    <td>{{ $item->tanggal_transaksi }}</td>
                                    <td>{{ $item->nomor_pengeluaran }}</td>
                                    <td>{{ $item->items->count() }} <small>Item</small></td>
                                    <td>Rp. {{ number_format($item->total_harga, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    Menampilkan 5 data transaksi terakhir
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Produk Terlaris</h4>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Terjual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produkTerlaris as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->nama_produk }}</td>
                                    <td>{{ $item->total_terjual }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">

                </div>
            </div>
        </div>
    </div>
@endsection
