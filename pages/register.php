<?php
include "../config/db.php";

$message = ""; 
$status = ""; // To track success/error for the refresh logic

if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password)
            VALUES ('$name', '$email', '$password')";

    if ($conn->query($sql)) {
        $message = "Registered successfully! ";
        $status = "success";
    } else {
        $message = "Error: " . $conn->error;
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | LuxeStay</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #c4a661;
            --dark: #0a0a0a;
            --surface: rgba(17, 17, 17, 0.85);
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #ffffff;
            background-image: linear-gradient(rgba(10, 10, 10, 0.75), rgba(10, 10, 10, 0.75)), 
                              url('https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .register-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .auth-card {
            background: var(--surface);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px rgba(0,0,0,0.6);
            text-align: center;
        }

        .brand-icon {
            color: var(--gold);
            font-size: 3rem;
            margin-bottom: 12px;
            display: inline-block;
            filter: drop-shadow(0 0 10px rgba(196, 166, 97, 0.4));
            animation: crownFloat 4s ease-in-out infinite, crownGlow 4s ease-in-out infinite;
        }

        @keyframes crownFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes crownGlow {
            0%, 100% { filter: drop-shadow(0 0 5px rgba(196, 166, 97, 0.4)); }
            50% { filter: drop-shadow(0 0 20px rgba(196, 166, 97, 0.8)); }
        }

        h2 { font-size: 2.2rem; margin: 0 0 8px 0; font-weight: 700; letter-spacing: -1px; }
        p.subtitle { color: var(--text-muted); font-size: 0.95rem; margin-bottom: 30px; }

        .status-msg { padding: 14px; border-radius: 12px; font-size: 0.85rem; margin-bottom: 25px; }
        .status-success { background: rgba(74, 222, 128, 0.15); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.3); }
        .status-error { background: rgba(248, 113, 113, 0.15); color: #f87171; border: 1px solid rgba(248, 113, 113, 0.3); }

        form { text-align: left; }
        input {
            width: 100%; padding: 16px; background: rgba(26, 26, 26, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 14px;
            color: white; font-size: 1rem; margin-bottom: 20px; outline: none; box-sizing: border-box;
        }
        input:focus { border-color: var(--gold); background: rgba(34, 34, 34, 0.9); }

        button {
            width: 100%; padding: 18px; background: var(--gold); color: #000;
            border: none; border-radius: 14px; font-weight: 700; font-size: 1.1rem;
            cursor: pointer; transition: 0.3s ease; margin-top: 10px;
        }
        button:hover { background: #ffffff; transform: translateY(-2px); }

        .login-link { margin-top: 25px; font-size: 0.9rem; color: var(--text-muted); }
        .login-link a { color: var(--gold); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

<div class="register-container">
    <div class="auth-card">
        <i class="fas fa-crown brand-icon"></i>
        <h2>Register</h2>
        <p class="subtitle">Experience the pinnacle of luxury</p>

        <?php if ($message): ?>
            <div class="status-msg <?php echo ($status == 'success') ? 'status-success' : 'status-error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input name="name" placeholder="Full Name" required>
            <input name="email" type="email" placeholder="Email Address" required>
            <input name="password" type="password" placeholder="Password" required>
            <button type="submit">Create Account</button>
        </form>

        <div class="login-link">
            Already a member? <a href="login.php">Sign In</a>
        </div>
    </div>
</div>

<?php if ($status === "success"): ?>
<script>
    setTimeout(function() {
        window.location.href = 'register.php'; // Or redirect to login.php
    }, 2000); // 2000 milliseconds = 2 seconds
</script>
<?php endif; ?>

</body>
</html>