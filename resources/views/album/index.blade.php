<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered border-dark table-hover align-middle">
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
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-app>