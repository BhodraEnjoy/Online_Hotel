<?php
include "../includes/auth.php";
include "../config/db.php";
checkAuth(); 

if ($_SESSION['user']['role'] != 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

/* --- UPDATE STATUS LOGIC --- */

// 1. APPROVE LOGIC (Keeps room as 'booked')
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $conn->query("UPDATE bookings SET status='approved' WHERE id=$id");
    header("Location: manage_bookings.php?status=updated");
    exit;
}

// 2. CANCEL & RELEASE LOGIC (Makes room 'available' again)
if (isset($_GET['cancel'])) {
    $id = intval($_GET['cancel']);

    // Get the room_id first
    $res = $conn->query("SELECT room_id FROM bookings WHERE id = $id");
    $booking = $res->fetch_assoc();

    if ($booking) {
        $room_id = $booking['room_id'];

        // Start transaction for data integrity
        $conn->begin_transaction();
        try {
            // Update Booking Status
            $conn->query("UPDATE bookings SET status='cancelled' WHERE id=$id");
            
            // RELEASE THE ROOM (Critical Step)
            $conn->query("UPDATE rooms SET status='available' WHERE id=$room_id");

            $conn->commit();
            header("Location: manage_bookings.php?status=cancelled_and_released");
        } catch (Exception $e) {
            $conn->rollback();
            header("Location: manage_bookings.php?status=error");
        }
    }
    exit;
}

/* FETCH ALL BOOKINGS */
$sql = "SELECT b.*, u.name as guest_name, r.room_number, r.type
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN rooms r ON b.room_id = r.id
        ORDER BY b.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reservation Log | LuxeStay Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --bg: #0a0a0a;
            --card: #141414;
            --accent: #c4a661;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            color: #fff;
            padding: 40px;
        }

        .container { max-width: 1200px; margin: 0 auto; }

        .header-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header-area h1 { font-size: 2rem; font-weight: 700; margin: 0; }
        
        /* Message Toasts */
        .alert { padding: 15px; border-radius: 12px; margin-bottom: 20px; font-size: 0.9rem; font-weight: 600; text-align: center; }
        .alert-success { background: rgba(16, 185, 129, 0.1); color: var(--success); border: 1px solid var(--success); }

        .booking-table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
        .booking-table th { padding: 15px 20px; text-align: left; color: #444; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; }
        .booking-row { background: var(--card); transition: transform 0.3s ease; }
        .booking-row:hover { transform: scale(1.005); background: #1a1a1a; }
        .booking-row td { padding: 20px; border-top: 1px solid rgba(255,255,255,0.03); border-bottom: 1px solid rgba(255,255,255,0.03); }
        .booking-row td:first-child { border-radius: 16px 0 0 16px; border-left: 1px solid rgba(255,255,255,0.03); }
        .booking-row td:last-child { border-radius: 0 16px 16px 0; border-right: 1px solid rgba(255,255,255,0.03); }

        .status-badge { padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .status-approved { background: rgba(16, 185, 129, 0.1); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.2); }
        .status-cancelled { background: rgba(239, 68, 68, 0.1); color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.2); }
        .status-pending { background: rgba(245, 158, 11, 0.1); color: var(--warning); border: 1px solid rgba(245, 158, 11, 0.2); }

        .action-btn { text-decoration: none; font-size: 0.85rem; font-weight: 600; padding: 8px 14px; border-radius: 10px; transition: 0.3s; display: inline-flex; align-items: center; gap: 6px; }
        .btn-approve { color: var(--success); border: 1px solid rgba(16, 185, 129, 0.3); margin-right: 8px; }
        .btn-approve:hover { background: var(--success); color: #000; }
        .btn-cancel { color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.3); }
        .btn-cancel:hover { background: var(--danger); color: #fff; }

        .guest-info b { display: block; color: #fff; font-size: 1rem; }
        .guest-info span { color: #666; font-size: 0.85rem; }
        .room-chip { background: #222; padding: 4px 10px; border-radius: 6px; color: var(--accent); font-weight: 700; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-area">
        <div>
            <h1>Reservation Log</h1>
            <p>Approve check-ins or cancel to release suites back to inventory.</p>
        </div>
        <div>
            <a href="dashboard.php" style="color: var(--accent); text-decoration:none;"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'cancelled_and_released'): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Booking cancelled and Room is now Available for others.
        </div>
    <?php endif; ?>

    <table class="booking-table">
        <thead>
            <tr>
                <th>Guest Details</th>
                <th>Room Info</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { 
                $statusClass = "status-" . strtolower($row['status']);
            ?>
                <tr class="booking-row">
                    <td>
                        <div class="guest-info">
                            <b><?php echo htmlspecialchars($row['guest_name']); ?></b>
                            <span>Ref ID: #BK-<?php echo $row['id']; ?></span>
                        </div>
                    </td>
                    <td>
                        <span class="room-chip">Room <?php echo $row['room_number']; ?></span>
                        <div style="margin-top: 5px; font-size: 0.8rem; color: #666;">
                            Type: <?php echo $row['type']; ?>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge <?php echo $statusClass; ?>">
                            <?php echo strtoupper($row['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($row['status'] == 'pending') { ?>
                            <a href="?approve=<?php echo $row['id']; ?>" class="action-btn btn-approve">
                                <i class="fas fa-check"></i> Approve
                            </a>
                            <a href="?cancel=<?php echo $row['id']; ?>" class="action-btn btn-cancel" onclick="return confirm('Cancel this booking and release the room?')">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php } else { ?>
                            <span style="color: #444; font-size: 0.8rem; font-style: italic;">
                                <i class="fas fa-lock"></i> Processed
                            </span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>