<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Document</title>
</head>

<body>
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">Edit Data Buku</h4>
            </div>
            <div class="card-body p-4">
                
                <form action="/simpanEdit/{{ $buku->idBuku }}" method="POST">
                    {{ csrf_field() }}

                    <div class="mb-3">
                        <label for="idbuku" class="form-label fw-bold">Id Buku</label>
                        <input type="text" class="form-control" id="idbuku" name="idbuku" 
                               value="{{ old('idbuku', $buku->idBuku) }}">
                    </div>

                    <div class="mb-3">
                        <label for="NamaBuku" class="form-label fw-bold">Judul Buku</label>
                        <input type="text" class="form-control" id="NamaBuku" name="NamaBuku" 
                               value="{{ old('NamaBuku', $buku->NamaBuku) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="NamaPengarang" class="form-label fw-bold">Nama Pengarang</label>
                        <input type="text" class="form-control" id="NamaPengarang" name="NamaPengarang" 
                               value="{{ old('NamaPengarang', $buku->NamaPengarang) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="qty" class="form-label fw-bold">Qty (Stok)</label>
                        <input type="number" class="form-control" id="qty" name="qty" min="1" max="100" 
                               value="{{ old('qty', $buku->qty) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="Kategori" class="form-label fw-bold">Jenis Buku</label>
                        <select name="Kategori" id="Kategori" class="form-select" required>
                            <option value="">=== Pilih Kategori ===</option>
                            <option value="Keislaman" {{ old('Kategori', $buku->Kategori) == 'Keislaman' ? 'selected' : '' }}>Keislaman</option>
                            <option value="Fiksi" {{ old('Kategori', $buku->Kategori) == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                            <option value="Saintek" {{ old('Kategori', $buku->Kategori) == 'Saintek' ? 'selected' : '' }}>Saintek</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-danger">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>

</html>
