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

    <table class="table table-bordered border-dark table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Negara</th>
                <th>Genre Utama</th>
                <th>Tahun Debut</th>
                <th>Bio</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penyanyis as $penyanyi)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $penyanyi->nama }}</td>
                    <td>{{ $penyanyi->negara }}</td>
                    <td>{{ $penyanyi->genre_utama }}</td>
                    <td>{{ $penyanyi->tahun_debut }}</td>
                    <td>{{ Str::limit($penyanyi->bio, 50) }}</td>

                </tr>
            @endforeach
        </tbody>
    </table>

</x-app>
