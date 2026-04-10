<?php
ini_set('default_charset', 'UTF-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

if (!headers_sent()) {
    header('Content-Type: text/html; charset=utf-8');
}

define('DB_HOST', getenv('DB_HOST') ?: 'db');
define('DB_NAME', getenv('DB_NAME') ?: 'incentive_management');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: 'root');

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost:8000';
define('SITE_URL', $protocol . '://' . $host);
define('UPLOAD_PATH', __DIR__ . '/../uploads/pdfs/');
define('BASE_PATH', __DIR__ . '/../');

define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@example.com');
define('SMTP_PASS', 'your-password');
define('SMTP_FROM', 'noreply@example.com');
define('SMTP_FROM_NAME', '激励管理系统');

if (!headers_sent()) {
    session_set_cookie_params(0, '/');
    session_start();
}

if (!file_exists(UPLOAD_PATH)) {
    mkdir(UPLOAD_PATH, 0777, true);
}

function dd($data) {
    echo '<pre>';
    print_r($data);
    die;
}

function redirect($url) {
    $fullUrl = '';
    if (strpos($url, 'http') === 0) {
        $fullUrl = $url;
    } else {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
        $basePath = dirname($_SERVER['SCRIPT_NAME']);
        $basePath = $basePath === DIRECTORY_SEPARATOR ? '' : $basePath;
        $fullUrl = $protocol . '://' . $host . $basePath . $url;
    }
    
    if (!headers_sent()) {
        header("HTTP/1.1 302 Found");
        header("Location: " . $fullUrl, true, 302);
    } else {
        echo '<script>window.location.href = "' . $fullUrl . '";</script>';
    }
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('/login.php');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        redirect('/index.php');
    }
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function setFlashMessage($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
?>
