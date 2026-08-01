@extends('layouts.app')
@section('content_title', 'Data Barang')
@section('content')

    <div class="card">
        <div class="p-2 d-flex justify-content-between border-bottom">
            <h4 class="h4">Data Barang</h4>
            <div class="d-flex gap-4">
                <div class="me-2">
                    <x-product.form-product />
                </div>

                <a href="{{ url('/export-product') }}" class="btn btn-success">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>
            </div>

        </div>
        <div class="card-body">

            <x-alert :errors="$errors" />

            <table class="table table-bordered table-striped table-sm" id="table2">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>SKU</th>
                        <th>Nama Barang</th>
                        <th>Harga Jual</th>
                        <th>Harga beli</th>
                        <th>Stok</th>
                        <th>Aktif</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->nama_produk }}</td>
                            <td>Rp. {{ number_format($product->harga_jual, 2, ',', '.') }}</td>
                            <td>Rp. {{ number_format($product->harga_beli_pokok, 2, ',', '.') }}</td>
                            <td>{{ number_format($product->stok) }}</td>
                            <td class="text-center">
                                <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }} fw-bold">
                                    {{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <x-product.form-product :id="$product->id" />
                                    <a href="{{ route('master-data.product.destroy', $product->id) }}"
                                        class="btn btn-danger mx-1" data-confirm-delete="true">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

@endsection
