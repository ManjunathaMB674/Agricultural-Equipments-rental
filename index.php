<?php
session_start();
include 'db_connect.php';

$sql = "SELECT e.*, u.name as owner_name FROM equipment e JOIN users u ON e.owner_id = u.id WHERE e.availability_end >= CURDATE()";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home - Agriculture Rental</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Agriculture Equipment Rental Management System</h1>
    </header>
    <nav>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
        <a href="view_equipment.php">View Equipment</a>
    </nav>
    <div class="container">
        <h2>Available Equipment</h2>
        <div class="equipment-list">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="equipment-item">
                    <?php if ($row['image']): ?>
                        <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    <?php endif; ?>
                    <h3><?php echo $row['name']; ?></h3>
                    <p>Type: <?php echo $row['type']; ?></p>
                    <p>Rent per day: $<?php echo $row['rent_per_day']; ?></p>
                    <p>Owner: <?php echo $row['owner_name']; ?></p>
                    <p>Available: <?php echo $row['availability_start']; ?> to <?php echo $row['availability_end']; ?></p>
                    <a href="login.php"><button>Book Now</button></a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
