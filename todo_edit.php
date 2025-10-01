<?php
require_once __DIR__ . '/auth.php';

guard();
$me = me();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { http_response_code(400); exit('Bad request'); }

// Fetch and check ownership
$stmt = $pdo->prepare('SELECT id, nmuser, tglkegiatan, catatan FROM todolist WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$todo = $stmt->fetch();
if (!$todo) { http_response_code(404); exit('Data tidak ditemukan'); }
if ($todo['nmuser'] !== $me) { http_response_code(403); exit('Anda tidak berhak mengedit data ini'); }

$tglkegiatan = $todo['tglkegiatan'];
$catatan = $todo['catatan'];
$errorFlash = flash_get('error');
?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/nav_login_state.php'; ?>
<main class="container" style="max-width:700px;margin:1.5rem auto;">
  <h2>Edit To-Do</h2>
  <?php if ($errorFlash): ?>
    <div class="flash error"><?= h($errorFlash) ?></div>
  <?php endif; ?>
  <form method="post" action="/app/todo_update.php">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$id ?>">
    <div style="margin:.5rem 0;">
      <label>Nama User</label><br>
      <input type="text" value="<?= h($me) ?>" readonly>
    </div>
    <div style="margin:.5rem 0;">
      <label>Tanggal Kegiatan</label><br>
      <input type="date" name="tglkegiatan" value="<?= h($tglkegiatan) ?>" required>
    </div>
    <div style="margin:.5rem 0;">
      <label>Catatan</label><br>
      <textarea name="catatan" rows="5" required><?= h($catatan) ?></textarea>
    </div>
    <button type="submit" class="primary">Update</button>
    <a class="button" href="/app/todo_list.php">Batal</a>
  </form>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
