<?php
// --- CONFIG & DATA ---
include('../config/db.php');

$default_start = date('Y-m-01'); 
$default_end = date('Y-m-d');
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : $default_start;
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : $default_end;

// SQL QUERY
$sql = "
    SELECT 'Recharge' as category, customer_name, operator as details, amount, remarks, created_at FROM recharge WHERE created_at BETWEEN '$start_date' AND '$end_date'
    UNION ALL
    SELECT 'Printing' as category, customer_name, type as details, amount, remarks, created_at FROM printing WHERE created_at BETWEEN '$start_date' AND '$end_date'
    UNION ALL
    SELECT 'Utility' as category, customer_name, service as details, amount, remarks, created_at FROM utility WHERE created_at BETWEEN '$start_date' AND '$end_date'
    UNION ALL
    SELECT 'Banking' as category, customer_name, bank_name as details, amount, remarks, created_at FROM banking WHERE created_at BETWEEN '$start_date' AND '$end_date'
    ORDER BY created_at DESC
";

$result = $conn->query($sql);
$transactions = [];
$cat_totals = ['Recharge' => 0, 'Printing' => 0, 'Utility' => 0, 'Banking' => 0];
$total_revenue = 0;

if($result) {
    while($row = $result->fetch_assoc()) {
        $transactions[] = $row;
        $total_revenue += $row['amount'];
        $cat = $row['category'];
        if(isset($cat_totals[$cat])) $cat_totals[$cat] += $row['amount'];
    }
}
$total_count = count($transactions);
$chart_data = json_encode(array_values($cat_totals));
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
    <div>
        <h2 style="font-weight: 800; color: var(--text-main);">Analytics Report</h2>
        <p style="color: var(--text-light);">From <?php echo date('d M', strtotime($start_date)); ?> to <?php echo date('d M', strtotime($end_date)); ?></p>
    </div>

    <form id="filterForm" style="display: flex; gap: 10px; background: white; padding: 10px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); align-items: center;">
        <input type="date" name="start_date" value="<?php echo $start_date; ?>" style="border:1px solid #ddd; padding:8px; border-radius:6px;">
        <span>to</span>
        <input type="date" name="end_date" value="<?php echo $end_date; ?>" style="border:1px solid #ddd; padding:8px; border-radius:6px;">
        <button type="button" onclick="applyFilter()" id="filterBtn" style="background: #4f46e5; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-weight: 600;">Filter</button>
    </form>
</div>

<div class="dashboard-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 30px;">
    <div style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 25px; border-radius: 20px;">
        <p style="opacity: 0.8;">Total Revenue</p>
        <h2 style="font-size: 2rem;">₹ <?php echo number_format($total_revenue); ?></h2>
    </div>
    <div style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; padding: 25px; border-radius: 20px;">
        <p style="opacity: 0.8;">Transactions</p>
        <h2 style="font-size: 2rem;"><?php echo $total_count; ?></h2>
    </div>
    <div style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 25px; border-radius: 20px;">
        <p style="opacity: 0.8;">Avg Value</p>
        <h2 style="font-size: 2rem;">₹ <?php echo $total_count > 0 ? number_format($total_revenue / $total_count, 0) : 0; ?></h2>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px; margin-bottom: 30px;">
    <div class="table-card" style="padding: 20px;">
        <h3 style="margin-bottom: 15px; color: #64748b;">Revenue Breakdown</h3>
        <div style="position: relative; height: 300px; width: 100%;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
    <div class="table-card" style="padding: 20px;">
        <h3 style="margin-bottom: 15px; color: #64748b;">Service Share</h3>
        <div style="position: relative; height: 300px; width: 100%;">
            <canvas id="shareChart"></canvas>
        </div>
    </div>
</div>

<div class="table-card">
    <h3>Transaction Details</h3>
    <table style="width: 100%; margin-top: 15px;">
        <thead>
            <tr style="text-align: left; color: #64748b;"><th>Service</th><th>Customer</th><th>Details</th><th style="text-align:right;">Amount</th></tr>
        </thead>
        <tbody>
            <?php foreach($transactions as $row): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 10px;"><?php echo $row['category']; ?></td>
                <td><?php echo $row['customer_name'] ?: 'Guest'; ?></td>
                <td style="color: #666;"><?php echo $row['details']; ?></td>
                <td style="text-align: right; font-weight: bold;">₹ <?php echo $row['amount']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    (function() {
        const chartData = <?php echo $chart_data; ?>;
        const labels = ['Recharge', 'Printing', 'Utility', 'Banking'];

        // Function to Draw Charts
        function initCharts() {
            console.log("Drawing Charts...");
            
            const ctx1 = document.getElementById('revenueChart');
            const ctx2 = document.getElementById('shareChart');

            if (window.myRevChart) window.myRevChart.destroy();
            if (window.myPieChart) window.myPieChart.destroy();

            if (ctx1) {
                window.myRevChart = new Chart(ctx1, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Revenue',
                            data: chartData,
                            backgroundColor: ['#f59e0b', '#3b82f6', '#ec4899', '#6366f1'],
                            borderRadius: 5
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            }

            if (ctx2) {
                window.myPieChart = new Chart(ctx2, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: chartData,
                            backgroundColor: ['#f59e0b', '#3b82f6', '#ec4899', '#6366f1'],
                            borderWidth: 0
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
                });
            }
        }

        // --- CHECK IF LIBRARY IS LOADED ---
        if (typeof Chart === 'undefined') {
            console.log("Chart.js not found. Loading manually...");
            
            let script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
            script.onload = function() {
                console.log("Library Loaded. Initializing...");
                initCharts();
            };
            document.head.appendChild(script);
        } else {
            // Already loaded
            initCharts();
        }
    })();

    // Filter Logic
    function applyFilter() {
        let btn = document.getElementById('filterBtn');
        let form = document.getElementById('filterForm');
        btn.innerText = 'Loading...';
        
        let fd = new FormData(form);
        fetch('pages/reports.php', { method: 'POST', body: fd })
        .then(r => r.text())
        .then(html => {
            let content = document.getElementById('content-area');
            content.innerHTML = html;
            
            // Re-execute scripts
            let scripts = content.querySelectorAll("script");
            scripts.forEach(s => {
                let ns = document.createElement("script");
                ns.textContent = s.textContent;
                document.body.appendChild(ns);
            });
        });
    }
</script>