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

</x-app>