<?php
include('../config/db.php');
checkLogin();

$id = $_POST['id'];
$username = mysqli_real_escape_string($conn, $_POST['username']);
$full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
$shop_name = mysqli_real_escape_string($conn, $_POST['shop_name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$address = mysqli_real_escape_string($conn, $_POST['address']);

$password = $_POST['password'];

// Password logic: Agar khali hai to purana rakho, nahi to update karo
if(!empty($password)){
    // Password update query
    $sql = "UPDATE users SET 
            username='$username', 
            full_name='$full_name',
            shop_name='$shop_name',
            email='$email',
            phone='$phone',
            address='$address',
            password='$password' 
            WHERE id='$id'";
} else {
    // Without password update
    $sql = "UPDATE users SET 
            username='$username', 
            full_name='$full_name',
            shop_name='$shop_name',
            email='$email',
            phone='$phone',
            address='$address'
            WHERE id='$id'";
}

if($conn->query($sql)){
    echo "Profile Updated Successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>