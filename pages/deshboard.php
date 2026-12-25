<?php
// Since this file is in the root, we look directly into folders
include "includes/auth.php";
include "config/db.php";
checkAuth(); 

$user_id = $_SESSION['user']['id'];
$user_name = $_SESSION['user']['name'];

/* --- DATABASE QUERIES --- */
$count_query = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE user_id = '$user_id'");
$count_data = $count_query->fetch_assoc();
$total_bookings = $count_data['total'] ?? 0;

$recent_bookings = $conn->query("SELECT b.*, r.room_number, r.type 
                                FROM bookings b 
                                JOIN rooms r ON b.room_id = r.id 
                                WHERE b.user_id = '$user_id' 
                                ORDER BY b.id DESC LIMIT 3");

include "includes/header.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guest Experience | LuxeStay</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --bg: #050505;
            --card: #111111;
            --accent: #c4a661;
            --text-dim: #71717a;
            --sidebar-w: 280px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            color: #fff;
            display: flex;
            min-height: 100vh;
        }

        /* --- Sidebar Navigation --- */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--card);
            padding: 40px 20px;
            border-right: 1px solid #27272a;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-dim);
            text-decoration: none;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: 0.2s;
            font-weight: 500;
        }

        .nav-link:hover, .nav-link.active {
            background: #1a1a1a;
            color: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .nav-link.active { border: 1px solid rgba(196, 166, 97, 0.3); }
        .nav-link.active i { color: var(--accent); }

        /* --- Main UI --- */
        .main-content {
            margin-left: var(--sidebar-w);
            width: 100%;
            padding: 50px 80px;
        }

        .welcome-section { margin-bottom: 50px; }
        .welcome-section h1 { font-size: 2.2rem; font-weight: 700; }
        .welcome-section span { color: var(--accent); }

        /* --- Stat Cards (Outline Style) --- */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 60px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid #27272a;
            padding: 30px;
            border-radius: 20px;
            transition: 0.3s;
        }

        .stat-card:hover { border-color: var(--accent); }
        .stat-card h4 { color: var(--text-dim); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .stat-card h2 { font-size: 2rem; font-weight: 700; }

        /* --- Activity List --- */
        .activity-card {
            background: #0a0a0a;
            border: 1px solid #27272a;
            border-radius: 24px;
            padding: 30px;
        }

        .booking-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid #1a1a1a;
        }

        .booking-item:last-child { border-bottom: none; }

        .status-pill {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 6px;
            text-transform: uppercase;
        }

        .status-approved { background: rgba(34, 197, 94, 0.1); color: #4ade80; }
        .status-pending { background: rgba(196, 166, 97, 0.1); color: var(--accent); }

        .btn-prime {
            background: var(--accent);
            color: #000;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 700;
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div style="font-weight: 800; color: var(--accent); font-size: 1.4rem; margin-bottom: 40px; text-align: center;">LUXESTAY</div>
        
        <nav>
            <a href="dashboard.php" class="nav-link active">
                <i class="fas fa-columns"></i> Dashboard
            </a>
            <a href="pages/rooms.php" class="nav-link">
                <i class="fas fa-door-open"></i> Browse Suites
            </a>
            <a href="pages/booking.php" class="nav-link">
                <i class="fas fa-reception-4"></i> My Stays
            </a>
            <a href="pages/profile.php" class="nav-link">
                <i class="fas fa-user-gear"></i> Account
            </a>
        </nav>

        <a href="logout.php" class="nav-link" style="margin-top: auto; color: #f87171;">
            <i class="fas fa-power-off"></i> Logout
        </a>
    </aside>

    <main class="main-content">
        <section class="welcome-section">
            <h1>Bonjour, <span><?php echo htmlspecialchars($user_name); ?></span></h1>
            <p style="color: var(--text-dim);">Welcome to your private sanctuary portal.</p>
        </section>

        <section class="stats-row">
            <div class="stat-card">
                <h4>Total Reservations</h4>
                <h2><?php echo $total_bookings; ?></h2>
            </div>
            <div class="stat-card">
                <h4>Membership Level</h4>
                <h2>Silver</h2>
            </div>
            <div class="stat-card">
                <h4>Rewards Balance</h4>
                <h2><?php echo number_format($total_bookings * 225); ?> <small style="font-size: 0.8rem;">pts</small></h2>
            </div>
        </section>

        <div class="activity-card">
            <h3 style="margin-bottom: 20px;">Recent Itineraries</h3>
            
            <?php if ($recent_bookings->num_rows > 0): ?>
                <?php while ($b = $recent_bookings->fetch_assoc()): ?>
                    <div class="booking-item">
                        <div>
                            <div style="font-weight: 600;">Suite <?php echo $b['room_number']; ?></div>
                            <div style="color: var(--text-dim); font-size: 0.85rem;"><?php echo $b['type']; ?> Room</div>
                        </div>
                        <span class="status-pill status-<?php echo $b['status']; ?>">
                            <?php echo $b['status']; ?>
                        </span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 20px;">
                    <p style="color: var(--text-dim);">No active itineraries found.</p>
                    <a href="pages/rooms.php" class="btn-prime">Reserve a Suite</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>

<?php include "includes/footer.php"; ?>