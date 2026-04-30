<?php
session_start();
require 'config.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$errors  = [];
$subject = '';
$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);
    $user_id = $_SESSION["user_id"];

    if ($subject === '') {
        $errors[] = "Subject is required.";
    }
    if ($message === '') {
        $errors[] = "Message is required.";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO feedback (user_id, subject, message, created_at)
                VALUES (:user_id, :subject, :message, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':message', $message);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Thank you for your feedback!');
                    window.location.href = 'dashboard.php';
                  </script>";
            exit();
        } else {
            $errors[] = "Error submitting feedback. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submit Feedback</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-container">
  <h2 class="text-center">We Value Your Feedback</h2>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="POST" onsubmit="return validateForm()">
    <div class="form-group">
      <label for="subject">Subject</label>
      <input id="subject" name="subject" type="text" class="input-field" value="<?= htmlspecialchars($subject) ?>" required>
    </div>
    <div class="form-group">
      <label for="message">Message</label>
      <textarea id="message" name="message" class="input-field" rows="5" required><?= htmlspecialchars($message) ?></textarea>
    </div>
    <button type="submit" class="btn btn-success w-100">Submit Feedback</button>
  </form>

  <div class="text-center mt-3">
    <a href="dashboard.php" class="link">Back to Dashboard</a>
  </div>
</div>

<script>
  function validateForm() {
    const subj = document.getElementById('subject').value.trim();
    const msg  = document.getElementById('message').value.trim();
    if (!subj || !msg) {
      alert('Please fill in both Subject and Message.');
      return false;
    }
    return true;
  }
</script>
</body>
</html>
