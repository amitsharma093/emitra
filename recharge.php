<?php
include('../config/db.php');
// Fetching all columns including customer_name and remarks
$q = $conn->query("SELECT * FROM recharge ORDER BY id DESC LIMIT 10");
?>

<div class="split-layout">
    <div class="form-card">
        <h3 style="margin-bottom: 20px; font-weight: 800; background: linear-gradient(to right, #f59e0b, #ea580c); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            <i class="fas fa-bolt" style="color: #ea580c;"></i> Recharge Entry
        </h3>
        
        <form action="ajax/save_recharge.php" method="POST" class="ajax-form">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="input-group">
                <label>Customer Name</label>
                <input type="text" name="customer_name" placeholder="Customer Name" required>
            </div>

            <div class="input-group">
                <label>Mobile Number</label>
                <input type="text" name="mobile" pattern="[0-9]{10}" placeholder="10 Digit Number" required>
            </div>
            
            <div class="input-group">
                <label>Operator</label>
                <select name="operator" id="operator_select" onchange="loadPlans()" required>
                    <option value="">Select Operator</option>
                    <option value="JIO">Jio</option>
                    <option value="AIRTEL">Airtel</option>
                    <option value="VI">Vi</option>
                    <option value="BSNL">BSNL</option>
                </select>
            </div>

            <div class="input-group">
                <label>Select Plan</label>
                <select id="plan_select" onchange="setAmount()">
                    <option value="">-- Select Operator First --</option>
                </select>
            </div>
            
            <div class="input-group">
                <label>Amount (₹)</label>
                <input type="number" name="amount" id="amount_field" required readonly style="background: #fff7ed; color: #ea580c; font-weight: 700;">
            </div>

            <div class="input-group">
                <label>Other Details / Remarks</label>
                <input type="text" name="remarks" placeholder="Optional notes...">
            </div>
            
            <button type="submit" class="btn-save" style="background: linear-gradient(135deg, #f59e0b, #ea580c); box-shadow: 0 10px 20px -5px rgba(234, 88, 12, 0.4);">
                Save Recharge
            </button>
            
            <div style="text-align: center; margin-top: 15px;">
                <a href="#" onclick="loadPage('recharge')" style="font-size: 0.85rem; color: #94a3b8;">Reset Form</a>
            </div>
        </form>
    </div>

    <div class="table-card">
        <h3 style="margin-bottom: 20px; font-weight: 700; color: #ea580c;">Recent Recharges</h3>
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Mobile</th>
                    <th>Operator</th>
                    <th>Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $q->fetch_assoc()){ 
                    // Prepare JSON for editing (htmlspecialchars prevents breaking JS)
                    $json = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                ?>
                <tr>
                    <td style="font-weight: 600; color: #334155;"><?php echo $row['customer_name']; ?></td>
                    <td><?php echo $row['mobile']; ?></td>
                    <td><span class="badge" style="background: #fff7ed; color: #ea580c;"><?php echo $row['operator']; ?></span></td>
                    <td style="font-weight: 700;">₹ <?php echo $row['amount']; ?></td>
                    <td>
                        <button onclick="fillForm('<?php echo $json; ?>')" style="border:none; background:none; cursor:pointer; color: #f59e0b; font-size: 1.1rem;">
                            <i class="fas fa-edit"></i>
                        </button>
                        
                        <button onclick="deleteRecord(<?php echo $row['id']; ?>, 'recharge', 'recharge')" style="border:none; background:none; cursor:pointer; color: #ef4444; margin-left: 10px; font-size: 1.1rem;">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>