<?php
require_once __DIR__ . '/../db.php';
include __DIR__ . '/../components/header.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id_desc';
$dir = ($sort === 'id_asc') ? 'ASC' : 'DESC';
$sql = 'SELECT * FROM authors';
if ($q !== '') { $sql .= ' WHERE name LIKE :q OR email LIKE :q'; }
$sql .= ' ORDER BY id ' . $dir;
$stmt = $pdo->prepare($sql);
if ($q !== '') { $stmt->bindValue(':q', '%' . $q . '%'); }
$stmt->execute();
$authors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-bold">Authors</h2>
    <a class="btn btn-primary" href="create.php">Tambah Author</a>
  </div>

  <form class="row g-2 mb-3" method="get">
    <div class="col-auto">
      <input type="text" name="q" class="form-control" placeholder="Cari nama/email" value="<?php echo htmlspecialchars($q); ?>">
    </div>
    <div class="col-auto">
      <button class="btn btn-outline-secondary" type="submit">Cari</button>
      <a class="btn btn-outline-light border" href="index.php">Reset</a>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle table-sticky">
      <thead class="table-dark">
        <tr>
          <th>
            <?php 
              $toggleSort = ($sort === 'id_desc') ? 'id_asc' : 'id_desc';
              $sortIcon = ($sort === 'id_desc') ? 'bi-caret-down-fill' : 'bi-caret-up-fill';
              $query = http_build_query(['q' => $q, 'sort' => $toggleSort]);
            ?>
            <a class="text-decoration-none" href="index.php?<?php echo $query; ?>">
              ID <i class="bi <?php echo $sortIcon; ?>"></i>
            </a>
          </th>
          <th>Nama</th>
          <th>Email</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($authors as $a): ?>
          <tr>
            <td><?php echo (int)$a['id']; ?></td>
            <td><?php echo htmlspecialchars($a['name']); ?></td>
            <td><?php echo htmlspecialchars($a['email']); ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?php echo (int)$a['id']; ?>">Edit</a>
              <a class="btn btn-sm btn-outline-danger btn-delete" href="delete.php?id=<?php echo (int)$a['id']; ?>">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (count($authors) === 0): ?>
          <tr><td colspan="4" class="text-center text-muted">Tidak ada data</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>