<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Edit Data Video</title>
</head>

<body>
    <div class="container mt-5 mb-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Edit Data Video Offline</h4>
            </div>
            <div class="card-body p-4">

                <form action="/simpanEditVideo/{{ $video->idVideo }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="mb-3">
                        <label for="video" class="form-label fw-bold">Video</label>
                        <video controls class="w-100">
                            <source src="{{ asset('storage/' . $video->fileVideo) }}" type="video/mp4">
                                Your browser does not support the video tag.
                        </video>
                    </div>

                    <div class="mb-3">
                        <label for="idvideo" class="form-label fw-bold">Id Video</label>
                        <input type="text" class="form-control" id="idvideo" name="idvideo"
                               value="{{ old('idvideo', $video->idVideo) }}">
                    </div>

                    <div class="mb-3">
                        <label for="namaVideo" class="form-label fw-bold">Judul Video</label>
                        <input type="text" class="form-control" id="namaVideo" name="namaVideo"
                               value="{{ old('namaVideo', $video->namaVideo) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="namaKreator" class="form-label fw-bold">Nama Kreator</label>
                        <input type="text" class="form-control" id="namaKreator" name="namaKreator"
                               value="{{ old('namaKreator', $video->namaKreator) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $video->deskripsi) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="fileVideo" class="form-label fw-bold">Ganti File Video (Kosongkan jika tidak ingin diubah)</label>
                        <input type="file" id="fileVideo" name="fileVideo" class="form-control" accept="video/*">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-success text-white">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>

</html>
\
