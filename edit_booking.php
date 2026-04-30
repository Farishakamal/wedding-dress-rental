<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

include "config.php";
$user_id = $_SESSION["user_id"];

// Semak jika ada ID dihantar dari URL
if (!isset($_GET['id'])) {
    header("Location: booking_history.php");
    exit();
}

$booking_id = $_GET['id'];

// Ambil data asal tempahan ini dari database
$sql = "SELECT * FROM bookings WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$booking_id, $user_id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika tempahan tak wujud (atau bukan milik user ni)
if (!$booking) {
    echo "<script>alert('Booking not found!'); window.location.href='booking_history.php';</script>";
    exit();
}

// Proses kemas kini (Update) bila borang dihantar
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_dress = $_POST['dress_name'];
    $new_date = $_POST['rental_date'];
    $new_duration = $_POST['duration_days'];

    $update_sql = "UPDATE bookings SET dress_name = ?, rental_date = ?, duration_days = ? WHERE id = ? AND user_id = ?";
    $update_stmt = $conn->prepare($update_sql);

    if ($update_stmt->execute([$new_dress, $new_date, $new_duration, $booking_id, $user_id])) {
        echo "<script>alert('Booking successfully updated!'); window.location.href='booking_history.php';</script>";
        exit();
    } else {
        $error = "Failed to update booking. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Booking</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body class="dashboard-body">

    <div class="booking-container" style="max-width: 600px;">
        
        <div class="booking-header">
            <h2>Edit Booking</h2>
            <p>Update your rental details below.</p>
        </div>

        <?php if (isset($error)): ?>
            <div style="background: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 20px;">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="post" class="elegant-form">
            
            <div class="form-group">
                <label for="dress_name">Dress Name</label>
                <select class="input-field" id="dress_name" name="dress_name" required>
                    <?php
                    $dresses = ["Casablanca", "Princess Alexandria", "Ball Gown B088", "Victoria Mermaid", "Royal Duchess Satin", "Stella A-Line Classic"];
                    foreach ($dresses as $d) {
                        $selected = ($booking['dress_name'] == $d) ? "selected" : "";
                        echo "<option value='$d' $selected>$d</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="rental_date">Rental Date</label>
                <input type="date" class="input-field" id="rental_date" name="rental_date" value="<?= htmlspecialchars($booking['rental_date']) ?>" required>
            </div>

            <div class="form-group">
                <label for="duration_days">Duration (Days)</label>
                <input type="number" class="input-field" id="duration_days" name="duration_days" min="1" max="14" value="<?= htmlspecialchars($booking['duration_days']) ?>" required>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 15px;">
                <button type="submit" class="btn-submit" style="flex: 1;">Save Changes</button>
                <a href="booking_history.php" class="btn-back" style="flex: 1; text-align: center; line-height: 25px; margin: 0; background-color: #f0f0f0; color: #333;">Cancel</a>
            </div>

        </form>

    </div>

</body>
</html>