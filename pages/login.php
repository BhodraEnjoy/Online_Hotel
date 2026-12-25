<?php
// Start output buffering to prevent header issues
ob_start();

// No whitespace or HTML before this point
session_start();
include "../config/db.php";

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Using real_escape_string for a layer of security, though Prepared Statements are recommended
    $email = $conn->real_escape_string($email);

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;

            if ($user['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../dashboard.php");
            }
            exit;
        } else {
            $error_message = "Wrong password. Please try again.";
        }
    } else {
        $error_message = "User not found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>LuxeStay | Premium Access</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #c4a661; 
            --primary-glow: rgba(196, 166, 97, 0.4);
            --bg-dark: #05070a;
            --card-bg: rgba(10, 12, 16, 0.75);
            --text-main: #f8fafc;
            --text-dim: #cbd5e1;
            --error: #ff4b4b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(5, 7, 10, 0.8) 0%, rgba(5, 7, 10, 0.4) 100%);
            z-index: 1;
        }

        .mesh-gradient {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            z-index: 2; pointer-events: none;
            background: radial-gradient(at 0% 0%, rgba(196, 166, 97, 0.15) 0px, transparent 50%),
                        radial-gradient(at 100% 100%, rgba(30, 58, 138, 0.1) 0px, transparent 50%);
            filter: blur(100px);
        }

        .login-wrapper { width: 100%; max-width: 440px; padding: 20px; z-index: 10; position: relative; }

        .main-card {
            background: var(--card-bg);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            padding: 45px;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.6);
            animation: cardEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes cardEntrance {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header { text-align: center; margin-bottom: 35px; }

        .logo-box {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #c4a661 0%, #8e733a 100%);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 20px var(--primary-glow);
        }

        .logo-box i { font-size: 28px; color: #111; }

        .header h1 { font-size: 28px; font-weight: 700; margin-bottom: 8px; }

        .header p { color: var(--text-dim); font-size: 14px; }

        .form-group { margin-bottom: 24px; }

        .form-group label {
            display: block; font-size: 11px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1.5px; color: var(--primary); margin-bottom: 8px; margin-left: 4px;
        }

        .input-container { position: relative; }

        .input-container i {
            position: absolute; left: 18px; top: 50%; transform: translateY(-50%);
            color: var(--text-dim); transition: color 0.3s;
        }

        .input-container input {
            width: 100%; padding: 16px 16px 16px 52px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px; color: #fff; font-size: 15px; outline: none; transition: all 0.3s;
        }

        .input-container input:focus {
            background: rgba(255, 255, 255, 0.08); border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-glow);
        }

        .input-container input:focus + i { color: var(--primary); }

        .flex-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; font-size: 14px; }

        .remember-me { display: flex; align-items: center; gap: 8px; cursor: pointer; color: var(--text-dim); }

        .remember-me input { accent-color: var(--primary); width: 16px; height: 16px; }

        .forgot-pass { color: var(--primary); text-decoration: none; font-weight: 600; }

        .btn-submit {
            width: 100%; padding: 16px; background: var(--primary);
            color: #111; border: none; border-radius: 16px;
            font-size: 16px; font-weight: 700; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            gap: 10px; transition: all 0.3s;
        }

        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 15px 30px rgba(196, 166, 97, 0.4); }

        .error-toast {
            background: rgba(255, 75, 75, 0.15); border: 1px solid rgba(255, 75, 75, 0.3);
            padding: 12px 16px; border-radius: 12px; color: #ff8e8e;
            font-size: 13px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;
            animation: shake 0.4s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .footer-text { text-align: center; margin-top: 30px; color: var(--text-dim); font-size: 14px; }

        .footer-text a { color: var(--primary); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

    <div class="overlay"></div>
    <div class="mesh-gradient"></div>

    <div class="login-wrapper">
        <div class="main-card">
            <header class="header">
                <div class="logo-box">
                    <i class="fas fa-crown"></i>
                </div>
                <h1>Welcome Back</h1>
                <p>Sign in to your LuxeStay sanctuary</p>
            </header>

            <?php if (!empty($error_message)): ?>
                <div class="error-toast">
                    <i class="fas fa-circle-exclamation"></i>
                    <span><?php echo htmlspecialchars($error_message); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Email Address</label>
                    <div class="input-container">
                        <input type="email" name="email" placeholder="your@email.com" required 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        <i class="far fa-envelope"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-container">
                        <input type="password" name="password" placeholder="••••••••" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>

                <div class="flex-row">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="#" class="forgot-pass">Forgot?</a>
                </div>

                <button type="submit" class="btn-submit">
                    Sign In
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div class="footer-text">
                New to LuxeStay? <a href="register.php">Create Account</a>
            </div>
        </div>
    </div>

    <script>
        // Smooth parallax effect on background
        document.addEventListener('mousemove', (e) => {
            const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
            const moveY = (e.clientY - window.innerHeight / 2) * 0.01;
            document.body.style.backgroundPosition = `calc(50% + ${moveX}px) calc(50% + ${moveY}px)`;
        });
    </script>
</body>
</html>
<?php
ob_end_flush();
?>