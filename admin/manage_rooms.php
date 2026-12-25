<?php
include "../includes/auth.php";
include "../config/db.php";
checkAuth(); 

if ($_SESSION['user']['role'] != 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

/* --- ADD ROOM LOGIC --- */
if (isset($_POST['add'])) {
    $room_number = $conn->real_escape_string($_POST['room_number']);
    $type = $conn->real_escape_string($_POST['type']);
    $price = $conn->real_escape_string($_POST['price']);
    
    $image_name = "default.jpg";
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . $_FILES['image']['name'];
        $target = "../assets/uploads/" . $image_name;
        
        if (!is_dir('../assets/uploads/')) {
            mkdir('../assets/uploads/', 0777, true);
        }
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    // Defaulting status to 'available' so it shows up in rooms.php immediately
    $sql = "INSERT INTO rooms (room_number, type, price, image, status) 
            VALUES ('$room_number', '$type', '$price', '$image_name', 'available')";
    
    if($conn->query($sql)) {
        header("Location: manage_rooms.php?success=1");
        exit;
    }
}

/* DELETE ROOM */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM rooms WHERE id=$id");
    header("Location: manage_rooms.php?deleted=1");
    exit;
}

$rooms = $conn->query("SELECT * FROM rooms ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Inventory | LuxeStay</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&family=Outfit:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --bg: #0f1115;
            --card: #1c212c;
            --accent: #c4a661;
            --danger: #ff4d4d;
            --success: #22c55e;
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg); color: #fff; padding: 40px; }
        .container { max-width: 1100px; margin: 0 auto; }

        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-flex h1 { font-family: 'Outfit', sans-serif; font-size: 1.8rem; margin: 0; }

        /* Form Styling */
        .admin-panel { background: var(--card); padding: 30px; border-radius: 24px; border: 1px solid rgba(255,255,255,0.05); margin-bottom: 40px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-top: 20px; }

        input, select { background: #12151c; border: 1px solid #2d343f; padding: 12px; border-radius: 10px; color: #fff; outline: none; }
        input:focus { border-color: var(--accent); }

        .btn-add { background: var(--accent); color: #000; border: none; padding: 12px; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.3s; }
        .btn-add:hover { background: #fff; transform: translateY(-2px); }

        /* Table Styling */
        .room-table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
        .room-table th { text-align: left; padding: 15px; color: #666; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
        .room-row { background: var(--card); transition: 0.3s; }
        .room-row td { padding: 15px; border-top: 1px solid rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.05); }
        .room-row td:first-child { border-radius: 15px 0 0 15px; }
        .room-row td:last-child { border-radius: 0 15px 15px 0; }

        .room-thumb { width: 70px; height: 50px; border-radius: 8px; object-fit: cover; }
        
        /* Status Badges */
        .status-pill { padding: 4px 10px; border-radius: 6px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
        .available { background: rgba(34, 197, 94, 0.1); color: var(--success); border: 1px solid rgba(34, 197, 94, 0.2); }
        .booked { background: rgba(196, 166, 97, 0.1); color: var(--accent); border: 1px solid rgba(196, 166, 97, 0.2); }

        .delete-link { color: var(--danger); text-decoration: none; padding: 8px; border-radius: 8px; transition: 0.3s; }
        .delete-link:hover { background: var(--danger); color: #fff; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-flex">
        <h1>Inventory <span>Management</span></h1>
        <a href="dashboard.php" style="color: var(--accent); text-decoration: none;"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>

    <div class="admin-panel">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <input name="room_number" placeholder="Room #" required>
                <input name="type" placeholder="Category (e.g. Presidential)" required>
                <input name="price" placeholder="Price ($)" required>
                <input type="file" name="image" accept="image/*">
                <button name="add" class="btn-add">Add Suite</button>
            </div>
        </form>
    </div>

    <table class="room-table">
        <thead>
            <tr>
                <th>Suite</th>
                <th>Category</th>
                <th>Nightly Rate</th>
                <th>Inventory Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($r = $rooms->fetch_assoc()) { ?>
                <tr class="room-row">
                    <td style="display: flex; align-items: center; gap: 15px;">
                        <img src="../assets/uploads/<?php echo $r['image']; ?>" class="room-thumb" alt="Room">
                        <span style="font-weight: 700;"><?php echo $r['room_number']; ?></span>
                    </td>
                    <td><span style="color: #9ca3af; font-size: 0.9rem;"><?php echo $r['type']; ?></span></td>
                    <td style="color: var(--accent); font-weight: 700;">$<?php echo number_format($r['price']); ?></td>
                    <td>
                        <span class="status-pill <?php echo $r['status']; ?>">
                            <?php echo $r['status']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="?delete=<?php echo $r['id']; ?>" class="delete-link" onclick="return confirm('Permanently remove this suite from inventory?')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>