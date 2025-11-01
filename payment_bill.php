<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$booking_id = $_GET['id'];

// Fetch booking details with payment info
$sql = "SELECT b.*, e.name as equipment_name, u.name as farmer_name, o.name as owner_name, e.rent_per_day
        FROM bookings b
        JOIN equipment e ON b.equipment_id = e.id
        JOIN users u ON b.farmer_id = u.id
        JOIN users o ON e.owner_id = o.id
        WHERE b.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Booking not found.");
}

$booking = $result->fetch_assoc();

// Calculate rental days
$start_date = new DateTime($booking['start_date']);
$end_date = new DateTime($booking['end_date']);
$interval = $start_date->diff($end_date);
$rental_days = $interval->days + 1; // Include both start and end dates

$total_cost = $booking['total_cost'];
$rent_per_day = $booking['rent_per_day'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Bill - Agriculture Rental</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .bill-container {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .bill-header {
            text-align: center;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .bill-details {
            margin-bottom: 30px;
        }
        .bill-details table {
            width: 100%;
            border-collapse: collapse;
        }
        .bill-details th, .bill-details td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .bill-total {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }
        .payment-status {
            text-align: center;
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
        }
        .status-paid {
            background-color: #4CAF50;
            color: white;
        }
        .status-pending {
            background-color: #FF9800;
            color: white;
        }
        @media print {
            body { background: white; }
            .bill-container { box-shadow: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="bill-container">
            <div class="bill-header">
                <h1>Agriculture Equipment Rental</h1>
                <h2>Payment Bill</h2>
                <p>Bill ID: #<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></p>
            </div>

            <div class="bill-details">
                <h3>Booking Details</h3>
                <table>
                    <tr>
                        <th>Farmer Name:</th>
                        <td><?php echo $booking['farmer_name']; ?></td>
                    </tr>
                    <tr>
                        <th>Equipment:</th>
                        <td><?php echo $booking['equipment_name']; ?></td>
                    </tr>
                    <tr>
                        <th>Owner:</th>
                        <td><?php echo $booking['owner_name']; ?></td>
                    </tr>
                    <tr>
                        <th>Rental Period:</th>
                        <td><?php echo $booking['start_date']; ?> to <?php echo $booking['end_date']; ?> (<?php echo $rental_days; ?> days)</td>
                    </tr>
                    <tr>
                        <th>Rent per Day:</th>
                        <td>$<?php echo number_format($rent_per_day, 2); ?></td>
                    </tr>
                </table>
            </div>

            <div class="bill-total">
                <strong>Total Amount: $<?php echo number_format($total_cost, 2); ?></strong>
            </div>

            <div class="payment-status <?php echo $booking['payment_status'] == 'paid' ? 'status-paid' : 'status-pending'; ?>">
                Payment Status: <?php echo ucfirst($booking['payment_status']); ?>
                <?php if ($booking['payment_status'] == 'paid' && $booking['payment_date']): ?>
                    <br>Payment Date: <?php echo date('Y-m-d H:i:s', strtotime($booking['payment_date'])); ?>
                <?php endif; ?>
            </div>

            <div class="no-print" style="text-align: center; margin-top: 30px;">
                <button onclick="window.print()" style="margin-right: 10px;">Print Bill</button>
                <a href="owner_dashboard.php"><button>Back to Dashboard</button></a>
            </div>
        </div>
    </div>
</body>
</html>
