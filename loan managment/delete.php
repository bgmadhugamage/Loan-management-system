<?php
session_start();
include 'components/connect.php';

if (!isset($_SESSION['manager_id']))
     header('Location: login.php');

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT paysheet FROM `loan_applications` WHERE id = ?");
$stmt->execute([$id]);

// delete file if exists
$fn = $stmt->fetchColumn();

//check if found
if ($fn && file_exists(UPLOAD_DIR.'/'.$fn)) unlink(UPLOAD_DIR.'/'.$fn);
$conn->prepare("DELETE FROM loan_applications WHERE id = ?")->execute([$id]);
header('Location: dashboard.php');
exit;
