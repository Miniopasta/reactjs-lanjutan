<?php
// Load Laravel
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Book;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>📚 Daftar Buku</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h1 class="mb-4">📚 Daftar Buku</h1>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Judul</th>
          <th>Penulis</th>
          <th>Penerbit</th>
          <th>Tahun</th>
          <th>Halaman</th>
          <th>ISBN</th>
          <th>Ringkasan</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $books = Book::with('author')->get();
        foreach ($books as $book) {
            echo "<tr>
              <td>{$book->id}</td>
              <td>{$book->title}</td>
              <td>{$book->author->name}</td>
              <td>" . ($book->publisher ?? '-') . "</td>
              <td>" . ($book->year ?? '-') . "</td>
              <td>" . ($book->pages ?? '-') . "</td>
              <td>" . ($book->isbn ?? '-') . "</td>
              <td>" . ($book->summary ?? '-') . "</td>
            </tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
