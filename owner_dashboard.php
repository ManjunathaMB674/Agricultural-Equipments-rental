<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

if ($user_role == 'owner') {
    // Owner's equipment
    $sql_equipment = "SELECT * FROM equipment WHERE owner_id = ?";
    $stmt = $conn->prepare($sql_equipment);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $equipment_result = $stmt->get_result();

    // Owner's bookings
    $sql_bookings = "SELECT b.*, e.name as equipment_name, u.name as farmer_name FROM bookings b JOIN equipment e ON b.equipment_id = e.id JOIN users u ON b.farmer_id = u.id WHERE e.owner_id = ? ORDER BY b.created_at DESC";
    $stmt = $conn->prepare($sql_bookings);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $bookings_result = $stmt->get_result();
} elseif ($user_role == 'admin') {
    // Admin sees all
    $equipment_result = $conn->query("SELECT e.*, u.name as owner_name FROM equipment e JOIN users u ON e.owner_id = u.id");
    $bookings_result = $conn->query("SELECT b.*, e.name as equipment_name, u.name as farmer_name, o.name as owner_name FROM bookings b JOIN equipment e ON b.equipment_id = e.id JOIN users u ON b.farmer_id = u.id JOIN users o ON e.owner_id = o.id ORDER BY b.created_at DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Owner Dashboard - Agriculture Rental</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1><?php echo $user_role == 'owner' ? 'Owner' : 'Admin'; ?> Dashboard</h1>
    </header>
    <nav>
        <a href="home.php">Dashboard</a>
        <?php if ($user_role == 'owner'): ?>
            <a href="add_equipment.php">Add Equipment</a>
        <?php endif; ?>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <h2><?php echo $user_role == 'owner' ? 'My Equipment' : 'All Equipment'; ?></h2>
        <?php if ($equipment_result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Rent/Day</th>
                    <?php if ($user_role == 'admin'): ?><th>Owner</th><?php endif; ?>
                    <th>Availability</th>
                </tr>
                <?php while ($row = $equipment_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['type']; ?></td>
                        <td>$<?php echo $row['rent_per_day']; ?></td>
                        <?php if ($user_role == 'admin'): ?><td><?php echo $row['owner_name']; ?></td><?php endif; ?>
                        <td><?php echo $row['availability_start']; ?> to <?php echo $row['availability_end']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No equipment found.</p>
        <?php endif; ?>

        <h2><?php echo $user_role == 'owner' ? 'Booking Requests' : 'All Bookings'; ?></h2>
        <?php if ($bookings_result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Equipment</th>
                    <th>Farmer</th>
                    <?php if ($user_role == 'admin'): ?><th>Owner</th><?php endif; ?>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Total Cost</th>
                    <th>Booking Status</th>
                    <th>Payment Status</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $bookings_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['equipment_name']; ?></td>
                        <td><?php echo $row['farmer_name']; ?></td>
                        <?php if ($user_role == 'admin'): ?><td><?php echo $row['owner_name']; ?></td><?php endif; ?>
                        <td><?php echo $row['start_date']; ?></td>
                        <td><?php echo $row['end_date']; ?></td>
                        <td>$<?php echo $row['total_cost']; ?></td>
                        <td><span class="booking-status status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        <td><span class="booking-status status-<?php echo $row['payment_status']; ?>"><?php echo ucfirst($row['payment_status']); ?></span></td>
                        <td>
                            <?php if ($row['status'] == 'pending'): ?>
                                <a href="approve_booking.php?id=<?php echo $row['id']; ?>&action=approve">Approve</a> |
                                <a href="approve_booking.php?id=<?php echo $row['id']; ?>&action=reject">Reject</a>
                            <?php elseif ($row['status'] == 'approved' && $row['payment_status'] == 'pending'): ?>
                                <a href="approve_booking.php?id=<?php echo $row['id']; ?>&action=mark_paid">Mark Paid</a>
                            <?php endif; ?>
                            <?php if ($row['payment_status'] == 'paid'): ?>
                                <a href="payment_bill.php?id=<?php echo $row['id']; ?>" target="_blank">View Bill</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No bookings found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
