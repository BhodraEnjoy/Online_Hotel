<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkAuth() {
    // Get the name of the current file
    $current_page = basename($_SERVER['PHP_SELF']);

    // If the user is NOT logged in AND they are NOT already on the login page
    if (!isset($_SESSION['user']) && $current_page !== 'login.php') {
        header("Location: /Online_Hotel/pages/login.php");
        exit;
    }
    
    // Optional: If they ARE logged in and try to visit login.php, send them to dashboard
    if (isset($_SESSION['user']) && $current_page === 'login.php') {
        if ($_SESSION['user']['role'] === 'admin') {
            header("Location: /Online_Hotel/admin/dashboard.php");
        } else {
            header("Location: /Online_Hotel/dashboard.php");
        }
        exit;
    }
}

// Run the check automatically
checkAuth();
?>