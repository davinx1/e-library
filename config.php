<?php
$host = 'localhost';
$db   = 'e_library';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("Connection failed: Check your database settings and ensure e_library exists.");
}

/**
 * Logs system activity with automatic IP detection
 * Required table: activity_logs (columns: user_id, action, details, ip_address)
 */
function logActivity($pdo, $userId, $action, $details) {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $action, $details, $ip]);
    } catch (\Exception $e) {
        // Silently fail logging if table structure is wrong, but don't crash the app
        error_log("Logging failed: " . $e->getMessage());
    }
}
?>