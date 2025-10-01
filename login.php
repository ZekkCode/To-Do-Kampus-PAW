<?php
require_once __DIR__ . '/auth.php';

if (me()) {
    header('Location: /app/todo_list.php');
    exit;
}

$error = null;

if (is_post()) {
  csrf_check();
    // Basic rate-limiting via sleep (optional)
    // sleep(1);
    $nmuser = trim($_POST['nmuser'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate input
    if ($nmuser === '' || $password === '') {
        $error = 'Nama pengguna dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT nmuser, password FROM user WHERE nmuser = :u LIMIT 1');
        $stmt->execute([':u' => $nmuser]);
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['password'])) {
            // Success: regenerate session ID and set user
            session_regenerate_id(true);
            $_SESSION['nmuser'] = $row['nmuser'];
            header('Location: /app/todo_list.php');
            exit;
        } else {
            $error = 'Login gagal. Periksa nmuser atau password.';
        }
    }
}
?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/nav_login_state.php'; ?>
<main class="container" style="max-width:620px;margin:2rem auto;">
  <div class="card">
    <h2 style="margin-top:0;">Masuk</h2>
    <?php if ($error): ?>
      <div class="flash error"><?= h($error) ?></div>
    <?php endif; ?>
    <form method="post" action="">
      <?= csrf_field() ?>
      <div style="margin:.6rem 0;">
        <label>Nama Pengguna</label><br>
        <input type="text" name="nmuser" maxlength="30" required>
      </div>
      <div style="margin:.6rem 0;">
        <label>Kata Sandi</label><br>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="primary">Login</button>
    </form>
  </div>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
