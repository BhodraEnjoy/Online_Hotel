<?php
include "../includes/auth.php";
include "../config/db.php";

// 1. SECURITY: Ensure guest is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// 2. DATA FETCH: Join rooms and bookings to show dates and total price
$sql = "SELECT b.id, r.room_number, r.type, b.total_price, b.status, b.created_at, b.check_in, b.check_out 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.id 
        WHERE b.user_id = ? 
        ORDER BY b.created_at DESC";

$stmt_fetch = $conn->prepare($sql);
$stmt_fetch->bind_param("i", $user_id);
$stmt_fetch->execute();
$result = $stmt_fetch->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reservations | LuxeStay</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --gold: #c4a661; 
            --dark: #0a0a0a; 
            --surface: #111; 
            --text-muted: #94a3b8; 
            --pending: #ffc107;
            --approved: #4ade80;
            --cancelled: #f87171;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--dark); 
            color: white; 
            margin: 0; 
            padding: 40px; 
        }
        
        .container { max-width: 1100px; margin: 0 auto; }
        
        h1 { 
            font-family: 'Cinzel', serif; 
            font-weight: 400; 
            letter-spacing: 2px; 
            margin-bottom: 30px; 
            border-bottom: 1px solid #222; 
            padding-bottom: 15px; 
        }
        
        /* Table Design */
        .table-card { 
            background: var(--surface); 
            border-radius: 20px; 
            border: 1px solid rgba(255,255,255,0.05); 
            overflow: hidden; 
        }

        table { width: 100%; border-collapse: collapse; }
        
        th { 
            background: rgba(255,255,255,0.02); 
            color: var(--gold); 
            text-align: left; 
            padding: 20px; 
            font-size: 0.75rem; 
            text-transform: uppercase; 
            letter-spacing: 1.5px; 
        }

        td { 
            padding: 20px; 
            border-bottom: 1px solid #222; 
            font-size: 0.9rem; 
        }

        /* Status Badge Logic */
        .status-badge {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-pending { background: rgba(255, 193, 7, 0.1); color: var(--pending); border: 1px solid rgba(255, 193, 7, 0.2); }
        .status-approved { background: rgba(74, 222, 128, 0.1); color: var(--approved); border: 1px solid rgba(74, 222, 128, 0.2); }
        .status-cancelled { background: rgba(248, 113, 113, 0.1); color: var(--cancelled); border: 1px solid rgba(248, 113, 113, 0.2); }

        .date-text { display: block; font-size: 0.85rem; color: #fff; margin-top: 4px; }
        .date-label { font-size: 0.65rem; color: var(--gold); text-transform: uppercase; font-weight: 700; }

        .price-tag { font-weight: 700; color: #fff; font-size: 1.1rem; }

        .btn-back { 
            display: inline-block; 
            margin-top: 30px; 
            color: var(--gold); 
            text-decoration: none; 
            font-size: 0.9rem; 
            transition: 0.3s; 
        }
        .btn-back:hover { color: #fff; transform: translateX(-5px); }
    </style>
</head>
<body>

<div class="container">
    <h1>Your Reservations</h1>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Suite</th>
                    <th>Stay Dates</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Booking Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 600;">Room <?php echo $row['room_number']; ?></div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo $row['type']; ?></div>
                            </td>

                            <td>
                                <div>
                                    <span class="date-label">Check-In:</span>
                                    <span class="date-text"><?php echo date('M d, Y', strtotime($row['check_in'])); ?></span>
                                </div>
                                <div style="margin-top: 8px;">
                                    <span class="date-label">Check-Out:</span>
                                    <span class="date-text"><?php echo date('M d, Y', strtotime($row['check_out'])); ?></span>
                                </div>
                            </td>

                            <td>
                                <span class="price-tag">$<?php echo number_format($row['total_price'], 2); ?></span>
                            </td>

                            <td>
                                <?php 
                                    $status = strtolower($row['status']);
                                    $badge_class = "status-pending";
                                    $icon = "fa-clock";

                                    if ($status == 'approved') {
                                        $badge_class = "status-approved";
                                        $icon = "fa-check-circle";
                                    } elseif ($status == 'cancelled' || $status == 'refunded') {
                                        $badge_class = "status-cancelled";
                                        $icon = "fa-times-circle";
                                    }
                                ?>
                                <span class="status-badge <?php echo $badge_class; ?>">
                                    <i class="fas <?php echo $icon; ?>"></i>
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>

                            <td style="color: var(--text-muted); font-size: 0.8rem;">
                                <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 60px; color: var(--text-muted);">
                            <i class="fas fa-bed" style="font-size: 2rem; display: block; margin-bottom: 10px; opacity: 0.2;"></i>
                            You haven't made any reservations yet.<br>
                            <a href="rooms.php" style="color: var(--gold); text-decoration: none; margin-top: 10px; display: inline-block;">Find your suite →</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="../dashboard.php" class="btn-back">
        <i class="fas fa-arrow-left" style="margin-right: 8px;"></i> Return to Guest Portal
    </a>
</div>

</body>
</html>