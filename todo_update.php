<?php
require_once __DIR__ . '/auth.php';

guard();
csrf_check();
$me = me();

$id = (int)($_POST['id'] ?? 0);
$tglkegiatan = trim($_POST['tglkegiatan'] ?? '');
$catatan = trim($_POST['catatan'] ?? '');

if ($id <= 0) { http_response_code(400); exit('Bad request'); }

// Ownership check before update
$stmt = $pdo->prepare('SELECT nmuser FROM todolist WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();
if (!$row) { http_response_code(404); exit('Data tidak ditemukan'); }
if ($row['nmuser'] !== $me) { http_response_code(403); exit('Anda tidak berhak mengedit data ini'); }

// Validate
$isValidDate = false;
if ($tglkegiatan !== '') {
    $d = DateTime::createFromFormat('Y-m-d', $tglkegiatan);
    $isValidDate = $d && $d->format('Y-m-d') === $tglkegiatan;
}
$errors = [];
if (!$isValidDate) { $errors[] = 'Tanggal tidak valid (YYYY-MM-DD).'; }
if ($catatan === '' || mb_strlen($catatan) > 2000) { $errors[] = 'Catatan wajib diisi (<= 2000 karakter).'; }

if ($errors) {
    flash_set('error', implode('\n', $errors));
    header('Location: /app/todo_edit.php?id=' . $id);
    exit;
}

$stmt = $pdo->prepare('UPDATE todolist SET tglkegiatan = :t, catatan = :c WHERE id = :id AND nmuser = :u');
$stmt->execute([':t' => $tglkegiatan, ':c' => $catatan, ':id' => $id, ':u' => $me]);
if ($stmt->rowCount() === 0) {
    http_response_code(403);
    exit('Gagal update (ownership check)');
}
flash_set('info', 'To-do berhasil diperbarui.');
header('Location: /app/todo_list.php');
exit;
