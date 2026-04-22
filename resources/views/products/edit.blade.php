<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body">

            <h4>Edit Produk</h4>

            <form method="POST" action="/products/{{ $product->id }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" value="{{ $product->nama_produk }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Kode Produk</label>
                    <input type="text" name="kode_produk" value="{{ $product->kode_produk }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" value="{{ $product->stok }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Harga</label>
                    <input type="number" name="harga" value="{{ $product->harga }}" class="form-control">
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="/products" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>

</body>
</html>