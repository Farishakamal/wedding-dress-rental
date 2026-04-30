<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid booking ID.'); window.location='booking_history.php';</script>";
    exit();
}

$id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
if ($stmt->execute([$id, $user_id])) {
    echo "<script>alert('Booking deleted successfully.'); window.location='booking_history.php';</script>";
} else {
    echo "<script>alert('Failed to delete booking.'); window.location='booking_history.php';</script>";
}
?>
