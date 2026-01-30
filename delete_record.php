<?php
include('../config/db.php');
checkLogin();

if(isset($_POST['id']) && isset($_POST['table'])){
    $id = $_POST['id'];
    $table = $_POST['table'];

    // Security: Only allow specific tables
    $allowed = ['recharge', 'printing', 'utility', 'banking'];
    
    if(in_array($table, $allowed)){
        $sql = "DELETE FROM $table WHERE id = '$id'";
        if($conn->query($sql)){
            echo "success";
        } else {
            echo "error";
        }
    }
}
?>