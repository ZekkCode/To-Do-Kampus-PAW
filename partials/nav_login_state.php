<?php require_once __DIR__ . '/../auth.php'; ?>
<nav style="background:#1565c0;">
  <div class="container" style="display:flex;align-items:center;gap:1rem;">
    <a href="/app/todo_list.php">Beranda</a>
    <div style="flex:1"></div>
    <?php if (me()): ?>
      <span>Halo, <strong><?= h(me()) ?></strong></span>
      <a href="/app/logout.php">Logout</a>
    <?php else: ?>
      <a href="/app/login.php">Login</a>
    <?php endif; ?>
  </div>
</nav>
