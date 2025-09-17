<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Validate session data
$name = $_SESSION['name'] ?? null;
$amount = $_SESSION['amount'] ?? null;

if (!$name || !$amount) {
    echo "<h3 style='color:red; text-align:center; margin-top: 50px;'>Session expired or invalid access.</h3>";
    exit();
}

// No GST, use the same amount directly
$total_with_gst = $amount; 

// Generate UPI payment link (without GST)
$upi_id = "yourupiid@okhdfcbank"; // Replace with your UPI ID
$upi_link = "upi://pay?pa=$upi_id&pn=" . urlencode($name) . "&am=$total_with_gst&cu=INR";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

 <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap');
    
    body {
        background: radial-gradient(circle at center, #1a1a2e 0%, #16213e 100%);
        font-family: 'Montserrat', sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        margin: 0;
        color: #f8f8f8;
        overflow-x: hidden;
    }
    
    .container {
        background: linear-gradient(145deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        max-width: 600px;
        width: 90%;
        padding: 50px;
        border-radius: 30px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25),
                    inset 0 1px 1px rgba(255,255,255,0.1);
        text-align: center;
        border: 1px solid rgba(255,255,255,0.1);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }
    
    .container::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,215,0,0.1) 0%, transparent 70%);
        z-index: -1;
        animation: rotate 20s linear infinite;
    }
    
    @keyframes rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    h2 {
        font-size: 32px;
        margin-bottom: 25px;
        color: #ffffff;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-shadow: 0 2px 10px rgba(255,215,0,0.3);
    }
    
    p {
        font-size: 18px;
        color: #e0e0e0;
        margin-bottom: 25px;
        line-height: 1.7;
        font-weight: 300;
    }
    
    .amount {
        color: #ffd700;
        font-size: 28px;
        font-weight: 600;
        text-shadow: 0 2px 5px rgba(255,215,0,0.3);
    }
    
    .pay-btn {
        background: linear-gradient(135deg, #ffd700 0%, #daa520 100%);
        color: #1a1a2e;
        padding: 16px 32px;
        font-size: 18px;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        margin: 20px 0 30px;
        font-weight: 600;
        letter-spacing: 0.5px;
        box-shadow: 0 10px 20px rgba(218, 165, 32, 0.3);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .pay-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(218, 165, 32, 0.4);
    }
    
    .pay-btn:active {
        transform: translateY(1px);
    }
    
    .pay-btn::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255,255,255,0.3) 0%, transparent 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .pay-btn:hover::after {
        opacity: 1;
    }
    
    img {
        width: 250px;
        height: 250px;
        border: 2px solid rgba(255,215,0,0.3);
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        margin: 20px 0;
        object-fit: cover;
        background: white;
        padding: 10px;
    }
    
    .qr-text {
        font-size: 15px;
        color: #b8b8b8;
        margin-top: 15px;
        letter-spacing: 0.5px;
    }
    
    .countdown {
        font-size: 18px;
        color: #ff6b6b;
        margin-top: 25px;
        font-weight: 500;
        letter-spacing: 0.5px;
    }
    
    /* Luxury decorative elements */
    .luxury-decoration {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        pointer-events: none;
        z-index: -1;
    }
    
    .decoration-circle {
        position: absolute;
        border-radius: 50%;
        opacity: 0.1;
    }
    
    .circle-1 {
        width: 200px;
        height: 200px;
        background: #ffd700;
        top: -50px;
        right: -50px;
    }
    
    .circle-2 {
        width: 150px;
        height: 150px;
        background: #1e90ff;
        bottom: -30px;
        left: -30px;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .container {
            padding: 30px;
        }
        
        h2 {
            font-size: 28px;
        }
        
        p {
            font-size: 16px;
        }
        
        .amount {
            font-size: 24px;
        }
        
        img {
            width: 200px;
            height: 200px;
        }
    }
</style>

    <script>
        let seconds = 120;
        function startCountdown() {
            const countdownText = document.getElementById("countdown");
            const interval = setInterval(() => {
                let mins = Math.floor(seconds / 60);
                let secs = seconds % 60;
                let timeStr = mins.toString().padStart(2, '0') + ":" + secs.toString().padStart(2, '0');

                countdownText.textContent = "Your time is running: " + timeStr;

                if (seconds <= 0) {
                    clearInterval(interval);
                    window.location.href = "http://localhost/securecityadmin/subscribe.php";
                }

                seconds--;
            }, 1000);
        }

        window.onload = startCountdown;
    </script>

</head>
<body>

    <div class="container">
    <h2>Thank you, Secure Cities Review !</h2>

    <p>
        To complete your payment of 
        <span class="amount"><?php echo number_format($amount, 2); ?></span>
        please click the button below or scan the QR code.
    </p>

    <a href="<?php echo $upi_link; ?>" class="pay-btn">Pay with UPI</a>

    <div>
        <img src="qrcode.png" alt="UPI QR" style="width:100%; max-width:300px; height:auto;">
        <p class="qr-text">Scan this QR code to pay using any UPI app.</p>
    </div>

    <p class="countdown" id="countdown">Your time is running: 02:00</p>
</div>

</body>
</html>
