<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'owner') {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $rent_per_day = $_POST['rent_per_day'];
    $description = $_POST['description'];
    $availability_start = $_POST['availability_start'];
    $availability_end = $_POST['availability_end'];
    $owner_id = $_SESSION['user_id'];

    // Handle image upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image = basename($_FILES["image"]["name"]);
    }

    $stmt = $conn->prepare("INSERT INTO equipment (owner_id, name, type, rent_per_day, description, image, availability_start, availability_end) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdssss", $owner_id, $name, $type, $rent_per_day, $description, $image, $availability_start, $availability_end);

    if ($stmt->execute()) {
        $success = "Equipment added successfully.";
    } else {
        $error = "Failed to add equipment.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Equipment - Agriculture Rental</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Add Equipment</h1>
    </header>
    <nav>
        <a href="home.php">Dashboard</a>
        <a href="owner_dashboard.php">My Equipment</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <h2>Add New Equipment</h2>
        <?php if (isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="post" enctype="multipart/form-data">
            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Type:</label>
            <input type="text" name="type" required>

            <label>Rent per day ($):</label>
            <input type="number" step="0.01" name="rent_per_day" required>

            <label>Description:</label>
            <textarea name="description"></textarea>

            <label>Image:</label>
            <input type="file" name="image" accept="image/*">

            <label>Availability Start:</label>
            <input type="date" name="availability_start" required>

            <label>Availability End:</label>
            <input type="date" name="availability_end" required>

            <button type="submit">Add Equipment</button>
        </form>
    </div>
</body>
</html>
