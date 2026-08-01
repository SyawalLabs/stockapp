# TODO - Format Rupiah (Rp. xxx,00) di Seluruh Aplikasi

## Tujuan
Semua input & tampilan nominal uang menampilkan format `Rp. 1.000.000,00`, sementara nilai yang disimpan ke database tetap angka murni (tidak merusak validasi & perhitungan).

## Langkah
- [x] 1. Muat plugin Inputmask + helper format/parse Rupiah di `resources/views/layouts/app.blade.php`
- [x] 2. Barang Masuk (`resources/views/penerimaan-barang/index.blade.php`):
       - Input Harga Beli diformat Rp
       - Tabel Harga Beli & Sub Total tampil `Rp. x.xxx,00`
       - Hidden input tetap angka murni
- [x] 3. Barang Keluar (`resources/views/pengeluaran-barang/index.blade.php`):
       - Input Bayar diformat Rp
       - Total, Kembalian, Harga Jual tampil format Rp
       - Tabel Sub Total tampil `Rp. x.xxx,00`
       - Hidden input & nilai bayar yang dikirim tetap angka murni
- [x] 4. Laporan Pengeluaran Barang (`pengeluaran-barang/detail.blade.php` & `pengeluaran-barang/laporan.blade.php`) → `number_format(..., 2, ',', '.')`
- [x] 5. Laporan Penerimaan Barang Detail (`laporan/penerimaan-barang/detail.blade.php`) → `number_format(..., 2, ',', '.')`
- [x] 6. Master Data Produk:
       - `resources/views/product/index.blade.php` (daftar harga + script inputmask)
       - `resources/views/components/product/form-product.blade.php` (input Harga Jual & Harga Beli Pokok)
- [x] 7. Dashboard:
       - `app/Http/Controllers/DashboardController.php` (Total Pendapatan)
       - `resources/views/dashboard/index.blade.php` (Total Harga transaksi terakhir)

## Pengaman Server (Anti Error Validasi)
- [x] Helper `parseRupiah()` di `app/Http/Controllers/Controller.php`
- [x] Normalisasi `bayar`, `harga_jual`, `sub_total` di `PengeluaranBarangController@store`
- [x] Normalisasi `harga_beli`, `sub_total` di `PenerimaanBarangController@store`
- [x] Normalisasi `harga_jual`, `harga_beli_pokok` di `ProductController@store`

## Perbaikan Bug Stok & Quantity
- [x] Perbaiki perbandingan qty vs stok di Barang Keluar (dulu string "2" > "11" = true, sehingga 2-9 ditolak tapi 10 bisa) → sekarang `parseInt()` numerik
- [x] Quantity minimal 1 di Barang Keluar (klien & server)
- [x] Quantity minimal 1 di Barang Masuk (klien & server)
- [x] Validasi total qty gabungan saat produk yang sama ditambahkan berulang di Barang Keluar
- [x] Validasi stok per produk di server `PengeluaranBarangController@store` (stok tidak boleh minus)
- [x] Pengurangan stok dengan klausa `where('stok', '>=', qty)` agar stok tidak pernah minus (minimal 0)
</content>

