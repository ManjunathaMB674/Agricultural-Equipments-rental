<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'farmer') {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$equipment_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Check if user has Aadhaar
$stmt = $conn->prepare("SELECT aadhaar FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
if (!$user['aadhaar']) {
    $error = "Aadhaar number is required to book equipment. Please update your profile.";
} else {
    // Get equipment details
    $stmt = $conn->prepare("SELECT * FROM equipment WHERE id = ?");
    $stmt->bind_param("i", $equipment_id);
    $stmt->execute();
    $equipment = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($equipment)) {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Calculate total cost
    $days = (strtotime($end_date) - strtotime($start_date)) / (60*60*24) + 1;
    $total_cost = $days * $equipment['rent_per_day'];

    $stmt = $conn->prepare("INSERT INTO bookings (farmer_id, equipment_id, start_date, end_date, total_cost) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iissd", $user_id, $equipment_id, $start_date, $end_date, $total_cost);

    if ($stmt->execute()) {
        $success = "Booking request submitted successfully.";
    } else {
        $error = "Failed to book equipment.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Equipment - Agriculture Rental</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Book Equipment</h1>
    </header>
    <nav>
        <a href="home.php">Dashboard</a>
        <a href="view_equipment.php">View Equipment</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <?php if (isset($error)): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php elseif (isset($equipment)): ?>
            <h2>Book <?php echo $equipment['name']; ?></h2>
            <p>Type: <?php echo $equipment['type']; ?></p>
            <p>Rent per day: $<?php echo $equipment['rent_per_day']; ?></p>
            <p>Available: <?php echo $equipment['availability_start']; ?> to <?php echo $equipment['availability_end']; ?></p>

            <?php if (isset($success)): ?>
                <p style="color:green;"><?php echo $success; ?></p>
            <?php else: ?>
                <form method="post">
                    <label>Start Date:</label>
                    <input type="date" name="start_date" min="<?php echo $equipment['availability_start']; ?>" max="<?php echo $equipment['availability_end']; ?>" required>

                    <label>End Date:</label>
                    <input type="date" name="end_date" min="<?php echo $equipment['availability_start']; ?>" max="<?php echo $equipment['availability_end']; ?>" required>

                    <button type="submit">Submit Booking Request</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
