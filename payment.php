<?php
session_start();
require_once 'includes/config.php';

// Check if donation data exists
if (!isset($_SESSION['pending_donation'])) {
    header('Location: donate.php');
    exit();
}

$donation = $_SESSION['pending_donation'];

// Payment method details
$payment_methods = [
    'mpesa' => [
        'name' => 'M-Pesa (Vodacom)',
        'ussd' => '*150*00#',
        'paybill' => '400400',
        'color' => '#e60000'
    ],
    'tigopesa' => [
        'name' => 'Tigo Pesa',
        'ussd' => '*150*01#',
        'paybill' => '300300',
        'color' => '#0066cc'
    ],
    'airtel' => [
        'name' => 'Airtel Money',
        'ussd' => '*150*60#',
        'paybill' => '500500',
        'color' => '#ed1c24'
    ],
    'halopesa' => [
        'name' => 'Halo Pesa',
        'ussd' => '*150*88#',
        'paybill' => '600600',
        'color' => '#ff6600'
    ],
    'azampesa' => [
        'name' => 'Azam Pesa',
        'ussd' => '*150*02#',
        'paybill' => '700700',
        'color' => '#1a7a3e'
    ]
];

$selected_method = $payment_methods[$donation['payment_method']] ?? $payment_methods['mpesa'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Payment - Fityatulkhayr Foundation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/main-style.css">
    <style>
        .payment-container {
            max-width: 700px;
            margin: 60px auto;
            padding: 0 20px;
        }
        
        .payment-card {
            background: #fff;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }
        
        .payment-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .payment-header h1 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .amount-display {
            font-size: 3rem;
            font-weight: 700;
            color: #ab7603;
            margin: 20px 0;
        }
        
        .transaction-info {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #495057;
        }
        
        .info-value {
            color: #6c757d;
            text-align: right;
        }
        
        .payment-instructions {
            background: linear-gradient(135deg, <?php echo $selected_method['color']; ?>, <?php echo $selected_method['color']; ?>dd);
            color: #fff;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        
        .payment-instructions h3 {
            color: #fff;
            margin-bottom: 20px;
            font-size: 1.5rem;
        }
        
        .instruction-step {
            padding: 15px;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            margin-bottom: 15px;
            display: flex;
            align-items: start;
            gap: 15px;
        }
        
        .step-number {
            background: #fff;
            color: <?php echo $selected_method['color']; ?>;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }
        
        .step-content {
            flex: 1;
        }
        
        .ussd-code {
            background: rgba(255,255,255,0.2);
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            margin: 20px 0;
            letter-spacing: 2px;
        }
        
        .paybill-info {
            background: rgba(255,255,255,0.15);
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }
        
        .paybill-info strong {
            display: block;
            margin-bottom: 8px;
        }
        
        .btn-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .btn-confirm {
            background: #27ae60;
            color: #fff;
        }
        
        .btn-confirm:hover {
            background: #229954;
            transform: translateY(-2px);
        }
        
        .btn-cancel {
            background: #e74c3c;
            color: #fff;
        }
        
        .btn-cancel:hover {
            background: #c0392b;
        }
        
        .timer-display {
            text-align: center;
            padding: 20px;
            background: #fff3cd;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .timer-display strong {
            font-size: 1.5rem;
            color: #856404;
        }
        
        @media (max-width: 768px) {
            .payment-card {
                padding: 25px;
            }
            
            .amount-display {
                font-size: 2rem;
            }
            
            .btn-group {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="payment-container">
        <div class="payment-card">
            <div class="payment-header">
                <h1><i class="fas fa-mobile-alt"></i> Complete Your Payment</h1>
                <div class="amount-display">
                    <?php echo number_format($donation['amount'], 0); ?> <?php echo $donation['currency']; ?>
                </div>
            </div>
            
            <div class="timer-display">
                <i class="fas fa-clock"></i> Please complete payment within: <strong id="timer">10:00</strong>
            </div>
            
            <div class="transaction-info">
                <div class="info-row">
                    <span class="info-label">Transaction ID:</span>
                    <span class="info-value" style="font-family: monospace; font-weight: 600;"><?php echo $donation['transaction_id']; ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Program:</span>
                    <span class="info-value"><?php echo ucfirst($donation['program']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Method:</span>
                    <span class="info-value"><?php echo $selected_method['name']; ?></span>
                </div>
            </div>

            <div class="payment-instructions">
                <h3><i class="fas fa-info-circle"></i> Payment Instructions</h3>

                <div class="instruction-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <strong>Dial USSD Code</strong>
                        <div class="ussd-code"><?php echo $selected_method['ussd']; ?></div>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <strong>Select "Make Payment" or "Lipa"</strong>
                        <p style="margin: 5px 0 0 0;">Choose the payment option from your mobile money menu</p>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <strong>Enter Business Number / Paybill</strong>
                        <div class="paybill-info">
                            <strong>Business Number:</strong>
                            <span style="font-size: 1.3rem; font-weight: 700;"><?php echo $selected_method['paybill']; ?></span>
                        </div>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <strong>Enter Reference Number</strong>
                        <div class="paybill-info">
                            <strong>Reference:</strong>
                            <span style="font-size: 1.1rem; font-weight: 700; font-family: monospace;"><?php echo $donation['transaction_id']; ?></span>
                        </div>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <strong>Enter Amount</strong>
                        <div class="paybill-info">
                            <strong>Amount to Pay:</strong>
                            <span style="font-size: 1.3rem; font-weight: 700;"><?php echo number_format($donation['amount'], 0); ?> TZS</span>
                        </div>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">6</div>
                    <div class="step-content">
                        <strong>Enter Your PIN</strong>
                        <p style="margin: 5px 0 0 0;">Enter your <?php echo $selected_method['name']; ?> PIN to confirm the transaction</p>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">7</div>
                    <div class="step-content">
                        <strong>Confirm Payment</strong>
                        <p style="margin: 5px 0 0 0;">You will receive an SMS confirmation. Click "I Have Paid" below.</p>
                    </div>
                </div>
            </div>

            <div class="btn-group">
                <button onclick="confirmPayment()" class="btn btn-confirm">
                    <i class="fas fa-check-circle"></i> I Have Paid
                </button>
                <a href="cancel-donation.php?id=<?php echo $donation['id']; ?>" class="btn btn-cancel" onclick="return confirm('Are you sure you want to cancel this donation?')">
                    <i class="fas fa-times-circle"></i> Cancel Donation
                </a>
            </div>

            <div style="margin-top: 30px; padding: 20px; background: #e3f2fd; border-radius: 10px; text-align: center;">
                <i class="fas fa-shield-alt" style="color: #1976d2; font-size: 2rem; margin-bottom: 10px;"></i>
                <p style="color: #1565c0; margin: 0;"><strong>Secure Payment</strong><br>Your payment is secure and will be confirmed within minutes.</p>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
        // 10 minute countdown timer
        let timeLeft = 600; // 10 minutes in seconds
        const timerDisplay = document.getElementById('timer');

        const countdown = setInterval(() => {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            timerDisplay.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;

            if (timeLeft <= 0) {
                clearInterval(countdown);
                alert('Payment time expired. Please start a new donation.');
                window.location.href = 'donate.php';
            }
            timeLeft--;
        }, 1000);

        function confirmPayment() {
            if (confirm('Have you completed the mobile money payment and received SMS confirmation?')) {
                window.location.href = 'handlers/confirm-payment.php?id=<?php echo $donation['id']; ?>&tid=<?php echo $donation['transaction_id']; ?>';
            }
        }

        // Auto-refresh page every 30 seconds to check payment status
        setInterval(() => {
            fetch('handlers/check-payment-status.php?id=<?php echo $donation['id']; ?>')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'completed') {
                        window.location.href = 'donation-success.php';
                    }
                });
        }, 30000);
    </script>
</body>
</html>

