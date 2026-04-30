<?php
session_start();

// MENGHALANG BROWSER DARI MENYIMPAN CACHE
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wedding Dress Rental - Dashboard</title>
   <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body class="dashboard-body">

    <header class="dashboard-nav">
        <div class="logo">Wedding Dress Rental</div>
        <div class="user-profile">
            <span>Welcome, <strong><?= htmlspecialchars($_SESSION["user_name"]) ?></strong></span>
            <a href="#" onclick="confirmLogout()" class="btn-logout">Logout</a>
        </div>
    </header>

    <div class="dashboard-banner">
        <div class="banner-content">
            <h2>Your Bridal Journey Starts Here</h2>
            <p>Manage your bookings, explore new arrivals, and share your experience.</p>
        </div>
    </div>

    <div class="dashboard-container">
        
        <div class="action-panel">
            <div class="action-text">
                <h3>My Bookings</h3>
                <p>View and manage your rental packages and fitting schedules.</p>
            </div>
            <a href="booking_history.php" class="btn-outline-dark">View History</a>
        </div>

        <div class="dashboard-section" style="position: relative;">
            <h3 class="section-title">Exclusive Arrivals</h3>
            
            <div class="slider-wrapper">
                <button class="slider-btn left-btn" onclick="slideLeft()">&#10094;</button>
                
                <div class="dress-slider" id="dressSlider">
                    <?php
                    $dresses = [
                        ["name" => "Casablanca", "price" => 1500, "image" => "image/dress1.jpg"],
                        ["name" => "Princess Alexandria", "price" => 1800, "image" => "image/dress2.jpg"],
                        ["name" => "Ball Gown B088", "price" => 2000, "image" => "image/dress3.jpg"],
                        ["name" => "Victoria Mermaid", "price" => 1900, "image" => "image/dress4.jpg"],
                        ["name" => "Royal Duchess Satin", "price" => 2200, "image" => "image/dress5.jpg"],
                        ["name" => "Stella A-Line Classic", "price" => 1700, "image" => "image/dress6.jpg"]
                    ];
                    
                    foreach ($dresses as $dress): ?>
                        <div class="dress-card slider-card">
                            <div class="card-img-wrapper" style="cursor: pointer;" title="Click to view full image" onclick="openModal('<?= $dress['image'] ?>', '<?= $dress['name'] ?>')">
                                <img src="<?= $dress['image'] ?>" alt="<?= $dress['name'] ?>">
                            </div>
                            <div class="card-info">
                                <h4><?= $dress['name'] ?></h4>
                                <p class="price">RM <?= number_format($dress['price'], 2) ?></p>
                                <a href="book_dress.php?dress=<?= urlencode($dress['name']) ?>" class="btn-rent">Book Now</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button class="slider-btn right-btn" onclick="slideRight()">&#10095;</button>
            </div>
        </div>

        <div class="bottom-grid">
            <div class="dashboard-section about-box">
                <h3 class="section-title">About Us</h3>
                <p>We offer a curated collection of wedding dresses for rent. Our boutique features both local and international designer gowns, personalized fitting sessions, and flexible rental packages.</p>
            </div>

            <div class="dashboard-section feedback-box">
                <h3 class="section-title">Share Your Experience</h3>
                <form action="submit_feedback.php" method="post" onsubmit="return validateFeedbackForm();" class="elegant-form">
                    <div class="form-group">
                        <input type="text" class="input-field" id="subject" name="subject" placeholder="Subject" required>
                    </div>
                    <div class="form-group">
                        <textarea class="input-field" id="message" name="message" rows="3" placeholder="Your message..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Submit Feedback</button>
                </form>
            </div>
        </div>

        <div class="dashboard-section">
            <h3 class="section-title text-center">What Our Brides Say</h3>
            <div class="testimonial-grid">
                <?php
                include 'config.php';
                $sql = "SELECT f.subject, f.message, f.created_at, u.full_name 
                        FROM feedback f 
                        JOIN users u ON f.user_id = u.id 
                        ORDER BY f.created_at DESC";
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($feedbacks) {
                    foreach ($feedbacks as $row) {
                        $tarikh = date("d M Y", strtotime($row['created_at']));

                        echo "<div class='testimonial-card'>";
                        echo "<h4>" . htmlspecialchars($row['subject']) . "</h4>";
                        echo "<p class='quote'>\"" . nl2br(htmlspecialchars($row['message'])) . "\"</p>";
                        
                        echo "<div class='author'>— " . htmlspecialchars($row['full_name']) . "</div>";
                        echo "<div class='feedback-date'>" . $tarikh . "</div>";
                        
                        echo "</div>";
                    }
                } else {
                    echo "<p class='text-muted text-center'>No testimonials yet. Be the first to share your experience!</p>";
                }
                ?>
            </div>
        </div>

    </div>

    <div id="imageModal" class="modal-overlay" onclick="closeModal()">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="fullImage">
        <div id="modalCaption" class="modal-caption"></div>
    </div>

   <script>
    function confirmLogout() {
        if (confirm("Are you sure you want to logout?")) {
            window.location.href = "logout.php";
        }
    }

    function validateFeedbackForm() {
        const subject = document.getElementById("subject").value.trim();
        const message = document.getElementById("message").value.trim();
        if (subject === "" || message === "") {
            alert("Please fill in both Subject and Message.");
            return false;
        }
        return true;
    }

    function slideLeft() {
        document.getElementById('dressSlider').scrollBy({ left: -330, behavior: 'smooth' });
    }

    function slideRight() {
        document.getElementById('dressSlider').scrollBy({ left: 330, behavior: 'smooth' });
    }

    function openModal(imageSrc, dressName) {
        document.getElementById('imageModal').style.display = "flex";
        document.getElementById('fullImage').src = imageSrc;
        document.getElementById('modalCaption').innerText = dressName;
    }

    function closeModal() {
        document.getElementById('imageModal').style.display = "none";
    }

    window.onpageshow = function(event) {
        if (event.persisted) {
            window.location.reload();
        }
    };
    </script>
</body>
</html>