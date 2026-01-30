<?php
include('../config/db.php');
checkLogin();

$id = $_POST['id'];
$name = $_POST['customer_name']; // New Field
$mobile = $_POST['mobile'];
$op = $_POST['operator'];
$amt = $_POST['amount'];
$rem = $_POST['remarks']; // New Field

if($id == ""){
    // INSERT
    $sql = "INSERT INTO recharge (customer_name, mobile, operator, amount, remarks) 
            VALUES ('$name', '$mobile', '$op', '$amt', '$rem')";
} else {
    // UPDATE
    $sql = "UPDATE recharge SET 
            customer_name='$name', 
            mobile='$mobile', 
            operator='$op', 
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