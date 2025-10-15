<?php
require_once __DIR__ . '/../db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare('SELECT * FROM authors WHERE id = ?');
$stmt->execute([$id]);
$author = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$author) { http_response_code(404); die('Author tidak ditemukan'); }

// For simplicity, perform deletion on GET request (with confirm via JS)
$del = $pdo->prepare('DELETE FROM authors WHERE id = ?');
$del->execute([$id]);
header('Location: index.php');
exit;
?>