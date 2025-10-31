<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h1 class="mb-4">Daftar Produk</h1>

    @if($produk->isEmpty())
      <div class="alert alert-warning">Belum ada data produk!</div>
    @else
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Harga</th>
           
          </tr>
        </thead>
        <tbody>
          @foreach($produk as $item)
          <tr>
            <td>{{ $item->id_produk }}</td>
            <td>{{ $item->nama }}</td>
            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
            
          </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
</body>
</html>
