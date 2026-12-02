<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <a class="btn btn-primary mb-3" href="{{ route('penyanyi.create') }}">Tambah Data Penyanyi</a>

    <div class="table-responsive">
    <table id="example" class="table table-bordered border-dark table-hover align-middle">
            <thead>
                <tr class="text-nowrap">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Negara</th>
                    <th>Genre Utama</th>
                    <th>Tahun Debut</th>
                    <th>Bio</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penyanyis as $penyanyi)
                    <tr class="text-nowrap">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $penyanyi->nama }}</td>
                        <td>{{ $penyanyi->negara }}</td>
                        <td>{{ $penyanyi->genre_utama }}</td>
                        <td>{{ $penyanyi->tahun_debut }}</td>
                        <td>{{ Str::limit($penyanyi->bio, 30) ?: '-' }}</td>
                        <td>
                            <a class="btn btn-warning btn-sm" href="{{ route('penyanyi.edit', $penyanyi) }}">Edit</a>
                            <a class="btn btn-info btn-sm" href="{{ route('penyanyi.show', $penyanyi) }}">Detail</a>
                            <form action="{{ route('penyanyi.destroy', $penyanyi) }}" method="POST" class="d-inline">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus penyanyi ini? Semua album miliknya juga akan terhapus.')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </table>
    </div>

</x-app>
