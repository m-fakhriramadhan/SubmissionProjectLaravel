<!DOCTYPE html>
<html>
<head>
    <title>Tambah Berita</title>
</head>
<body>

    <h2>Form Tambah Berita</h2>

    <form action="{{ route('berita.store') }}" method="POST">
        @csrf

        <label>Judul Berita</label><br>
        <input type="text" name="judul_berita">
        @error('judul_berita')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Isi Berita</label><br>
        <textarea name="isi_berita"></textarea>
        @error('isi_berita')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Kategori Berita</label><br>
        <select name="kategori_berita">
            <option value="">-- Pilih Kategori --</option>
            <option value="Politik">Politik</option>
            <option value="Ekonomi">Ekonomi</option>
            <option value="Olahraga">Olahraga</option>
            <option value="Teknologi">Teknologi</option>
            <option value="Pendidikan">Pendidikan</option>
        </select>
        @error('kategori_berita')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Simpan Berita</button>
    </form>

</body>
</html>
