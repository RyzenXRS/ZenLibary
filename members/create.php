<?php
require_once __DIR__ . '/../db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '') { $errors[] = 'Nama wajib diisi'; }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Format email tidak valid'; }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO members (name, email, phone) VALUES (?, ?, ?)');
        try {
            $stmt->execute([$name, $email !== '' ? $email : null, $phone !== '' ? $phone : null]);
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
  <h2 class="h4 fw-bold mb-3">Tambah Member</h2>
  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul class="mb-0"><?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul>
    </div>
  <?php endif; ?>
  <form method="post" class="card p-3 shadow-sm">
    <div class="mb-3">
      <label class="form-label form-required">Nama</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Telepon</label>
      <input type="text" name="phone" class="form-control">
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-primary" type="submit">Simpan</button>
      <a class="btn btn-outline-secondary" href="index.php">Batal</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>