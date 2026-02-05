<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Sistem Akademik</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}"
             href="{{ route('siswa.index') }}">
            Siswa
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}"
             href="{{ route('kelas.index') }}">
            Kelas
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- END NAVBAR -->

  </head>
  <body>
    <div class="container">
  <!-- Content here -->
   <h3>Data siswa</h3>
   <a href="{{route('siswa.create')}}" class="btn btn-primary">Tambah siswa</a>
 
   <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">NIS</th>
      <th scope="col">Kelas</th>
      <th scope="col">Nama</th>
      <th scope="col">Jenis kelamin</th>
      <th scope="col">Alamat</th>
      <th scope="col">No telp</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($data as $dt)
    <tr>
      <th scope="row">1</th>
      <td>{{$dt->nis}}</td>
      <td>{{$dt->id_kelas}}</td>
      <td>{{$dt->nama}}</td>
      <td>{{$dt->jenis_kelamin}}</td>
      <td>{{$dt->alamat}}</td>
      <td>{{$dt->no_telp}}</td>
      
      <td> <a href="{{ route('siswa.edit', $dt->id) }}" class="btn btn-warning btn-sm">
    Edit
  </a>
  |
  <form action="{{ route('siswa.destroy', $dt->id) }}" method="POST" style="display:inline;">
    @csrf
      @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm"
      onclick="return confirm('Yakin mau hapus?')">
      Hapus
    </button>
  </form>
  </td>
    </tr>
    @endforeach
  </tbody>
</table>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>