<?php
include "./includes/auth.php";

// Ensure database connection is available for session data if needed
include "./config/db.php"; 

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ./login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuxeStay | Guest Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --nav-bg: rgba(255, 255, 255, 0.7);
            --accent: #b59952;
            --dark: #121212;
            --text-muted: #6b7280;
            --bg: #faf9f6; /* Off-white linen color */
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            color: var(--dark);
            overflow-x: hidden;
        }

        /* --- Premium Navigation --- */
        .glass-nav {
            position: fixed;
            top: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 4rem;
            background: var(--nav-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            z-index: 1000;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .nav-logo {
            font-family: 'Cinzel', serif;
            font-size: 1.5rem;
            letter-spacing: 3px;
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .nav-links a:hover { color: var(--accent); }

        .btn-logout {
            border: 1px solid var(--dark);
            padding: 0.6rem 1.5rem;
            border-radius: 0px; /* Sharp edges look more premium */
            transition: 0.4s;
        }

        .btn-logout:hover {
            background: var(--dark);
            color: white !important;
        }

        /* --- Centered Hero Section --- */
        .hero-section {
            margin-top: 150px;
            text-align: center;
            padding: 0 2rem;
            margin-bottom: 5rem;
        }

        .hero-section span {
            font-size: 0.9rem;
            letter-spacing: 4px;
            color: var(--accent);
            text-transform: uppercase;
        }

        .hero-section h1 {
            font-family: 'Cinzel', serif;
            font-size: 3.5rem;
            margin: 1rem 0;
            font-weight: 400;
        }

        /* --- Luxury Card Grid --- */
        .main-grid {
            max-width: 1300px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            padding: 0 2rem 5rem 2rem;
        }

        .luxe-card {
            position: relative;
            background: white;
            padding: 4rem 2rem;
            text-align: center;
            text-decoration: none;
            color: inherit;
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.6s cubic-bezier(0.19, 1, 0.22, 1);
            overflow: hidden;
        }

        .luxe-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 0;
            background: #121212;
            transition: 0.5s;
            z-index: 0;
        }

        .luxe-card:hover::before { height: 100%; }

        .luxe-card:hover { transform: translateY(-10px); }

        .luxe-card:hover h3, .luxe-card:hover p, .luxe-card:hover .card-icon {
            color: white;
            position: relative;
            z-index: 1;
        }

        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 2rem;
            display: block;
            color: var(--accent);
            transition: 0.5s;
        }

        .luxe-card h3 {
            font-family: 'Cinzel', serif;
            font-size: 1.4rem;
            margin-bottom: 1rem;
            letter-spacing: 1px;
            transition: 0.5s;
        }

        .luxe-card p {
            font-size: 0.95rem;
            color: var(--text-muted);
            font-weight: 300;
            line-height: 1.8;
            transition: 0.5s;
        }

        /* --- Footer Section --- */
        .luxe-footer {
            padding: 4rem 2rem;
            background: #121212;
            color: white;
            text-align: center;
        }

        .footer-logo {
            font-family: 'Cinzel', serif;
            letter-spacing: 5px;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        @media (max-width: 992px) {
            .glass-nav { padding: 1rem 2rem; }
            .nav-links { display: none; } 
            .main-grid { grid-template-columns: 1fr; }
            .hero-section h1 { font-size: 2.5rem; }
        }
    </style>
</head>
<body>

    <nav class="glass-nav">
        <a href="dashboard.php" class="nav-logo">LUXESTAY</a>
        <div class="nav-links">
            <a href="pages/rooms.php">Rooms</a>
            <a href="pages/booking.php">My Stays</a>
            <a href="pages/profile.php">Account</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>

    <main>
        <section class="hero-section">
            <span>Welcome to Excellence</span>
            <h1>Mr./Ms. <?php echo htmlspecialchars(explode(' ', $_SESSION['user']['name'])[0]); ?></h1>
            <div style="width: 50px; height: 2px; background: var(--accent); margin: 2rem auto;"></div>
        </section>

        <div class="main-grid">
            <a href="pages/rooms.php" class="luxe-card">
                <span class="card-icon">✧</span>
                <h3>Accommodations</h3>
                <p>Discover our meticulously designed suites tailored for your ultimate relaxation.</p>
            </a>

            <a href="pages/booking.php" class="luxe-card">
                <span class="card-icon">✦</span>
                <h3>Reservations</h3>
                <p>Manage your itinerary and view the exquisite details of your upcoming visits.</p>
            </a>

            <a href="pages/profile.php" class="luxe-card">
                <span class="card-icon">❂</span>
                <h3>My Profile</h3>
                <p>Ensure your preferences are perfectly aligned with our world-class services.</p>
            </a>
        </div>
    </main>

    <footer class="luxe-footer">
        <div class="footer-logo">LUXESTAY</div>
        <p style="font-size: 0.7rem; letter-spacing: 2px; color: #666;">© 2026 THE LUXESTAY COLLECTION. ALL RIGHTS RESERVED.</p>
    </footer>

</body>
</html>