<?php
header("Content-Type: application/json");
session_start();
include "../config/db.php";

if (!isset($_SESSION['user'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Not logged in"
    ]);
    exit;
}

if ($_POST) {

    $user_id = $_SESSION['user']['id'];
    $room_id = $_POST['room_id'];

    // simple booking insert
    $sql = "INSERT INTO bookings (user_id, room_id, status)
            VALUES ('$user_id', '$room_id', 'pending')";

    if ($conn->query($sql)) {
        echo json_encode([
            "status" => "success",
            "message" => "Booking created"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => $conn->error
        ]);
    }
}
?>