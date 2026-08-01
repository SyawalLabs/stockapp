    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>StockApp</title>

        <!-- Google Font: Source Sans Pro -->
        <link rel="stylesheet"
            href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <!-- Font Awesome Icons -->
        <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/fontawesome-free/css/all.min.css">
        <!-- Theme style -->
        <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">

        @vite('resources/js/app.js')

        <!-- DataTables -->
        <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet"
            href="{{ asset('adminlte') }}/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
        <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    </head>

    <body class="hold-transition sidebar-mini">
        @include('sweetalert::alert')
        <div class="wrapper">

            <!-- Navbar -->
            <nav class="main-header navbar navbar-expand navbar-dark navbar-light text-light">
                <!-- Left navbar links -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                                class="fas fa-bars"></i></a>
                    </li>
                    <li class="nav-item d-none d-sm-inline-block">
                        <a href="/dashboard" class="nav-link">Home</a>
                    </li>
                </ul>

                <!-- Right navbar links -->
                <ul class="navbar-nav ml-auto">
                    <div class="dropdown">
                        <button class="btn dropdown-toggle text-white" type="button" data-toggle="dropdown"
                            aria-expanded="false">
                            {{ ucwords(Auth()->user()->name) }}
                        </button>
                        <div class="dropdown-menu">
                            <!-- Button trigger modal -->
                            <button type="button" class="btn" data-toggle="modal" data-target="#formGantiPassword">
                                Ganti Password
                            </button>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn text-danger">Logout</button>
                            </form>
                        </div>
                    </div>
                </ul>
            </nav>
            <!-- /.navbar -->

            <x-user.form-ganti-password />

            <!-- Main Sidebar Container -->
            <x-admin.aside />

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- Content Header (Page header) -->
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1 class="m-0">@yield('content_title')</h1>
                            </div><!-- /.col -->
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
                                    <li class="breadcrumb-item active">@yield('content_title')</li>
                                </ol>
                            </div><!-- /.col -->
                        </div><!-- /.row -->
                    </div><!-- /.container-fluid -->
                </div>
                <!-- /.content-header -->

                <!-- Main content -->
                <div class="content">
                    <div class="container-fluid">
                        @yield('content')
                    </div><!-- /.container-fluid -->
                </div>
                <!-- /.content -->
            </div>
            <!-- /.content-wrapper -->

            <!-- /.control-sidebar -->

            <!-- Main Footer -->
            <footer class="main-footer">
                <!-- To the right -->
                <div class="float-right d-none d-sm-inline">

                </div>
                <!-- Default to the left -->
                <strong>Copyright &copy; {{ date('Y') }} <a
                        href="https://syawallabs.my.id">syawallabs.id</a>.</strong>
                All rights
                reserved.
            </footer>
        </div>
        <!-- ./wrapper -->

        <!-- REQUIRED SCRIPTS -->

        <!-- jQuery -->
        <script src="{{ asset('adminlte') }}/plugins/jquery/jquery.min.js"></script>

        <!-- InputMask -->
        <script src="{{ asset('adminlte') }}/plugins/inputmask/jquery.inputmask.min.js"></script>

        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css"
            integrity="sha512-kq3FES+RuuGoBW3a9R2ELYKRywUEQv0wvPTItv3DSGqjpbNtGWVdvT8qwdKkqvPzT93jp8tSF4+oN4IeTEIlQA=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- Bootstrap 4 -->
        <script src="{{ asset('adminlte') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- AdminLTE App -->
        <script src="{{ asset('adminlte') }}/dist/js/adminlte.min.js"></script>
        <!-- DataTables  & Plugins -->
        <script src="{{ asset('adminlte') }}/plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="{{ asset('adminlte') }}/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
        <script src="{{ asset('adminlte') }}/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
        <script src="{{ asset('adminlte') }}/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
        <script src="{{ asset('adminlte') }}/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
        <script src="{{ asset('adminlte') }}/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
        <script src="{{ asset('adminlte') }}/plugins/jszip/jszip.min.js"></script>
        <script src="{{ asset('adminlte') }}/plugins/pdfmake/pdfmake.min.js"></script>
        <script src="{{ asset('adminlte') }}/plugins/pdfmake/vfs_fonts.js"></script>
        <script src="{{ asset('adminlte') }}/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
        <script src="{{ asset('adminlte') }}/plugins/datatables-buttons/js/buttons.print.min.js"></script>
        <script src="{{ asset('adminlte') }}/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
        <script>
            $(function() {
                $("#table1").DataTable({
                    "responsive": true,
                    "lengthChange": true,
                    "autoWidth": false,
                    "buttons": ["print"]
                }).buttons().container().appendTo('#table1_wrapper .col-md-6:eq(0)');
                $('#table2').DataTable({
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": false,
                    "info": true,
                    "autoWidth": false,
                    "responsive": true,
                });
            });
        </script>

        <script>
            // ========== Helper Format Rupiah (Global) ==========

            // Format angka menjadi tampilan uang: 1000000 -> "1.000.000,00"
            function formatRupiah(angka) {
                return Number(angka || 0).toLocaleString('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            // Ubah teks berformat uang menjadi angka murni: "Rp. 1.000.000,00" -> 1000000
            function parseRupiah(teks) {
                if (teks === null || teks === undefined || teks === '') return 0;
                var bersih = String(teks).replace(/[^\d,-]/g, '');
                bersih = bersih.replace(/\./g, ''); // hapus pemisah ribuan
                bersih = bersih.replace(/,/g, '.'); // koma desimal -> titik
                var nilai = parseFloat(bersih);
                return isNaN(nilai) ? 0 : nilai;
            }

            // Konversi elemen input berformat Rupiah menjadi angka murni
            function rupiahToAngka(el) {
                if (!el) return 0;
                var $el = $(el);
                var nilai = parseRupiah($el.val());

                // Fallback: gunakan unmaskedvalue dari plugin Inputmask bila tersedia
                if (nilai === 0 && $el.val() !== '') {
                    try {
                        var unmasked = ($el.inputmask && typeof $el.inputmask === 'function') ?
                            $el.inputmask('unmaskedvalue') : '';
                        if (unmasked !== null && unmasked !== undefined && unmasked !== '') {
                            nilai = parseRupiah(unmasked);
                        }
                    } catch (e) {}
                }
                return nilai;
            }

            // Terapkan plugin Inputmask (format Rp.) ke sebuah elemen input
            function initRupiahMask(el) {
                $(el).inputmask({
                    alias: 'currency',
                    prefix: 'Rp. ',
                    groupSeparator: '.',
                    radixPoint: ',',
                    digits: 2,
                    digitsOptional: false,
                    autoUnmask: false,
                    removeMaskOnSubmit: false,
                    rightAlign: false,
                    placeholder: '0'
                });
            }
        </script>

        <script>
            $(function() {
                try {
                    $('.rupiah-input').each(function() {
                        initRupiahMask(this);
                        $(this).data('rupiah-initialized', true);

                        // Jika input sudah berisi angka murni (mis. saat edit),
                        // set sebagai angka agar plugin memformatnya menjadi "Rp. x.xxx,00".
                        // JANGAN set string "Rp. ..." langsung, karena plugin bisa
                        // menduplikasi prefix.
                        var nilaiAwal = $(this).val();
                        if (nilaiAwal !== '' && !isNaN(parseFloat(nilaiAwal)) && !/[,.]/.test(nilaiAwal)) {
                            $(this).val(parseFloat(nilaiAwal));
                        }
                    });
                } catch (e) {
                    console.error('Gagal inisialisasi mask Rupiah:', e);
                }
            });
        </script>

        <script>
            // Saat form dikirim, ubah semua nilai .rupiah-input menjadi angka murni
            // agar validasi numeric di server tetap berjalan tanpa error.
            // PENTING: JANGAN mengubah .val() langsung pada input yang memakai
            // plugin Inputmask, karena plugin akan memformat ulang nilainya
            // kembali menjadi "Rp. ...". Gunakan hidden input sebagai gantinya.
            // Handler ini berada di blok terpisah agar tetap aktif meskipun
            // inisialisasi mask di blok sebelumnya mengalami kendala.
            $(document).on('submit', 'form', function() {
                var $form = $(this);

                // Bersihkan hidden input dari percobaan submit sebelumnya
                $form.find('input.rupiah-hidden').remove();

                $form.find('.rupiah-input').each(function() {
                    var $input = $(this);
                    var name = $input.attr('name');
                    if (!name) return; // abaikan input tanpa name (mis. #harga_beli)

                    var angkaMurni = rupiahToAngka(this);

                    // Lepaskan name dari input berformat agar nilainya tidak ikut terkirim
                    $input.removeAttr('name');

                    // Kirim nilai angka murni lewat hidden input
                    $form.append($('<input>', {
                        type: 'hidden',
                        name: name,
                        value: angkaMurni,
                        'class': 'rupiah-hidden'
                    }));
                });
            });
        </script>
        @stack('script')
    </body>

    </html>
