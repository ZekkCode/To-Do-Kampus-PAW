<?php
require_once __DIR__ . '/auth.php';

guard();
csrf_check();
$me = me();

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) { http_response_code(400); exit('Bad request'); }

$stmt = $pdo->prepare('DELETE FROM todolist WHERE id = :id AND nmuser = :u');
$stmt->execute([':id' => $id, ':u' => $me]);
if ($stmt->rowCount() === 0) {
    http_response_code(403);
    exit('Gagal hapus (ownership check)');
}
flash_set('info', 'To-do berhasil dihapus.');
header('Location: /app/todo_list.php');
exit;
