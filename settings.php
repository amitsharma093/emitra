<?php
include('../config/db.php');
$q = $conn->query("SELECT * FROM settings WHERE id=1");
$data = $q->fetch_assoc();
?>
<div class="page-header">
    <div class="page-title">System Settings</div>
</div>

<div class="split-layout">
    
    <div class="form-card">
        <h3 style="margin-bottom:20px;"><i class="fas fa-store"></i> Shop Configuration</h3>
        <form action="ajax/save_settings.php" method="POST" class="ajax-form">
            <div class="input-group">
                <label>Shop / Center Name</label>
                <input type="text" name="shop_name" value="<?php echo $data['shop_name']; ?>" required>
            </div>
            <div class="input-group">
                <label>Contact Number</label>
                <input type="text" name="contact" value="<?php echo $data['contact']; ?>" required>
            </div>
            <div class="input-group">
                <label>Address</label>
                <input type="text" name="address" value="<?php echo $data['address']; ?>">
            </div>
            <button type="submit" class="btn-save">Update Details</button>
        </form>
    </div>

    <div class="form-card">
        <h3 style="margin-bottom:20px;"><i class="fas fa-lock"></i> Admin Security</h3>
        <p style="margin-bottom:15px; font-size:0.85rem; color:#6b7280;">Leave blank if you don't want to change password.</p>
        <form action="ajax/save_password.php" method="POST" class="ajax-form">
            <div class="input-group">
                <label>New Username</label>
                <input type="text" name="username" placeholder="New Username">
            </div>
            <div class="input-group">
                <label>New Password</label>
                <input type="password" name="password" placeholder="New Password">
            </div>
            <button type="submit" class="btn-save" style="background:#dc2626;">Update Security</button>
        </form>
    </div>

</div>