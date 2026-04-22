<!DOCTYPE html>
<html>
<head>
    <title>Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Data Produk</h3>
        <div>
            <a href="/dashboard" class="btn btn-secondary">Dashboard</a>
            <a href="/products/create" class="btn btn-primary">+ Tambah</a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kode</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->nama_produk }}</td>
                        <td>{{ $p->kode_produk }}</td>
                        <td>{{ $p->stok }}</td>
                        <td>Rp {{ number_format($p->harga) }}</td>
                        <td>
                            <a href="/products/{{ $p->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                            <form action="/products/{{ $p->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>