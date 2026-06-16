<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Involved | Fityatulkhayr Foundation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            color: #333;
            line-height: 1.6;
            background: #f4f4f4;
        }

        .header {
            background: #ab7603;
            padding: 15px 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .header-content {
            max-width: 1200px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            color: #fff;
        }

        .logo img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }

        .header-text .title {
            font-size: 1.8rem;
            font-weight: bold;
        }

        .header-text .motto {
            font-style: italic;
            opacity: 0.9;
        }

        .nav-menu {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-menu a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 12px;
            transition: background 0.3s;
            border-radius: 5px;
        }

        .nav-menu a:hover, .nav-menu a.active {
            background: rgba(255, 255, 255, 0.2);
        }

        .hero {
            background: linear-gradient(rgba(171, 118, 3, 0.8), rgba(171, 118, 3, 0.8)), url('images/asome_project/TUWAHUDUMIE_03.png');
            background-size: cover;
            background-position: center;
            color: #fff;
            text-align: center;
            padding: 100px 20px;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .section {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .ways-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .way-card {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s;
        }

        .way-card:hover {
            transform: translateY(-10px);
        }

        .way-card i {
            font-size: 50px;
            color: #ab7603;
            margin-bottom: 20px;
        }

        .way-card h3 {
            color: #ab7603;
            margin-bottom: 15px;
        }

        .way-card .btn {
            display: inline-block;
            background: #ab7603;
            color: #fff;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
            transition: all 0.3s;
        }

        .way-card .btn:hover {
            background: #8c5c02;
            transform: translateY(-2px);
        }

        .testimonial {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin: 40px 0;
            font-style: italic;
        }

        .testimonial p {
            font-size: 1.1rem;
            margin-bottom: 15px;
        }

        .testimonial .author {
            font-weight: bold;
            color: #ab7603;
            font-style: normal;
        }

        .footer {
            background: #222;
            color: #ccc;
            text-align: center;
            padding: 25px 15px;
            margin-top: 60px;
        }

        .social-icons a {
            color: #ccc;
            font-size: 20px;
            margin: 0 10px;
            text-decoration: none;
            transition: color 0.3s, transform 0.3s;
        }

        .social-icons a:hover {
            color: #ab7603;
            transform: translateY(-3px);
        }

        @media (max-width: 800px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }

            .hero h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <div class="header-content">
            <div class="logo">
                <img src="images/motion/logo.png" alt="Fityatulkhayr Logo">
            </div>
            <div class="header-text">
                <p class="title">FITYATULKHAYR FOUNDATION</p>
                <p class="motto">Wema Wako Nuru Yako</p>
            </div>
            <nav class="nav-menu">
                <a href="index.php">Home</a>
                <a href="about.php">About</a>
                <a href="program.php">Programs</a>
                <a href="donate.php">Donate</a>
                <a href="get-involved.php" class="active">Get Involved</a>
                <a href="contact.php">Contact</a>
            </nav>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <h1>Get Involved</h1>
        <p>Join us in making a lasting impact in communities across Tanzania</p>
    </div>

    <!-- Ways to Get Involved -->
    <div class="section">
        <h2 style="text-align: center; color: #ab7603; font-size: 2.5rem; margin-bottom: 20px;">Ways to Make a Difference</h2>

        <div class="ways-grid">
            <div class="way-card">
                <i class="fas fa-hands-helping"></i>
                <h3>Volunteer</h3>
                <p>Share your time and skills to support our programs. Whether you can help for a day or commit to regular volunteering, your contribution matters.</p>
                <a href="register.php" class="btn">Become a Volunteer</a>
            </div>

            <div class="way-card">
                <i class="fas fa-donate"></i>
                <h3>Donate</h3>
                <p>Your financial support helps us expand our reach and impact. Every contribution, big or small, transforms lives.</p>
                <a href="donate.php" class="btn">Make a Donation</a>
            </div>

            <div class="way-card">
                <i class="fas fa-handshake"></i>
                <h3>Partner With Us</h3>
                <p>Organizations and businesses can partner with us to create sustainable community development programs.</p>
                <a href="register.php" class="btn">Become a Partner</a>
            </div>

            <div class="way-card">
                <i class="fas fa-bullhorn"></i>
                <h3>Spread the Word</h3>
                <p>Help us reach more people by sharing our mission on social media and in your community.</p>
                <a href="gallery.php" class="btn">View Our Work</a>
            </div>

            <div class="way-card">
                <i class="fas fa-graduation-cap"></i>
                <h3>Sponsor a Student</h3>
                <p>Change a child's life by sponsoring their education. Provide school fees, supplies, and support for their future.</p>
                <a href="donate.php" class="btn">Sponsor Now</a>
            </div>

            <div class="way-card">
                <i class="fas fa-calendar-alt"></i>
                <h3>Attend Events</h3>
                <p>Join our fundraising events, community gatherings, and awareness campaigns throughout the year.</p>
                <a href="attending.php" class="btn">Learn More</a>
            </div>
        </div>

        <!-- Testimonial -->
        <div class="testimonial">
            <p>"Volunteering with Fityatulkhayr Foundation has been one of the most rewarding experiences of my life. Seeing the direct impact of our work in communities brings so much joy and purpose."</p>
            <p class="author">- Community Volunteer</p>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>© 2026 Fityatulkhayr Foundation | Wema Wako Nuru Yako</p>
        <div class="social-icons">
            <a href="https://www.instagram.com/fityatulkhayr_foundation/" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://www.facebook.com/YourPageName/" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="https://x.com/YourPageName" target="_blank"><i class="fab fa-x-twitter"></i></a>
        </div>
    </div>

</body>
</html>

