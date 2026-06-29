
    <table class="table table-hover align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th scope="col">Id Video</th>
                <th scope="col">Judul Video</th>
                <th scope="col">Nama Kreator</th>
                <th scope="col">Jumlah Viewer</th>
                <th scope="col">Rating</th>
                <th scope="col">Video</th>
                @if (Auth::user()->status == 'admin')
                    <th scope="col" style="width: 18%;">Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $video)
                @php
                    $rata = $video->jumlahViewer > 0 ? round($video->rating / $video->jumlahViewer, 1) : 0;
                @endphp
                <tr>
                    <td class="text-center fw-bold text-secondary">{{ $video->idVideo }}</td>
                    <td class=" text-center fw-semibold text-dark">{{ $video->namaVideo }}</td>
                    <td class="text-center">{{ $video->namaKreator }}</td>
                    <td class="text-center fw-bold">{{ $video->jumlahViewer }}</td>
                    <td class="text-center fw-bold">{{ $rata }}/5</td>
                    <td class="text-center">
                        @if ($video->fileVideo)
                            <button type="button" class="btn btn-primary btn-sm preview-btn" data-bs-toggle="modal"
                                data-bs-target="#previewModal{{ $video->idVideo }}"
                                style="font-weight: 500; z-index: 99;">
                                <i class="fa-solid fa-play me-1"></i> Preview
                            </button>
                        @else
                            <span class="text-muted small italic">No Video</span>
                        @endif
                    </td>
                    @if (Auth::user()->status == 'admin')
                        <td class="text-center">
                            <div class="d-flex gap-2 justify-content-center">
                                <a href="editVideo/{{ $video->idVideo }}"
                                    class="btn btn-warning btn-sm fw-semibold text-dark px-3">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                </a>

                                <form action="deleteVideo/{{ $video->idVideo }}" method="POST" class="m-0"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus video ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm fw-semibold px-3">
                                        <i class="fa-solid fa-trash-can me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Modal Preview Video -->
    @foreach ($data as $video)
        @if ($video->fileVideo)
            <div class="modal fade" id="previewModal{{ $video->idVideo }}" tabindex="-1"
                aria-labelledby="previewModalLabel{{ $video->idVideo }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="previewModalLabel{{ $video->idVideo }}">
                                {{ $video->namaVideo }} -
                                Preview</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <video controls class="w-50 d-block mx-auto h-auto" style="max-height: 400px;">
                                <source src="{{ asset('storage/' . $video->fileVideo) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                            <div class="description">
                                <h5 class="mt-3">{{ $video->namaVideo ?? 'Tidak ada judul tersedia.' }} -
                                    {{ $video->namaKreator ?? 'Tidak ada kreator tersedia.' }}</h5>
                            </div>
                            <div class="description">
                                <p>{{ $video->deskripsi ?? 'Tidak ada deskripsi tersedia.' }}</p>
                            </div>
                            @if (auth()->check() && auth()->user()->status == 'user')
                                <form action="/kirimVideo/{{ $video->idVideo }}" method="POST" class="formRatingVideo"
                                    data-id="{{ $video->idVideo }}">
                                    @csrf

                                    <label for="rating">Berikan Rating</label>

                                    <div class="rating">
                                        <input value="5" name="rating_{{ $video->idVideo }}"
                                            id="star5_{{ $video->idVideo }}" type="radio">
                                        <label for="star5_{{ $video->idVideo }}"></label>

                                        <input value="4" name="rating_{{ $video->idVideo }}"
                                            id="star4_{{ $video->idVideo }}" type="radio">
                                        <label for="star4_{{ $video->idVideo }}"></label>

                                        <input value="3" name="rating_{{ $video->idVideo }}"
                                            id="star3_{{ $video->idVideo }}" type="radio">
                                        <label for="star3_{{ $video->idVideo }}"></label>

                                        <input value="2" name="rating_{{ $video->idVideo }}"
                                            id="star2_{{ $video->idVideo }}" type="radio">
                                        <label for="star2_{{ $video->idVideo }}"></label>

                                        <input value="1" name="rating_{{ $video->idVideo }}"
                                            id="star1_{{ $video->idVideo }}" type="radio">
                                        <label for="star1_{{ $video->idVideo }}"></label>
                                    </div>

                                    <div class="viewer-count mt-3">
                                        <i class="fa-solid fa-eye me-1"></i>
                                        <span id="viewer-{{ $video->idVideo }}">{{ $video->jumlahViewer }}</span>
                                        viewers
                                    </div>

                                    <button type="submit" class="btn btn-primary mt-3">
                                        <i class="fa-solid fa-thumbs-up me-1"></i> Kirim Rating
                                    </button>
                                </form>
                            @elseif(auth()->user()->status == 'admin')
                                <div>
                                    <label>Rating Saat Ini {{ $rata }}/5</label>
                                    <div class="rating">
                                        <input value="5" type="radio" disabled
                                            {{ round($video->rating) == 5 ? 'checked' : '' }}>
                                        <label></label>
                                        <input value="4" type="radio" disabled
                                            {{ round($video->rating) == 4 ? 'checked' : '' }}>
                                        <label></label>
                                        <input value="3" type="radio" disabled
                                            {{ round($video->rating) == 3 ? 'checked' : '' }}>
                                        <label></label>
                                        <input value="2" type="radio" disabled
                                            {{ round($video->rating) == 2 ? 'checked' : '' }}>
                                        <label></label>
                                        <input value="1" type="radio" disabled
                                            {{ round($video->rating) == 1 ? 'checked' : '' }}>
                                        <label></label>
                                    </div>
                                    <div class="viewer-count mt-3">
                                        <i class="fa-solid fa-eye me-1"></i> {{ $video->jumlahViewer }} viewers
                                    </div>

                                    <p class="text-muted mt-2"><small>*Admin tidak dapat memberikan rating.</small></p>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
