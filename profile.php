<?php
include('../config/db.php');
$id = $_SESSION['user_id'];
$q = $conn->query("SELECT * FROM users WHERE id='$id'");
$user = $q->fetch_assoc();

// Default values agar data khali ho to
$full_name = $user['full_name'] ?: 'Admin User';
$shop_name = $user['shop_name'] ?: 'E-Mitra Center';
$phone = $user['phone'] ?: 'Not Set';
$email = $user['email'] ?: 'Not Set';
$address = $user['address'] ?: 'Not Set';
?>

<div style="max-width: 800px; margin: 0 auto;">

    <div style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; padding: 40px; border-radius: 24px; text-align: center; margin-bottom: 30px; box-shadow: 0 10px 30px -5px rgba(99, 102, 241, 0.5); position: relative; overflow: hidden;">
        <i class="fas fa-circle" style="position: absolute; top: -20px; left: -20px; font-size: 150px; opacity: 0.1;"></i>
        <i class="fas fa-circle" style="position: absolute; bottom: -20px; right: -20px; font-size: 100px; opacity: 0.1;"></i>

        <div style="width: 100px; height: 100px; background: white; color: #6366f1; border-radius: 50%; font-size: 2.5rem; font-weight: 800; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
            <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
        </div>
        <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 5px;"><?php echo $full_name; ?></h2>
        <p style="opacity: 0.9; font-size: 1rem;"><i class="fas fa-store"></i> <?php echo $shop_name; ?></p>
    </div>

    <div id="view-section" class="form-card" style="width: 100%; animation: fadeIn 0.5s;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 15px;">
            <h3 style="color: var(--text-main); font-weight: 700;"><i class="fas fa-id-card"></i> Profile Details</h3>
            <button onclick="toggleEdit()" style="background: #eff6ff; color: #3b82f6; border: none; padding: 8px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.3s;">
                <i class="fas fa-edit"></i> Edit Profile
            </button>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="info-box">
                <label style="color: #64748b; font-size: 0.85rem; font-weight: 600;">Username</label>
                <div style="font-weight: 700; font-size: 1rem; color: #1e293b;"><?php echo $user['username']; ?></div>
            </div>
            <div class="info-box">
                <label style="color: #64748b; font-size: 0.85rem; font-weight: 600;">Mobile Number</label>
                <div style="font-weight: 700; font-size: 1rem; color: #1e293b;"><?php echo $phone; ?></div>
            </div>
            <div class="info-box">
                <label style="color: #64748b; font-size: 0.85rem; font-weight: 600;">Email ID</label>
                <div style="font-weight: 700; font-size: 1rem; color: #1e293b;"><?php echo $email; ?></div>
            </div>
            <div class="info-box">
                <label style="color: #64748b; font-size: 0.85rem; font-weight: 600;">Shop Address</label>
                <div style="font-weight: 700; font-size: 1rem; color: #1e293b;"><?php echo $address; ?></div>
            </div>
        </div>
    </div>

    <div id="edit-section" class="form-card" style="width: 100%; display: none; animation: slideUp 0.4s;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 15px;">
            <h3 style="color: var(--text-main); font-weight: 700;"><i class="fas fa-user-edit"></i> Edit Information</h3>
            <button onclick="toggleEdit()" style="background: #fee2e2; color: #ef4444; border: none; padding: 8px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.3s;">
                <i class="fas fa-times"></i> Cancel
            </button>
        </div>

        <form action="ajax/save_profile.php" method="POST" class="ajax-form">
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" value="<?php echo $full_name; ?>">
                </div>
                <div class="input-group">
                    <label>Shop Name</label>
                    <input type="text" name="shop_name" value="<?php echo $shop_name; ?>">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="input-group">
                    <label>Mobile Number</label>
                    <input type="text" name="phone" value="<?php echo $phone; ?>">
                </div>
                <div class="input-group">
                    <label>Email ID</label>
                    <input type="text" name="email" value="<?php echo $email; ?>">
                </div>
            </div>

            <div class="input-group">
                <label>Address</label>
                <input type="text" name="address" value="<?php echo $address; ?>">
            </div>

            <hr style="border: 0; border-top: 1px dashed #e2e8f0; margin: 20px 0;">
            <h4 style="margin-bottom: 15px; color: #6366f1;">Security Settings</h4>

            <div class="input-group">
                <label>Username (Login ID)</label>
                <input type="text" name="username" value="<?php echo $user['username']; ?>" required>
            </div>

            <div class="input-group">
                <label>New Password (Leave blank to keep same)</label>
                <input type="password" name="password" placeholder="******">
            </div>

            <button type="submit" class="btn-save" style="margin-top: 10px;">Save Changes</button>
        </form>
    </div>

</div>

<script>
    function toggleEdit() {
        let view = document.getElementById('view-section');
        let edit = document.getElementById('edit-section');

        if (view.style.display === 'none') {
            // Show View, Hide Edit
            view.style.display = 'block';
            edit.style.display = 'none';
        } else {
            // Show Edit, Hide View
            view.style.display = 'none';
            edit.style.display = 'block';
        }
    }
</script>

<style>
    .info-box {
        background: #f8fafc;
        padding: 15px;
        border-radius: 12px;
        border: 1px solid #f1f5f9;
    }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>