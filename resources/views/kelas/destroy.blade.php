<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hapus Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-danger text-white">
            Konfirmasi Hapus Data
        </div>
        <div class="card-body">
            <p>Apakah kamu yakin ingin menghapus data kelas berikut?</p>

            <table class="table">
                <tr>
                    <th>Nama Kelas</th>
                    <td>{{ $kelas->nama_kelas }}</td>
                </tr>
                <tr>
                    <th>Jurusan</th>
                    <td>{{ $kelas->jurusan }}</td>
                </tr>
            </table>

            <form action="{{ route('kelas.destroy', $kelas->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    Ya, Hapus
                </button>
                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
