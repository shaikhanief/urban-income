<?php
session_start();
require_once 'config/db.php';

// Fetch factor statistics from database
$factorStats = [];

// Get number of users interested in each factor category
$interestQuery = "SELECT interest, COUNT(*) as count FROM users WHERE interest != '' GROUP BY interest";
$interestResult = mysqli_query($conn, $interestQuery);
$interests = [];
while ($row = mysqli_fetch_assoc($interestResult)) {
    $interests[$row['interest']] = $row['count'];
}

// Get recent factor-related discussions from contact messages (keywords)
$factorKeywords = ['housing', 'education', 'tax', 'transportation', 'wage', 'segregation'];
$factorDiscussions = [];
foreach ($factorKeywords as $keyword) {
    $query = "SELECT COUNT(*) as count FROM contact_messages WHERE message LIKE '%$keyword%'";
    $result = mysqli_query($conn, $query);
    $factorDiscussions[$keyword] = mysqli_fetch_assoc($result)['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factors | Urban Income Gap</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <style>
        .factor-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }
        .factor-stat-card {
            background: #111;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #2a2a2a;
        }
        .factor-stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: #d4af37;
        }
        .deep-dive {
            background: linear-gradient(135deg, #0a0a0a, #1a1508);
            padding: 50px;
            border-radius: 24px;
            margin: 50px 0;
            border: 1px solid #d4af37;
        }
        .stat-box {
            display: inline-block;
            background: #d4af37;
            color: #000;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            margin: 10px 5px;
        }
        .comparison-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            background: #111;
            border-radius: 12px;
            overflow: hidden;
        }
        .comparison-table th {
            background: #d4af37;
            color: #000;
            padding: 15px;
            text-align: left;
        }
        .comparison-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #2a2a2a;
        }
        .impact-meter {
            height: 8px;
            background: #2a2a2a;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 10px;
        }
        .impact-fill {
            height: 100%;
            background: #d4af37;
            border-radius: 4px;
            transition: width 0.5s ease;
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
                    <li><a href="factors.php" class="active">Factors</a></li>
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
                <h1>Root <span class="gold">Causes</span></h1>
                <p>Understanding the structural drivers behind urban income disparity</p>
            </div>
        </section>

        <!-- Community Interest Stats -->
        <div class="container">
            <div class="factor-stats">
                <div class="factor-stat-card">
                    <div class="factor-stat-number"><?php echo array_sum($interests); ?>+</div>
                    <p>Community Members Analyzing Factors</p>
                </div>
                <div class="factor-stat-card">
                    <div class="factor-stat-number"><?php echo array_sum($factorDiscussions); ?>+</div>
                    <p>Discussions on Root Causes</p>
                </div>
                <div class="factor-stat-card">
                    <div class="factor-stat-number">5</div>
                    <p>Primary Contributing Factors</p>
                </div>
            </div>
        </div>

        <section class="factors-grid-section">
            <div class="container">
                <div class="factor-card">
                    <div class="factor-icon"><i class="fas fa-chart-simple"></i></div>
                    <div>
                        <h2>1. Labor Market Polarization</h2>
                        <p>Rise of high-skill, high-wage jobs alongside low-skill service jobs, hollowing out middle-income employment. Automation and offshoring contribute to this growing divide.</p>
                        <div class="impact-meter">
                            <div class="impact-fill" style="width: 85%"></div>
                        </div>
                        <small>Impact severity: 85%</small>
                    </div>
                </div>

                <div class="factor-card">
                    <div class="factor-icon"><i class="fas fa-house-chimney-crack"></i></div>
                    <div>
                        <h2>2. Housing Cost Burden</h2>
                        <p>Land-use regulations and lack of affordable housing push lower-income households far from employment clusters, limiting access to opportunities and increasing commute costs.</p>
                        <div class="impact-meter">
                            <div class="impact-fill" style="width: 90%"></div>
                        </div>
                        <small>Impact severity: 90%</small>
                    </div>
                </div>

                <div class="factor-card">
                    <div class="factor-icon"><i class="fas fa-school"></i></div>
                    <div>
                        <h2>3. Education & Skills Mismatch</h2>
                        <p>Uneven quality of public K-12 education and rising college costs create barriers to upward mobility. The digital divide further exacerbates educational disparities.</p>
                        <div class="impact-meter">
                            <div class="impact-fill" style="width: 75%"></div>
                        </div>
                        <small>Impact severity: 75%</small>
                    </div>
                </div>

                <div class="factor-card">
                    <div class="factor-icon"><i class="fas fa-people-arrows"></i></div>
                    <div>
                        <h2>4. Historical Redlining & Segregation</h2>
                        <p>Legacy policies continue to shape wealth gaps, neighborhood investment, and intergenerational poverty. The effects of discriminatory housing policies persist today.</p>
                        <div class="impact-meter">
                            <div class="impact-fill" style="width: 88%"></div>
                        </div>
                        <small>Impact severity: 88%</small>
                    </div>
                </div>

                <div class="factor-card">
                    <div class="factor-icon"><i class="fas fa-tax"></i></div>
                    <div>
                        <h2>5. Regressive Tax Structures</h2>
                        <p>Reliance on sales/property taxes over progressive income/wealth taxes exacerbates after-tax inequality, placing disproportionate burden on lower-income households.</p>
                        <div class="impact-meter">
                            <div class="impact-fill" style="width: 70%"></div>
                        </div>
                        <small>Impact severity: 70%</small>
                    </div>
                </div>
            </div>
        </section>

        <!-- Deep Dive Section -->
        <div class="container">
            <div class="deep-dive">
                <h2 style="color: #d4af37; margin-bottom: 20px;"><i class="fas fa-microscope"></i> Deep Dive: Housing Cost Burden</h2>
                <p>The most significant factor contributing to urban income inequality is housing costs. In major metropolitan areas, low-income families spend over 50% of their income on housing, leaving little for education, healthcare, and savings.</p>
                
                <div style="margin: 30px 0;">
                    <span class="stat-box">Rent burden >50%: 32% of households</span>
                    <span class="stat-box">Homelessness increase: +15% since 2020</span>
                    <span class="stat-box">Affordable housing deficit: 7.3M units</span>
                </div>
                
                <p><strong>Key Insight:</strong> For every 10% increase in median rent, the income gap widens by 8% within 5 years, creating a vicious cycle of displacement and concentrated poverty.</p>
            </div>
        </div>

        <!-- Comparative Analysis Table -->
        <div class="container">
            <h2 style="margin: 40px 0 20px;">Comparative <span class="gold">Factor Analysis</span></h2>
            <table class="comparison-table">
                <thead>
                    <tr>
                        <th>Factor</th>
                        <th>Short-term Impact</th>
                        <th>Long-term Impact</th>
                        <th>Policy Sensitivity</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Labor Polarization</td>
                        <td>High</td>
                        <td>Very High</td>
                        <td>Medium</td>
                    </tr>
                    <tr>
                        <td>Housing Costs</td>
                        <td>Very High</td>
                        <td>Very High</td>
                        <td>High</td>
                    </tr>
                    <tr>
                        <td>Education Gap</td>
                        <td>Medium</td>
                        <td>Very High</td>
                        <td>High</td>
                    </tr>
                    <tr>
                        <td>Historical Segregation</td>
                        <td>Medium</td>
                        <td>Extreme</td>
                        <td>Low</td>
                    </tr>
                    <tr>
                        <td>Tax Structure</td>
                        <td>High</td>
                        <td>High</td>
                        <td>Very High</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <section class="quote-block">
            <div class="container">
                <blockquote>"Inequality is not inevitable — it is the product of policies and choices. Understanding the factors is the first step toward redesigning urban prosperity."</blockquote>
                <p>— Urban Economics Lab, 2025 Research Report</p>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-container">
            <div class="footer-col">
                <h3>Urban Income Gap</h3>
                <p>Advancing equity through understanding root causes.</p>
            </div>
            <div class="footer-col">
                <ul>
                    <li><a href="factors.php">Factors</a></li>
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