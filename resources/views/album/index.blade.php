<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <a class="btn btn-primary mb-3" href="{{ route('album.create') }}">Tambah Data Album</a>

    <div class="table-responsive">
        <table id="example" class="table table-bordered border-dark table-hover align-middle">
            <thead>
                <tr class="text-nowrap">
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penyanyi</th>
                    <th>Tipe</th>
                    <th>Tahun Rilis</th>
                    <th>Label</th>
                    <th>Jumlah Track</th>
                    <th>Durasi (menit)</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($albums as $album)
                    <tr class="text-nowrap">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $album->judul }}</td>
                        <td>{{ $album->penyanyi->nama }}</td>
                        <td>{{ $album->tipe }}</td>
                        <td>{{ $album->tahun_rilis }}</td>
                        <td>{{ $album->label }}</td>
                        <td>{{ $album->jumlah_track }}</td>
                        <td>{{ $album->durasi_total }}</td>
                        <td>{{ Str::limit($album->deskripsi, 30) ?: '-' }}</td>
                        <td>
                            <a class="btn btn-warning btn-sm" href="{{ route('album.edit', $album) }}">Edit</a>
                            <a class="btn btn-info btn-sm" href="{{ route('album.show', $album) }}">Detail</a>
                            <form action="{{ route('album.destroy', $album) }}" method="POST" class="d-inline">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus album ini?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-app>