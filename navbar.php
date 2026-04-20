<?php
/**
 * Navigation Bar Component
 * Include this file AFTER the <body> tag in your pages
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
    /* Navbar Styles */
    .navbar {
        background: #000000;
        border-bottom: 1px solid #d4af37;
        position: sticky;
        top: 0;
        z-index: 1000;
        padding: 16px 0;
    }
    
    .navbar-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .navbar-logo a {
        font-size: 1.5rem;
        font-weight: 800;
        text-decoration: none;
    }
    
    .navbar-logo .gold {
        color: #d4af37;
    }
    
    .navbar-logo .white {
        color: #ffffff;
    }
    
    .navbar-menu {
        display: flex;
        gap: 28px;
        list-style: none;
        margin: 0;
        padding: 0;
    }
    
    .navbar-menu li a {
        color: #dddddd;
        text-decoration: none;
        font-weight: 500;
        transition: 0.2s;
        padding: 8px 0;
    }
    
    .navbar-menu li a:hover,
    .navbar-menu li a.active {
        color: #d4af37;
        border-bottom: 2px solid #d4af37;
    }
    
    .auth-buttons {
        display: flex;
        gap: 15px;
    }
    
    .btn-nav {
        padding: 8px 20px;
        border-radius: 40px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
        font-size: 0.9rem;
    }
    
    .btn-nav-login {
        border: 1px solid #d4af37;
        color: #d4af37;
        background: transparent;
    }
    
    .btn-nav-login:hover {
        background: #d4af37;
        color: #000000;
    }
    
    .btn-nav-signup {
        background: #d4af37;
        color: #000000;
    }
    
    .btn-nav-signup:hover {
        background: #b4942f;
        transform: translateY(-2px);
    }
    
    .navbar-hamburger {
        display: none;
        font-size: 1.8rem;
        cursor: pointer;
        color: #d4af37;
        background: none;
        border: none;
    }
    
    @media (max-width: 768px) {
        .navbar-menu {
            display: none;
            position: absolute;
            top: 70px;
            left: 0;
            width: 100%;
            background: #000000;
            flex-direction: column;
            text-align: center;
            padding: 20px 0;
            border-bottom: 1px solid #d4af37;
            z-index: 999;
        }
        
        .navbar-menu.active {
            display: flex;
        }
        
        .navbar-hamburger {
            display: block;
        }
        
        .auth-buttons {
            flex-direction: column;
            gap: 10px;
            margin-top: 10px;
            align-items: center;
        }
    }
</style>

<nav class="navbar">
    <div class="navbar-container">
        <div class="navbar-logo">
            <a href="index.php">
                <span class="gold">URBAN</span>
                <span class="white">INCOME GAP</span>
            </a>
        </div>
        
        <ul class="navbar-menu" id="navbarMenu">
            <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a></li>
            <li><a href="about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">About</a></li>
            <li><a href="data.php" class="<?php echo $current_page == 'data.php' ? 'active' : ''; ?>">Data</a></li>
            <li><a href="factors.php" class="<?php echo $current_page == 'factors.php' ? 'active' : ''; ?>">Factors</a></li>
            <li><a href="solutions.php" class="<?php echo $current_page == 'solutions.php' ? 'active' : ''; ?>">Solutions</a></li>
            <li><a href="contact.php" class="<?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
            <li><a href="login.php" class="<?php echo $current_page == 'login.php' ? 'active' : ''; ?>">login</a></li>
            <?php if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li class="auth-buttons">
                    <a href="login.php" class="btn-nav btn-nav-login">Login</a>
                    <a href="signup.php" class="btn-nav btn-nav-signup">Sign Up</a>
                </li>
            <?php endif; ?>
        </ul>
        
        <button class="navbar-hamburger" id="navbarHamburger">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</nav>

<script>
    // Mobile menu toggle
    var hamburger = document.getElementById('navbarHamburger');
    var navbarMenu = document.getElementById('navbarMenu');
    
    if (hamburger && navbarMenu) {
        hamburger.addEventListener('click', function() {
            navbarMenu.classList.toggle('active');
        });
    }
    
    // Close menu when clicking a link
    var links = document.querySelectorAll('.navbar-menu a');
    for (var i = 0; i < links.length; i++) {
        links[i].addEventListener('click', function() {
            navbarMenu.classList.remove('active');
        });
    }
</script>