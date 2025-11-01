<?php
session_start();
include 'db_connect.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';

$sql = "SELECT e.*, u.name as owner_name FROM equipment e JOIN users u ON e.owner_id = u.id WHERE e.availability_end >= CURDATE()";
$params = [];
$types = '';

if ($search) {
    $sql .= " AND (e.name LIKE ? OR e.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'ss';
}

if ($type) {
    $sql .= " AND e.type = ?";
    $params[] = $type;
    $types .= 's';
}

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Equipment - Agriculture Rental</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Available Equipment</h1>
    </header>
    <nav>
        <a href="index.php">Home</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="home.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
    <div class="container">
        <h2>Search Equipment</h2>
        <form method="get">
            <label>Search:</label>
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>">

            <label>Type:</label>
            <select name="type">
                <option value="">All</option>
                <option value="tractor" <?php if ($type == 'tractor') echo 'selected'; ?>>Tractor</option>
                <option value="harvester" <?php if ($type == 'harvester') echo 'selected'; ?>>Harvester</option>
                <!-- Add more types as needed -->
            </select>

            <button type="submit">Search</button>
        </form>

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
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'farmer'): ?>
                        <a href="book_equipment.php?id=<?php echo $row['id']; ?>"><button>Book Now</button></a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
