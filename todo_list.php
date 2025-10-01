<?php
require_once __DIR__ . '/auth.php';

// guard login
guard();

$me = me();

// Search handling (per user)
$q = trim($_GET['q'] ?? '');
$tgl = trim($_GET['tgl'] ?? '');
$params = [':me' => $me];
$sql = 'SELECT id, tglkegiatan, catatan FROM todolist WHERE nmuser = :me';
if ($q !== '') {
  $sql .= ' AND (catatan LIKE :q)';
  $params[':q'] = '%' . $q . '%';
}
if ($tgl !== '') {
  $d = DateTime::createFromFormat('Y-m-d', $tgl);
  if ($d && $d->format('Y-m-d') === $tgl) {
    $sql .= ' AND (tglkegiatan = :tgl)';
    $params[':tgl'] = $tgl;
  }
}
$sql .= ' ORDER BY tglkegiatan DESC, id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$todos = $stmt->fetchAll();

$flash = flash_get('info');
?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/nav_login_state.php'; ?>
<main class="container" style="max-width:900px;margin:1.5rem auto;">
  <h2>To-Do Saya</h2>
  <?php if ($flash): ?>
    <div class="flash info"><?= h($flash) ?></div>
  <?php endif; ?>

  <form method="get" action="" style="margin:.5rem 0; display:flex; gap:.5rem; align-items:center; flex-wrap: wrap;">
    <input type="text" name="q" placeholder="Cari catatan..." value="<?= h($q) ?>" style="flex:1 1 260px;">
    <input type="date" name="tgl" value="<?= h($tgl) ?>" style="flex:0 1 180px;">
    <button type="submit">Cari</button>
    <a class="button primary" href="/app/todo_create.php">+ Tambah To-Do</a>
  </form>

  <table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
      <tr>
        <th style="width:120px;">Tanggal</th>
        <th>Catatan</th>
        <th style="width:150px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$todos): ?>
        <tr><td colspan="3" style="text-align:center;">Belum ada data</td></tr>
      <?php else: ?>
        <?php foreach ($todos as $t): ?>
          <tr>
            <td><?= h($t['tglkegiatan']) ?></td>
            <td><?= nl2br(h($t['catatan'])) ?></td>
            <td>
              <a href="/app/todo_edit.php?id=<?= (int)$t['id'] ?>">Edit</a>
              <form method="post" action="/app/todo_delete.php" style="display:inline" onsubmit="return confirm('Yakin hapus?');">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                <button type="submit">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
