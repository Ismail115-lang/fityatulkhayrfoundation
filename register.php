<?php
session_start();
$message = '';
$success = false;

if (isset($_SESSION['register_message'])) {
    $message = $_SESSION['register_message'];
    $success = $_SESSION['register_success'] ?? false;
    unset($_SESSION['register_message']);
    unset($_SESSION['register_success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Fityatulkhayr Foundation</title>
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

        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .card {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            color: #ab7603;
            margin-bottom: 20px;
            border-left: 5px solid #ab7603;
            padding-left: 15px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1rem;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ab7603;
        }

        .btn {
            background: #ab7603;
            color: #fff;
            padding: 15px 40px;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }

        .btn:hover {
            background: #8c5c02;
            transform: translateY(-2px);
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
                <a href="contact.php">Contact</a>
            </nav>
        </div>
    </div>

    <!-- Registration Form -->
    <div class="container">
        <?php if ($message): ?>
            <div class="alert <?php echo $success ? 'alert-success' : 'alert-error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2>Join Fityatulkhayr Foundation</h2>
            <p style="margin-bottom: 30px;">Become a member and help us make a difference in communities worldwide.</p>
            <p style="margin-bottom: 20px; color: #666;">Already have an account? <a href="login.php" style="color: #ab7603; font-weight: bold;">Login here</a></p>

            <form action="handlers/register-handler.php" method="POST" id="registerForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" placeholder="+255..." required>
                    </div>

                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth</label>
                        <input type="date" id="date_of_birth" name="date_of_birth">
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" placeholder="Street address">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" placeholder="Enter your city">
                    </div>

                    <div class="form-group">
                        <label for="country">Country *</label>
                        <input type="text" id="country" name="country" placeholder="Enter your country" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="membership_type">Membership Type *</label>
                        <select id="membership_type" name="membership_type" required>
                            <option value="">Select Membership Type</option>
                            <option value="member">General Member</option>
                            <option value="leaders">Leader</option>
                            <option value="partner">Partner Organization</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="skills">Skills & Expertise</label>
                    <textarea id="skills" name="skills" rows="3" placeholder="Share your skills that could help our mission..."></textarea>
                </div>

                <div class="form-group">
                    <label for="interests">Areas of Interest</label>
                    <textarea id="interests" name="interests" rows="3" placeholder="Which programs interest you most?"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" minlength="6" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <input type="password" id="confirm_password" name="confirm_password" minlength="6" required>
                    </div>
                </div>

                <button type="submit" class="btn">Register Now</button>
            </form>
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