<?php
session_start();
require_once 'config/db.php';

// Fetch solution-related data
$solutionStats = [];

// Get user interests in solutions
$interestQuery = "SELECT interest, COUNT(*) as count FROM users WHERE interest != '' GROUP BY interest";
$interestResult = mysqli_query($conn, $interestQuery);

// Get newsletter subscribers count
$newsletterQuery = "SELECT COUNT(*) as total FROM newsletter_subscribers WHERE is_active = 1";
$newsletterResult = mysqli_query($conn, $newsletterQuery);
$newsletterCount = mysqli_fetch_assoc($newsletterResult)['total'];

// Get recent solution suggestions from contact messages
$solutionSuggestions = [];
$solutionKeywords = ['policy', 'solution', 'recommend', 'suggest', 'proposal'];
foreach ($solutionKeywords as $keyword) {
    $query = "SELECT COUNT(*) as count FROM contact_messages WHERE message LIKE '%$keyword%'";
    $result = mysqli_query($conn, $query);
    $solutionSuggestions[$keyword] = mysqli_fetch_assoc($result)['count'];
}

// Success metrics data
$successMetrics = [
    ['city' => 'Vienna', 'policy' => 'Social Housing', 'impact' => '92% reduction in housing cost burden'],
    ['city' => 'Seoul', 'policy' => 'Transit Investment', 'impact' => '40% increase in job accessibility'],
    ['city' => 'Berlin', 'policy' => 'Rent Control', 'impact' => '25% reduction in displacement']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solutions | Urban Income Gap</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <style>
        .solution-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }
        .solution-stat-card {
            background: linear-gradient(135deg, #111, #0a0a0a);
            padding: 25px;
            border-radius: 16px;
            text-align: center;
            border: 1px solid #2a2a2a;
            transition: all 0.3s ease;
        }
        .solution-stat-card:hover {
            border-color: #d4af37;
            transform: translateY(-5px);
        }
        .solution-stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: #d4af37;
        }
        .success-stories {
            background: #0a0a0a;
            padding: 60px 0;
            margin: 50px 0;
        }
        .story-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        .story-card {
            background: #111;
            padding: 25px;
            border-radius: 16px;
            border-left: 4px solid #d4af37;
        }
        .story-city {
            color: #d4af37;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .policy-impact {
            background: #1a1a1a;
            padding: 15px;
            border-radius: 12px;
            margin-top: 15px;
        }
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }
        .action-card {
            background: #111;
            padding: 30px;
            border-radius: 16px;
            text-align: center;
            border: 1px solid #2a2a2a;
            transition: all 0.3s ease;
        }
        .action-card:hover {
            border-color: #d4af37;
            transform: translateY(-5px);
        }
        .action-icon {
            font-size: 2.5rem;
            color: #d4af37;
            margin-bottom: 20px;
        }
        .newsletter-box {
            background: linear-gradient(135deg, #1a1508, #0a0a0a);
            padding: 40px;
            border-radius: 24px;
            text-align: center;
            margin: 50px 0;
            border: 1px solid #d4af37;
        }
        .newsletter-input {
            display: flex;
            gap: 15px;
            max-width: 500px;
            margin: 25px auto 0;
        }
        .newsletter-input input {
            flex: 1;
            padding: 14px;
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            color: #fff;
        }
        .btn-small {
            padding: 14px 28px;
            font-size: 0.9rem;
        }
        @media (max-width: 768px) {
            .newsletter-input {
                flex-direction: column;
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
                    <li><a href="solutions.php" class="active">Solutions</a></li>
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
                <h1>Pathways to <span class="gold">Equity</span></h1>
                <p>Proven strategies to reduce urban income disparities</p>
            </div>
        </section>

        <!-- Solution Stats -->
        <div class="container">
            <div class="solution-stats">
                <div class="solution-stat-card">
                    <div class="solution-stat-number"><?php echo array_sum($solutionSuggestions); ?>+</div>
                    <p>Community Solution Suggestions</p>
                    <i class="fas fa-lightbulb gold"></i>
                </div>
                <div class="solution-stat-card">
                    <div class="solution-stat-number"><?php echo number_format($newsletterCount); ?>+</div>
                    <p>Active Change-makers</p>
                    <i class="fas fa-users gold"></i>
                </div>
                <div class="solution-stat-card">
                    <div class="solution-stat-number">50+</div>
                    <p>Cities Implementing Solutions</p>
                    <i class="fas fa-globe gold"></i>
                </div>
                <div class="solution-stat-card">
                    <div class="solution-stat-number">15+</div>
                    <p>Policy Success Stories</p>
                    <i class="fas fa-trophy gold"></i>
                </div>
            </div>
        </div>

        <section class="solutions-list">
            <div class="container">
                <div class="solution-item">
                    <div class="solution-number">01</div>
                    <div>
                        <h3>Inclusive Zoning & Affordable Housing Trusts</h3>
                        <p>Mandate inclusionary housing, expand rent assistance, and create community land trusts to prevent displacement. Cities implementing these policies have seen up to 40% reduction in housing cost burden.</p>
                        <div class="policy-impact">
                            <strong>Success metric:</strong> 40% reduction in housing cost burden | <strong>Implementation time:</strong> 12-24 months
                        </div>
                    </div>
                </div>

                <div class="solution-item">
                    <div class="solution-number">02</div>
                    <div>
                        <h3>Progressive Wage & Benefit Policies</h3>
                        <p>Raise minimum wages indexed to local costs, expand earned income tax credits, and support sectoral bargaining. Cities with living wage policies report 25% lower poverty rates.</p>
                        <div class="policy-impact">
                            <strong>Success metric:</strong> 25% poverty reduction | <strong>Implementation time:</strong> 6-12 months
                        </div>
                    </div>
                </div>

                <div class="solution-item">
                    <div class="solution-number">03</div>
                    <div>
                        <h3>Investment in Public Transit & Job Hubs</h3>
                        <p>Connect low-income neighborhoods to growing employment centers via reliable, affordable transit networks. Every $1 invested in transit returns $4 in economic mobility.</p>
                        <div class="policy-impact">
                            <strong>Success metric:</strong> 4x economic ROI | <strong>Implementation time:</strong> 18-36 months
                        </div>
                    </div>
                </div>

                <div class="solution-item">
                    <div class="solution-number">04</div>
                    <div>
                        <h3>Universal Childcare & Lifelong Learning</h3>
                        <p>Remove barriers to early education and subsidize vocational training, bridging skills gaps. Early childhood education yields 7:1 return on investment through reduced inequality.</p>
                        <div class="policy-impact">
                            <strong>Success metric:</strong> 7:1 social ROI | <strong>Implementation time:</strong> 24-36 months
                        </div>
                    </div>
                </div>

                <div class="solution-item">
                    <div class="solution-number">05</div>
                    <div>
                        <h3>Data-Driven Accountability</h3>
                        <p>Create equity scorecards for cities to track income gap metrics and tie funding to inclusion goals. Cities using equity dashboards show 30% faster progress on gap reduction.</p>
                        <div class="policy-impact">
                            <strong>Success metric:</strong> 30% faster progress | <strong>Implementation time:</strong> 6-9 months
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Success Stories Section -->
        <section class="success-stories">
            <div class="container">
                <div class="section-title">
                    <h2>Global <span class="gold">Success Stories</span></h2>
                    <div class="title-underline"></div>
                </div>
                <div class="story-grid">
                    <?php foreach ($successMetrics as $story): ?>
                    <div class="story-card">
                        <div class="story-city"><i class="fas fa-crown"></i> <?php echo $story['city']; ?></div>
                        <h3><?php echo $story['policy']; ?></h3>
                        <p><?php echo $story['impact']; ?></p>
                        <div class="policy-impact">
                            <i class="fas fa-chart-line"></i> Proven measurable impact within 3 years
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Action Section -->
        <div class="container">
            <h2 style="text-align: center; margin: 40px 0;">How You Can <span class="gold">Take Action</span></h2>
            <div class="action-grid">
                <div class="action-card">
                    <div class="action-icon"><i class="fas fa-share-alt"></i></div>
                    <h3>Spread Awareness</h3>
                    <p>Share our research and data visualizations with your network. Education is the first step toward change.</p>
                    <a href="#" class="btn-link" style="color: #d4af37; text-decoration: none; margin-top: 15px; display: inline-block;">Share Resources →</a>
                </div>
                <div class="action-card">
                    <div class="action-icon"><i class="fas fa-hand-holding-heart"></i></div>
                    <h3>Support Local Organizations</h3>
                    <p>Donate or volunteer with community organizations working on housing, education, and workforce development.</p>
                    <a href="#" class="btn-link" style="color: #d4af37; text-decoration: none; margin-top: 15px; display: inline-block;">Find Organizations →</a>
                </div>
                <div class="action-card">
                    <div class="action-icon"><i class="fas fa-chalkboard-user"></i></div>
                    <h3>Advocate for Policy Change</h3>
                    <p>Contact local representatives and advocate for evidence-based policies that reduce income inequality.</p>
                    <a href="contact.php" class="btn-link" style="color: #d4af37; text-decoration: none; margin-top: 15px; display: inline-block;">Get Advocacy Tools →</a>
                </div>
            </div>
        </div>

        <!-- Newsletter Signup -->
        <div class="container">
            <div class="newsletter-box">
                <h2><i class="fas fa-envelope gold"></i> Stay <span class="gold">Updated</span></h2>
                <p>Subscribe to our newsletter for the latest research, policy updates, and community stories.</p>
                <form method="POST" action="" class="newsletter-input" id="newsletterForm">
                    <input type="email" name="newsletter_email" placeholder="Your email address" required>
                    <button type="submit" class="btn btn-gold btn-small">Subscribe <i class="fas fa-paper-plane"></i></button>
                </form>
                <div id="newsletterMessage" style="margin-top: 15px;"></div>
            </div>
        </div>

        <section class="callout-action">
            <div class="container">
                <h2>Ready to make a difference?</h2>
                <p>Join thousands of change-makers working toward equitable urban development.</p>
                <a href="contact.php" class="btn btn-gold-large">Get involved →</a>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-container">
            <div class="footer-col">
                <h3>Urban Income Gap</h3>
                <p>Solutions for all. Action for equity.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="solutions.php">Solutions</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="login.php">Account</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Urban Income Gap Initiative | Black & Gold Theme — Bridging the Divide</p>
        </div>
    </footer>

    <script>
        // Newsletter form submission
        document.getElementById('newsletterForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();
            const email = this.querySelector('input[name="newsletter_email"]').value;
            const messageDiv = document.getElementById('newsletterMessage');
            
            const response = await fetch('subscribe.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'email=' + encodeURIComponent(email)
            });
            
            const result = await response.json();
            messageDiv.innerHTML = '<span style="color: #d4af37;">' + result.message + '</span>';
            if (result.success) {
                this.reset();
                setTimeout(() => messageDiv.innerHTML = '', 3000);
            }
        });
    </script>
    <script src="js/script.js"></script>
</body>
</html>