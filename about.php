<?php
session_start();
require_once 'config/db.php';

// Fetch some statistics from database for about page
$stats = [];
$statsQuery = "SELECT COUNT(*) as total_users FROM users WHERE status = 'active'";
$statsResult = mysqli_query($conn, $statsQuery);
$stats['total_users'] = mysqli_fetch_assoc($statsResult)['total_users'];

// Get total contact messages
$contactQuery = "SELECT COUNT(*) as total_messages FROM contact_messages";
$contactResult = mysqli_query($conn, $contactQuery);
$stats['total_messages'] = mysqli_fetch_assoc($contactResult)['total_messages'];

// Get recent research highlights (can be expanded)
$researchQuery = "SELECT * FROM saved_insights ORDER BY created_at DESC LIMIT 3";
$researchResult = mysqli_query($conn, $researchQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | Urban Income Gap</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <style>
        .stats-highlight {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin: 50px 0;
            text-align: center;
        }
        .stat-highlight-card {
            background: #111;
            padding: 30px;
            border-radius: 16px;
            border: 1px solid #2a2a2a;
            transition: all 0.3s ease;
        }
        .stat-highlight-card:hover {
            border-color: #d4af37;
            transform: translateY(-5px);
        }
        .stat-highlight-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #d4af37;
        }
        .research-highlights {
            background: #0a0a0a;
            padding: 50px 0;
            margin-top: 50px;
        }
        .research-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        .research-card {
            background: #111;
            padding: 25px;
            border-radius: 16px;
            border-left: 3px solid #d4af37;
        }
        .timeline-section {
            padding: 60px 0;
        }
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #d4af37;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 40px;
            padding-left: 30px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -36px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #d4af37;
            border: 2px solid #000;
        }
        .timeline-year {
            font-size: 1.3rem;
            font-weight: 700;
            color: #d4af37;
            margin-bottom: 10px;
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
                    <li><a href="about.php" class="active">About</a></li>
                    <li><a href="data.php">Data</a></li>
                    <li><a href="factors.php">Factors</a></li>
                    <li><a href="solutions.php">Solutions</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="dashboard.php"><i class="fas fa-user"></i> Dashboard</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="signup.php">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
                <div class="hamburger">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <section class="page-header">
            <div class="container">
                <h1>About <span class="gold">the Project</span></h1>
                <p>Understanding urban inequality through research, data, and human stories</p>
            </div>
        </section>

        <section class="about-mission">
            <div class="container">
                <div class="mission-grid">
                    <div class="mission-text">
                        <h2>Our Mission</h2>
                        <p>The Urban Income Gap project was founded to bring transparency to economic disparity in cities worldwide. We combine rigorous data analysis with journalistic integrity to uncover patterns of inequality — and, crucially, to spotlight policies that work.</p>
                        <p>We believe that vibrant, inclusive cities require deliberate action. By offering accessible visualizations, expert interviews, and case studies, we empower citizens, policymakers, and activists to drive change.</p>
                        <div class="highlight-box">
                            <i class="fas fa-chalkboard-user gold"></i> 
                            <span>2025 Update: New metrics on post-pandemic recovery gaps added. Our research now covers over 50 major metropolitan areas globally.</span>
                        </div>
                    </div>
                    <div class="mission-image">
                        <img src="assets/images/urban-inequality.jpg" alt="Urban Inequality Visualization" onerror="this.src='https://placehold.co/600x400/1a1a1a/d4af37?text=Urban+Income+Gap'">
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Highlights -->
        <section class="stats-highlight">
            <div class="container">
                <div class="stats-highlight">
                    <div class="stat-highlight-card">
                        <div class="stat-highlight-number"><?php echo number_format($stats['total_users']); ?>+</div>
                        <p>Active Community Members</p>
                        <i class="fas fa-users gold"></i>
                    </div>
                    <div class="stat-highlight-card">
                        <div class="stat-highlight-number">50+</div>
                        <p>Cities Analyzed</p>
                        <i class="fas fa-city gold"></i>
                    </div>
                    <div class="stat-highlight-card">
                        <div class="stat-highlight-number"><?php echo number_format($stats['total_messages']); ?>+</div>
                        <p>Community Messages</p>
                        <i class="fas fa-comments gold"></i>
                    </div>
                    <div class="stat-highlight-card">
                        <div class="stat-highlight-number">15+</div>
                        <p>Research Partners</p>
                        <i class="fas fa-handshake gold"></i>
                    </div>
                </div>
            </div>
        </section>

        <section class="team-values">
            <div class="container">
                <div class="section-title">
                    <h2>Core <span class="gold">Values</span></h2>
                    <div class="title-underline"></div>
                </div>
                <div class="values-list">
                    <div class="value-card">
                        <i class="fas fa-database gold"></i>
                        <h3>Data Integrity</h3>
                        <p>Cross-verified sources: World Bank, Census, OECD, and local statistics. Every data point is validated before publication.</p>
                    </div>
                    <div class="value-card">
                        <i class="fas fa-scale-balanced gold"></i>
                        <h3>Equity Lens</h3>
                        <p>Centering marginalized voices and intersectional analysis across race, gender, and socioeconomic factors.</p>
                    </div>
                    <div class="value-card">
                        <i class="fas fa-lightbulb gold"></i>
                        <h3>Actionable Insight</h3>
                        <p>Moving beyond diagnosis to real-world solutions with clear policy recommendations and implementation guides.</p>
                    </div>
                    <div class="value-card">
                        <i class="fas fa-globe gold"></i>
                        <h3>Global Perspective</h3>
                        <p>Comparative analysis across developed and developing economies to identify universal patterns and local solutions.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Timeline Section -->
        <section class="timeline-section">
            <div class="container">
                <div class="section-title">
                    <h2>Our <span class="gold">Journey</span></h2>
                    <div class="title-underline"></div>
                </div>
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-year">2021</div>
                        <h3>Project Launch</h3>
                        <p>Urban Income Gap initiative founded with initial research covering 10 major US cities.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2022</div>
                        <h3>Global Expansion</h3>
                        <p>Expanded research to include European and Asian metropolitan areas. Launched interactive data platform.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2023</div>
                        <h3>Policy Impact</h3>
                        <p>Our research cited in 5 major policy reports. Partnership with urban planning organizations established.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2024</div>
                        <h3>Community Platform</h3>
                        <p>Launched community engagement platform with over 10,000 active users sharing insights and solutions.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2025</div>
                        <h3>Global Summit</h3>
                        <p>Hosting first annual Urban Equity Summit with 50+ international speakers and workshops.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Research Highlights -->
        <section class="research-highlights">
            <div class="container">
                <div class="section-title">
                    <h2>Recent <span class="gold">Research Highlights</span></h2>
                    <div class="title-underline"></div>
                </div>
                <div class="research-grid">
                    <div class="research-card">
                        <i class="fas fa-chart-line gold" style="font-size: 2rem; margin-bottom: 15px; display: block;"></i>
                        <h3>Post-Pandemic Recovery Gaps</h3>
                        <p>Analysis reveals wealthier neighborhoods recovered 3x faster than low-income areas in major cities.</p>
                        <a href="data.php" class="btn-link" style="color: #d4af37; text-decoration: none; margin-top: 15px; display: inline-block;">Read more →</a>
                    </div>
                    <div class="research-card">
                        <i class="fas fa-train gold" style="font-size: 2rem; margin-bottom: 15px; display: block;"></i>
                        <h3>Transit Accessibility & Wages</h3>
                        <p>New study shows $15,000 annual wage gap between transit-connected and transit-desert neighborhoods.</p>
                        <a href="factors.php" class="btn-link" style="color: #d4af37; text-decoration: none; margin-top: 15px; display: inline-block;">Read more →</a>
                    </div>
                    <div class="research-card">
                        <i class="fas fa-school gold" style="font-size: 2rem; margin-bottom: 15px; display: block;"></i>
                        <h3>Education Investment ROI</h3>
                        <p>Every $1 invested in early childhood education returns $7 in reduced income inequality over 20 years.</p>
                        <a href="solutions.php" class="btn-link" style="color: #d4af37; text-decoration: none; margin-top: 15px; display: inline-block;">Read more →</a>
                    </div>
                </div>
            </div>
        </section>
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
                <h4>Explore</h4>
                <ul>
                    <li><a href="about.php">About</a></li>
                    <li><a href="data.php">Data</a></li>
                    <li><a href="factors.php">Factors</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Resources</h4>
                <ul>
                    <li><a href="solutions.php">Solutions</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Urban Income Gap Initiative | Black & Gold Theme — Bridging the Divide</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>