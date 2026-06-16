<?php
session_start();
require_once 'includes/config.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_email = $is_logged_in ? ($_SESSION['user_email'] ?? '') : '';
$user_name = $is_logged_in ? ($_SESSION['user_name'] ?? '') : '';

$page_title = "Make a Donation";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Fityatulkhayr Foundation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/main-style.css">
    <style>
        .donate-hero {
            background: linear-gradient(135deg, rgba(171, 118, 3, 0.95), rgba(44, 62, 80, 0.95)), url('images/asome_project/picture_2.png');
            background-size: cover;
            background-position: center;
            color: #fff;
            padding: 80px 20px;
            text-align: center;
        }
        
        .donate-hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        
        .donate-hero p {
            font-size: 1.3rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .donate-container {
            max-width: 1000px;
            margin: -50px auto 60px;
            padding: 0 20px;
        }
        
        .donate-form-card {
            background: #fff;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }
        
        .form-section {
            margin-bottom: 35px;
        }
        
        .form-section h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-section h3 i {
            color: #ab7603;
        }
        
        .amount-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .amount-btn {
            padding: 20px;
            border: 2px solid #ddd;
            background: #fff;
            border-radius: 12px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .amount-btn:hover {
            border-color: #ab7603;
            background: #fef9f0;
        }
        
        .amount-btn.active {
            border-color: #ab7603;
            background: #ab7603;
            color: #fff;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 1rem;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ab7603;
            box-shadow: 0 0 0 4px rgba(171, 118, 3, 0.1);
        }
        
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .payment-method {
            padding: 20px;
            border: 2px solid #ddd;
            border-radius: 12px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
            background: #fff;
        }
        
        .payment-method:hover {
            border-color: #ab7603;
            background: #fef9f0;
        }
        
        .payment-method.active {
            border-color: #ab7603;
            background: #ab7603;
            color: #fff;
        }
        
        .payment-method img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            margin: 0 auto 10px;
        }
        
        .payment-method .icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #ab7603;
        }
        
        .payment-method.active .icon {
            color: #fff;
        }
        
        .payment-method strong {
            display: block;
            font-size: 1rem;
        }
        
        .btn-donate {
            background: linear-gradient(135deg, #ab7603, #d4a04c);
            color: #fff;
            padding: 18px 40px;
            border: none;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        
        .btn-donate:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(171, 118, 3, 0.3);
        }
        
        .btn-donate:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .impact-info {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 30px;
            border-radius: 12px;
            margin-top: 30px;
        }
        
        .impact-info h4 {
            color: #ab7603;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }
        
        .impact-items {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .impact-item {
            text-align: center;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .impact-item i {
            font-size: 2.5rem;
            color: #ab7603;
            margin-bottom: 10px;
        }

        .impact-item strong {
            display: block;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .impact-item span {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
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

        @media (max-width: 768px) {
            .donate-hero h1 {
                font-size: 2rem;
            }

            .donate-form-card {
                padding: 25px;
            }

            .amount-options {
                grid-template-columns: repeat(2, 1fr);
            }

            .payment-methods {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="donate-hero">
        <h1><i class="fas fa-heart"></i> Make a Donation</h1>
        <p>Your generosity transforms lives. Every contribution makes a lasting impact on vulnerable communities.</p>
    </div>

    <div class="donate-container">
        <div class="donate-form-card">
            <form id="donationForm" action="handlers/donation-handler.php" method="POST">
                <!-- Amount Selection -->
                <div class="form-section">
                    <h3><i class="fas fa-hand-holding-usd"></i> Select Donation Amount</h3>
                    <div class="amount-options">
                        <div class="amount-btn" data-amount="10000">10,000 TZS</div>
                        <div class="amount-btn" data-amount="25000">25,000 TZS</div>
                        <div class="amount-btn" data-amount="50000">50,000 TZS</div>
                        <div class="amount-btn" data-amount="100000">100,000 TZS</div>
                        <div class="amount-btn" data-amount="250000">250,000 TZS</div>
                        <div class="amount-btn" data-amount="500000">500,000 TZS</div>
                    </div>

                    <div class="form-group">
                        <label for="custom_amount">Or Enter Custom Amount (TZS) *</label>
                        <input type="number" id="custom_amount" name="amount" min="1000" step="1000" required placeholder="Enter amount in Tanzanian Shillings">
                    </div>
                </div>

                <!-- Program Selection -->
                <div class="form-section">
                    <h3><i class="fas fa-project-diagram"></i> Choose Program</h3>
                    <div class="form-group">
                        <select name="program" required>
                            <option value="">Select a program...</option>
                            <option value="general">General Fund - Where Most Needed</option>
                            <option value="education">Education Support</option>
                            <option value="healthcare">Healthcare Services</option>
                            <option value="poverty">Poverty Alleviation</option>
                            <option value="environment">Environmental Projects</option>
                        </select>
                    </div>
                </div>

                <!-- Donor Information -->
                <div class="form-section">
                    <h3><i class="fas fa-user"></i> Your Information</h3>
                    <div class="form-group">
                        <label for="donor_name">Full Name *</label>
                        <input type="text" id="donor_name" name="donor_name" value="<?php echo htmlspecialchars($user_name); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="donor_email">Email Address *</label>
                        <input type="email" id="donor_email" name="donor_email" value="<?php echo htmlspecialchars($user_email); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="donor_phone">Phone Number *</label>
                        <input type="tel" id="donor_phone" name="donor_phone" placeholder="+255 XXX XXX XXX" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Message (Optional)</label>
                        <textarea id="message" name="message" rows="3" placeholder="Share your message or dedication..."></textarea>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="form-section">
                    <h3><i class="fas fa-mobile-alt"></i> Select Payment Method</h3>
                    <div class="payment-methods">
                        <div class="payment-method" data-method="mpesa">
                            <div class="icon"><i class="fas fa-mobile-alt"></i></div>
                            <strong>M-Pesa</strong>
                            <small>Vodacom</small>
                        </div>
                        <div class="payment-method" data-method="tigopesa">
                            <div class="icon"><i class="fas fa-mobile-alt"></i></div>
                            <strong>Tigo Pesa</strong>
                            <small>Tigo</small>
                        </div>
                        <div class="payment-method" data-method="airtel">
                            <div class="icon"><i class="fas fa-mobile-alt"></i></div>
                            <strong>Airtel Money</strong>
                            <small>Airtel</small>
                        </div>
                        <div class="payment-method" data-method="halopesa">
                            <div class="icon"><i class="fas fa-mobile-alt"></i></div>
                            <strong>Halo Pesa</strong>
                            <small>Halotel</small>
                        </div>
                        <div class="payment-method" data-method="azampesa">
                            <div class="icon"><i class="fas fa-mobile-alt"></i></div>
                            <strong>Azam Pesa</strong>
                            <small>Azam</small>
                        </div>
                    </div>
                    <input type="hidden" id="payment_method" name="payment_method" required>
                </div>

                <input type="hidden" name="currency" value="TZS">

                <button type="submit" class="btn-donate" id="submitBtn">
                    <i class="fas fa-heart"></i>
                    <span>Proceed to Payment</span>
                </button>
            </form>

            <!-- Impact Information -->
            <div class="impact-info">
                <h4><i class="fas fa-chart-line"></i> Your Impact</h4>
                <p style="color: #6c757d;">Here's how your donation can make a difference:</p>
                <div class="impact-items">
                    <div class="impact-item">
                        <i class="fas fa-book"></i>
                        <strong>10,000 TZS</strong>
                        <span>School supplies for 1 child</span>
                    </div>
                    <div class="impact-item">
                        <i class="fas fa-medkit"></i>
                        <strong>50,000 TZS</strong>
                        <span>Medical care for 5 families</span>
                    </div>
                    <div class="impact-item">
                        <i class="fas fa-utensils"></i>
                        <strong>100,000 TZS</strong>
                        <span>Food for 20 families</span>
                    </div>
                    <div class="impact-item">
                        <i class="fas fa-home"></i>
                        <strong>500,000 TZS</strong>
                        <span>Shelter materials for 1 family</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="js/main.js"></script>
    <script>
        // Amount selection
        document.querySelectorAll('.amount-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('custom_amount').value = this.dataset.amount;
            });
        });

        // Payment method selection
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('payment_method').value = this.dataset.method;
            });
        });

        // Form submission
        document.getElementById('donationForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const amount = document.getElementById('custom_amount').value;
            const paymentMethod = document.getElementById('payment_method').value;

            if (!amount || amount < 1000) {
                alert('Please enter a valid amount (minimum 1,000 TZS)');
                return;
            }

            if (!paymentMethod) {
                alert('Please select a payment method');
                return;
            }

            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Processing...</span>';

            // Submit form
            this.submit();
        });
    </script>
</body>
</html>

