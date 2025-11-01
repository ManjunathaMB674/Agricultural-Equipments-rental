<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'farmer') {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT b.*, e.name as equipment_name, e.type FROM bookings b JOIN equipment e ON b.equipment_id = e.id WHERE b.farmer_id = ? ORDER BY b.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings - Agriculture Rental</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>My Bookings</h1>
    </header>
    <nav>
        <a href="home.php">Dashboard</a>
        <a href="view_equipment.php">View Equipment</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <h2>Your Booking History</h2>
        <?php if ($result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Equipment</th>
                    <th>Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Total Cost</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['equipment_name']; ?></td>
                        <td><?php echo $row['type']; ?></td>
                        <td><?php echo $row['start_date']; ?></td>
                        <td><?php echo $row['end_date']; ?></td>
                        <td>$<?php echo $row['total_cost']; ?></td>
                        <td><span class="booking-status status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        <td>
                            <?php if ($row['status'] == 'approved'): ?>
                                <button onclick="simulatePayment()">Simulate Payment</button>
                            <?php elseif ($row['status'] == 'pending'): ?>
                                <a href="cancel_booking.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Cancel this booking?')">Cancel</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No bookings found.</p>
        <?php endif; ?>
    </div>

    <script>
        function simulatePayment(bookingId) {
            if (confirm('Simulate payment for this booking?')) {
                alert('Payment Successful! Booking Confirmed.');
                // In a real app, this would redirect or update status
            }
        }
    </script>
</body>
</html>
