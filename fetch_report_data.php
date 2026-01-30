<?php
include('../config/db.php');
checkLogin();

$date = $_POST['date'];

// Union Query to fetch everything for that date
$sql = "SELECT 'Printing' as type, type as det, amount FROM printing WHERE created_at='$date'
        UNION ALL
        SELECT 'Recharge', operator, amount FROM recharge WHERE created_at='$date'
        UNION ALL
        SELECT 'Utility', service, amount FROM utility WHERE created_at='$date'
        UNION ALL
        SELECT 'Banking', bank_name, amount FROM banking WHERE created_at='$date'";

$res = $conn->query($sql);

if($res->num_rows > 0){
    while($row = $res->fetch_assoc()){
        echo "<tr>
            <td><span style='font-weight:700;'>{$row['type']}</span></td>
            <td style='color:#64748b;'>{$row['det']}</td>
            <td style='font-weight:700;'>₹ {$row['amount']}</td>
            <td><span class='badge' style='background:#dcfce7; color:#166534;'>Success</span></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='4' style='text-align:center; padding:30px; color:#94a3b8;'>No transactions found on $date</td></tr>";
}
?>