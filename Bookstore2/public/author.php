<?php
// Load Laravel
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Author;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>✍️ Daftar Penulis</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h1 class="mb-4">✍️ Daftar Penulis</h1>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Tanggal Lahir</th>
          <th>Kebangsaan</th>
          <th>Website</th>
          <th>Bio</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $authors = Author::with('books')->get();
        foreach ($authors as $author) {
            echo "<tr>
              <td>{$author->id}</td>
              <td>{$author->name}</td>
              <td>{$author->email}</td>
              <td>" . ($author->birthdate ?? '-') . "</td>
              <td>" . ($author->nationality ?? '-') . "</td>
              <td>" . ($author->website ?? '-') . "</td>
              <td>" . ($author->bio ?? '-') . "</td>
            </tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
