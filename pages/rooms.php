<?php
include "../includes/auth.php";
include "../config/db.php";

// 1. UPDATED SQL: Only fetch rooms where status is 'available'
// This ensures rooms disappear immediately after a successful payment
$sql = "SELECT * FROM rooms WHERE status = 'available' ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Your Suite | LuxeStay</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.03);
            --gold: #c4a661;
            --gold-hover: #e5c782;
            --dark-deep: #0a0a0a;
            --surface: #111111;
            --text-muted: #94a3b8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--dark-deep);
            color: #ffffff;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 80px auto;
            padding: 0 20px;
        }

        /* --- Header Section --- */
        .section-title {
            text-align: center;
            margin-bottom: 70px;
        }

        .section-title p {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 5px;
            font-size: 0.8rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .section-title h1 {
            font-family: 'Cinzel', serif;
            font-size: 3rem;
            font-weight: 400;
            letter-spacing: 2px;
        }

        .title-divider {
            width: 60px;
            height: 2px;
            background: var(--gold);
            margin: 25px auto;
        }

        /* --- Room Grid --- */
        .room-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
        }

        .room-card {
            background: var(--surface);
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            position: relative;
        }

        .room-card:hover {
            transform: translateY(-15px);
            border-color: var(--gold);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        }

        /* Image Styling */
        .image-container {
            width: 100%;
            height: 280px;
            overflow: hidden;
            position: relative;
        }

        .room-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1.2s ease;
        }

        .room-card:hover .room-img {
            transform: scale(1.1);
        }

        /* Floating Badge */
        .price-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(12px);
            padding: 8px 18px;
            border-radius: 12px;
            border: 1px solid var(--gold);
            font-weight: 700;
            color: var(--gold);
            z-index: 2;
        }

        /* Status Label (New) */
        .status-label {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            background: rgba(74, 222, 128, 0.2);
            color: #4ade80;
            border: 1px solid #4ade80;
            z-index: 2;
        }

        /* Content Details */
        .room-details {
            padding: 35px;
        }

        .room-details h3 {
            font-family: 'Cinzel', serif;
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #fff;
        }

        .room-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding-bottom: 20px;
        }

        .room-meta span {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .room-meta i {
            color: var(--gold);
            font-size: 1rem;
        }

        /* Reservation Button */
        .btn-book {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 18px;
            background: var(--gold);
            color: #000;
            text-decoration: none;
            border-radius: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.85rem;
            transition: 0.4s;
        }

        .btn-book:hover {
            background: #ffffff;
            color: #000;
            box-shadow: 0 10px 20px rgba(196, 166, 97, 0.2);
        }

        /* Empty State */
        .no-rooms {
            grid-column: 1 / -1;
            text-align: center;
            padding: 100px;
            border: 1px dashed var(--text-muted);
            border-radius: 20px;
            color: var(--text-muted);
        }

        @media (max-width: 768px) {
            .container { margin: 40px auto; }
            .section-title h1 { font-size: 2.2rem; }
            .room-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="container">
    <header class="section-title">
        <p>Curated Excellence</p>
        <h1>Our Luxury Suites</h1>
        <div class="title-divider"></div>
    </header>

    <div class="room-grid">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="room-card">
                    <div class="image-container">
                        <div class="status-label">Available</div>

                        <div class="price-badge">
                            $<?php echo number_format($row['price']); ?> 
                            <span style="font-size: 0.7rem; font-weight: 400; opacity: 0.8;">/ NIGHT</span>
                        </div>
                        <img src="../assets/uploads/<?php echo !empty($row['image']) ? $row['image'] : 'default.jpg'; ?>" 
                             alt="Luxury Suite" 
                             class="room-img"
                             onerror="this.src='../assets/uploads/default.jpg'">
                    </div>

                    <div class="room-details">
                        <h3>Room <?php echo htmlspecialchars($row['room_number']); ?></h3>
                        
                        <div class="room-meta">
                            <span><i class="fas fa-crown"></i> <?php echo htmlspecialchars($row['type']); ?></span>
                            <span><i class="fas fa-wifi"></i> Ultra-Fast WiFi</span>
                        </div>

                        <a href="payment.php?room_id=<?php echo $row['id']; ?>" class="btn-book">
                            Reserve Suite <i class="fas fa-chevron-right" style="margin-left: 10px;"></i>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-rooms">
                <i class="fas fa-hotel" style="font-size: 3rem; margin-bottom: 20px;"></i>
                <h2>Fully Booked</h2>
                <p>All our suites are currently occupied. Please check back later.</p>
                <a href="../index.php" style="color: var(--gold); margin-top: 20px; display: block; text-decoration: none;">Return Home</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>