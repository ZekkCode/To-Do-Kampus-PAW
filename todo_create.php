<?php
require_once __DIR__ . '/auth.php';

guard();
$me = me();

$tglkegiatan = '';
$catatan = '';
$errorFlash = flash_get('error');
?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/nav_login_state.php'; ?>
<main class="container" style="max-width:700px;margin:1.5rem auto;">
  <h2>Tambah To-Do</h2>
  <?php if ($errorFlash): ?>
    <div style="color:#b00020; padding:.5rem 0;"><?= h($errorFlash) ?></div>
  <?php endif; ?>
  <form method="post" action="/app/todo_store.php">
    <?= csrf_field() ?>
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
    <button type="submit" class="primary">Simpan</button>
    <a class="button" href="/app/todo_list.php">Batal</a>
  </form>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
