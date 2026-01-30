<?php
include('../config/db.php');
checkLogin();

function getSum($conn, $table, $col){
    $q = $conn->query("SELECT SUM($col) as total FROM $table WHERE created_at = CURDATE()");
    if($q){ $d = $q->fetch_assoc(); return $d['total'] ?? 0; } return 0;
}
$print = getSum($conn, 'printing', 'amount');
$rech = getSum($conn, 'recharge', 'amount');
$util = getSum($conn, 'utility', 'amount');
$bank = getSum($conn, 'banking', 'amount');
$total = $print + $rech + $util + $bank;
?>

<div class="dashboard-grid">
    
    <div class="stat-card card-purple">
        <div>
            <h3>Total Revenue</h3>
            <div class="value">₹ <?php echo number_format($total); ?></div>
        </div>
        <div style="background: rgba(255,255,255,0.2); width: fit-content; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem;">
            <i class="fas fa-chart-line" style="font-size: 0.8rem; position: static; opacity: 1;"></i> Today's Earnings
        </div>
        <i class="fas fa-wallet"></i>
    </div>

    <div class="stat-card card-blue">
        <div>
            <h3>Printing Sales</h3>
            <div class="value">₹ <?php echo $print; ?></div>
        </div>
        <i class="fas fa-print"></i>
    </div>

    <div class="stat-card card-orange">
        <div>
            <h3>Recharge</h3>
            <div class="value">₹ <?php echo $rech; ?></div>
        </div>
        <i class="fas fa-bolt"></i>
    </div>

    <div class="stat-card card-pink">
        <div>
            <h3>Utilities</h3>
            <div class="value">₹ <?php echo $util + $bank; ?></div>
        </div>
        <i class="fas fa-university"></i>
    </div>

</div>

<div class="split-layout">
    
    <div style="width: 320px; flex-shrink: 0;">
        <h3 style="margin-bottom: 20px; font-weight: 800; font-size: 1.1rem;">Quick Actions</h3>
        <div class="shortcut-grid" style="grid-template-columns: 1fr 1fr;">
            <div onclick="loadPage('printing')" class="shortcut-btn">
                <i class="fas fa-print" style="font-size: 1.5rem; color: #3b82f6;"></i>
                <span style="font-weight:700; color: #334155;">Print</span>
            </div>
            <div onclick="loadPage('recharge')" class="shortcut-btn">
                <i class="fas fa-bolt" style="font-size: 1.5rem; color: #ea580c;"></i>
                <span style="font-weight:700; color: #334155;">Recharge</span>
            </div>
            <div onclick="loadPage('utility')" class="shortcut-btn">
                <i class="fas fa-file-invoice" style="font-size: 1.5rem; color: #db2777;"></i>
                <span style="font-weight:700; color: #334155;">Bills</span>
            </div>
            <div onclick="loadPage('reports')" class="shortcut-btn">
                <i class="fas fa-chart-pie" style="font-size: 1.5rem; color: #64748b;"></i>
                <span style="font-weight:700; color: #334155;">Reports</span>
            </div>
        </div>
    </div>

    <div class="table-card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="font-weight: 800; font-size: 1.1rem;">Live Transactions</h3>
            <span style="background:#dcfce7; color:#166534; padding:5px 15px; border-radius:20px; font-weight:700; font-size:0.75rem;">● Live</span>
        </div>
        
        <table style="width:100%;">
            <tbody>
                <?php
                $sql = "SELECT 'Printing' as type, amount FROM printing UNION ALL SELECT 'Recharge', amount FROM recharge ORDER BY amount DESC LIMIT 4";
                $res = $conn->query($sql);
                while($r = $res->fetch_assoc()){
                    $color = '#64748b'; $icon='fa-circle';
                    if($r['type']=='Printing') { $color='#3b82f6'; $icon='fa-print'; }
                    if($r['type']=='Recharge') { $color='#ea580c'; $icon='fa-mobile-alt'; }
                    
                    echo "<tr>
                        <td style='width:50px; color:$color; font-size:1.2rem;'><i class='fas $icon'></i></td>
                        <td style='font-size:1rem;'>{$r['type']}</td>
                        <td style='font-weight:800; font-size:1.1rem; text-align:right;'>₹ {$r['amount']}</td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>