<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary px-3">
    <span class="navbar-brand">Warehouse Admin</span>

    <form action="/logout" method="POST">
        @csrf
        <button class="btn btn-light btn-sm">Logout</button>
    </form>
</nav>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h4>Selamat Datang, {{ auth()->user()->name }}</h4>
        <p>Kelola data produk gudang dengan mudah.</p>

        <a href="/products" class="btn btn-success">Kelola Produk</a>
    </div>
</div>

</body>
</html>