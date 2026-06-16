<?php
session_start();
require_once 'includes/config.php';

// Check if donation success data exists
if (!isset($_SESSION['donation_success'])) {
    header('Location: donate-new.php');
    exit();
}

$donation = $_SESSION['donation_success'];
$is_logged_in = isset($_SESSION['user_id']);

// Clear success data after retrieval
unset($_SESSION['donation_success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You! - Fityatulkhayr Foundation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/main-style.css">
    <style>
        .success-container {
            max-width: 700px;
            margin: 80px auto;
            padding: 0 20px;
            text-align: center;
        }
        
        .success-card {
            background: #fff;
            border-radius: 20px;
            padding: 60px 40px;
            box-shadow: 0 10px 50px rgba(0,0,0,0.1);
        }
        
        .success-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: scaleIn 0.5s ease-out;
        }
        
        .success-icon i {
            font-size: 4rem;
            color: #fff;
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        
        .success-card h1 {
            color: #27ae60;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .success-card p {
            color: #7f8c8d;
            font-size: 1.2rem;
            margin-bottom: 30px;
        }
        
        .amount-display {
            font-size: 3rem;
            font-weight: 700;
            color: #ab7603;
            margin: 30px 0;
        }
        
        .transaction-details {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin: 30px 0;
            text-align: left;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: 600;
            color: #495057;
        }
        
        .detail-value {
            color: #6c757d;
        }
        
        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 15px 30px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #ab7603;
            color: #fff;
        }
        
        .btn-primary:hover {
            background: #8c5c02;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #3498db;
            color: #fff;
        }
        
        .btn-secondary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        
        .social-share {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #ecf0f1;
        }
        
        .social-share h3 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        
        .share-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .share-btn {
            padding: 12px 24px;
            border-radius: 8px;
            color: #fff;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .share-facebook { background: #3b5998; }
        .share-twitter { background: #1da1f2; }
        .share-whatsapp { background: #25d366; }
        
        .share-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        
        @media (max-width: 768px) {
            .success-card {
                padding: 40px 25px;
            }
            
            .success-card h1 {
                font-size: 2rem;
            }
            
            .amount-display {
                font-size: 2rem;
            }
            
            .action-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="success-container">
        <div class="success-card">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            
            <h1>Thank You!</h1>
            <p>Your donation has been received successfully. You're making a real difference!</p>
            
            <div class="amount-display">
                <?php echo number_format($donation['amount'], 0); ?> <?php echo $donation['currency']; ?>
            </div>
            
            <div class="transaction-details">
                <div class="detail-row">
                    <span class="detail-label">Transaction ID:</span>
                    <span class="detail-value" style="font-family: monospace; font-weight: 600;"><?php echo htmlspecialchars($donation['transaction_id']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Program:</span>
                    <span class="detail-value"><?php echo ucfirst($donation['program']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date:</span>
                    <span class="detail-value"><?php echo date('F j, Y g:i A'); ?></span>
                </div>
            </div>
            
            <p style="color: #27ae60; margin-top: 20px;">
                <i class="fas fa-envelope"></i> A receipt has been sent to your email address.
            </p>
            
            <div class="action-buttons">
                <?php if ($is_logged_in): ?>
                    <a href="dashboards/donors/index.php" class="btn btn-primary">
                        <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                    </a>
                <?php else: ?>
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                <?php endif; ?>
                <a href="donate-new.php" class="btn btn-secondary">
                    <i class="fas fa-heart"></i> Donate Again
                </a>
            </div>
            
            <div class="social-share">
                <h3>Share Your Good Deed</h3>
                <div class="share-buttons">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://fityatulkhayr.org'); ?>" target="_blank" class="share-btn share-facebook">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=I%20just%20donated%20to%20Fityatulkhayr%20Foundation%21&url=<?php echo urlencode('https://fityatulkhayr.org'); ?>" target="_blank" class="share-btn share-twitter">
                        <i class="fab fa-twitter"></i> Twitter
                    </a>
                    <a href="https://wa.me/?text=I%20just%20donated%20to%20Fityatulkhayr%20Foundation%20to%20support%20their%20amazing%20work%21%20https://fityatulkhayr.org" target="_blank" class="share-btn share-whatsapp">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Confetti animation (optional)
        console.log('Thank you for your donation! 🎉');
    </script>
</body>
</html>
