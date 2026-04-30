<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

include "config.php";
$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$user_id]);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Booking History</title>
  <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body class="dashboard-body"> <div class="booking-container">
    
    <div class="booking-header">
      <h2>My Booking History</h2>
      <p>Name: <strong><?= htmlspecialchars($_SESSION["user_name"]) ?></strong></p>
    </div>

    <?php if (count($result) > 0): ?>
      
      <div class="table-responsive">
        <table class="styled-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Dress Name</th>
              <th>Rental Date</th>
              <th>Duration (Days)</th>
              <th>Booked At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($result as $i => $row): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= htmlspecialchars($row['dress_name']) ?></td>
              <td><?= date('d M Y', strtotime($row['rental_date'])) ?></td> <td><?= htmlspecialchars($row['duration_days']) ?></td>
              <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
              <td>
                <a href="edit_booking.php?id=<?= $row['id'] ?>" class="btn-sm btn-edit">Edit</a>
                <a href="delete_booking.php?id=<?= $row['id'] ?>" class="btn-sm btn-delete" onclick="return confirm('Are you sure to delete this booking?');">Delete</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div style="text-align: center; margin-top: 30px;">
        <a href="dashboard.php" class="btn-back">&larr; Back to Dashboard</a>
      </div>
    
    <?php else: ?>
      <div style="text-align: center; padding: 40px 0;">
        <p style="color: #666; margin-bottom: 20px; font-style: italic;">You have not made any bookings yet.</p>
        <a href="dashboard.php" class="btn-back">&larr; Back to Dashboard</a>
      </div>
    <?php endif; ?>

  </div>

</body>
</html>