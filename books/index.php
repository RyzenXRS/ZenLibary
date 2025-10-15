<?php
require_once __DIR__ . '/../db.php';
include __DIR__ . '/../components/header.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$sql = 'SELECT b.*, a.name AS author_name FROM books b LEFT JOIN authors a ON a.id = b.author_id';
if ($q !== '') { $sql .= ' WHERE b.title LIKE :q OR a.name LIKE :q'; }
$sql .= ' ORDER BY b.id DESC';
$stmt = $pdo->prepare($sql);
if ($q !== '') { $stmt->bindValue(':q', '%' . $q . '%'); }
$stmt->execute();
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-bold">Books</h2>
    <a class="btn btn-primary" href="create.php">Tambah Book</a>
  </div>

  <form class="row g-2 mb-3" method="get">
    <div class="col-auto">
      <input type="text" name="q" class="form-control" placeholder="Cari judul/penulis" value="<?php echo htmlspecialchars($q); ?>">
    </div>
    <div class="col-auto">
      <button class="btn btn-outline-secondary" type="submit">Cari</button>
      <a class="btn btn-outline-light border" href="index.php">Reset</a>
    </div>
  </form>

  <div class="books-grid">
    <?php foreach ($books as $b): 
      $img = !empty($b['cover_image']) ? '/' . $b['cover_image'] : ('https://picsum.photos/seed/book' . (int)$b['id'] . '/800/600');
      $desc = 'Ditulis oleh ' . ($b['author_name'] ?? 'Tidak diketahui') .
              ($b['year'] ? ' pada ' . (int)$b['year'] : '') .
              ($b['pages'] ? ' • ' . (int)$b['pages'] . ' halaman' : '');
    ?>
      <div class="card book-card" role="button" tabindex="0"
           data-bs-toggle="modal" data-bs-target="#bookModal"
           data-title="<?php echo htmlspecialchars($b['title']); ?>"
           data-author="<?php echo htmlspecialchars($b['author_name'] ?? '—'); ?>"
           data-year="<?php echo htmlspecialchars($b['year'] ?? ''); ?>"
           data-pages="<?php echo htmlspecialchars($b['pages'] ?? ''); ?>"
           data-img="<?php echo htmlspecialchars($img); ?>"
           data-desc="<?php echo htmlspecialchars($desc); ?>"
           data-synopsis="<?php echo htmlspecialchars($b['synopsis'] ?? ''); ?>">
        <img class="book-card-img" src="<?php echo htmlspecialchars($img); ?>" alt="Sampul untuk <?php echo htmlspecialchars($b['title']); ?>">
        <div class="card-body">
          <h5 class="card-title mb-1"><?php echo htmlspecialchars($b['title']); ?></h5>
          <p class="card-text mb-2"><?php echo htmlspecialchars($b['author_name'] ?? '—'); ?><?php echo $b['year'] ? ' • ' . (int)$b['year'] : ''; ?></p>
          <div class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?php echo (int)$b['id']; ?>">Edit</a>
            <a class="btn btn-sm btn-outline-danger btn-delete" href="delete.php?id=<?php echo (int)$b['id']; ?>">Delete</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (count($books) === 0): ?>
      <div class="text-center text-muted">Tidak ada data</div>
    <?php endif; ?>
  </div>
</div>

<!-- Book Detail Modal -->
<div class="modal fade book-modal" id="bookModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content overflow-hidden">
      <div class="book-modal-img-wrap">
        <img id="bookModalImg" class="book-modal-img" src="" alt="Gambar buku">
        <div class="book-modal-overlay"></div>
      </div>
      <div class="modal-body">
        <h3 id="bookModalTitle" class="h4 fw-bold mb-1"></h3>
        <div class="book-meta mb-2">
          <span id="bookModalAuthor"></span>
          <span id="bookModalYear"></span>
          <span id="bookModalPages"></span>
        </div>
        <p id="bookModalDesc" class="mb-0"></p>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>