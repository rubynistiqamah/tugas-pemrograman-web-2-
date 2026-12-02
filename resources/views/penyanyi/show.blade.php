<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary mb-3" href="{{ route('penyanyi.index') }}">Kembali</a>

    <div class="card mb-4">
        <div class="card-header fw-bold">Data Penyanyi</div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nama</dt>
                <dd class="col-sm-9">{{ $penyanyi->nama }}</dd>

                <dt class="col-sm-3">Negara</dt>
                <dd class="col-sm-9">{{ $penyanyi->negara }}</dd>

                <dt class="col-sm-3">Genre Utama</dt>
                <dd class="col-sm-9">{{ $penyanyi->genre_utama }}</dd>

                <dt class="col-sm-3">Tahun Debut</dt>
                <dd class="col-sm-9">{{ $penyanyi->tahun_debut }}</dd>

                <dt class="col-sm-3">Bio</dt>
                <dd class="col-sm-9">{{ $penyanyi->bio ?: '-' }}</dd>

            </dl>
            </dl>
        </div>
    </div>
    <h4 class="mb-3">Daftar Album ({{ $penyanyi->albums->count() }})</h4>

    <div class="table-responsive">
        <table class="table table-bordered border-dark table-hover align-middle">
            <thead>
                <tr class="text-nowrap">
                    <th>No</th>
                    <th>Judul</th>
                    <th>Tipe</th>
                    <th>Tahun Rilis</th>
                    <th>Jumlah Track</th>
                    <th>Durasi (menit)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penyanyi->albums as $album)
                    <tr class="text-nowrap">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $album->judul }}</td>
                        <td>{{ $album->tipe }}</td>
                        <td>{{ $album->tahun_rilis }}</td>
                        <td>{{ $album->jumlah_track }}</td>
                        <td>{{ $album->durasi_total }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Penyanyi ini belum memiliki album.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-app>
