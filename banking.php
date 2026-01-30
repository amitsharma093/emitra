<?php
include('../config/db.php');
$q = $conn->query("SELECT * FROM banking ORDER BY id DESC LIMIT 10");
?>

<div class="split-layout">
    <div class="form-card">
        <h3 style="margin-bottom: 20px; font-weight: 800; background: linear-gradient(to right, #6366f1, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            <i class="fas fa-university" style="color: #6366f1;"></i> Money Transfer
        </h3>
        
        <form action="ajax/save_banking.php" method="POST" class="ajax-form">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="input-group">
                <label>Customer Name</label>
                <input type="text" name="customer_name" placeholder="Sender Name" required>
            </div>

            <div class="input-group">
                <label>Select Bank</label>
                <select name="bank_name" required>
                    <option value="SBI">State Bank of India (SBI)</option>
                    <option value="HDFC">HDFC Bank</option>
                    <option value="ICICI">ICICI Bank</option>
                    <option value="PNB">Punjab National Bank</option>
                    <option value="BOB">Bank of Baroda</option>
                    <option value="Paytm">Paytm Payments Bank</option>
                    <option value="Other">Other Bank</option>
                </select>
            </div>

            <div class="input-group">
                <label>Account Number / UPI ID</label>
                <input type="text" name="account" placeholder="Enter Account No." required>
            </div>

            <div class="input-group">
                <label>Amount (₹)</label>
                <input type="number" name="amount" required style="color: #6366f1; font-weight: 700; background: #eef2ff;">
            </div>
            
            <div class="input-group">
                <label>Remarks / UTR No.</label>
                <input type="text" name="remarks" placeholder="Optional notes...">
            </div>

            <button type="submit" class="btn-save" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4);">
                Process Transfer
            </button>
            
            <div style="text-align: center; margin-top: 15px;">
                <a href="#" onclick="loadPage('banking')" style="font-size: 0.85rem; color: #94a3b8;">Reset Form</a>
            </div>
        </form>
    </div>

    <div class="table-card">
        <h3 style="margin-bottom: 20px; font-weight: 700; color: #6366f1;">Recent Transactions</h3>
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Bank</th>
                    <th>Account</th>
                    <th>Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $q->fetch_assoc()){ 
                    $json = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); 
                ?>
                <tr>
                    <td style="font-weight: 600; color: #334155;"><?php echo $row['customer_name']; ?></td>
                    <td><span class="badge" style="background:#eef2ff; color:#4338ca;"><?php echo $row['bank_name']; ?></span></td>
                    <td style="font-family:monospace;"><?php echo $row['account']; ?></td>
                    <td style="font-weight:700;">₹ <?php echo $row['amount']; ?></td>
                    <td>
                        <button onclick='fillForm(`<?php echo $json; ?>`)' style="border:none; background:none; cursor:pointer; color: #6366f1; font-size: 1.1rem;"><i class="fas fa-edit"></i></button>
                        <button onclick="deleteRecord(<?php echo $row['id']; ?>, 'banking', 'banking')" style="border:none; background:none; cursor:pointer; color: #ef4444; margin-left: 10px; font-size: 1.1rem;"><i class="fas fa-trash-alt"></i></button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>