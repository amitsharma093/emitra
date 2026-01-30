<?php
include('../config/db.php');
checkLogin();

$name = $_POST['shop_name'];
$contact = $_POST['contact'];
$addr = $_POST['address'];

// Update Query
$sql = "UPDATE settings SET shop_name='$name', contact='$contact', address='$addr' WHERE id=1";

if($conn->query($sql)){
    echo "Shop Settings Updated Successfully!";
} else {
    echo "Error updating settings!";
}
?>