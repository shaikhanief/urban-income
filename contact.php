<?php
session_start();
require_once 'config/db.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($conn, $_POST['name'] ?? '');
    $email = sanitize($conn, $_POST['email'] ?? '');
    $message = sanitize($conn, $_POST['message'] ?? '');
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $query = "INSERT INTO contact_messages (name, email, message, ip_address) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $message, $ip);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Thank you for your message! We\'ll get back to you soon.';
        } else {
            $error = 'Failed to send message. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Urban Income Gap</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <header>
        <div class="container nav-container">
            <div class="logo"><a href="index.php"><span class="gold">URBAN</span><span class="white">INCOME GAP</span></a></div>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="data.php">Data</a></li>
                    <li><a href="factors.php">Factors</a></li>
                    <li><a href="solutions.php">Solutions</a></li>
                    <li><a href="contact.php" class="active">Contact</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="signup.php">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
                <div class="hamburger"><i class="fas fa-bars"></i></div>
            </nav>
        </div>
    </header>

    <main>
        <section class="page-header">
            <div class="container">
                <h1>Get in <span class="gold">Touch</span></h1>
                <p>Share your insights, partnership inquiries, or volunteer with our research network.</p>
            </div>
        </section>

        <section class="contact-form-section">
            <div class="container contact-wrapper">
                <div class="contact-info">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-envelope gold"></i> hello@urbanincomegap.org</p>
                    <p><i class="fas fa-map-marker-alt gold"></i> Urban Research Hub, New York / London</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                
                <form method="POST" action="" class="contact-form">
                    <?php if($success): ?>
                        <div style="background: rgba(212,175,55,0.1); border-left: 3px solid #d4af37; padding: 12px; margin-bottom: 20px; color: #d4af37;"><?php echo $success; ?></div>
                    <?php endif; ?>
                    <?php if($error): ?>
                        <div style="background: rgba(255,68,68,0.1); border-left: 3px solid #ff4444; padding: 12px; margin-bottom: 20px; color: #ff8888;"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Full name</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Email address</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-gold">Send Message <i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-container">
            <div class="footer-col"><h3>Urban Income Gap</h3><p>Let's bridge the gap.</p></div>
        </div>
        <div class="footer-bottom"><p>&copy; 2025 Urban Income Gap Initiative</p></div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>