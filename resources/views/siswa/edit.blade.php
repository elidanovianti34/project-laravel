<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Edit Siswa</h3>

    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- NIS -->
        <div class="mb-3">
            <label class="form-label">NIS</label>
            <input type="text" name="nis" class="form-control" value="{{ $siswa->nis }}">
        </div>

        <!-- KELAS -->
        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <input type="text" name="id_kelas" class="form-control" value="{{ $siswa->id_kelas }}">
        </div>

        <!-- NAMA -->
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $siswa->nama }}">
        </div>

        <!-- JENIS KELAMIN -->
        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control">
                <option value="L" {{ $siswa->jenis_kelamin == 'L' ? 'selected' : '' }}>
                    Laki-laki
                </option>
                <option value="P" {{ $siswa->jenis_kelamin == 'P' ? 'selected' : '' }}>
                    Perempuan
                </option>
            </select>
        </div>

        <!-- ALAMAT -->
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3">{{ $siswa->alamat }}</textarea>
        </div>

        <!-- NO TELP -->
        <div class="mb-3">
            <label class="form-label">No Telp</label>
            <input type="text" name="no_telp" class="form-control" value="{{ $siswa->no_telp }}">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
