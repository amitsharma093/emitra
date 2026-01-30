<?php
// 1. Session Fix: Check karega ki session pehle se start hai ya nahi
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Database Credentials
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "emitrapro_db"; // Make sure ye naam PHPMyAdmin me same ho

// 3. Connection
$conn = new mysqli($host, $user, $pass, $dbname);

// 4. Check Connection Error
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// 5. UTF-8 Support (Hindi text ke liye zaroori)
$conn->set_charset("utf8mb4");

// 6. Global Security Check Function
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        // Agar user login nahi hai, script yahin roko
        // Note: AJAX call me header redirect kaam nahi karta, isliye exit zaroori hai
        header("Location: login.php");
        exit();
    }
}
?>