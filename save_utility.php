<?php
include('../config/db.php');
checkLogin();

$id = $_POST['id'];
$name = $_POST['customer_name']; // New
$service = $_POST['service'];
$cid = $_POST['consumer_id'];
$amt = $_POST['amount'];
$rem = $_POST['remarks']; // New

if($id == ""){
    // INSERT
    $sql = "INSERT INTO utility (customer_name, service, consumer_id, amount, remarks) 
            VALUES ('$name', '$service', '$cid', '$amt', '$rem')";
} else {
    // UPDATE
    $sql = "UPDATE utility SET 
            customer_name='$name', 
            service='$service', 
            consumer_id='$cid', 
            amount='$amt', 
            remarks='$rem' 
            WHERE id='$id'";
}

if($conn->query($sql)){
    echo "Bill Payment Saved!";
} else {
    echo "Error: " . $conn->error;
}
?>