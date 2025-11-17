<?php
// Load Laravel
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Author;

// ambil halaman sekarang dari query string (default 1)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 2; // jumlah author per halaman
$total = Author::count();
$totalPages = ceil($total / $perPage);

// ambil data author sesuai halaman
$authors = Author::with('books')
    ->skip(($page - 1) * $perPage)
    ->take($perPage)
    ->get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>📚 Library</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    h1 {
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }
    .accordion-button {
      font-weight: 600;
      font-size: 1.1rem;
    }
    .author-info {
      background: #f1f3f5;
      border-radius: 10px;
      padding: 10px;
      margin-bottom: 15px;
    }
    .table th {
      background: #343a40;
      color: white;
    }
  </style>
</head>
<body class="p-4">
  <div class="container">
    <h1 class="mb-4 text-primary">
      📚 Daftar Penulis & Buku
    </h1>

    <!-- 🔎 Search Bar -->
    <div class="mb-4">
      <input type="text" id="searchInput" class="form-control form-control-lg" placeholder="🔎 Cari penulis atau buku...">
    </div>

    <div class="accordion" id="authorAccordion">
      <?php foreach ($authors as $author) { ?>
        <div class="card author-card">
          <div class="accordion-item">
            <h2 class="accordion-header" id="heading<?= $author->id ?>">
              <button class="accordion-button collapsed author-name" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $author->id ?>" aria-expanded="false" aria-controls="collapse<?= $author->id ?>">
                ✍️ <?= $author->name ?> <span class="text-muted"> (<?= $author->nationality ?? 'Unknown' ?>)</span>
              </button>
            </h2>
            <div id="collapse<?= $author->id ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $author->id ?>" data-bs-parent="#authorAccordion">
              <div class="accordion-body">
                <div class="author-info">
                  <p><strong>Email:</strong> <?= $author->email ?><br>
                     <strong>Tanggal Lahir:</strong> <?= $author->birthdate ?? '-' ?><br>
                     <strong>Website:</strong> <?= $author->website ?? '-' ?><br>
                     <strong>Bio:</strong> <?= $author->bio ?? '-' ?></p>
                </div>

                <h5 class="mb-3">📖 Buku Karya <?= $author->name ?>:</h5>
                <?php if ($author->books->count() > 0): ?>
                  <table class="table table-hover align-middle book-table">
                    <thead>
                      <tr>
                        <th>Judul</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Halaman</th>
                        <th>ISBN</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($author->books as $book): ?>
                        <tr>
                          <td class="book-title"><strong><?= $book->title ?></strong></td>
                          <td><?= $book->publisher ?? '-' ?></td>
                          <td><?= $book->year ?? '-' ?></td>
                          <td><?= $book->pages ?? '-' ?></td>
                          <td><?= $book->isbn ?? '-' ?></td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                <?php else: ?>
                  <p class="text-muted fst-italic">❌ Tidak ada buku.</p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>

    <!-- 🔹 Pagination -->
    <nav>
      <ul class="pagination justify-content-center mt-4">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $page-1 ?>">⬅️ Prev</a>
        </li>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= $i == $page ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $page+1 ?>">Next ➡️</a>
        </li>
      </ul>
    </nav>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // 🔎 Search filter
    document.getElementById("searchInput").addEventListener("keyup", function() {
      let filter = this.value.toLowerCase();
      let cards = document.querySelectorAll(".author-card");

      cards.forEach(card => {
        let authorName = card.querySelector(".author-name").innerText.toLowerCase();
        let books = card.querySelectorAll(".book-title");
        let match = authorName.includes(filter);

        books.forEach(book => {
          if (book.innerText.toLowerCase().includes(filter)) {
            match = true;
          }
        });

        card.style.display = match ? "" : "none";
      });
    });
  </script>
</body>
</html>
