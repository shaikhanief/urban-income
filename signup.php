<?php
/**
 * Signup Page - Urban Income Gap
 * Handles user registration with validation and security
 */

// Start session at the very beginning - NO OUTPUT BEFORE THIS
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting - turn off in production
error_reporting(0);
ini_set('display_errors', 0);

// Database configuration
require_once __DIR__ . '/config/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// Initialize variables
$error = '';
$success = '';
$form_data = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    
    // Sanitize and trim input data
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $city = trim($_POST['city'] ?? '');
    $interest = trim($_POST['interest'] ?? '');
    $terms = isset($_POST['terms']) ? true : false;
    
    // Store form data for repopulation
    $form_data = [
        'first_name' => htmlspecialchars($first_name),
        'last_name' => htmlspecialchars($last_name),
        'email' => htmlspecialchars($email),
        'city' => htmlspecialchars($city),
        'interest' => htmlspecialchars($interest)
    ];
    
    // Validation array
    $errors = [];
    
    // First name validation
    if (empty($first_name)) {
        $errors[] = 'First name is required.';
    } elseif (strlen($first_name) < 2) {
        $errors[] = 'First name must be at least 2 characters.';
    } elseif (strlen($first_name) > 50) {
        $errors[] = 'First name cannot exceed 50 characters.';
    } elseif (!preg_match('/^[a-zA-Z\s\-]+$/', $first_name)) {
        $errors[] = 'First name can only contain letters, spaces, and hyphens.';
    }
    
    // Last name validation
    if (empty($last_name)) {
        $errors[] = 'Last name is required.';
    } elseif (strlen($last_name) < 2) {
        $errors[] = 'Last name must be at least 2 characters.';
    } elseif (strlen($last_name) > 50) {
        $errors[] = 'Last name cannot exceed 50 characters.';
    } elseif (!preg_match('/^[a-zA-Z\s\-]+$/', $last_name)) {
        $errors[] = 'Last name can only contain letters, spaces, and hyphens.';
    }
    
    // Email validation
    if (empty($email)) {
        $errors[] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } elseif (strlen($email) > 100) {
        $errors[] = 'Email address cannot exceed 100 characters.';
    }
    
    // Password validation
    if (empty($password)) {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    } elseif (strlen($password) > 255) {
        $errors[] = 'Password cannot exceed 255 characters.';
    } else {
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter.';
        }
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain at least one lowercase letter.';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number.';
        }
        if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
            $errors[] = 'Password must contain at least one special character.';
        }
    }
    
    // Confirm password validation
    if (empty($confirm_password)) {
        $errors[] = 'Please confirm your password.';
    } elseif ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }
    
    // Optional fields validation
    if (!empty($city) && strlen($city) > 100) {
        $errors[] = 'City name cannot exceed 100 characters.';
    }
    
    if (!empty($interest) && strlen($interest) > 100) {
        $errors[] = 'Interest selection is invalid.';
    }
    
    // Terms validation
    if (!$terms) {
        $errors[] = 'You must agree to the Terms of Service and Privacy Policy.';
    }
    
    // Check if email already exists (only if no other errors)
    if (empty($errors)) {
        $checkQuery = "SELECT id FROM users WHERE email = ?";
        $checkStmt = mysqli_prepare($conn, $checkQuery);
        
        if ($checkStmt) {
            mysqli_stmt_bind_param($checkStmt, "s", $email);
            mysqli_stmt_execute($checkStmt);
            mysqli_stmt_store_result($checkStmt);
            
            if (mysqli_stmt_num_rows($checkStmt) > 0) {
                $errors[] = 'Email already registered. Please login or use a different email.';
            }
            mysqli_stmt_close($checkStmt);
        } else {
            $errors[] = 'Database error. Please try again later.';
        }
    }
    
    // If no errors, create account
    if (empty($errors)) {
        // Hash password with strong cost factor
        $hashed_password = password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
        
        // Insert user
        $insertQuery = "INSERT INTO users (first_name, last_name, email, password, city, interest, status, role, created_at) VALUES (?, ?, ?, ?, ?, ?, 'active', 'user', NOW())";
        $insertStmt = mysqli_prepare($conn, $insertQuery);
        
        if ($insertStmt) {
            mysqli_stmt_bind_param($insertStmt, "ssssss", $first_name, $last_name, $email, $hashed_password, $city, $interest);
            
            if (mysqli_stmt_execute($insertStmt)) {
                $user_id = mysqli_insert_id($conn);
                
                // Auto-login after registration
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'user';
                $_SESSION['login_time'] = time();
                
                $success = 'Account created successfully! Redirecting to dashboard...';
            } else {
                $errors[] = 'Registration failed. Please try again later.';
            }
            mysqli_stmt_close($insertStmt);
        } else {
            $errors[] = 'Database error. Please try again later.';
        }
    }
    
    // Set error message if any
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    }
}

// Handle redirect after success (outside of POST to avoid header issues)
if ($success && !headers_sent()) {
    echo "<script>setTimeout(function() { window.location.href = 'dashboard.php'; }, 2000);</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Urban Income Gap</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <style>
        /* Auth Container Styles */
        .auth-container {
            min-height: calc(100vh - 300px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 24px;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1508 100%);
        }
        
        .auth-card {
            background: #111111;
            border: 1px solid #2a2a2a;
            border-radius: 24px;
            padding: 48px 40px;
            max-width: 580px;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .auth-card:hover {
            border-color: #d4af37;
            box-shadow: 0 10px 40px rgba(212, 175, 55, 0.1);
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 36px;
        }
        
        .auth-header .logo-icon {
            font-size: 3rem;
            color: #d4af37;
            margin-bottom: 16px;
        }
        
        .auth-header h1 {
            font-size: 2rem;
            margin-bottom: 8px;
            color: #e0e0e0;
        }
        
        .auth-header p {
            color: #888;
            font-size: 0.9rem;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 0;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #e0e0e0;
            font-size: 0.9rem;
        }
        
        .form-group label i {
            color: #d4af37;
            margin-right: 8px;
            width: 20px;
        }
        
        .form-group label .required {
            color: #ff4444;
            margin-left: 4px;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px 16px;
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #d4af37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }
        
        .form-group input::placeholder {
            color: #555;
        }
        
        .form-group select option {
            background: #1a1a1a;
            color: #fff;
        }
        
        .form-group input.error {
            border-color: #ff4444;
        }
        
        .error-message-small {
            color: #ff4444;
            font-size: 0.75rem;
            margin-top: 5px;
            display: none;
        }
        
        /* Password Field Styles */
        .input-wrapper {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #888;
            transition: color 0.2s;
            z-index: 1;
        }
        
        .toggle-password:hover {
            color: #d4af37;
        }
        
        .password-strength {
            margin-top: 8px;
        }
        
        .strength-bar {
            height: 4px;
            background: #2a2a2a;
            border-radius: 2px;
            margin-top: 6px;
            overflow: hidden;
        }
        
        .strength-bar-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease;
            border-radius: 2px;
        }
        
        .strength-bar-fill.weak {
            background: #ff4444;
        }
        
        .strength-bar-fill.medium {
            background: #ffaa44;
        }
        
        .strength-bar-fill.strong {
            background: #44ff44;
        }
        
        .strength-text {
            font-size: 0.75rem;
            margin-top: 5px;
            color: #888;
        }
        
        .strength-text.weak {
            color: #ff4444;
        }
        
        .strength-text.medium {
            color: #ffaa44;
        }
        
        .strength-text.strong {
            color: #44ff44;
        }
        
        .password-requirements {
            font-size: 0.7rem;
            color: #666;
            margin-top: 8px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        
        .requirement {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.7rem;
        }
        
        .requirement i {
            font-size: 0.6rem;
        }
        
        .requirement.valid {
            color: #44ff44;
        }
        
        .requirement.invalid {
            color: #ff4444;
        }
        
        /* Checkbox Styles */
        .checkbox-group {
            margin-bottom: 28px;
            margin-top: 10px;
        }
        
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            color: #aaa;
            font-size: 0.85rem;
        }
        
        .checkbox-label input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #d4af37;
        }
        
        .checkbox-label a {
            color: #d4af37;
            text-decoration: none;
        }
        
        .checkbox-label a:hover {
            text-decoration: underline;
        }
        
        /* Button Styles */
        .btn-auth {
            width: 100%;
            padding: 14px;
            background: #d4af37;
            color: #000000;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        
        .btn-auth:hover:not(:disabled) {
            background: #b4942f;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
        }
        
        .btn-auth:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        /* Message Styles */
        .error-message {
            background: rgba(255, 68, 68, 0.1);
            border-left: 3px solid #ff4444;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: #ff8888;
            font-size: 0.85rem;
        }
        
        .error-message i {
            margin-right: 8px;
        }
        
        .error-message a {
            color: #d4af37;
            text-decoration: none;
        }
        
        .error-message a:hover {
            text-decoration: underline;
        }
        
        .success-message {
            background: rgba(212, 175, 55, 0.1);
            border-left: 3px solid #d4af37;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: #d4af37;
            font-size: 0.85rem;
        }
        
        .success-message i {
            margin-right: 8px;
        }
        
        .auth-footer {
            text-align: center;
            color: #888;
            font-size: 0.9rem;
            margin-top: 20px;
        }
        
        .auth-footer a {
            color: #d4af37;
            text-decoration: none;
            font-weight: 600;
        }
        
        .auth-footer a:hover {
            text-decoration: underline;
        }
        
        /* Responsive Styles */
        @media (max-width: 640px) {
            .auth-card {
                padding: 32px 24px;
            }
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .password-requirements {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container nav-container">
            <div class="logo">
                <a href="index.php"><span class="gold">URBAN</span><span class="white">INCOME GAP</span></a>
            </div>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="data.php">Data</a></li>
                    <li><a href="factors.php">Factors</a></li>
                    <li><a href="solutions.php">Solutions</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php" class="active">Sign Up</a></li>
                </ul>
                <div class="hamburger">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <div class="logo-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h1>Create <span class="gold">Account</span></h1>
                    <p>Join the movement for equitable urban development</p>
                </div>
                
                <?php if (!empty($error)): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="signupForm" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> First Name <span class="required">*</span></label>
                            <input type="text" name="first_name" id="first_name" placeholder="John" value="<?php echo $form_data['first_name'] ?? ''; ?>" required>
                            <div class="error-message-small" id="first_name_error"></div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Last Name <span class="required">*</span></label>
                            <input type="text" name="last_name" id="last_name" placeholder="Doe" value="<?php echo $form_data['last_name'] ?? ''; ?>" required>
                            <div class="error-message-small" id="last_name_error"></div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email Address <span class="required">*</span></label>
                        <input type="email" name="email" id="email" placeholder="hello@example.com" value="<?php echo $form_data['email'] ?? ''; ?>" required>
                        <div class="error-message-small" id="email_error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Password <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <input type="password" name="password" id="password" placeholder="Create a strong password" required>
                            <i class="fas fa-eye toggle-password" data-target="password"></i>
                        </div>
                        <div class="password-strength">
                            <div class="strength-bar">
                                <div class="strength-bar-fill" id="strengthFill"></div>
                            </div>
                            <div id="strengthText" class="strength-text">Enter a password</div>
                        </div>
                        <div class="password-requirements" id="passwordRequirements">
                            <span class="requirement" id="req-length"><i class="fas fa-circle"></i> 8+ characters</span>
                            <span class="requirement" id="req-upper"><i class="fas fa-circle"></i> Uppercase letter</span>
                            <span class="requirement" id="req-lower"><i class="fas fa-circle"></i> Lowercase letter</span>
                            <span class="requirement" id="req-number"><i class="fas fa-circle"></i> Number</span>
                            <span class="requirement" id="req-special"><i class="fas fa-circle"></i> Special character</span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-check-circle"></i> Confirm Password <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm your password" required>
                            <i class="fas fa-eye toggle-password" data-target="confirm_password"></i>
                        </div>
                        <div id="matchMessage" style="font-size: 0.75rem; margin-top: 5px;"></div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-city"></i> City / Region</label>
                        <input type="text" name="city" id="city" placeholder="e.g., New York, London, Tokyo" value="<?php echo $form_data['city'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-chart-bar"></i> I am interested in</label>
                        <select name="interest" id="interest">
                            <option value="">Select an option</option>
                            <option value="research" <?php echo (isset($form_data['interest']) && $form_data['interest'] === 'research') ? 'selected' : ''; ?>>Research & Data Analysis</option>
                            <option value="policy" <?php echo (isset($form_data['interest']) && $form_data['interest'] === 'policy') ? 'selected' : ''; ?>>Policy Making</option>
                            <option value="activism" <?php echo (isset($form_data['interest']) && $form_data['interest'] === 'activism') ? 'selected' : ''; ?>>Community Activism</option>
                            <option value="education" <?php echo (isset($form_data['interest']) && $form_data['interest'] === 'education') ? 'selected' : ''; ?>>Education & Awareness</option>
                            <option value="other" <?php echo (isset($form_data['interest']) && $form_data['interest'] === 'other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="terms" id="terms" required> 
                            I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a> <span class="required">*</span>
                        </label>
                    </div>
                    
                    <button type="submit" name="signup" class="btn-auth" id="submitBtn">Create Account <i class="fas fa-arrow-right"></i></button>
                </form>
                
                <div class="auth-footer">
                    Already have an account? <a href="login.php">Sign In</a>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container footer-container">
            <div class="footer-col">
                <h3>Urban Income Gap Project</h3>
                <p>Data-driven advocacy for fairer cities.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Account</h4>
                <ul>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Sign Up</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Urban Income Gap Initiative | Black & Gold Theme — Bridging the Divide</p>
        </div>
    </footer>

    <script>
        (function() {
            'use strict';
            
            // DOM Elements
            const hamburger = document.querySelector('.hamburger');
            const navLinks = document.querySelector('.nav-links');
            const passwordInput = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            const matchMessage = document.getElementById('matchMessage');
            const submitBtn = document.getElementById('submitBtn');
            const form = document.getElementById('signupForm');
            
            // Mobile menu toggle
            if (hamburger && navLinks) {
                hamburger.addEventListener('click', function() {
                    navLinks.classList.toggle('active');
                });
            }
            
            // Toggle password visibility
            document.querySelectorAll('.toggle-password').forEach(function(toggle) {
                toggle.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    if (input) {
                        if (input.type === 'password') {
                            input.type = 'text';
                            this.classList.remove('fa-eye');
                            this.classList.add('fa-eye-slash');
                        } else {
                            input.type = 'password';
                            this.classList.remove('fa-eye-slash');
                            this.classList.add('fa-eye');
                        }
                    }
                });
            });
            
            // Password strength checker
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');
            const reqLength = document.getElementById('req-length');
            const reqUpper = document.getElementById('req-upper');
            const reqLower = document.getElementById('req-lower');
            const reqNumber = document.getElementById('req-number');
            const reqSpecial = document.getElementById('req-special');
            
            function updateRequirementIcon(element, isValid, text) {
                if (element) {
                    if (isValid) {
                        element.innerHTML = '<i class="fas fa-check-circle"></i> ' + text;
                        element.classList.add('valid');
                        element.classList.remove('invalid');
                    } else {
                        element.innerHTML = '<i class="fas fa-circle"></i> ' + text;
                        element.classList.add('invalid');
                        element.classList.remove('valid');
                    }
                }
            }
            
            function updateRequirements(password) {
                const hasLength = password.length >= 8;
                const hasUpper = /[A-Z]/.test(password);
                const hasLower = /[a-z]/.test(password);
                const hasNumber = /[0-9]/.test(password);
                const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);
                
                updateRequirementIcon(reqLength, hasLength, '8+ characters');
                updateRequirementIcon(reqUpper, hasUpper, 'Uppercase letter');
                updateRequirementIcon(reqLower, hasLower, 'Lowercase letter');
                updateRequirementIcon(reqNumber, hasNumber, 'Number');
                updateRequirementIcon(reqSpecial, hasSpecial, 'Special character');
                
                let strength = 0;
                if (hasLength) strength++;
                if (hasUpper) strength++;
                if (hasLower) strength++;
                if (hasNumber) strength++;
                if (hasSpecial) strength++;
                
                if (password.length === 0) {
                    if (strengthText) strengthText.textContent = 'Enter a password';
                    if (strengthFill) strengthFill.className = 'strength-bar-fill';
                    return;
                } else if (strength <= 2) {
                    if (strengthFill) strengthFill.className = 'strength-bar-fill weak';
                    if (strengthText) {
                        strengthText.textContent = 'Weak password';
                        strengthText.className = 'strength-text weak';
                    }
                } else if (strength <= 4) {
                    if (strengthFill) strengthFill.className = 'strength-bar-fill medium';
                    if (strengthText) {
                        strengthText.textContent = 'Medium password';
                        strengthText.className = 'strength-text medium';
                    }
                } else {
                    if (strengthFill) strengthFill.className = 'strength-bar-fill strong';
                    if (strengthText) {
                        strengthText.textContent = 'Strong password!';
                        strengthText.className = 'strength-text strong';
                    }
                }
            }
            
            // Password match checker
            function checkPasswordMatch() {
                const password = passwordInput ? passwordInput.value : '';
                const confirm = confirmPassword ? confirmPassword.value : '';
                
                if (confirm.length === 0) {
                    if (matchMessage) matchMessage.innerHTML = '';
                    return;
                }
                
                if (password === confirm) {
                    if (matchMessage) {
                        matchMessage.innerHTML = '<i class="fas fa-check-circle" style="color: #44ff44;"></i> Passwords match';
                        matchMessage.style.color = '#44ff44';
                    }
                } else {
                    if (matchMessage) {
                        matchMessage.innerHTML = '<i class="fas fa-exclamation-circle" style="color: #ff4444;"></i> Passwords do not match';
                        matchMessage.style.color = '#ff4444';
                    }
                }
            }
            
            // Real-time field validation
            function validateField(fieldName, value) {
                const field = document.getElementById(fieldName);
                const errorDiv = document.getElementById(fieldName + '_error');
                
                if (!field) return true;
                
                let isValid = true;
                let errorMessage = '';
                
                switch(fieldName) {
                    case 'first_name':
                        if (!value) {
                            isValid = false;
                            errorMessage = 'First name is required';
                        } else if (value.length < 2) {
                            isValid = false;
                            errorMessage = 'First name must be at least 2 characters';
                        } else if (!/^[a-zA-Z\s\-]+$/.test(value)) {
                            isValid = false;
                            errorMessage = 'Only letters, spaces, and hyphens allowed';
                        }
                        break;
                    case 'last_name':
                        if (!value) {
                            isValid = false;
                            errorMessage = 'Last name is required';
                        } else if (value.length < 2) {
                            isValid = false;
                            errorMessage = 'Last name must be at least 2 characters';
                        } else if (!/^[a-zA-Z\s\-]+$/.test(value)) {
                            isValid = false;
                            errorMessage = 'Only letters, spaces, and hyphens allowed';
                        }
                        break;
                    case 'email':
                        if (!value) {
                            isValid = false;
                            errorMessage = 'Email is required';
                        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                            isValid = false;
                            errorMessage = 'Enter a valid email address';
                        }
                        break;
                }
                
                if (errorDiv) {
                    if (!isValid && errorMessage) {
                        errorDiv.textContent = errorMessage;
                        errorDiv.style.display = 'block';
                        field.classList.add('error');
                    } else {
                        errorDiv.style.display = 'none';
                        field.classList.remove('error');
                    }
                }
                
                return isValid;
            }
            
            // Form validation
            function validateForm() {
                const firstName = document.getElementById('first_name') ? document.getElementById('first_name').value.trim() : '';
                const lastName = document.getElementById('last_name') ? document.getElementById('last_name').value.trim() : '';
                const email = document.getElementById('email') ? document.getElementById('email').value.trim() : '';
                const password = passwordInput ? passwordInput.value : '';
                const confirm = confirmPassword ? confirmPassword.value : '';
                const terms = document.getElementById('terms') ? document.getElementById('terms').checked : false;
                
                let isValid = true;
                
                if (!firstName || firstName.length < 2 || !/^[a-zA-Z\s\-]+$/.test(firstName)) isValid = false;
                if (!lastName || lastName.length < 2 || !/^[a-zA-Z\s\-]+$/.test(lastName)) isValid = false;
                if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) isValid = false;
                if (!password || password.length < 8) isValid = false;
                if (!confirm || password !== confirm) isValid = false;
                if (!terms) isValid = false;
                
                // Additional password strength check
                if (password && (!/[A-Z]/.test(password) || !/[a-z]/.test(password) || !/[0-9]/.test(password) || !/[!@#$%^&*(),.?":{}|<>]/.test(password))) {
                    isValid = false;
                }
                
                if (submitBtn) {
                    submitBtn.disabled = !isValid;
                }
                
                return isValid;
            }
            
            // Add event listeners
            const firstNameField = document.getElementById('first_name');
            const lastNameField = document.getElementById('last_name');
            const emailField = document.getElementById('email');
            const termsCheckbox = document.getElementById('terms');
            
            if (firstNameField) {
                firstNameField.addEventListener('input', function(e) {
                    validateField('first_name', e.target.value);
                    validateForm();
                });
            }
            
            if (lastNameField) {
                lastNameField.addEventListener('input', function(e) {
                    validateField('last_name', e.target.value);
                    validateForm();
                });
            }
            
            if (emailField) {
                emailField.addEventListener('input', function(e) {
                    validateField('email', e.target.value);
                    validateForm();
                });
            }
            
            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    updateRequirements(this.value);
                    checkPasswordMatch();
                    validateForm();
                });
            }
            
            if (confirmPassword) {
                confirmPassword.addEventListener('input', function() {
                    checkPasswordMatch();
                    validateForm();
                });
            }
            
            if (termsCheckbox) {
                termsCheckbox.addEventListener('change', validateForm);
            }
            
            // Auto-hide messages after 5 seconds
            const messages = document.querySelectorAll('.error-message, .success-message');
            messages.forEach(function(msg) {
                setTimeout(function() {
                    msg.style.opacity = '0';
                    setTimeout(function() {
                        if (msg.style.display !== 'none') {
                            msg.style.display = 'none';
                        }
                    }, 300);
                }, 5000);
            });
            
            // Initial validation
            validateForm();
            
            // Prevent form resubmission on page refresh
            if (window.history.replaceState) {
                window.history.replaceState(null, null, window.location.href);
            }
        })();
    </script>
    <script src="js/script.js"></script>
</body>
</html>