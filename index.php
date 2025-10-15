<?php
require_once __DIR__ . '/db.php';
include __DIR__ . '/components/header.php';
?>

<section class="hero">
  <div class="container text-start">
    <span class="badge bg-primary-subtle text-primary mb-2">ZenLibrary</span>
    <h1 class="display-5 fw-bold mb-2">Manajemen Perpustakaan Digital untuk Mengelola Buku, Penulis, dan Anggota</h1>
    <p class="lead mb-4 text-justify">ZenLibrary bikin ngatur perpustakaan jadi lebih gampang dan seru! Dengan fitur lengkap buat ngelola koleksi buku, data penulis, sama info anggota, semuanya jadi lebih terorganisir. Gak perlu ribet lagi, cukup beberapa klik dan data bisa langsung diubah atau ditambah. Desainnya juga kece, simpel, dan gampang dipakai, plus ada animasi halus yang bikin tampilannya makin asik. Jadi, gak cuma mudah, tapi juga nyaman buat dipakai setiap hari!</p>
    <div class="d-flex gap-2 justify-content-start">
      <a href="init_db.php" class="btn btn-gradient btn-lg">Inisialisasi Database</a>
      <a href="#modules" class="btn btn-outline-primary btn-lg">Lihat Modul</a>
    </div>
  </div>
  <svg class="hero-wave" viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg"><path fill="#ffffff" d="M0 24c120 24 240 36 360 36s240-12 360-12 240 24 360 24 240-24 360-36v24H0V24z"/></svg>
</section>

<div id="modules" class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold">ZenLibrary</h1>
    <a href="init_db.php" class="btn btn-primary">Inisialisasi Database</a>
  </div>

  <p class="text-muted">Tema: Manajemen Perpustakaan sederhana dengan 3 modul CRUD (Authors, Books, Members). Menggunakan Bootstrap + Tailwind + jQuery + PHP (MySQL).</p>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex align-items-center mb-2">
            <div class="card-icon"><i class="bi bi-person-fill"></i></div>
            <h5 class="card-title mb-0">Authors</h5>
          </div>
          <p class="text-muted">Kelola penulis: tambah, lihat, ubah, hapus.</p>
          <a href="authors/index.php" class="btn btn-outline-primary">Buka Modul</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex align-items-center mb-2">
            <div class="card-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
            <h5 class="card-title mb-0">Books</h5>
          </div>
          <p class="text-muted">Kelola buku dan relasi ke penulis.</p>
          <a href="books/index.php" class="btn btn-outline-primary">Buka Modul</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex align-items-center mb-2">
            <div class="card-icon"><i class="bi bi-people-fill"></i></div>
            <h5 class="card-title mb-0">Members</h5>
          </div>
          <p class="text-muted">Kelola anggota perpustakaan.</p>
          <a href="members/index.php" class="btn btn-outline-primary">Buka Modul</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="section-title mb-0">Koleksi Populer</h3>
    <a class="btn btn-outline-secondary" href="/books/index.php">Lihat semua</a>
  </div>
  <?php
    // Ambil daftar buku untuk ditampilkan sebagai koleksi populer
    try {
      $stmt = $pdo->query("SELECT b.*, a.name AS author_name FROM books b LEFT JOIN authors a ON a.id = b.author_id ORDER BY b.id DESC LIMIT 6");
      $popularBooks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
      $popularBooks = [];
    }
  ?>
  <div class="row g-4">
    <?php if (empty($popularBooks)): ?>
      <div class="col-12">
        <div class="text-center text-muted">Belum ada buku. Tambahkan dulu di modul Books.</div>
      </div>
    <?php endif; ?>
    <?php foreach ($popularBooks as $idx => $b): ?>
      <?php
        $title = $b['title'] ?? '';
        $author = $b['author_name'] ?? '';
        $img = !empty($b['cover_image']) ? $b['cover_image'] : 'https://picsum.photos/seed/' . urlencode($title !== '' ? $title : ('book'.$b['id'])) . '/1200/800';
        $badgeSet = ['Trending', 'Pilihan', 'Baru'];
        $badge = $badgeSet[$idx % count($badgeSet)];
        $q = urlencode($title);
      ?>
      <div class="col-md-4">
        <a class="card collection-card position-relative" href="/books/index.php?q=<?php echo $q; ?>" aria-label="Cek koleksi <?php echo htmlspecialchars($title); ?>">
          <img class="collection-img" src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($title !== '' ? $title : 'Buku'); ?>">
          <div class="collection-overlay">
            <span class="badge collection-badge me-2"><?php echo $badge; ?></span>
            <span><?php echo htmlspecialchars($title !== '' ? $title : 'Tanpa Judul'); ?><?php echo $author !== '' ? ' — ' . htmlspecialchars($author) : ''; ?></span>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include __DIR__ . '/components/footer.php'; ?>