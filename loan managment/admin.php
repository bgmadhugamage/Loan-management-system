<?php

require 'components/connect.php';

$name = 'manager';      
$password = '12'; 

$stmt = $conn->prepare("INSERT  INTO `manager` (name, password) VALUES (?, ?)");
$stmt->execute([$name, $password]);

echo "Manager created (name: $name) with plain text password. Delete this file after use.";
?>
