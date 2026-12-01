<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered border-dark table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Negara</th>
                <th>Genre Utama</th>
                <th>Tahun Debut</th>
                <th>Jumlah Album</th>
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
                    <td>{{ $penyanyi->albums_count }} Album</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</x-app>