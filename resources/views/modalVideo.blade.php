<!-- Modal Insert Video -->
<div class="modal fade" id="ModalInsertVideo" tabindex="-1" aria-labelledby="ModalInsertLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
            <form id="formVideo" method="POST" action="/simpanVideo" enctype="multipart/form-data">
                {{ csrf_field() }}
                <!-- Header -->
                <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-1" id="ModalInsertLabel">
                            <i class="fa-solid fa-video me-2"></i>Tambah Video Baru
                        </h5>
                        <small class="text-white opacity-75">
                            <i class="fa-solid fa-pencil me-1"></i>Lengkapi data Video dengan benar
                        </small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-4" style="background-color: #fff5f7;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="idVideo" class="form-label fw-semibold text-dark">
                                <i class="fa-solid fa-hashtag text-danger me-2"></i>ID Video
                            </label>
                            <input type="text" id="idVideo" name="idVideo" class="form-control form-control-lg border-2" required placeholder="Masukkan ID Video" style="border-color: #e0e0e0; border-radius: 10px;">
                        </div>

                        <div class="col-md-6">
                            <label for="namaVideo" class="form-label fw-semibold text-dark">
                                <i class="fa-solid fa-heading text-danger me-2"></i>Judul Video
                            </label>
                            <input type="text" id="namaVideo" name="namaVideo" class="form-control form-control-lg border-2" required placeholder="Masukkan Judul Video" style="border-color: #e0e0e0; border-radius: 10px;">
                        </div>

                        <div class="col-md-6">
                            <label for="namaKreator" class="form-label fw-semibold text-dark">
                                <i class="fa-solid fa-user-tie text-danger me-2"></i>Nama Kreator
                            </label>
                            <input type="text" id="namaKreator" name="namaKreator" class="form-control form-control-lg border-2" required placeholder="Masukkan Nama Kreator" style="border-color: #e0e0e0; border-radius: 10px;">
                        </div>

                        <div class="col-md-6">
                            <label for="fileVideo" class="form-label fw-semibold text-dark">
                                <i class="fa-solid fa-file-video text-danger me-2"></i>Upload Video
                            </label>
                            <input type="file" id="fileVideo" name="fileVideo" class="form-control form-control-lg border-2" required accept="video/*" style="border-color: #e0e0e0; border-radius: 10px;">
                        </div>

                        <div class="col-12">
                            <label for="deskripsi" class="form-label fw-semibold text-dark">
                                <i class="fa-solid fa-note-sticky text-danger me-2"></i>Deskripsi
                            </label>
                            <textarea id="deskripsi" name="deskripsi" class="form-control form-control-lg border-2" required rows="4" placeholder="Masukkan deskripsi video" style="border-color: #e0e0e0; border-radius: 10px;"></textarea>
                        </div>
                    </div>

                    <!-- Error -->
                    @if ($errors->any())
                        <div class="alert alert-danger mt-4 mb-0 border-0" style="border-radius: 10px; background-color: #ffe0e0;">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <!-- Footer -->
                <div class="modal-footer border-0 p-4" style="background-color: #fff5f7;">
                    <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-semibold" data-bs-dismiss="modal" style="border-radius: 10px; border-width: 2px;">
                        <i class="fa-solid fa-xmark me-1"></i>Batal
                    </button>
                    <input type="submit" class="btn btn-danger px-4 py-2 fw-bold" value="Simpan Data" id="submit" style="border-radius: 10px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border: none;">
                </div>
            </form>
        </div>
    </div>
</div>
