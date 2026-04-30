<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome to Wedding Dress Rental</title>
  <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>

<header>
  <div class="logo" style="color: white; font-weight: bold; font-size: 1.5rem;">Wedding Dress Rental</div>
  <nav class="auth-links">
    <?php if (isset($_SESSION["user_id"])): ?>
      <a href="dashboard.php" class="btn-outline">Dashboard</a>
      <a href="logout.php" class="btn-primary">Logout</a>
    <?php else: ?>
      <a href="login.php" class="btn-primary">Login</a>
      <a href="register.php" class="btn-outline">Register</a>
    <?php endif; ?>
  </nav>
</header>

<div class="hero">
  <div class="hero-content">
    <h1 class="dress-title">Elegant Bridal</h1>
    <h2 class="dress-subtitle">Wedding Dress Rental</h2>
    <p class="dress-desc">Your dream wedding dress awaits. Explore our premium gowns and book online with ease.</p>
    
    <div class="action-buttons">
      <?php if (isset($_SESSION["user_id"])): ?>
        <a href="book_dress.php" class="btn-primary">Book Now</a>
      <?php else: ?>
        <a href="login.php" class="btn-primary" onclick="return alert('Please login or register before booking.');">Book Now</a>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>