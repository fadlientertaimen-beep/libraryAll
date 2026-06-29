<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Perpus Keren Nih Bouss</title>
</head>

<body class="bg-animated">

    <div class="navbar navbar-expand-lg navbar-light bg-primary shadow-sm mb-4">
        <div class="card-body text-center py-5 bg-primary text-white rounded">
            <h1 class="fw-bold mb-2">Perpustakaan Madani</h1>
            <p class="mb-0 opacity-75">Selamat Datang <span
                    class="fw-bold text-uppercase">{{ Auth::user()->username }}!</span> di Perpustakaan Madani</p>
        </div>
    </div>

    <div class="container">

        <!-- Header -->

        <!-- Action Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-5">
                        <label for="searchKey" class="form-label fw-semibold">
                            Cari Buku
                        </label>

                        <input type="text" id="searchKey" class="form-control form-control-lg"
                            placeholder="Masukkan ID atau Judul Buku">
                    </div>

                    <div class="col-lg-4">
                        <div class="d-grid gap-2 d-md-flex">

                            <button type="button" id="cari" class="btn btn-success btn-lg px-4 flex-fill"
                                onclick="caripustaka();">

                                <i class="fa-solid fa-magnifying-glass"></i>
                                Cari
                            </button>

                            <button type="button" id="lihat" class="btn btn-outline-light btn-lg flex-fill"
                                onclick="lihatPustakaAll();">

                                <i class="fa-solid fa-border-all"></i>
                                Lihat Semua
                            </button>

                        </div>
                    </div>

                    <div class="col-lg-3">
                        <form action="/logout" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold mt-2">

                                <i class="fa-solid fa-door-open"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.5px;">
                    <i class="fa-solid fa-book text-primary me-2"></i> Data Buku Perpustakaan
                </h5>
                @if (Auth::user()->status == 'admin')
                    <button type="button" id="isi"
                        class="btn btn-primary px-4 fw-bold shadow-sm d-flex align-items-center gap-2"
                        data-bs-toggle="modal" data-bs-target="#ModalInsert" style="border-radius: 8px;">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Buku
                    </button>
                @endif
            </div>

            <div class="card-body px-4 pb-4">
                <div id="tabel" class="table-responsive"></div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-5" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.5px;">
                    <i class="fa-solid fa-video text-danger me-2"></i> Data Video Perpustakaan
                </h5>
                @if (Auth::user()->status == 'admin')
                    <button type="button" id="isi"
                        class="btn btn-primary px-4 fw-bold shadow-sm d-flex align-items-center gap-2"
                        data-bs-toggle="modal" data-bs-target="#ModalInsertVideo" style="border-radius: 8px;">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Video
                    </button>
                @endif
            </div>

            <div class="card-body px-4 pb-4">
                <div id="tabelVideo" class="table-responsive"></div>
            </div>
        </div>

    </div>

    {{-- Sertakan modal untuk tambah buku --}}
    @include('modalBuku')

    {{-- Sertakan modal untuk tambah video --}}
    @include('modalVideo')


    <!-- Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>


    <script type="text/javascript">
        function lihatPustakaAll() {
            $('#tabel').empty();
            $('#tabelVideo').empty();

            $.ajax({
                type: "GET",
                url: "/tabel",
                success: function(data) {
                    $('#tabel').html(data);
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Buku Error: ", error);
                    $('#tabel').html(`
                <div class="alert alert-danger mb-0">
                    Gagal memuat data tabel buku.
                </div>
            `);
                }
            });

            // AJAX untuk memuat Data Tabel Video
            $.ajax({
                type: "GET",
                url: "/tabelVideo",
                success: function(data) {
                    $('#tabelVideo').html(data);
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Video Error: ", error);
                    $('#tabelVideo').html(`
                <div class="alert alert-danger mb-0">
                    Gagal memuat data tabel video.
                </div>
            `);
                }
            });
        }

        function caripustaka() {

            var keyword = $('#searchKey').val();

            if (!keyword || keyword.trim() === "") {

                alert("Masukkan kata kunci pencarian terlebih dahulu!");

                return;
            }

            $.ajax({
                type: "GET",
                url: "/searchBuku",
                data: {
                    search: keyword
                },

                success: function(data) {

                    $('#tabel').html(data);

                },

                error: function() {

                    alert("Gagal melakukan pencarian.");

                }
            });
        }

        // Panggil function untuk load data saat halaman pertama kali dibuka
        $(document).ready(function() {
            lihatPustakaAll();
        });
    </script>

</body>

</html>
