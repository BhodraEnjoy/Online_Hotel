<?php
include "../includes/auth.php";
include "../config/db.php";
checkAuth(); 

if ($_SESSION['user']['role'] != 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

/* DELETE USER LOGIC */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Prevent admin from deleting themselves accidentally
    if ($id != $_SESSION['user']['id']) {
        $conn->query("DELETE FROM users WHERE id=$id");
        header("Location: manage_users.php?msg=deleted");
    } else {
        header("Location: manage_users.php?error=self_delete");
    }
}

$users = $conn->query("SELECT * FROM users ORDER BY role ASC, name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Directory | LuxeStay Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --bg: #0a0a0a;
            --card: #141414;
            --accent: #c4a661;
            --admin-color: #8b5cf6; /* Purple for Admins */
            --user-color: #3b82f6;  /* Blue for Users */
            --danger: #ef4444;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            color: #fff;
            padding: 40px;
        }

        .container { max-width: 1000px; margin: 0 auto; }

        .page-header {
            margin-bottom: 40px;
            border-bottom: 1px solid #222;
            padding-bottom: 20px;
        }

        .page-header h1 { font-size: 2.2rem; font-weight: 700; margin: 0; }
        .page-header p { color: #666; margin-top: 5px; }

        /* --- User Card Layout --- */
        .user-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .user-item {
            background: var(--card);
            padding: 20px 30px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid rgba(255,255,255,0.03);
            transition: 0.3s;
        }

        .user-item:hover {
            border-color: rgba(196, 166, 97, 0.3);
            background: #1a1a1a;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        /* Avatar Generator based on Role */
        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: 700;
        }

        .avatar-admin { background: rgba(139, 92, 246, 0.1); color: var(--admin-color); }
        .avatar-user { background: rgba(59, 130, 246, 0.1); color: var(--user-color); }

        .details b { display: block; font-size: 1.1rem; margin-bottom: 2px; }
        .details span { color: #666; font-size: 0.9rem; }

        /* --- Role Badges --- */
        .role-badge {
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .role-admin { border: 1px solid var(--admin-color); color: var(--admin-color); }
        .role-user { border: 1px solid var(--user-color); color: var(--user-color); }

        /* --- Delete Action --- */
        .delete-btn {
            color: #444;
            text-decoration: none;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            transition: 0.3s;
        }

        .delete-btn:hover {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        /* Alert styling */
        .alert {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: center;
        }
        .error { background: rgba(239, 68, 68, 0.1); color: var(--danger); border: 1px solid var(--danger); }
    </style>
</head>
<body>

<div class="container">
    <header class="page-header">
        <h1>User Directory</h1>
        <p>Manage access levels and account security for LuxeStay.</p>
    </header>

    <?php if(isset($_GET['error'])): ?>
        <div class="alert error">Security Alert: You cannot delete your own administrative account.</div>
    <?php endif; ?>

    <div class="user-list">
        <?php while ($u = $users->fetch_assoc()) { 
            $is_admin = ($u['role'] == 'admin');
            $avatar_class = $is_admin ? 'avatar-admin' : 'avatar-user';
            $role_class = $is_admin ? 'role-admin' : 'role-user';
            $initial = strtoupper(substr($u['name'], 0, 1));
        ?>
            <div class="user-item">
                <div class="user-info">
                    <div class="avatar <?php echo $avatar_class; ?>">
                        <?php echo $initial; ?>
                    </div>
                    <div class="details">
                        <b><?php echo htmlspecialchars($u['name']); ?></b>
                        <span><?php echo htmlspecialchars($u['email']); ?></span>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 30px;">
                    <span class="role-badge <?php echo $role_class; ?>">
                        <?php echo $u['role']; ?>
                    </span>

                    <?php if ($u['id'] != $_SESSION['user']['id']): ?>
                        <a href="?delete=<?php echo $u['id']; ?>" 
                           class="delete-btn" 
                           onclick="return confirm('Permanently remove this user?')">
                            <i class="fas fa-user-minus"></i>
                        </a>
                    <?php else: ?>
                        <span style="font-size: 0.7rem; color: var(--accent); font-weight: 700;">YOU</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
</body>
</html>

