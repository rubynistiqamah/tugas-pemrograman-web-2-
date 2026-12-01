<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary my-3 py-2" href="{{ route('penyanyi.index') }}">Kembali</a>

    <form action="{{ route('penyanyi.update', $penyanyi) }}" method="POST" novalidate>
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
                value="{{ old('nama', $penyanyi->nama) }}" placeholder="Masukkan nama penyanyi">
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="negara" class="form-label">Negara</label>
            <input type="text" class="form-control @error('negara') is-invalid @enderror" id="negara"
                name="negara" value="{{ old('negara', $penyanyi->negara) }}" placeholder="Masukkan negara asal">
            @error('negara')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="genre_utama" class="form-label">Genre Utama</label>
            <input type="text" class="form-control @error('genre_utama') is-invalid @enderror" id="genre_utama"
                name="genre_utama" value="{{ old('genre_utama', $penyanyi->genre_utama) }}"
                placeholder="Contoh: Pop, Rock, Jazz">
            @error('genre_utama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tahun_debut" class="form-label">Tahun Debut</label>
            <input type="number" class="form-control @error('tahun_debut') is-invalid @enderror" id="tahun_debut"
                name="tahun_debut" value="{{ old('tahun_debut', $penyanyi->tahun_debut) }}" placeholder="Contoh: 2015">
            @error('tahun_debut')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="bio" class="form-label">Bio (opsional)</label>
            <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="4"
                placeholder="Tulis bio singkat penyanyi">{{ old('bio', $penyanyi->bio) }}</textarea>
            @error('bio')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Simpan</button>
            <button type="reset" class="btn btn-outline-secondary">Reset</button>
        </div>
    </form>
</x-app>
