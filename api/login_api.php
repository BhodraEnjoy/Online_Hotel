```php
<?php
header("Content-Type: application/json");

session_start();
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request"
    ]);
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if (empty($email) || empty($password)) {
    echo json_encode([
        "status" => "error",
        "message" => "Please enter email and password"
    ]);
    exit;
}

// Find user
$stmt = $conn->prepare(
    "SELECT id, name, email, password FROM users WHERE email = ?"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        // Automatically assign role based on email
        $role = (strtolower($email) === "admin@gmail.com")
            ? "admin"
            : "user";

        $_SESSION["user"] = [
            "id" => $user["id"],
            "name" => $user["name"],
            "email" => $user["email"],
            "role" => $role
        ];

        // Redirect based on role
        $redirect = ($role === "admin")
            ? "../admin/dashboard.php"
            : "../dashboard.php";

        echo json_encode([
            "status" => "success",
            "message" => "Login successful",
            "role" => $role,
            "redirect" => $redirect
        ]);

    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Incorrect email or password"
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Account not found"
    ]);
}

$stmt->close();
$conn->close();
?>
```