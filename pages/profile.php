<?php
include "../includes/auth.php";
include "../config/db.php"; // Added for potential database updates

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | LuxeStay</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --gold: #c4a661;
            --dark: #0a0a0a;
            --surface: #111111;
            --text-muted: #94a3b8;
            --glass: rgba(255, 255, 255, 0.03);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--dark);
            color: #ffffff;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .profile-container {
            width: 100%;
            max-width: 450px;
            background: var(--surface);
            border-radius: 30px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            text-align: center;
            position: relative;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }

        /* Avatar Section */
        .avatar-wrapper {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--gold), #8a6d3b);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2.5rem;
            color: #000;
            font-weight: 700;
            box-shadow: 0 10px 20px rgba(196, 166, 97, 0.2);
        }

        h2 {
            font-size: 1.8rem;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .role-badge {
            display: inline-block;
            background: var(--glass);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--gold);
            letter-spacing: 2px;
            border: 1px solid rgba(196, 166, 97, 0.3);
            margin-bottom: 30px;
        }

        /* Info Rows */
        .info-card {
            background: var(--glass);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: left;
        }

        .info-group {
            margin-bottom: 15px;
        }

        .info-group:last-child { margin-bottom: 0; }

        .label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            display: block;
            margin-bottom: 5px;
        }

        .value {
            font-size: 1rem;
            font-weight: 500;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .value i { color: var(--gold); width: 20px; }

        /* Action Buttons */
        .btn-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .btn {
            padding: 16px;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-gold {
            background: var(--gold);
            color: #000;
        }

        .btn-gold:hover {
            background: #fff;
            transform: translateY(-3px);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-muted);
        }

        .btn-outline:hover {
            border-color: var(--gold);
            color: #fff;
        }

    </style>
</head>
<body>

<div class="profile-container">
    <div class="avatar-wrapper">
        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
    </div>

    <h2>Account Details</h2>
    <span class="role-badge"><?php echo $user['role']; ?></span>

    <div class="info-card">
        <div class="info-group">
            <span class="label">Full Name</span>
            <div class="value"><i class="fas fa-user"></i> <?php echo htmlspecialchars($user['name']); ?></div>
        </div>
        
        <div style="height: 1px; background: rgba(255,255,255,0.05); margin: 15px 0;"></div>

        <div class="info-group">
            <span class="label">Email Address</span>
            <div class="value"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></div>
        </div>
    </div>

    <div class="btn-container">
        <?php if ($user['role'] === 'admin'): ?>
            <a href="../admin/dashboard.php" class="btn btn-gold">
                <i class="fas fa-chart-line"></i> Admin Dashboard
            </a>
        <?php else: ?>
            <a href="../dashboard.php" class="btn btn-gold">
                <i class="fas fa-th-large"></i> Guest Dashboard
            </a>
        <?php endif; ?>

        <a href="../logout.php" class="btn btn-outline">
            <i class="fas fa-sign-out-alt"></i> Sign Out
        </a>
    </div>
</div>

</body>
</html>