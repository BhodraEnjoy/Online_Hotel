<?php
include "../includes/auth.php";
include "../config/db.php";

// 1. SECURITY: Ensure guest is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$success_msg = "";
$error_msg = "";

// 2. PROCESS PAYMENT & BOOKING
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_payment'])) {
    $room_id = intval($_POST['room_id']);
    $method = $_POST['method']; 
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    // Server-side Stay Duration Calculation
    $d1 = new DateTime($check_in);
    $d2 = new DateTime($check_out);
    $nights = $d1->diff($d2)->days;
    
    if ($nights <= 0) $nights = 1; // Safeguard

    // Fetch daily price from DB to prevent client-side tampering
    $price_query = $conn->query("SELECT price FROM rooms WHERE id = $room_id");
    $room_data = $price_query->fetch_assoc();
    $total_amount = $room_data['price'] * $nights;

    $conn->begin_transaction();

    try {
        // A. Insert Booking with 'pending' status
        $stmt1 = $conn->prepare("INSERT INTO bookings (user_id, room_id, check_in, check_out, total_price, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt1->bind_param("iissd", $user_id, $room_id, $check_in, $check_out, $total_amount);
        $stmt1->execute();
        $booking_id = $conn->insert_id;

        // B. Record the Payment
        $stmt2 = $conn->prepare("INSERT INTO payments (booking_id, amount, method, status) VALUES (?, ?, ?, 'pending')");
        $stmt2->bind_param("ids", $booking_id, $total_amount, $method); 
        $stmt2->execute();

        // C. Update Room Status to 'booked' (Removes it from the public gallery)
        $stmt3 = $conn->prepare("UPDATE rooms SET status = 'booked' WHERE id = ?");
        $stmt3->bind_param("i", $room_id);
        $stmt3->execute();

        $conn->commit();
        $success_msg = "Payment received! Your reservation for $nights nights is currently PENDING admin approval.";
        
    } catch (Exception $e) {
        $conn->rollback();
        $error_msg = "Reservation failed. Please try again or contact support.";
    }
}

// 3. FETCH ROOM DATA FOR DISPLAY
if (isset($_GET['room_id']) || isset($_POST['room_id'])) {
    $room_id = isset($_GET['room_id']) ? intval($_GET['room_id']) : intval($_POST['room_id']);
    $room_query = $conn->query("SELECT * FROM rooms WHERE id = $room_id");
    if ($room_query->num_rows > 0) {
        $room = $room_query->fetch_assoc();
        if ($room['status'] === 'booked' && !$success_msg) {
            $error_msg = "This suite is no longer available.";
        }
    } else {
        header("Location: rooms.php"); exit;
    }
} else {
    header("Location: rooms.php"); exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout | LuxeStay</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">

    <style>
        :root { --gold: #c4a661; --dark: #0a0a0a; --surface: #111; --text-dim: #94a3b8; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--dark); color: white; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        
        .checkout-container { background: var(--surface); border-radius: 24px; width: 100%; max-width: 480px; padding: 40px; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 20px 40px rgba(0,0,0,0.5); }
        .summary-box { background: rgba(255,255,255,0.03); padding: 20px; border-radius: 15px; margin-bottom: 25px; border-left: 4px solid var(--gold); }
        
        .date-section { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 10px; }
        .date-input-wrap { background: #1a1a1a; padding: 12px; border-radius: 12px; border: 1px solid #333; position: relative; cursor: pointer; }
        
        label { display: block; margin-bottom: 5px; font-size: 0.7rem; color: var(--gold); text-transform: uppercase; font-weight: 700; }
        input { width: 100%; background: transparent; border: none; color: white; outline: none; font-size: 1rem; }

        .total-display { text-align: right; margin: 25px 0; border-top: 1px dashed #333; padding-top: 15px; }
        .total-price { font-size: 2rem; font-weight: 700; color: #fff; }

        .payment-tabs { display: flex; gap: 8px; margin-bottom: 20px; background: #000; padding: 5px; border-radius: 10px; }
        .tab-btn { flex: 1; padding: 10px; border: none; background: transparent; color: var(--text-dim); border-radius: 8px; cursor: pointer; font-size: 0.75rem; font-weight: 600; }
        .tab-btn.active { background: var(--gold); color: #000; }

        .method-content { display: none; }
        .method-content.active { display: block; }

        .btn-pay { width: 100%; padding: 18px; background: var(--gold); border: none; border-radius: 12px; font-weight: 700; cursor: pointer; color: #000; text-transform: uppercase; transition: 0.3s; }
        .btn-pay:hover { background: #fff; transform: translateY(-2px); }
        
        .qr-container { text-align: center; background: white; padding: 15px; border-radius: 12px; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="checkout-container">
    <?php if ($success_msg): ?>
        <div style="text-align: center;">
            <div style="font-size: 4rem; margin-bottom: 15px;">⏳</div>
            <h2 style="color: var(--gold);">Booking Pending</h2>
            <p style="color: var(--text-dim); margin-bottom: 25px;"><?php echo $success_msg; ?></p>
            <a href="booking.php" class="btn-pay" style="display:block; text-decoration:none; text-align:center;">Check Status</a>
        </div>
    <?php elseif ($error_msg): ?>
        <div style="text-align: center;">
            <h2 style="color: #f87171;">System Error</h2>
            <p><?php echo $error_msg; ?></p>
            <a href="rooms.php" style="color: var(--gold); text-decoration:none;">← Back to Rooms</a>
        </div>
    <?php else: ?>
        
        <h2 style="margin-bottom: 25px;">Finalize Reservation</h2>
        
        <div class="summary-box">
            <label>You are booking</label>
            <div style="font-size: 1.2rem; font-weight: 600;">Suite <?php echo $room['room_number']; ?></div>
            <div style="font-size: 0.85rem; color: var(--text-dim);">$<?php echo number_format($room['price']); ?> / night</div>
        </div>

        <form action="payment.php" method="POST" id="payForm">
            <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
            <input type="hidden" name="process_payment" value="1">
            <input type="hidden" id="method_input" name="method" value="card">

            <div class="date-section">
                <div class="date-input-wrap">
                    <label>Check-In</label>
                    <input type="text" name="check_in" id="check_in" placeholder="Set Date" required>
                </div>
                <div class="date-input-wrap">
                    <label>Check-Out</label>
                    <input type="text" name="check_out" id="check_out" placeholder="Set Date" required>
                </div>
            </div>

            <div class="total-display">
                <div style="font-size: 0.8rem; color: var(--text-dim);">Total for <span id="night_count">0</span> nights</div>
                <div class="total-price">$<span id="final_total"><?php echo number_format($room['price']); ?></span></div>
            </div>

            <div class="payment-tabs">
                <button type="button" class="tab-btn active" onclick="setMethod('card')">Credit Card</button>
                <button type="button" class="tab-btn" onclick="setMethod('qr')">Wechat/Alipay Pay</button>
            </div>

            <div id="card-area" class="method-content active">
                <input type="text" placeholder="Card Number" style="background:#1a1a1a; border:1px solid #333; margin-bottom:10px; padding:12px; border-radius:10px; width:100%; box-sizing:border-box; color:white;">
                <div style="display:flex; gap:10px; margin-bottom:20px;">
                    <input type="text" placeholder="MM/YY" style="background:#1a1a1a; border:1px solid #333; padding:12px; border-radius:10px; flex:1; color:white;">
                    <input type="password" placeholder="CVV" style="background:#1a1a1a; border:1px solid #333; padding:12px; border-radius:10px; flex:1; color:white;">
                </div>
                <button type="submit" class="btn-pay">Pay</button>
            </div>

            <div id="qr-area" class="method-content">
                <div class="qr-container">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=LuxeStay-QR-Payment" alt="QR">
                </div>
                <p style="text-align:center; color: var(--text-dim); font-size: 0.8rem; margin-bottom:15px;">Scan to pay. Approval will be processed once funds clear.</p>
                <button type="submit" class="btn-pay">Confirm Sent</button>
            </div>
        </form>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    const dailyPrice = <?php echo $room['price']; ?>;

    const cin = flatpickr("#check_in", {
        minDate: "today",
        dateFormat: "Y-m-d",
        onChange: function(selectedDates, dateStr) {
            cout.set("minDate", dateStr);
        }
    });

    const cout = flatpickr("#check_out", {
        minDate: "today",
        dateFormat: "Y-m-d",
        onChange: function() {
            updateTotal();
        }
    });

    function updateTotal() {
        const d1 = new Date(document.getElementById('check_in').value);
        const d2 = new Date(document.getElementById('check_out').value);
        if (d1 && d2 && d2 > d1) {
            const nights = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24));
            document.getElementById('night_count').innerText = nights;
            document.getElementById('final_total').innerText = (nights * dailyPrice).toLocaleString();
        }
    }

    function setMethod(m) {
        document.getElementById('method_input').value = m;
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.method-content').forEach(c => c.classList.remove('active'));
        event.currentTarget.classList.add('active');
        if(m === 'card') {
            document.getElementById('card-area').classList.add('active');
        } else {
            document.getElementById('qr-area').classList.add('active');
        }
    }
</script>

</body>
</html>