<!-- Modal Insert Buku -->
<div class="modal fade" id="ModalInsert" tabindex="-1" aria-labelledby="ModalInsertLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
            <form id="formdata" method="POST" action="/simpanBuku" enctype="multipart/form-data">
                {{ csrf_field() }}
                <!-- Header -->
                <div class="modal-header bg-gradient-primary border-0 p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-1" id="ModalInsertLabel">
                            <i class="fa-solid fa-book-open me-2"></i>Tambah Buku Baru
                        </h5>
                        <small class="text-white opacity-75">
                            <i class="fa-solid fa-pencil me-1"></i>Lengkapi data buku dengan benar
                        </small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-4" style="background-color: #f8f9ff;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="idbuku_input" class="form-label fw-semibold text-dark">
                                <i class="fa-solid fa-hashtag text-primary me-2"></i>ID Buku
                            </label>
                            <input type="text" id="idbuku_input" name="idBuku" class="form-control form-control-lg border-2" required placeholder="Masukkan ID Buku" style="border-color: #e0e0e0; border-radius: 10px;">
                        </div>

                        <div class="col-md-6">
                            <label for="NamaBuku" class="form-label fw-semibold text-dark">
                                <i class="fa-solid fa-heading text-primary me-2"></i>Judul Buku
                            </label>
                            <input type="text" id="NamaBuku" name="NamaBuku" class="form-control form-control-lg border-2" required placeholder="Masukkan Judul Buku" style="border-color: #e0e0e0; border-radius: 10px;">
                        </div>

                        <div class="col-md-6">
                            <label for="NamaPengarang" class="form-label fw-semibold text-dark">
                                <i class="fa-solid fa-user-pen text-primary me-2"></i>Nama Pengarang
                            </label>
                            <input type="text" id="NamaPengarang" name="NamaPengarang" class="form-control form-control-lg border-2" required placeholder="Masukkan Nama Pengarang" style="border-color: #e0e0e0; border-radius: 10px;">
                        </div>

                        <div class="col-md-6">
                            <label for="qty" class="form-label fw-semibold text-dark">
                                <i class="fa-solid fa-box text-primary me-2"></i>Jumlah Buku
                            </label>
                            <input type="number" id="qty" name="qty" min="1" max="100" class="form-control form-control-lg border-2" required placeholder="Masukkan Jumlah" style="border-color: #e0e0e0; border-radius: 10px;">
                        </div>

                        <div class="col-md-6">
                            <label for="Kategori" class="form-label fw-semibold text-dark">
                                <i class="fa-solid fa-tag text-primary me-2"></i>Kategori Buku
                            </label>
                            <select name="Kategori" id="Kategori" class="form-select form-select-lg border-2" required style="border-color: #e0e0e0; border-radius: 10px;">
                                <option value="" selected disabled>Pilih Kategori</option>
                                <option value="Keislaman">Keislaman</option>
                                <option value="Fiksi">Fiksi</option>
                                <option value="Saintek">Saintek</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="Cover" class="form-label fw-semibold text-dark">
                                <i class="fa-solid fa-image text-primary me-2"></i>Upload Cover
                            </label>
                            <input type="file" id="Cover" name="Cover" class="form-control form-control-lg border-2" accept="image/*" style="border-color: #e0e0e0; border-radius: 10px;">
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
                <div class="modal-footer border-0 p-4" style="background-color: #f8f9ff;">
                    <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-semibold" data-bs-dismiss="modal" style="border-radius: 10px; border-width: 2px;">
                        <i class="fa-solid fa-xmark me-1"></i>Batal
                    </button>
                    <input type="submit" class="btn btn-primary px-4 py-2 fw-bold" value="Simpan Data" id="submit" style="border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                </div>
            </form>
        </div>
    </div>
</div>
