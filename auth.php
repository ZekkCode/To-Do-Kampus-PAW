<?php
// auth.php - login guard and helpers
require_once __DIR__ . '/config.php';

function guard(): void {
    if (empty($_SESSION['nmuser'])) {
        header('Location: /app/login.php');
        exit;
    }
}

function me(): ?string {
    return $_SESSION['nmuser'] ?? null;
}
?>
