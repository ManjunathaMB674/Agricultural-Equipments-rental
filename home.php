<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';
$user_role = $_SESSION['user_role'];
$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Agriculture Rental</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Welcome, <?php echo $_SESSION['user_name']; ?>!</h1>
    </header>
    <nav>
        <a href="home.php">Dashboard</a>
        <?php if ($user_role == 'farmer'): ?>
            <a href="view_equipment.php">View Equipment</a>
            <a href="my_bookings.php">My Bookings</a>
        <?php elseif ($user_role == 'owner'): ?>
            <a href="add_equipment.php">Add Equipment</a>
            <a href="owner_dashboard.php">My Equipment</a>
        <?php elseif ($user_role == 'admin'): ?>
            <a href="view_equipment.php">All Equipment</a>
            <a href="owner_dashboard.php">All Bookings</a>
        <?php endif; ?>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <h2>Dashboard</h2>
        <p>Welcome, <?php echo $_SESSION['user_name']; ?>! You are logged in as a <strong><?php echo ucfirst($user_role); ?></strong>.</p>
        <?php if ($user_role == 'farmer'): ?>
            <p>As a farmer, you can view available equipment and book them.</p>
        <?php elseif ($user_role == 'owner'): ?>
            <p>As an equipment owner, you can add equipment and manage bookings.</p>
        <?php elseif ($user_role == 'admin'): ?>
            <p>As an admin, you can manage users and equipment.</p>
            <a href="admin_dashboard.php">Go to Admin Dashboard</a>
        <?php endif; ?>
    </div>
</body>
</html>
