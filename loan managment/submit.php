<?php
// submit.php
require 'components/connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}

// Basic sanitize
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$tel = trim($_POST['tel'] ?? '');
$occupation = trim($_POST['occupation'] ?? '');
$salary = (float)($_POST['salary'] ?? 0);

// Validate required fields
$errors = [];
if (!$name || !$email || !$tel) $errors[] = "Name, email and tel are required.";

if (!isset($_FILES['paysheet']) || $_FILES['paysheet']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = "Paysheet upload failed.";
}

if ($errors) {
    echo implode('<br>', $errors); exit;
}

// File checks
$file = $_FILES['paysheet'];
$maxSize = 2 * 1024 * 1024; // 2MB
if ($file['size'] > $maxSize) {
    die("File too large (max 2MB).");
}

// Check MIME type using finfo
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);
if ($mime !== 'application/pdf') {
    die("Invalid file type. PDF only.");
}

// create unique filename and move
$ext = 'pdf';
$uniq = bin2hex(random_bytes(8)) . '_' . time();
$storedName = $uniq . '.' . $ext;
$destination = UPLOAD_DIR . '/' . $storedName;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    die("Failed to save uploaded file.");
}

// Save to DB (use prepared statement)
$stmt = $pdo->prepare("INSERT INTO loan_applications (name,email,tel,occupation,salary,paysheet_filename,paysheet_original_name) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$name, $email, $tel, $occupation, $salary, $storedName, $file['name']]);

echo "Application submitted successfully. <a href='index.php'>Back</a>";
