<table class="table table-bordered table-hover table-striped">
        <tr class="bg-dark text-center text-white">
            <td>Id Buku</td>
            <td>Judul</td>
            <td>Nama Pengarang</td>
            <td>Kategori</td>
            <td>Qty</td>
            <td>Cover</td>
            @if (Auth::user()->status == "admin")
                <td>Aksi</td>
            @endif
        </tr>
        @foreach($data as $buku)
        <tr>
            <td>{{ $buku->idBuku }}</td>
            <td>{{ $buku->NamaBuku }}</td>
            <td>{{ $buku->NamaPengarang }}</td>
            <td>{{ $buku->Kategori }}</td>
            <td>{{ $buku->qty }}</td>
            <td><img src="{{ asset('storage/' . $buku->Cover) }}" alt="{{ $buku->NamaBuku }}" style="width: 100px; height: auto;"></td>
            @if (Auth::user()->status == "admin")
                <td>
                    <a href="edit/{{ $buku->idBuku }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i>  Edit</a>
                    <form action="deleteBuku/{{ $buku->idBuku }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash-can"></i>  Delete</button>
                    </form>
                </td>
            @endif
        </tr>
        @endforeach
    </table>
