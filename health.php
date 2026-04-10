<?php
header("HTTP/1.1 200 OK");
header("Content-Type: application/json");

$status = [
    'status' => 'ok',
    'timestamp' => date('Y-m-d H:i:s'),
    'php_version' => PHP_VERSION,
    'extensions' => [],
    'database' => null,
    'writable' => null
];

$extensions = ['pdo', 'pdo_mysql', 'gd', 'json'];
foreach ($extensions as $ext) {
    $status['extensions'][$ext] = extension_loaded($ext) ? 'ok' : 'missing';
}

try {
    require_once 'config/database.php';
    $db->query("SELECT 1");
    $status['database'] = 'connected';
} catch (Exception $e) {
    $status['database'] = 'failed: ' . $e->getMessage();
    $status['status'] = 'warning';
}

$uploadPath = __DIR__ . '/uploads/pdfs';
$status['writable'] = is_writable($uploadPath) ? 'ok' : 'not writable';
if (!is_writable($uploadPath)) {
    $status['status'] = 'warning';
}

echo json_encode($status, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
