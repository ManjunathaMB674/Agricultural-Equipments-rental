<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all users
$users_query = "SELECT id, name, email, role, aadhaar FROM users";
$users_result = $conn->query($users_query);

// Fetch all equipment
$equipment_query = "SELECT e.*, u.name as owner_name FROM equipment e JOIN users u ON e.owner_id = u.id";
$equipment_result = $conn->query($equipment_query);

// Fetch all bookings
$bookings_query = "SELECT b.*, u.name as farmer_name, e.name as equipment_name FROM bookings b JOIN users u ON b.farmer_id = u.id JOIN equipment e ON b.equipment_id = e.id";
$bookings_result = $conn->query($bookings_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Agriculture Rental</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
    </header>
    <nav>
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <h2>Welcome, Admin</h2>

        <h3>All Users</h3>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aadhaar</th>
            </tr>
            <?php while ($user = $users_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['name']; ?></td>
                <td><?php echo $user['email']; ?></td>
                <td><?php echo $user['role']; ?></td>
                <td><?php echo $user['aadhaar'] ?: 'N/A'; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <h3>All Equipment</h3>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Type</th>
                <th>Rent/Day</th>
                <th>Owner</th>
                <th>Availability</th>
            </tr>
            <?php while ($equipment = $equipment_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $equipment['id']; ?></td>
                <td><?php echo $equipment['name']; ?></td>
                <td><?php echo $equipment['type']; ?></td>
                <td><?php echo $equipment['rent_per_day']; ?></td>
                <td><?php echo $equipment['owner_name']; ?></td>
                <td><?php echo $equipment['availability_start'] . ' to ' . $equipment['availability_end']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <h3>All Bookings</h3>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Farmer</th>
                <th>Equipment</th>
                <th>Dates</th>
                <th>Status</th>
                <th>Total Cost</th>
            </tr>
            <?php while ($booking = $bookings_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $booking['id']; ?></td>
                <td><?php echo $booking['farmer_name']; ?></td>
                <td><?php echo $booking['equipment_name']; ?></td>
                <td><?php echo $booking['start_date'] . ' to ' . $booking['end_date']; ?></td>
                <td><?php echo $booking['status']; ?></td>
                <td><?php echo $booking['total_cost']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
