<?php
include('../config/db.php');
checkLogin();

$user = $_POST['username'];
$pass = $_POST['password'];
$id = $_SESSION['user_id'];

// Check agar user ne kuch likha hai tabhi update karein
if(!empty($user)){
    $conn->query("UPDATE users SET username='$user' WHERE id='$id'");
}

if(!empty($pass)){
    $conn->query("UPDATE users SET password='$pass' WHERE id='$id'");
}

echo "Security Credentials Updated! Please Login Again next time.";
?>