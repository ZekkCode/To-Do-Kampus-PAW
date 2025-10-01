<?php
// config.php - PDO connection, session start, CSRF & flash helpers

declare(strict_types=1);

// Start session early for all pages that include this config
if (session_status() === PHP_SESSION_NONE) {
    // Use secure session settings where possible
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    // If you enable HTTPS, also set cookie_secure to 1
    // ini_set('session.cookie_secure', '1');
    session_start();
}

// Database connection via PDO (UTF-8, ERRMODE_EXCEPTION)
$DB_HOST = '127.0.0.1';
$DB_NAME = 'app';
$DB_USER = 'root';
$DB_PASS = '';
$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Database connection failed';
    // In production, do not echo errors. For learning, you may enable below:
    // echo 'Error: ' . htmlspecialchars($e->getMessage());
    exit;
}

// ---------- Simple flash messaging (stored in session) ----------
function flash_set(string $key, string $message): void {
    $_SESSION['flash'][$key] = $message;
}

function flash_get(string $key): ?string {
    if (!empty($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

// ---------- CSRF helpers ----------
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    $token = csrf_token();
    return '<input type="hidden" name="_csrf" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}

function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['_csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            exit('CSRF validation failed');
        }
    }
}

// ---------- Small utilities ----------
function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

?>
