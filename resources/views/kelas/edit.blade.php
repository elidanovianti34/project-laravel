<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3><b>Edit Kelas<b></h3>

    <form action="{{ route('kelas.update', $data->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_kelas" class="form-label"><b>Nama Kelas<b></label>
            <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" value="{{ $data->nama_kelas }}" required>
        </div>

        <div class="mb-3">
            <label for="jurusan" class="form-label"><b>Jurusan<b></label>
            <input type="text" class="form-control" id="jurusan" name="jurusan" value="{{ $data->jurusan }}" required>
        </div>

        <button type="submit" class="btn btn-primary"><b>Simpan<b></button>
        <a href="{{ route('kelas.index') }}" class="btn btn-secondary"><b>Kembali<b></a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>