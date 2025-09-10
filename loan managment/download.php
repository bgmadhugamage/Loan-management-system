<?php

require 'components/connect.php';

// GET parameter check
if (!isset($_GET['file'])) {
    die("File not specified.");
}

// Secure file name
$file = basename($_GET['file']);
$filepath = __DIR__ . '/uploads/' . $file;

// Check if file exists
if (!file_exists($filepath)) {
    die("File not found.");
}

// Force download
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $file . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filepath));
readfile($filepath);
exit;
