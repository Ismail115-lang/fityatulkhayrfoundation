<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Fityatulkhayr Foundation</title>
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
            background: linear-gradient(rgba(171, 118, 3, 0.8), rgba(171, 118, 3, 0.8)), url('images/asome_project/picture_2.png');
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

        .card {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .card h2 {
            color: #ab7603;
            margin-bottom: 20px;
            border-left: 5px solid #ab7603;
            padding-left: 15px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .team-member {
            text-align: center;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 10px;
            transition: transform 0.3s;
        }

        .team-member:hover {
            transform: translateY(-5px);
        }

        .team-member img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 4px solid #ab7603;
        }

        .team-member h3 {
            color: #ab7603;
            margin-bottom: 5px;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .value-card {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .value-card i {
            font-size: 40px;
            color: #ab7603;
            margin-bottom: 15px;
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
                <a href="about.php" class="active">About</a>
                <a href="program.php">Programs</a>
                <a href="donate.php">Donate</a>
                <a href="gallery.php">Gallery</a>
                <a href="contact.php">Contact</a>
            </nav>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <h1>About Fityatulkhayr Foundation</h1>
        <p>Empowering Communities, Transforming Lives</p>
    </div>

    <!-- Our Story -->
    <div class="section">
        <div class="card">
            <h2>Our Story</h2>
            <p>Fityatulkhayr Foundation was established in 2022 with a vision to create lasting positive change in vulnerable communities across Tanzania. Founded by a group of passionate individuals committed to humanitarian service, our organization has grown from a small local initiative to a recognized force for good in multiple regions.</p>
            <p>The name "Fityatulkhayr" reflects our commitment to youth and goodness, while our motto "Wema Wako Nuru Yako" (Your Goodness is Your Light) embodies our belief that acts of kindness illuminate the world.</p>
        </div>

        <!-- Mission & Vision -->
        <div class="card">
            <h2>Mission & Vision</h2>
            <p><strong>Our Mission:</strong> To uplift vulnerable communities by providing access to quality education, healthcare, and sustainable livelihoods, fostering dignity, hope, and self-reliance.</p>
            <p><strong>Our Vision:</strong> A society where every individual, regardless of their circumstances, has the opportunity to live with dignity, access essential services, and reach their full potential.</p>
        </div>

        <!-- Core Values -->
        <div class="card">
            <h2>Our Core Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <i class="fas fa-heart"></i>
                    <h3>Compassion</h3>
                    <p>We approach every situation with empathy and understanding</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-handshake"></i>
                    <h3>Integrity</h3>
                    <p>We operate with transparency and accountability</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-users"></i>
                    <h3>Community</h3>
                    <p>We believe in the power of collective action</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-lightbulb"></i>
                    <h3>Innovation</h3>
                    <p>We seek creative solutions to complex challenges</p>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="card">
            <h2>Our Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <img src="images/fk_poter_new_prjct/chair person.png" alt="Chairperson">
                    <h3>Leadership Team</h3>
                    <p>Chairperson</p>
                    <p>Dedicated to serving our community</p>
                </div>
                <div class="team-member">
                    <img src="images/motion/logo.png" alt="Team Member">
                    <h3>Program Directors</h3>
                    <p>Operations Team</p>
                    <p>Implementing impactful programs</p>
                </div>
                <div class="team-member">
                    <img src="images/motion/logo.png" alt="Team Member">
                    <h3>Volunteers</h3>
                    <p>Community Champions</p>
                    <p>Making a difference every day</p>
                </div>
            </div>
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

