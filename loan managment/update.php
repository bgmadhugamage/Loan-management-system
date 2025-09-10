<?php
session_start();
include 'components/connect.php';

if (!isset($_SESSION['manager_id'])) header('Location: login.php');

$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$tel = trim($_POST['tel'] ?? '');
$occupation = trim($_POST['occupation'] ?? '');
$salary = (float)($_POST['salary'] ?? 0);

// Fetch existing to get old filename
$stmt = $conn->prepare("SELECT paysheet FROM `loan_applications` WHERE id = ?");
$stmt->execute([$id]);
$old = $stmt->fetchColumn();

// If new file uploaded, validate and replace
$newStored = null;
$newOriginal = null;

if (!empty($_FILES['paysheet']) && $_FILES['paysheet']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['paysheet'];

    if ($file['size'] > 2*1024*1024) die('File too big.');

    $finfo = finfo_open(FILEINFO_MIME_TYPE);

    $mime = finfo_file($finfo, $file['tmp_name']); finfo_close($finfo);
    if ($mime !== 'application/pdf') die('PDF only.');
    $uniq = bin2hex(random_bytes(8)).'_'.time();
    $newStored = $uniq.'.pdf';
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR.'/'.$newStored)) die('Upload failed.');
    $newOriginal = $file['name'];
    // delete old file if exists
    if ($old && file_exists(UPLOAD_DIR.'/'.$old)) unlink(UPLOAD_DIR.'/'.$old);
}

// Update DB
$sql = "UPDATE loan_applications 
        SET name=?, email=?, tel=?, occupation=?, salary=?";
$params = [$name, $email, $tel, $occupation, $salary];

if ($newStored) {
    // Only one column update for stored filename
    $sql .= ", paysheet=?";
    $params[] = $newStored;

    // 👉 If you have a column 'paysheet_original', then add this:
    // $sql .= ", paysheet_original=?";
    // $params[] = $newOriginal;
}

$sql .= " WHERE id=?";
$params[] = $id;

$stmt = $conn->prepare($sql);
$stmt->execute($params);

header('Location: dashboard.php');
exit;
