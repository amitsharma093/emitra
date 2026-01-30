<?php
session_start();
include('../config/db.php');

$user = $_POST['username'];
$pass = $_POST['password'];

// Prevent SQL Injection
$user = mysqli_real_escape_string($conn, $user);

// Check User
$sql = "SELECT * FROM users WHERE username = '$user'";
$result = $conn->query($sql);

if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    
    // Direct comparison (Password hashing is better, but for now simple check)
    if($pass == $row['password']){
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        echo "success";
    } else {
        echo "Incorrect Password!";
    }
} else {
    echo "User not found!";
}
?>