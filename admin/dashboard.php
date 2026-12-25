
<?php
include "../includes/auth.php";
include "../config/db.php";

// Check authentication
checkAuth();

// Only admin can access this dashboard
if (!isset($_SESSION['user']['role']) ||
    $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

// 1. Count Pending Bookings
$pending_res = $conn->query("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE status = 'pending'
");

$pending_count = $pending_res->fetch_assoc()['total'] ?? 0;


// 2. Calculate Total Revenue
// bookings table has no total_price column.
// Use the associated room price instead.
$revenue_res = $conn->query("
    SELECT COALESCE(SUM(r.price), 0) AS total
    FROM bookings b
    INNER JOIN rooms r ON b.room_id = r.id
    WHERE b.status = 'approved'
");

$total_revenue = $revenue_res->fetch_assoc()['total'] ?? 0;


// 3. Count Booked Rooms
$rooms_res = $conn->query("
    SELECT COUNT(*) AS total
    FROM rooms
    WHERE status = 'booked'
");

$booked_rooms = $rooms_res->fetch_assoc()['total'] ?? 0;


// 4. Count Registered Users
$users_res = $conn->query("
    SELECT COUNT(*) AS total
    FROM users
    WHERE role = 'user'
");

$total_guests = $users_res->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LuxeStay | Admin Intelligence</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Outfit:wght@500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --bg: #0f1115;
            --sidebar: #161920;
            --accent: #d4af37;
            --accent-glow: rgba(212, 175, 55, 0.2);
            --card: #1c212c;
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
            --transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            --danger: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            color: var(--text-main);
            display: flex;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--sidebar);
            height: 100vh;
            position: fixed;
            padding: 2.5rem 1.5rem;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255,255,255,0.05);
            z-index: 1000;
        }

        .brand {
            font-family: 'Outfit', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent);
            letter-spacing: -0.5px;
            margin-bottom: 3rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-group {
            list-style: none;
            flex-grow: 1;
        }

        .nav-item {
            text-decoration: none;
            color: var(--text-muted);
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-radius: 16px;
            margin-bottom: 8px;
            font-weight: 500;
            transition: var(--transition);
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(255,255,255,0.05);
            color: #fff;
            transform: translateX(5px);
        }

        .nav-item.active {
            background: linear-gradient(135deg, var(--accent), #b8860b);
            color: #000;
            box-shadow: 0 10px 20px var(--accent-glow);
        }

        .logout-btn {
            background: rgba(239,68,68,0.08);
            color: #ff6b6b;
            text-decoration: none;
            padding: 15px;
            border-radius: 16px;
            text-align: center;
            font-weight: 600;
            border: 1px solid rgba(239,68,68,0.1);
            transition: var(--transition);
        }

        .logout-btn:hover {
            background: #ff6b6b;
            color: #fff;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            width: calc(100% - 280px);
            padding: 3rem 4rem;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Statistics */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 4rem;
        }

        .stat-card {
            background: var(--card);
            padding: 1.5rem;
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.03);
        }

        .stat-card small {
            color: var(--text-muted);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-card h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.8rem;
            margin-top: 5px;
        }

        .stat-card .trend {
            font-size: 0.8rem;
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .pending-alert {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.2);
        }

        .pending-alert h2 {
            color: var(--danger);
        }

        /* Management Cards */
        .management-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .control-card {
            background: var(--card);
            border-radius: 30px;
            padding: 2.5rem 2rem;
            text-decoration: none;
            color: inherit;
            border: 1px solid rgba(255,255,255,0.03);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .control-card:hover {
            transform: translateY(-10px);
            border-color: var(--accent);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .icon-box {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,0.03);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: var(--accent);
            margin-bottom: 1.5rem;
            transition: var(--transition);
        }

        .control-card:hover .icon-box {
            background: var(--accent);
            color: #000;
            transform: scale(1.1);
        }

        .notification-badge {
            background: var(--danger);
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.7rem;
            margin-left: auto;
        }

        /* Responsive */
        @media (max-width: 1000px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .main-content {
                padding: 2rem;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 75px;
                padding: 1.5rem 0.5rem;
            }

            .brand span,
            .nav-item span,
            .logout-btn span {
                display: none;
            }

            .nav-item {
                justify-content: center;
                padding: 14px 5px;
            }

            .notification-badge {
                display: none;
            }

            .main-content {
                margin-left: 75px;
                width: calc(100% - 75px);
                padding: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="brand">
            <i class="fas fa-crown"></i>
            <span>LUXESTAY</span>
        </div>

        <nav class="nav-group">

            <a href="dashboard.php" class="nav-item active">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="manage_rooms.php" class="nav-item">
                <i class="fas fa-bed"></i>
                <span>Rooms</span>
            </a>

            <a href="manage_users.php" class="nav-item">
                <i class="fas fa-user-shield"></i>
                <span>Users</span>
            </a>

            <a href="manage_bookings.php" class="nav-item">
                <i class="fas fa-calendar-check"></i>
                <span>Bookings</span>

                <?php if ($pending_count > 0): ?>
                    <span class="notification-badge">
                        <?php echo $pending_count; ?>
                    </span>
                <?php endif; ?>
            </a>

        </nav>

        <a href="../logout.php" class="logout-btn">
            <i class="fas fa-power-off"></i>
            <span>Log Out</span>
        </a>

    </aside>


    <!-- Main Content -->
    <main class="main-content">

        <header style="margin-bottom: 3rem;">

            <p style="color: var(--accent); font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 2px;">
                Administrator Portal
            </p>

            <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem;">
                Intelligence <span>Overview</span>
            </h1>

            <p style="color: var(--text-muted); margin-top: 10px;">
                Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!
            </p>

        </header>


        <!-- Statistics Cards -->
        <section class="stats-grid">

            <div class="stat-card <?php echo ($pending_count > 0) ? 'pending-alert' : ''; ?>">

                <small>Pending Approvals</small>

                <h2><?php echo $pending_count; ?></h2>

                <div class="trend" style="color: <?php echo ($pending_count > 0) ? 'var(--danger)' : 'var(--text-muted)'; ?>;">
                    <i class="fas fa-exclamation-circle"></i>
                    Needs Action
                </div>

            </div>


            <div class="stat-card">

                <small>Total Revenue</small>

                <h2>$<?php echo number_format((float)$total_revenue, 2); ?></h2>

                <div class="trend" style="color: #22c55e;">
                    <i class="fas fa-arrow-up"></i>
                    Approved Funds
                </div>

            </div>


            <div class="stat-card">

                <small>Active Occupancy</small>

                <h2><?php echo $booked_rooms; ?> Rooms</h2>

                <div class="trend" style="color: var(--accent);">
                    <i class="fas fa-door-open"></i>
                    Currently Booked
                </div>

            </div>


            <div class="stat-card">

                <small>Registered Guests</small>

                <h2><?php echo $total_guests; ?></h2>

                <div class="trend" style="color: var(--text-muted);">
                    <i class="fas fa-users"></i>
                    Total Profiles
                </div>

            </div>

        </section>


        <!-- Management Cards -->
        <section class="management-grid">

            <a href="manage_rooms.php" class="control-card">

                <div class="icon-box">
                    <i class="fas fa-hotel"></i>
                </div>

                <h3>Inventory</h3>

                <p>Curate suites and adjust seasonal pricing models.</p>

            </a>


            <a href="manage_bookings.php" class="control-card"
               style="border-color: <?php echo ($pending_count > 0) ? 'rgba(239,68,68,0.3)' : 'rgba(255,255,255,0.03)'; ?>;">

                <div class="icon-box">
                    <i class="fas fa-concierge-bell"></i>
                </div>

                <h3>Reservations</h3>

                <p>
                    Review <?php echo $pending_count; ?>
                    new requests and manage check-ins.
                </p>

            </a>


            <a href="manage_users.php" class="control-card">

                <div class="icon-box">
                    <i class="fas fa-shield-halved"></i>
                </div>

                <h3>Security</h3>

                <p>Manage staff access and audit guest accounts.</p>

            </a>

        </section>

    </main>

</body>
</html>
