<?php
include('../config/db.php');
checkLogin();

$id = $_POST['id'];
$name = $_POST['customer_name']; // New
$type = $_POST['type'];
$pages = $_POST['pages'];
$rate = $_POST['rate'];
$amt = $_POST['amount'];
$rem = $_POST['remarks']; // New

if($id == ""){
    // INSERT
    $sql = "INSERT INTO printing (customer_name, type, pages, rate, amount, remarks) 
            VALUES ('$name', '$type', '$pages', '$rate', '$amt', '$rem')";
} else {
    // UPDATE
    $sql = "UPDATE printing SET 
            customer_name='$name', 
            type='$type', 
            pages='$pages', 
            rate='$rate', 
            amount='$amt', 
            remarks='$rem' 
            WHERE id='$id'";
}

if($conn->query($sql)){
    echo "Saved Successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>