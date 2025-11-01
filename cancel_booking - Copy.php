<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'farmer') {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$booking_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND farmer_id = ? AND status = 'pending'");
$stmt->bind_param("ii", $booking_id, $user_id);

if ($stmt->execute()) {
    $message = "Booking cancelled successfully.";
} else {
    $message = "Failed to cancel booking.";
}
$stmt->close();

header("Location: my_bookings.php?message=" . urlencode($message));
exit();
?>
