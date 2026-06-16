<?php
session_start();
require_once 'includes/config.php';

// If already logged in, redirect to dashboard


$message = '';
$success = false;

if (isset($_SESSION['login_message'])) {
    $message = $_SESSION['login_message'];
    $success = $_SESSION['login_success'] ?? false;
    unset($_SESSION['login_message']);
    unset($_SESSION['login_success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Fityatulkhayr Foundation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #ab7603 0%, #8c5c02 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .login-left {
            background: linear-gradient(135deg, rgba(171, 118, 3, 0.9), rgba(140, 92, 2, 0.9)),
                        url('images/motion/logo.png') center/cover;
            padding: 60px 40px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .login-left img {
            width: 120px;
            height: 120px;
            margin-bottom: 20px;
            filter: brightness(0) invert(1);
        }

        .login-left h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .login-left p {
            font-style: italic;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .login-left .features {
            text-align: left;
            margin-top: 30px;
        }

        .login-left .features div {
            margin: 15px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-left .features i {
            font-size: 20px;
        }

        .login-right {
            padding: 60px 40px;
        }

        .login-right h2 {
            color: #ab7603;
            margin-bottom: 10px;
            font-size: 2rem;
        }

        .login-right .subtitle {
            color: #666;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #ab7603;
        }

        .btn {
            background: #ab7603;
            color: #fff;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
        }

        .btn:hover {
            background: #8c5c02;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(171, 118, 3, 0.3);
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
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

        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .register-link a {
            color: #ab7603;
            font-weight: bold;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-left {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <img src="images/motion/logo.png" alt="Fityatulkhayr Logo">
            <h1>FITYATULKHAYR FOUNDATION</h1>
            <p>Wema Wako Nuru Yako</p>
            
            <div class="features">
                <div><i class="fas fa-check-circle"></i> Access Your Dashboard</div>
                <div><i class="fas fa-check-circle"></i> Track Your Impact</div>
                <div><i class="fas fa-check-circle"></i> Manage Your Profile</div>
                <div><i class="fas fa-check-circle"></i> Connect With Community</div>
            </div>
        </div>

        <div class="login-right">
            <h2>Welcome Back</h2>
            <p class="subtitle">Login to access your dashboard</p>

            <?php if ($message): ?>
                <div class="alert <?php echo $success ? 'alert-success' : 'alert-error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form action="handlers/login-handler.php" method="POST">
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email">
                </div>

                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password">
                </div>

                <button type="submit" class="btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div class="register-link">
                Don't have an account? <a href="register.php">Register here</a>
            </div>

            <div class="register-link" style="margin-top: 15px;">
                <a href="index.php"><i class="fas fa-home"></i> Back to Home</a>
            </div>
        </div>
    </div>
    <script>
        <?php
/**
 * Use this after a successful login, once $_SESSION['user_id'] is set.
 * It sends each account to the correct dashboard.
 */

function redirectUserToDashboard(array $user): void
{
    $type = strtolower($user['membership_type'] ?? $user['user_type'] ?? $user['role'] ?? '');

    if ($type === 'leader') {
        header("Location: pages/dashboard/leader/index.php");
        exit;
    }

    if ($type === 'partner') {
        header("Location: pages/dashboard/partner/index.php");
        exit;
    }

    if ($type === 'member') {
        header("Location: pages/dashboard/member/index.php");
        exit;
    }

    if ($type === 'admin' || $type === 'moderator') {
        header("Location: pages/admin/index.php");
        exit;
    }

    header("Location: index.php");
    exit;
}
?>
    </script>
</body>
</html>

