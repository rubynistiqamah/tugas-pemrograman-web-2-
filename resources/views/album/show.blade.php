<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary mb-3" href="{{ route('album.index') }}">Kembali</a>

    <div class="card mb-4">
        <div class="card-header fw-bold">Data Album</div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Judul</dt>
                <dd class="col-sm-9">{{ $album->judul }}</dd>

                <dt class="col-sm-3">Tipe</dt>
                <dd class="col-sm-9">{{ $album->tipe }}</dd>

                <dt class="col-sm-3">Tahun Rilis</dt>
                <dd class="col-sm-9">{{ $album->tahun_rilis }}</dd>

                <dt class="col-sm-3">Label</dt>
                <dd class="col-sm-9">{{ $album->label }}</dd>

                <dt class="col-sm-3">Jumlah Track</dt>
                <dd class="col-sm-9">{{ $album->jumlah_track }}</dd>

                <dt class="col-sm-3">Durasi Total</dt>
                <dd class="col-sm-9">{{ $album->durasi_total }} menit</dd>

                <dt class="col-sm-3">Deskripsi</dt>
                <dd class="col-sm-9">{{ $album->deskripsi ?: '-' }}</dd>
            </dl>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-bold">Penyanyi</div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nama</dt>
                <dd class="col-sm-9">
                    <a href="{{ route('penyanyi.show', $album->penyanyi) }}">{{ $album->penyanyi->nama }}</a>
                </dd>

                <dt class="col-sm-3">Negara</dt>
                <dd class="col-sm-9">{{ $album->penyanyi->negara }}</dd>

                <dt class="col-sm-3">Genre Utama</dt>
                <dd class="col-sm-9">{{ $album->penyanyi->genre_utama }}</dd>

                <dt class="col-sm-3">Tahun Debut</dt>
                <dd class="col-sm-9">{{ $album->penyanyi->tahun_debut }}</dd>
            </dl>
        </div>
    </div>

</x-app>