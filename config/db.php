
<?php

$host = "127.0.0.1";
$user = "root";
$pass = ""; // Use your actual MySQL root password
$db   = "hostel_db";
$port = 3307;

try {
    $conn = new mysqli($host, $user, $pass, $db, $port);
    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

?>
