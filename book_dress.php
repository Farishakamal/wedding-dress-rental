<?php
session_start();
require 'config.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$dressPrefill = isset($_GET['dress']) ? htmlspecialchars($_GET['dress']) : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION["user_id"];
    $dress_name = trim($_POST["dress_name"]);
    $rental_date = $_POST["rental_date"];
    $duration_days = intval($_POST["duration_days"]);

    if ($dress_name === '' || !$rental_date || $duration_days < 1) {
        $error = "Please fill in all fields correctly.";
    } else {
        
        $check_sql = "SELECT id FROM bookings WHERE dress_name = ? AND rental_date = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->execute([$dress_name, $rental_date]);

        // Jika ada rekod (baju dah ditempah pada tarikh tu)
        if ($check_stmt->rowCount() > 0) {
            $error = "Sorry, this dress is already booked on that date. Please choose another date or dress.";
        } else {
            // Jika tiada rekod, teruskan tempahan
            $stmt = $conn->prepare("INSERT INTO bookings (user_id, dress_name, rental_date, duration_days) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $dress_name, $rental_date, $duration_days])) {
                $success = "Your dress has been booked successfully!";
            } else {
                $error = "Booking failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book a Dress</title>
  <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
  <style>
    .autocomplete-list {
      position: absolute;
      background: #fff;
      border: 1px solid #ccc;
      border-radius: 4px;
      max-height: 150px;
      overflow-y: auto;
      width: 100%;
      z-index: 10;
    }
    .autocomplete-item {
      padding: 8px;
      cursor: pointer;
    }
    .autocomplete-item:hover {
      background-color: #f0f0f0;
    }
    .autocomplete-wrapper {
      position: relative;
    }
  </style>
</head>
<body class="dashboard-body">

<div class="form-container" style="margin-top: 50px;">
  <h2 class="text-center" style="margin-bottom: 20px;">Book Your Wedding Dress</h2>

  <?php if (isset($success)) echo "<div class='alert alert-success' style='background:#d4edda; color:#155724; padding:10px; margin-bottom:15px; border-radius:5px;'>$success</div>"; ?>
  <?php if (isset($error)) echo "<div class='alert alert-danger' style='background:#f8d7da; color:#721c24; padding:10px; margin-bottom:15px; border-radius:5px;'>$error</div>"; ?>

  <form method="POST" onsubmit="return validateBooking()" class="elegant-form">
    <div class="form-group autocomplete-wrapper">
      <label for="dress_name">Dress Name</label>
      <input type="text" id="dress_name" name="dress_name" class="input-field" autocomplete="off" required value="<?= $dressPrefill ?>">
      <div id="autocomplete-list" class="autocomplete-list"></div>
    </div>
    
    <div class="form-group">
      <label for="rental_date">Rental Date</label>
      <?php 
          // Tetapkan tarikh minimum (Sewa kena buat sekurang-kurangnya 2 hari awal)
          $min_date = date('Y-m-d', strtotime('+2 days')); 
      ?>
      <input type="date" id="rental_date" name="rental_date" class="input-field" min="<?= $min_date ?>" required>
      <small style="color: #ff4d6d; font-size: 0.8rem;">*Please book at least 2 days in advance.</small>
    </div>
    <div class="form-group">
      <label for="duration_days">Rental Duration (Days)</label>
      <input type="number" id="duration_days" name="duration_days" class="input-field" min="1" required>
    </div>
    <button type="submit" class="btn-submit" style="width: 100%; margin-top: 10px;">Confirm Booking</button>
  </form>

  <div class="text-center" style="margin-top:20px;">
    <a href="dashboard.php" class="btn-back" style="display:inline-block; padding:8px 20px; background:#f0f0f0; color:#333; text-decoration:none; border-radius:20px;">← Back to Dashboard</a>
  </div>
</div>

<script>
function validateBooking() {
  const date = document.getElementById("rental_date").value;
  const days = document.getElementById("duration_days").value;
  if (!date || days < 1) {
    alert("Please select a date and enter a valid number of days.");
    return false;
  }
  return true;
}

// Autocomplete untuk nama baju
const dresses = ["Casablanca", "Princess Alexandria", "Ball Gown B088", "Victoria Mermaid", "Royal Duchess Satin", "Stella A-Line Classic"];

const input = document.getElementById("dress_name");
const list = document.getElementById("autocomplete-list");

input.addEventListener("input", function () {
  const value = this.value.toLowerCase();
  list.innerHTML = "";

  if (!value) return;

  const filtered = dresses.filter(d => d.toLowerCase().includes(value));
  filtered.forEach(d => {
    const item = document.createElement("div");
    item.className = "autocomplete-item";
    item.textContent = d;
    item.onclick = () => {
      input.value = d;
      list.innerHTML = "";
    };
    list.appendChild(item);
  });
});

document.addEventListener("click", function (e) {
  if (!list.contains(e.target) && e.target !== input) {
    list.innerHTML = "";
  }
});
</script>

</body>
</html>