<?php
// --- DEBUGGING ON ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// DB Connection
if(file_exists('config/db.php')){
    include('config/db.php');
} else {
    die("Error: config/db.php file nahi mili!");
}

// Login Check
if (!function_exists('checkLogin')) {
    session_start();
    function checkLogin(){
        if(!isset($_SESSION['user_id'])){
            header("Location: login.php");
            exit;
        }
    }
}
checkLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Mitra Pro | Dashboard</title>
    
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    
    <div class="layout-wrapper"> 
        
        <div class="sidebar">
            <div class="logo">
                <h2><i class="fas fa-shield-alt"></i> E-MITRA</h2>
            </div>
            
            <ul class="nav">
                <li onclick="loadPage('dashboard')" class="active"><i class="fas fa-th-large"></i> Dashboard</li>
                <li onclick="loadPage('recharge')"><i class="fas fa-mobile-alt"></i> Recharge</li>
                <li onclick="loadPage('printing')"><i class="fas fa-print"></i> Printing</li>
                <li onclick="loadPage('utility')"><i class="fas fa-lightbulb"></i> Utilities</li>
                <li onclick="loadPage('banking')"><i class="fas fa-university"></i> Banking</li>
                <li onclick="loadPage('reports')"><i class="fas fa-chart-line"></i> Analytics</li>
                <li onclick="loadPage('profile')"><i class="fas fa-cog"></i> Settings</li>
            </ul>

            <div class="logout">
                <a href="logout.php">
                    <div><i class="fas fa-sign-out-alt"></i> Logout</div>
                </a>
            </div>
        </div>

        <div class="main-content"> 
            
            <button class="mobile-menu-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>

            <div class="top-header">
                <div>
                    <h2 style="font-size: 1.4rem; font-weight: 800; color: #1e293b;">Hello, Admin! 👋</h2>
                    <p style="font-size: 0.9rem; color: #64748b;">System is running smoothly.</p>
                </div>
                
                <div onclick="loadPage('profile')" style="background:white; padding:5px 15px; border-radius:50px; display:flex; align-items:center; gap:10px; cursor:pointer; box-shadow:0 4px 10px rgba(0,0,0,0.05);">
                    <div style="width: 35px; height: 35px; background: #6366f1; border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold;">A</div>
                    <span style="font-weight: 700; font-size: 0.9rem;">Admin</span>
                </div>
            </div>

            <div id="content-area"></div>

            <div style="text-align: center; margin-top: 30px; color: #94a3b8; font-size: 0.8rem;">
                &copy; 2026 E-Mitra Pro Services
            </div>
        </div>

    </div>

    <div id="receiptModal" class="modal-overlay" style="display: none;">
        <div class="receipt-box">
            <div class="receipt-header">
                <h2>E-MITRA SEVA</h2>
                <p>Digital Services Point</p>
                <p>--------------------------------</p>
            </div>
            
            <div class="receipt-body">
                <div class="r-row"><span>Date:</span> <span id="r_date"></span></div>
                <div class="r-row"><span>Txn ID:</span> <span id="r_id"></span></div>
                <div class="r-row"><span>Service:</span> <span id="r_service"></span></div>
                <div class="r-row"><span>Number:</span> <span id="r_number"></span></div>
                <div class="r-row"><span>Details:</span> <span id="r_operator"></span></div>
                <p>--------------------------------</p>
                <div class="r-total">
                    <span>TOTAL PAID</span>
                    <span id="r_amount">₹ 0.00</span>
                </div>
                <p>--------------------------------</p>
            </div>

            <div class="receipt-footer">
                <p>Status: <span style="color:green; font-weight:bold;">SUCCESS</span></p>
                <p>Thank you!</p>
                <br>
                <button onclick="window.print()" class="print-btn-final">🖨️ Print Receipt</button>
                <button onclick="closeReceipt()" class="close-btn-final">❌ Close</button>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
</body>
</html>