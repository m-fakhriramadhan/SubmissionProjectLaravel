<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>
</head>

<body>

    <h1>Ubah Data Jurusan</h1>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div>
            <label>Kode Jurusan</label>
            <br>
            <input type="text" name="kode"
                value="{{ old('kode', $jurusan->kode) }}">

            @error('kode')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Nama Jurusan</label>
            <br>
            <input type="text" name="nama"
                value="{{ old('nama', $jurusan->nama) }}">

            @error('nama')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Jenjang</label>
            <br>
            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>

                <option value="S1"
                    {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>
                    S1
                </option>

                <option value="S2"
                    {{ old('jenjang', $jurusan->jenjang) == 'S2' ? 'selected' : '' }}>
                    S2
                </option>

                <option value="S3"
                    {{ old('jenjang', $jurusan->jenjang) == 'S3' ? 'selected' : '' }}>
                    S3
                </option>
            </select>

            @error('jenjang')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Akreditasi</label>
            <br>
            <select name="akreditasi">
                <option value="">-- Pilih Akreditasi --</option>

                <option value="Unggul"
                    {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>
                    Unggul
                </option>

                <option value="Terakreditasi"
                    {{ old('akreditasi', $jurusan->akreditasi) == 'Terakreditasi' ? 'selected' : '' }}>
                    Terakreditasi
                </option>
            </select>

            @error('akreditasi')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Keterangan</label>
            <br>
            <textarea name="keterangan" rows="4" cols="40">{{ old('keterangan', $jurusan->keterangan) }}</textarea>

            @error('keterangan')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">
            Simpan Perubahan
        </button>

        <a href="{{ route('jurusan.index') }}">
            Batal
        </a>

    </form>

</body>
</html>
