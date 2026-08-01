@extends('layouts.app')
@section('content_title', 'Pengeluaran Barang / Transaksi')
@section('content')
    <div class="card">
        <x-alert :errors="$errors" />
        <form action="{{ route('pengeluaran-barang.store') }}" method="POST" id="form-pengeluaran-barang">
            @csrf
            <div class="" id="data-hidden"></div>
            <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                <h4 class="h5">Pengeluaran Barang / Transaksi</h4>
            </div>
            <div class="card-body">
                <div class="d-flex">
                    {{-- Produk --}}
                    <div class="w-100">
                        <label for="">Produk</label>
                        <select name="select2" id="select2" class="form-control"></select>
                    </div>

                    {{-- Stok tersedia --}}
                    <div>
                        <label for="">Stok Tersedia</label>
                        <input type="number" id="current_stok" class="form-control mx-1" style="width: 100px" readonly>
                    </div>

                    {{-- Harga --}}
                    <div>
                        <label for="">Harga</label>
                        <input type="text" id="harga_jual" class="form-control mx-1" style="width: 150px" readonly
                            placeholder="Rp. 0,00">
                    </div>

                    {{-- Quantity --}}
                    <div>
                        <label for="">Quantity</label>
                        <input type="number" id="qty" class="form-control mx-1" style="width: 100px" min="1">
                    </div>

                    {{--  --}}
                    <div style="padding-top: 32px">
                        <button type="button" class="btn btn-dark" id="btn-add">Tambahkan</button>
                    </div>
                </div>
            </div>
    </div>

    <div class="row">
        <div class="col-9">
            <div class="card">
                <div class="card-body">
                    <table class="table table-sm table-striped table-bordered" id="table-produk">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Quantity</th>
                                <th>Harga</th>
                                <th>Sub Total</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card">
                <div class="card-body">
                    <div class="">
                        <label for="">Total</label>
                        <input type="text" id="total" class="form-control" readonly placeholder="Rp. 0,00">
                    </div>
                    <div class="">
                        <label for="">Kembalian</label>
                        <input type="text" id="kembalian" class="form-control" readonly placeholder="Rp. 0,00">
                    </div>
                    <div class="">
                        <label for="">Jumlah Bayar</label>
                        <input type="text" name="bayar" id="bayar" class="form-control rupiah-input"
                            placeholder="Rp. 0,00">
                    </div>
                    {{-- Tombol Simpan --}}
                    <div>
                        <button type="submit" class="btn btn-primary w-100 mt-2">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
@endsection
@push('script')
    <script>
        $(document).ready(function() {
            let selectedProduk = {};

            function hitungTotal() {
                let total = 0

                $("#table-produk tbody tr").each(function() {
                    const subTotal = parseRupiah($(this).find('td:eq(3)').text()) || 0;
                    total += subTotal;
                });

                $("#total").val("Rp. " + formatRupiah(total));
            }

            $("#select2").select2({
                theme: 'bootstrap',
                placeholder: 'Cari Produk...',
                ajax: {
                    url: "{{ route('get-data.produk') }}",
                    dataType: 'json',
                    delay: 250,
                    data: (params) => {
                        return {
                            search: params.term
                        }
                    },
                    processResults: (data) => {
                        data.forEach(item => {
                            selectedProduk[item.id] = item;
                        });
                        return {
                            results: data.map((item) => {
                                return {
                                    id: item.id,
                                    text: item.nama_produk
                                };
                            })
                        }
                    },
                    cache: true
                },
                minimumInputLength: 3
            });

            $("#select2").on("change", function(e) {
                let id = $(this).val();
                $.ajax({
                    type: "GET",
                    url: "{{ route('get-data.cek-stok') }}",
                    data: {
                        id: id
                    },
                    dataType: "json",
                    success: function(response) {
                        $("#current_stok").val(response);
                    }
                });
                $.ajax({
                    type: "GET",
                    url: "{{ route('get-data.cek-harga') }}",
                    data: {
                        id: id
                    },
                    dataType: "json",
                    success: function(response) {
                        $("#harga_jual").val("Rp. " + formatRupiah(response));
                    }
                });
            });

            $("#btn-add").on("click", function() {
                const selectedId = $("#select2").val();
                // PENTING: .val() mengembalikan string. Gunakan parseInt() agar
                // perbandingan qty vs stok benar secara numerik (bukan string).
                const qty = parseInt($("#qty").val()) || 0;
                const currentStok = parseInt($("#current_stok").val()) || 0;
                const hargaJual = parseRupiah($("#harga_jual").val());
                const subTotal = qty * hargaJual;

                if (!selectedId || !qty) {
                    alert('Harap pilih produk dan tentukan jumlahnya');
                    return;
                }

                // Quantity minimal 1
                if (qty < 1) {
                    alert('Quantity tidak boleh kurang dari 1');
                    return;
                }

                if (qty > currentStok) {
                    alert('Jumlah barang tidak tersedia');
                    return;
                }

                const produk = selectedProduk[selectedId];
                let exist = false;

                $('#table-produk tbody tr').each(function() {
                    const rowProduk = $(this).find("td:first").text();
                    if (rowProduk === produk.nama_produk) {
                        let currentQty = parseInt($(this).find("td:eq(1)").text());
                        let newQty = currentQty + qty;

                        // Validasi total qty gabungan terhadap stok tersedia
                        if (newQty > currentStok) {
                            alert('Jumlah barang tidak tersedia');
                            return false;
                        }

                        $(this).find("td:eq(1)").text(newQty);
                        let currentSubTotal = parseRupiah($(this).find("td:eq(3)").text());
                        $(this).find("td:eq(3)").text("Rp. " + formatRupiah(currentSubTotal +
                            subTotal));
                        exist = true;
                        return false;
                    }
                });

                if (!exist) {
                    const row = `
                <tr data-id="${produk.id}">
                    <td>${produk.nama_produk}</td>
                    <td>${qty}</td>
                    <td>Rp. ${formatRupiah(hargaJual)}</td>
                    <td>Rp. ${formatRupiah(subTotal)}</td>
                    <td>
                        <button class="btn btn-danger btn-sm btn-remove">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
                    $("#table-produk tbody").append(row);
                }

                $("#select2").val(null).trigger("change");
                $("#qty").val(null);
                $("#current_stok").val(null);
                $("#harga_jual").val(null);
                hitungTotal();
            });

            $("#table-produk").on("click", ".btn-remove", function() {
                $(this).closest("tr").remove();
                hitungTotal();
            });

            $("#form-pengeluaran-barang").on("submit", function() {
                $("#data-hidden").html("");

                $("#table-produk tbody tr").each(function(index, row) {
                    const namaProduk = $(row).find("td:eq(0)").text();
                    const qty = $(row).find("td:eq(1)").text();
                    const produkId = $(row).data("id");
                    const hargaJual = parseRupiah($(row).find("td:eq(2)").text());
                    const subTotal = parseRupiah($(row).find("td:eq(3)").text());

                    const inputProduk =
                        `<input type="hidden" name="produk[${index}][nama_produk]" value="${namaProduk}" />`;
                    const inputQty =
                        `<input type="hidden" name="produk[${index}][qty]" value="${qty}" />`;
                    const inputProdukId =
                        `<input type="hidden" name="produk[${index}][produk_id]" value="${produkId}" />`;
                    const inputhargaJual =
                        `<input type="hidden" name="produk[${index}][harga_jual]" value="${hargaJual}" />`;
                    const inputSubTotal =
                        `<input type="hidden" name="produk[${index}][sub_total]" value="${subTotal}" />`;

                    $("#data-hidden").append(inputProduk).append(inputQty).append(inputProdukId)
                        .append(inputSubTotal).append(inputhargaJual);
                });

            });

            $("#bayar").on("input", function() {
                const total = parseRupiah($("#total").val()) || 0;
                const bayar = parseRupiah($(this).val()) || 0;
                const kembalian = bayar - total;

                $("#kembalian").val("Rp. " + formatRupiah(kembalian > 0 ? kembalian : 0));
            });

        });
    </script>
@endpush
