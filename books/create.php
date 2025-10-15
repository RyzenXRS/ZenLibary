<?php
require_once __DIR__ . '/../db.php';

$authors = $pdo->query('SELECT id, name FROM authors ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author_id = isset($_POST['author_id']) && $_POST['author_id'] !== '' ? (int)$_POST['author_id'] : null;
    $year = trim($_POST['year'] ?? '');
    $pages = trim($_POST['pages'] ?? '');
    $synopsis = trim($_POST['synopsis'] ?? '');
    $coverPath = null;

    if ($title === '') { $errors[] = 'Judul wajib diisi'; }
    if ($year !== '' && !ctype_digit($year)) { $errors[] = 'Tahun harus angka'; }
    if ($pages !== '' && !ctype_digit($pages)) { $errors[] = 'Halaman harus angka'; }

    // Handle file upload if provided
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $err = $_FILES['cover_image']['error'];
        if ($err === UPLOAD_ERR_OK) {
            $tmp = $_FILES['cover_image']['tmp_name'];
            $name = $_FILES['cover_image']['name'];
            $size = (int)$_FILES['cover_image']['size'];
            if ($size > 5 * 1024 * 1024) { $errors[] = 'Ukuran gambar maksimal 5MB'; }
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($tmp);
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!isset($allowed[$mime])) { $errors[] = 'Format gambar harus JPG/PNG/WebP'; }
            if (!$errors) {
                $ext = $allowed[$mime];
                $dir = __DIR__ . '/../assets/uploads/books';
                if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
                $safeBase = 'book_' . time() . '_' . bin2hex(random_bytes(4));
                $filename = $safeBase . '.' . $ext;
                $dest = $dir . '/' . $filename;
                if (move_uploaded_file($tmp, $dest)) {
                    // Save relative path for web access
                    $coverPath = 'assets/uploads/books/' . $filename;
                } else {
                    $errors[] = 'Gagal menyimpan file gambar';
                }
            }
        } else {
            $errors[] = 'Upload gambar gagal (kode: ' . $err . ')';
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO books (title, author_id, year, pages, cover_image, synopsis) VALUES (?, ?, ?, ?, ?, ?)');
        try {
            $stmt->execute([$title, $author_id, $year !== '' ? (int)$year : null, $pages !== '' ? (int)$pages : null, $coverPath, $synopsis !== '' ? $synopsis : null]);
            header('Location: index.php');
            exit;
        } catch (Throwable $e) {
            $errors[] = 'Gagal menyimpan: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../components/header.php';
?>

<div class="container py-4">
  <h2 class="h4 fw-bold mb-3">Tambah Book</h2>
  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul class="mb-0"><?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul>
    </div>
  <?php endif; ?>
  <form method="post" class="card p-3 shadow-sm" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label form-required">Judul</label>
      <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Penulis</label>
      <select name="author_id" class="form-select">
        <option value="">— Tidak ada —</option>
        <?php foreach ($authors as $a): ?>
          <option value="<?php echo (int)$a['id']; ?>"><?php echo htmlspecialchars($a['name']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Tahun</label>
        <input type="number" name="year" class="form-control" min="0" max="3000">
      </div>
      <div class="col-md-6">
        <label class="form-label">Halaman</label>
        <input type="number" name="pages" class="form-control" min="1" max="10000">
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Cover Image</label>
      <input type="file" name="cover_image" class="form-control" accept="image/*">
      <div class="form-text">Opsional. Format: JPG, PNG, atau WebP. Maks 5MB.</div>
    </div>
    <div class="mb-3">
      <label class="form-label">Sinopsis</label>
      <textarea name="synopsis" class="form-control" rows="4" placeholder="Ringkasan isi buku (opsional)"></textarea>
    </div>
    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-primary" type="submit">Simpan</button>
      <a class="btn btn-outline-secondary" href="index.php">Batal</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>