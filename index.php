<?php
require_once 'includes/config.php';

// Get dynamic statistics from database
$conn = getDBConnection();
$stats = [
    'lives_supported' => 2000,
    'projects' => 50,
    'regions' => 10,
    'active_members' => 0,
    'total_donated' => 0
];

if ($conn) {
    // Get actual member count
    $result = $conn->query("SELECT COUNT(*) as count FROM members WHERE status = 'active'");
    if ($result) {
        $stats['active_members'] = $result->fetch_assoc()['count'];
    }
    
    // Get total donations
    $result = $conn->query("SELECT SUM(amount) as total FROM donations WHERE status = 'completed'");
    if ($result) {
        $row = $result->fetch_assoc();
        $stats['total_donated'] = $row['total'] ?? 0;
    }
    
    // Get actual project count
    $result = $conn->query("SELECT COUNT(*) as count FROM projects");
    if ($result) {
        $stats['projects'] = $result->fetch_assoc()['count'];
    }
    
    // Get recent news (3 latest)
    $recent_news = [];
    $result = $conn->query("SELECT * FROM news_posts WHERE status = 'published' ORDER BY published_at DESC LIMIT 3");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $recent_news[] = $row;
        }
    }
    
    // Get upcoming events (3 next)
    $upcoming_events = [];
    $result = $conn->query("SELECT * FROM events WHERE status = 'upcoming' AND event_date >= NOW() ORDER BY event_date ASC LIMIT 3");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $upcoming_events[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fityatulkhayr Foundation - Your Goodness is Your Light</title>
    <meta name="description" content="Fityatulkhayr Foundation - Providing humanitarian aid and development assistance to vulnerable communities through education, healthcare, and poverty alleviation.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/main-style.css">
    <style>
        /* Hero Section */
        .hero {
            position: relative;
            height: 600px;
            background: linear-gradient(135deg, rgba(171, 118, 3, 0.9), rgba(171, 118, 3, 0.7)), 
                        url('images/awesome_project/picture_2.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            overflow: hidden;
        }
        
        .hero-content {
            max-width: 800px;
            padding: 40px;
            animation: fadeInUp 1s ease-out;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            font-weight: 700;
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        
        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 15px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
        }
        
        .btn-primary {
            background: #fff;
            color: #ab7603;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .btn-secondary {
            background: transparent;
            color: #fff;
            border: 2px solid #fff;
        }
        
        .btn-secondary:hover {
            background: #fff;
            color: #ab7603;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Stats Section */
        .stats-section {
            background: #2c3e50;
            color: #fff;
            padding: 60px 20px;
        }
        
        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            text-align: center;
        }

        .stat-box {
            padding: 30px;
            transition: transform 0.3s;
        }

        .stat-box:hover {
            transform: translateY(-10px);
        }

        .stat-box i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ab7603;
        }

        .stat-box h3 {
            font-size: 3rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .stat-box p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
    </style>
</head>
    <?php include 'includes/header.php'; ?>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Wema Wako Nuru Yako</h1>
            <p>Your Goodness is Your Light</p>
            <p>Empowering vulnerable communities through education, healthcare, and sustainable development</p>
            <div class="hero-buttons">
                <a href="donate.php" class="btn btn-primary">
                    <i class="fas fa-heart"></i> Donate Now
                </a>
                <a href="get-involved.php" class="btn btn-secondary">
                    <i class="fas fa-hands-helping"></i> Get Involved
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-container">
            <div class="stat-box">
                <i class="fas fa-users"></i>
                <h3><?php echo number_format($stats['lives_supported']); ?>+</h3>
                <p>Lives Supported</p>
            </div>
            <div class="stat-box">
                <i class="fas fa-project-diagram"></i>
                <h3><?php echo number_format($stats['projects']); ?>+</h3>
                <p>Community Projects</p>
            </div>
            <div class="stat-box">
                <i class="fas fa-map-marked-alt"></i>
                <h3><?php echo number_format($stats['regions']); ?>+</h3>
                <p>Regions Reached</p>
            </div>
            <div class="stat-box">
                <i class="fas fa-user-friends"></i>
                <h3><?php echo number_format($stats['active_members']); ?></h3>
                <p>Active Members</p>
            </div>
            <div class="stat-box">
                <i class="fas fa-donate"></i>
                <h3><?php echo number_format($stats['total_donated']); ?> TZS</h3>
                <p>Total Donations</p>
            </div>
        </div>
    </section>

    <!-- Auto-scrolling Gallery -->
    <section class="gallery-section">
        <div class="container">
            <h2 class="section-title">Our Impact in Action</h2>
            <div class="gallery">
                <div class="gallery-track">
                    <div class="gallery-card"><img src="images/asome_project/picture_2.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/TUWAHUDUMIE_02.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/TUWAHUDUMIE_03.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/TUWAHUDUMIE.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/TUWAHUDUMIE_04.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/TUWAHUDUMIE_05.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/TUWAHUDUMIE_8.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/TUWAHUDUMIE_07.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/TUWAHUDUMIE_20.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/picture_one.png" alt="Project"></div>
                    <!-- Duplicate for smooth infinite scroll -->
                    <div class="gallery-card"><img src="images/asome_project/picture_2.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/TUWAHUDUMIE_02.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/TUWAHUDUMIE_03.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/TUWAHUDUMIE.png" alt="Project"></div>
                    <div class="gallery-card"><img src="images/asome_project/TUWAHUDUMIE_04.png" alt="Project"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="programs-section">
        <div class="container">
            <h2 class="section-title">Our Programs</h2>
            <p class="section-subtitle">Making a difference through targeted interventions</p>
            <div class="programs-grid">
                <div class="program-card">
                    <div class="program-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Education Support</h3>
                    <p>Providing scholarships, school supplies, and educational infrastructure to ensure every child has access to quality education.</p>
                    <a href="education.php" class="learn-more">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="program-card">
                    <div class="program-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h3>Healthcare Services</h3>
                    <p>Delivering medical care, health awareness programs, and supporting healthcare facilities in underserved communities.</p>
                    <a href="healthcare_services.php" class="learn-more">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="program-card">
                    <div class="program-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3>Poverty Alleviation</h3>
                    <p>Empowering families through microfinance, vocational training, and sustainable livelihood programs.</p>
                    <a href="poverty_alleviation.php" class="learn-more">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="program-card">
                    <div class="program-icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h3>Environmental Projects</h3>
                    <p>Promoting environmental conservation, clean water access, and sustainable agricultural practices.</p>
                    <a href="environmental_projects.php" class="learn-more">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="js/main.js"></script>
</body>
</html>

