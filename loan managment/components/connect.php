<?php
//database connection
$db_host = '127.0.0.1';
$db_name = 'loansystem_db';
$db_user = 'root';
$db_pass = ''; 
$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";

try {
    $conn = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}

// Upload directory path (outside webroot if possible)
// If this project sits inside htdocs, consider moving uploads to a folder outside htdocs.
// For now, we'll store in ./uploads
define('UPLOAD_DIR', __DIR__ . '/uploads/');

// Ensure upload directory exists
if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
