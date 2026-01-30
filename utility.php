<?php
include('../config/db.php');
$q = $conn->query("SELECT * FROM utility ORDER BY id DESC LIMIT 10");
?>

<div class="split-layout">
    <div class="form-card">
        <h3 style="margin-bottom: 20px; font-weight: 800; background: linear-gradient(to right, #ec4899, #be185d); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            <i class="fas fa-file-invoice" style="color: #ec4899;"></i> Pay Bill
        </h3>
        
        <form action="ajax/save_utility.php" method="POST" class="ajax-form">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="input-group">
                <label>Customer Name</label>
                <input type="text" name="customer_name" placeholder="Enter Name" required>
            </div>

            <div class="input-group">
                <label>Service Type</label>
                <select name="service" required>
                    <option value="Electricity">Electricity Bill</option>
                    <option value="Water">Water Bill</option>
                    <option value="Gas">Gas Pipeline</option>
                    <option value="Internet">Broadband/WiFi</option>
                </select>
            </div>

            <div class="input-group">
                <label>Consumer ID / K-No</label>
                <input type="text" name="consumer_id" required placeholder="Ex: 123456789">
            </div>

            <div class="input-group">
                <label>Amount (₹)</label>
                <input type="number" name="amount" required style="color: #ec4899; font-weight: 700; background: #fdf2f8;">
            </div>
            
            <div class="input-group">
                <label>Remarks</label>
                <input type="text" name="remarks" placeholder="Optional notes...">
            </div>

            <button type="submit" class="btn-save" style="background: linear-gradient(135deg, #ec4899, #be185d); box-shadow: 0 10px 20px -5px rgba(190, 24, 93, 0.4);">
                Pay Bill
            </button>
            
            <div style="text-align: center; margin-top: 15px;">
                <a href="#" onclick="loadPage('utility')" style="font-size: 0.85rem; color: #94a3b8;">Reset Form</a>
            </div>
        </form>
    </div>

    <div class="table-card">
        <h3 style="margin-bottom: 20px; font-weight: 700; color: #ec4899;">Bill History</h3>
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>ID</th>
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
                    <td><span class="badge" style="background:#fce7f3; color:#be185d;"><?php echo $row['service']; ?></span></td>
                    <td style="font-family:monospace;"><?php echo $row['consumer_id']; ?></td>
                    <td style="font-weight:700;">₹ <?php echo $row['amount']; ?></td>
                    <td>
                        <button onclick='fillForm(`<?php echo $json; ?>`)' style="border:none; background:none; cursor:pointer; color: #ec4899; font-size: 1.1rem;"><i class="fas fa-edit"></i></button>
                        <button onclick="deleteRecord(<?php echo $row['id']; ?>, 'utility', 'utility')" style="border:none; background:none; cursor:pointer; color: #ef4444; margin-left: 10px; font-size: 1.1rem;"><i class="fas fa-trash-alt"></i></button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>