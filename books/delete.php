<?php
require_once __DIR__ . '/../db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
$stmt->execute([$id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$book) { http_response_code(404); die('Book tidak ditemukan'); }

$del = $pdo->prepare('DELETE FROM books WHERE id = ?');
$del->execute([$id]);
// Optional: remove cover image file
if (!empty($book['cover_image'])) {
    $path = __DIR__ . '/../' . $book['cover_image'];
    if (is_file($path)) { @unlink($path); }
}
header('Location: index.php');
exit;
?>