<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$booking_id = $_GET['id'];
$action = $_GET['action'];

if ($action == 'approve' || $action == 'reject') {
    $status = $action == 'approve' ? 'approved' : 'rejected';

    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $booking_id);

    if ($stmt->execute()) {
        $message = "Booking " . ucfirst($status) . " successfully.";
    } else {
        $message = "Failed to update booking.";
    }
    $stmt->close();
} elseif ($action == 'mark_paid') {
    $stmt = $conn->prepare("UPDATE bookings SET payment_status = 'paid', payment_date = NOW() WHERE id = ?");
    $stmt->bind_param("i", $booking_id);

    if ($stmt->execute()) {
        $message = "Payment marked as completed.";
    } else {
        $message = "Failed to update payment status.";
    }
    $stmt->close();
}

header("Location: owner_dashboard.php?message=" . urlencode($message));
exit();
?>
