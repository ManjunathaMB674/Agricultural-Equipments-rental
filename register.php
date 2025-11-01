<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $aadhaar = ($role == 'farmer') ? $_POST['aadhaar'] : NULL;
    $status = ($role == 'owner') ? 'pending' : 'approved'; // Owners need approval

    // Basic Aadhaar validation for farmers
    if ($role == 'farmer' && (!preg_match('/^\d{12}$/', $aadhaar))) {
        $error = "Aadhaar must be 12 digits.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, aadhaar, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $password, $role, $aadhaar, $status);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Agriculture Rental</title>
    <link rel="stylesheet" href="css/style.css">
    <script>
        function toggleAadhaar() {
            var role = document.getElementById('role').value;
            var aadhaarField = document.getElementById('aadhaarField');
            if (role === 'farmer') {
                aadhaarField.style.display = 'block';
            } else {
                aadhaarField.style.display = 'none';
            }
        }
    </script>
</head>
<body>
    <header>
        <h1>Agriculture Equipment Rental Management System</h1>
    </header>
    <nav>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
    </nav>
    <div class="container">
        <h2>Register</h2>
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="post">
            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Role:</label>
            <select name="role" id="role" onchange="toggleAadhaar()" required>
                <option value="farmer">Farmer</option>
                <option value="owner">Equipment Owner</option>
            </select>

            <div id="aadhaarField" style="display:block;">
                <label>Aadhaar Number (Farmers only):</label>
                <input type="text" name="aadhaar" pattern="\d{12}" title="12 digits">
            </div>

            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
