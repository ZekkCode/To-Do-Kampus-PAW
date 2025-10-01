<?php
require_once __DIR__ . '/auth.php';

guard();
csrf_check();
$me = me();

$tglkegiatan = trim($_POST['tglkegiatan'] ?? '');
$catatan = trim($_POST['catatan'] ?? '');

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
    header('Location: /app/todo_create.php');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO todolist (nmuser, tglkegiatan, catatan) VALUES (:u, :t, :c)');
$stmt->execute([':u' => $me, ':t' => $tglkegiatan, ':c' => $catatan]);
flash_set('info', 'To-do berhasil ditambahkan.');
header('Location: /app/todo_list.php');
exit;
