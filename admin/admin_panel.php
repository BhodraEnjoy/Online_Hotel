<?php
include "../includes/auth.php";
checkAuth();
include "../includes/header.php";

/* extra safety */
if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../dashboard.php");
    exit;
}
?>

<h2>Admin Panel 🛠️</h2>

<p>Welcome Admin: <?php echo $_SESSION['user']['name']; ?></p>

<ul>
    <li><a href="manage_rooms.php">Manage Rooms</a></li>
    <li><a href="manage_users.php">Manage Users</a></li>
    <li><a href="manage_bookings.php">Manage Bookings</a></li>
</ul>

<a href="../logout.php">Logout</a>

<?php include "../includes/footer.php"; ?>