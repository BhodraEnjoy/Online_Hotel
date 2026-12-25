<?php
header("Content-Type: application/json");
include "../config/db.php";

$sql = "SELECT * FROM rooms";
$result = $conn->query($sql);

$rooms = [];

while ($row = $result->fetch_assoc()) {
    $rooms[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $rooms
]);
?>