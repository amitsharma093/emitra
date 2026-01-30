<?php
include('../config/db.php');
checkLogin();

$id = $_POST['id'];
$name = $_POST['customer_name']; // New
$bank = $_POST['bank_name'];
$acc = $_POST['account'];
$amt = $_POST['amount'];
$rem = $_POST['remarks']; // New

if($id == ""){
    // INSERT
    $sql = "INSERT INTO banking (customer_name, bank_name, account, amount, remarks) 
            VALUES ('$name', '$bank', '$acc', '$amt', '$rem')";
} else {
    // UPDATE
    $sql = "UPDATE banking SET 
            customer_name='$name', 
            bank_name='$bank', 
            account='$acc', 
            amount='$amt', 
            remarks='$rem' 
            WHERE id='$id'";
}

if($conn->query($sql)){
    echo "Transfer Recorded Successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>