@extends('layouts.app')
@section('content_title', 'Laporan Pengeluaran Barang')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Laporan Pengeluaran Barang (Transaksi) #{{ $data->nomor_pengeluaran }}</h4>
        </div>
        <div class="card-body">
            <p class="m-0">Tanggal : <strong>{{ $data->tanggal_transaksi }}</strong></p>
            <p class="m-0">Nama Petugas : <strong>{{ $data->nama_petugas }}</strong></p>
            <p class="m-0">Jumlah Bayar : <strong>Rp. {{ number_format($data->bayar, 2, ',', '.') }}</strong></p>
            <p class="m-0">Kembalian : <strong>Rp. {{ number_format($data->kembalian, 2, ',', '.') }}</strong></p>
            <p class="m-0">Total Harga : <strong>Rp. {{ number_format($data->total_harga, 2, ',', '.') }}</strong></p>
            <table class="table table-sm table-bordered table-striped mt-3">
                <thead>
                    <tr>
                        <th class="text-center" style="width:50px">No</th>
                        <th>Produk</th>
                        <th>Quantity</th>
                        <th>Harga</th>
                        <th>Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data->items as $index => $item)
                        <tr>
                            <td class="text-center" style="width:50px">{{ $index + 1 }}</td>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ number_format($item->qty) }} pcs</td>
                            <td>Rp. {{ number_format($item->harga, 2, ',', '.') }}</td>
                            <td>Rp. {{ number_format($item->sub_total, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="4" class="text-bold text-right">Total Harga </td>
                        <td class="text-bold">Rp.{{ number_format($data->total_harga, 2, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
