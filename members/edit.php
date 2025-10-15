<?php
require_once __DIR__ . '/../db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM members WHERE id = ?');
$stmt->execute([$id]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$member) { http_response_code(404); die('Member tidak ditemukan'); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '') { $errors[] = 'Nama wajib diisi'; }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Format email tidak valid'; }

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE members SET name = ?, email = ?, phone = ? WHERE id = ?');
        try {
            $stmt->execute([$name, $email !== '' ? $email : null, $phone !== '' ? $phone : null, $id]);
            header('Location: index.php');
            exit;
        } catch (Throwable $e) {
            $errors[] = 'Gagal memperbarui: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../components/header.php';
?>

<div class="container py-4">
  <h2 class="h4 fw-bold mb-3">Edit Member</h2>
  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul class="mb-0"><?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul>
    </div>
  <?php endif; ?>
  <form method="post" class="card p-3 shadow-sm">
    <div class="mb-3">
      <label class="form-label form-required">Nama</label>
      <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($member['name']); ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($member['email'] ?? ''); ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Telepon</label>
      <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($member['phone'] ?? ''); ?>">
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-primary" type="submit">Simpan</button>
      <a class="btn btn-outline-secondary" href="index.php">Batal</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>