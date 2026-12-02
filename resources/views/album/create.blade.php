<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary my-3 py-2" href="{{ route('album.index') }}">Kembali</a>

    <form action="{{ route('album.store') }}" method="POST" novalidate>
        @csrf

        <div class="mb-3">
            <label for="penyanyi_id" class="form-label">Penyanyi</label>
            <select class="form-select @error('penyanyi_id') is-invalid @enderror" id="penyanyi_id"
                name="penyanyi_id">
                <option value="">-- Pilih Penyanyi --</option>
                @foreach ($penyanyis as $penyanyi)
                    <option value="{{ $penyanyi->id }}" @selected(old('penyanyi_id') == $penyanyi->id)>
                        {{ $penyanyi->nama }}
                    </option>
                @endforeach
            </select>
            @error('penyanyi_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul"
                name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul album">
            @error('judul')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tipe" class="form-label">Tipe</label>
            <select class="form-select @error('tipe') is-invalid @enderror" id="tipe" name="tipe">
                <option value="">-- Pilih Tipe --</option>
                <option value="Album" @selected(old('tipe') == 'Album')>Album</option>
                <option value="EP" @selected(old('tipe') == 'EP')>EP</option>
                <option value="Single" @selected(old('tipe') == 'Single')>Single</option>
            </select>
            @error('tipe')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tahun_rilis" class="form-label">Tahun Rilis</label>
            <input type="number" class="form-control @error('tahun_rilis') is-invalid @enderror" id="tahun_rilis"
                name="tahun_rilis" value="{{ old('tahun_rilis') }}" placeholder="Contoh: 2020">
            @error('tahun_rilis')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="label" class="form-label">Label</label>
            <input type="text" class="form-control @error('label') is-invalid @enderror" id="label"
                name="label" value="{{ old('label') }}" placeholder="Contoh: Universal Music">
            @error('label')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="jumlah_track" class="form-label">Jumlah Track</label>
            <input type="number" class="form-control @error('jumlah_track') is-invalid @enderror"
                id="jumlah_track" name="jumlah_track" value="{{ old('jumlah_track') }}" placeholder="Contoh: 10">
            @error('jumlah_track')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="durasi_total" class="form-label">Durasi Total (menit)</label>
            <input type="number" class="form-control @error('durasi_total') is-invalid @enderror"
                id="durasi_total" name="durasi_total" value="{{ old('durasi_total') }}" placeholder="Contoh: 45">
            @error('durasi_total')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi (opsional)</label>
            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi"
                rows="4" placeholder="Tulis deskripsi singkat album">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Simpan</button>
            <button type="reset" class="btn btn-outline-secondary">Reset</button>
        </div>
    </form>
</x-app>