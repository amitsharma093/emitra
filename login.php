<?php
session_start();
if(isset($_SESSION['user_id'])){ header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | E-Mitra Pro</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Login Specific Styles to Center the Box */
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            /* Wahi Animated Gradient jo Dashboard me hai */
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            padding: 40px;
            width: 400px;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .login-card h2 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 30px;
            background: linear-gradient(to right, #6366f1, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .err { 
            background: #fee2e2; 
            color: #ef4444; 
            padding: 10px; 
            border-radius: 8px; 
            margin-top: 15px; 
            font-size: 0.9rem; 
            display: none; 
            font-weight: 600;
        }
    </style>
</head>
<body>
    
    <div class="login-card">
        <div style="font-size: 3rem; margin-bottom: 10px;">
            🚀
        </div>
        <h2>Welcome Back</h2>
        
        <form id="loginForm">
            <div class="input-group">
                <label style="text-align: left;">Username</label>
                <input type="text" name="username" placeholder="Enter Username" required>
            </div>
            
            <div class="input-group">
                <label style="text-align: left;">Password</label>
                <input type="password" name="password" placeholder="Enter Password" required>
            </div>
            
            <button type="submit" class="btn-save" style="margin-top: 20px;">
                Secure Login <i class="fas fa-arrow-right"></i>
            </button>
            
            <p class="err" id="errMsg"><i class="fas fa-exclamation-circle"></i> Invalid Username or Password</p>
        </form>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e){
            e.preventDefault();
            
            // Button Animation
            let btn = document.querySelector('.btn-save');
            let oldText = btn.innerHTML;
            btn.innerHTML = 'Checking...';
            btn.disabled = true;

            let fd = new FormData(this);
            
            fetch('ajax/auth_login.php', { method: 'POST', body: fd })
            .then(r => r.text())
            .then(d => {
                if(d.trim() === 'success') {
                    window.location.href = 'index.php';
                } else {
                    document.getElementById('errMsg').style.display = 'block';
                    document.getElementById('errMsg').innerHTML = d; // Show backend error
                    btn.innerHTML = oldText;
                    btn.disabled = false;
                }
            })
            .catch(err => {
                alert("System Error. Check Console.");
                btn.innerHTML = oldText;
                btn.disabled = false;
            });
        });
    </script>
</body>
</html>