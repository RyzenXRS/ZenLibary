<?php
require_once __DIR__ . '/db.php';

function tableExists(PDO $pdo, $table) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?");
    $stmt->execute([$table]);
    return $stmt->fetchColumn() > 0;
}

function columnExists(PDO $pdo, $table, $column) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ?");
    $stmt->execute([$table, $column]);
    return $stmt->fetchColumn() > 0;
}

if (!tableExists($pdo, 'authors')) {
    $pdo->exec("CREATE TABLE authors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

if (!tableExists($pdo, 'books')) {
    $pdo->exec("CREATE TABLE books (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        author_id INT NULL,
        year INT NULL,
        pages INT NULL,
        cover_image VARCHAR(255) NULL,
        CONSTRAINT fk_books_authors FOREIGN KEY (author_id) REFERENCES authors(id) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

if (!columnExists($pdo, 'books', 'cover_image')) {
    $pdo->exec("ALTER TABLE books ADD COLUMN cover_image VARCHAR(255) NULL AFTER pages");
}
if (!columnExists($pdo, 'books', 'synopsis')) {
    $pdo->exec("ALTER TABLE books ADD COLUMN synopsis TEXT NULL AFTER cover_image");
}

if (!tableExists($pdo, 'members')) {
    $pdo->exec("CREATE TABLE members (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NULL,
        phone VARCHAR(50) NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

// Seed some data if empty
$hasAuthors = $pdo->query('SELECT COUNT(*) FROM authors')->fetchColumn();
if ($hasAuthors == 0) {
    $stmt = $pdo->prepare('INSERT INTO authors (name, email) VALUES (?, ?)');
    $stmt->execute(['Agatha Christie', 'agatha@example.com']);
    $stmt->execute(['J.K. Rowling', 'jk@example.com']);
    $stmt->execute(['Haruki Murakami', 'haruki@example.com']);
}

$hasBooks = $pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
if ($hasBooks == 0) {
    $aid = $pdo->query('SELECT id FROM authors ORDER BY id ASC LIMIT 1')->fetchColumn();
    $stmt = $pdo->prepare('INSERT INTO books (title, author_id, year, pages) VALUES (?, ?, ?, ?)');
    $stmt->execute(['Murder on the Orient Express', $aid, 1934, 256]);
    $stmt->execute(['Kafka on the Shore', $aid, 2002, 467]);
}

include __DIR__ . '/components/header.php';
?>
<div class="container py-4">
  <h2 class="h4 fw-bold mb-3">Inisialisasi Database</h2>
  <div class="alert alert-success">Skema database telah dibuat/diperbarui. Kolom <code>cover_image</code> dan <code>synopsis</code> untuk tabel <code>books</code> tersedia.</div>
  <a class="btn btn-primary" href="/index.php">Kembali ke Beranda</a>
  <a class="btn btn-outline-primary" href="/books/index.php">Buka Modul Books</a>
  <p class="text-muted mt-3">Jika ini pertama kali, data contoh telah diisi.</p>
  <div class="small text-muted">Engine: MySQL InnoDB • Charset: utf8mb4</div>
  </div>
<?php include __DIR__ . '/components/footer.php'; ?>