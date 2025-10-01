<?php
// Run this once to insert 3 users with bcrypt passwords
require_once __DIR__ . '/config.php';

$users = [
  ['nmuser' => 'zakaria', 'pass' => 'password1'],
  ['nmuser' => 'budi',    'pass' => 'password3'],
];

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('INSERT INTO user (nmuser, password) VALUES (:u, :p) ON DUPLICATE KEY UPDATE password = VALUES(password)');
    foreach ($users as $u) {
        $hash = password_hash($u['pass'], PASSWORD_BCRYPT);
        $stmt->execute([':u' => $u['nmuser'], ':p' => $hash]);
    }
    $pdo->commit();
    echo "Seed users inserted/updated successfully\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo 'Seeding failed';
    // echo $e->getMessage();
}
