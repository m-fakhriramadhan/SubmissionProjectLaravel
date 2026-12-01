<!DOCTYPE html>
<html>
<head>
    <title>Data Berita</title>
</head>
<body>

    <h2>Daftar Berita</h2>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('berita.create') }}">
        Tambah Berita
    </a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Judul Berita</th>
            <th>Isi Berita</th>
            <th>Kategori Berita</th>
            <th>Tanggal Dibuat</th>
        </tr>

        @foreach ($beritas as $berita)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $berita->judul_berita }}</td>
            <td>{{ Str::limit($berita->isi_berita, 100) }}</td>
            <td>{{ $berita->kategori_berita }}</td>
            <td>{{ $berita->created_at }}</td>
        </tr>
        @endforeach

    </table>

</body>
</html>
