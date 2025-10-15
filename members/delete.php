<?php
require_once __DIR__ . '/../db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare('SELECT * FROM members WHERE id = ?');
$stmt->execute([$id]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$member) { http_response_code(404); die('Member tidak ditemukan'); }

$del = $pdo->prepare('DELETE FROM members WHERE id = ?');
$del->execute([$id]);
header('Location: index.php');
exit;
?>