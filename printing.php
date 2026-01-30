<?php
include('../config/db.php');
$q = $conn->query("SELECT * FROM printing ORDER BY id DESC LIMIT 10");
?>

<div class="split-layout">
    <div class="form-card">
        <h3 style="margin-bottom: 20px; font-weight: 800; background: linear-gradient(to right, #3b82f6, #06b6d4); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            <i class="fas fa-print" style="color: #3b82f6;"></i> Print Job Entry
        </h3>
        
        <form action="ajax/save_print.php" method="POST" class="ajax-form">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="input-group">
                <label>Customer Name</label>
                <input type="text" name="customer_name" placeholder="Enter Name" required>
            </div>

            <div class="input-group">
                <label>Paper Type</label>
                <select name="type" required>
                    <option value="Black & White">Black & White (A4)</option>
                    <option value="Color">Color (A4)</option>
                    <option value="Photo">Photo Glossy (4x6)</option>
                    <option value="Xerox">Xerox (Photocopy)</option>
                </select>
            </div>

            <div class="input-group">
                <label>Pages / Qty</label>
                <input type="number" name="pages" id="p_pages" oninput="calcPrint()" required>
            </div>
            
            <div class="input-group">
                <label>Rate (₹)</label>
                <input type="number" name="rate" id="p_rate" value="10" oninput="calcPrint()" required>
            </div>
            
            <div class="input-group">
                <label>Total Amount (₹)</label>
                <input type="number" name="amount" id="p_amount" readonly style="background: #f0f9ff; font-weight:700; color: #0284c7;">
            </div>

            <div class="input-group">
                <label>Remarks</label>
                <input type="text" name="remarks" placeholder="Optional...">
            </div>
            
            <button type="submit" class="btn-save" style="background: linear-gradient(135deg, #3b82f6, #06b6d4); box-shadow: 0 10px 20px -5px rgba(6, 182, 212, 0.4);">
                Save Print Record
            </button>
            
            <div style="text-align: center; margin-top: 15px;">
                <a href="#" onclick="loadPage('printing')" style="font-size: 0.85rem; color: #94a3b8;">Reset Form</a>
            </div>
        </form>
    </div>

    <div class="table-card">
        <h3 style="margin-bottom: 20px; font-weight: 700; color: #3b82f6;">Recent Prints</h3>
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Type</th>
                    <th>Qty</th>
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
                    <td><span class="badge" style="background: #f0f9ff; color: #0284c7;"><?php echo $row['type']; ?></span></td>
                    <td><?php echo $row['pages']; ?></td>
                    <td style="font-weight:700;">₹ <?php echo $row['amount']; ?></td>
                    <td>
                        <button onclick='fillForm(`<?php echo $json; ?>`)' style="border:none; background:none; cursor:pointer; color: #3b82f6; font-size: 1.1rem;"><i class="fas fa-edit"></i></button>
                        <button onclick="deleteRecord(<?php echo $row['id']; ?>, 'printing', 'printing')" style="border:none; background:none; cursor:pointer; color: #ef4444; margin-left: 10px; font-size: 1.1rem;"><i class="fas fa-trash-alt"></i></button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function calcPrint(){
        let p = parseFloat(document.getElementById('p_pages').value) || 0;
        let r = parseFloat(document.getElementById('p_rate').value) || 0;
        document.getElementById('p_amount').value = (p * r).toFixed(2);
    }
</script>