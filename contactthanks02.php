<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Strict//EN">

<head>
    <title>Thank You</title>
    <link rel="icon" href="favicon.png" type="image/png"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Playfair+Display:400,700|Montserrat:300,400,600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style type="text/css">
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: #f9f7f5;
            font-family: 'Montserrat', sans-serif;
            color: #333;
            line-height: 1.6;
        }
        
        .content {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background: linear-gradient(135deg, rgba(249,247,245,1) 0%, rgba(255,255,255,1) 100%);
        }
        
        .wrapper-1 {
            width: 100%;
            max-width: 800px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255,255,255,0.2);
            position: relative;
        }
        
        .wrapper-1::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: linear-gradient(90deg, #d4af37 0%, #f1c40f 50%, #d4af37 100%);
        }
        
        .wrapper-2 {
            padding: 60px 40px;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5em;
            font-weight: 700;
            color: #2c3e50;
            margin: 0 0 30px 0;
            letter-spacing: 1px;
            position: relative;
            display: inline-block;
        }
        
        h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #d4af37 0%, #f1c40f 100%);
        }
        
        .wrapper-2 p {
            margin: 20px 0;
            font-size: 1.1em;
            color: #555;
            font-family: 'Montserrat', sans-serif;
            letter-spacing: 0.5px;
            line-height: 1.8;
        }
        
        .go-home {
            display: inline-block;
            color: #fff;
            background: linear-gradient(135deg, #d4af37 0%, #f1c40f 100%);
            border: none;
            padding: 15px 50px;
            margin: 40px 0 20px;
            border-radius: 50px;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 1px;
            font-size: 0.9em;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(212, 175, 55, 0.3);
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }
        
        .go-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(212, 175, 55, 0.4);
        }
        
        .go-home:active {
            transform: translateY(1px);
        }
        
        .go-home::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0.2) 0%, transparent 100%);
            transition: all 0.3s ease;
        }
        
        .go-home:hover::after {
            background: linear-gradient(135deg, rgba(255,255,255,0.3) 0%, transparent 100%);
        }
        
        .footer-like {
            margin-top: auto;
            background: #f8f5f0;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #eee;
        }
        
        .footer-like p {
            margin: 0;
            padding: 0;
            color: #888;
            font-family: 'Montserrat', sans-serif;
            letter-spacing: 0.5px;
            font-size: 0.9em;
        }
        
        .footer-like p a {
            text-decoration: none;
            color: #d4af37;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .footer-like p a:hover {
            color: #b6952e;
        }
        
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: #f1c40f;
            opacity: 0;
        }
        
        .icon-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, rgba(212,175,55,0.1) 0%, rgba(241,196,15,0.1) 100%);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 30px;
        }
        
        .icon-circle i {
            font-size: 36px;
            color: #d4af37;
        }
        
        @media (max-width: 768px) {
            .wrapper-2 {
                padding: 40px 20px;
            }
            
            h1 {
                font-size: 2.5em;
            }
            
            .wrapper-2 p {
                font-size: 1em;
            }
        }
    </style>
</head>

<body>

    <div class="content">
        <div class="wrapper-1">
            <div class="wrapper-2">
                <div class="icon-circle">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <h1>Thank You</h1>
                <p>Thank you for submitting the form!.</p>
                <p>You can check your mail for payment details.</p>
              

                <a href="subscribe.php" class="go-home">
                    Return Home <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                </a>
            </div>
            <div class="footer-like">
                <p>With gratitude, <a href="#">The Luxe Editorial Team</a></p>
            </div>
        </div>
    </div>
    
    <script>
        // Simple confetti effect
        document.addEventListener('DOMContentLoaded', function() {
            const colors = ['#d4af37', '#f1c40f', '#e67e22', '#2ecc71', '#3498db'];
            
            for (let i = 0; i < 50; i++) {
                createConfetti();
            }
            
            function createConfetti() {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                document.body.appendChild(confetti);
                
                const color = colors[Math.floor(Math.random() * colors.length)];
                const size = Math.random() * 10 + 5;
                const posX = Math.random() * window.innerWidth;
                const delay = Math.random() * 5;
                const duration = Math.random() * 3 + 2;
                
                confetti.style.width = `${size}px`;
                confetti.style.height = `${size}px`;
                confetti.style.backgroundColor = color;
                confetti.style.left = `${posX}px`;
                confetti.style.top = '-10px';
                confetti.style.position = 'fixed';
                confetti.style.borderRadius = '50%';
                confetti.style.zIndex = '0';
                
                const animation = confetti.animate([
                    { top: '-10px', opacity: 1, transform: 'rotate(0deg)' },
                    { top: `${window.innerHeight}px`, opacity: 0, transform: 'rotate(360deg)' }
                ], {
                    duration: duration * 1000,
                    delay: delay * 1000,
                    easing: 'cubic-bezier(0.1, 0.8, 0.9, 1)'
                });
                
                animation.onfinish = () => {
                    confetti.remove();
                    createConfetti();
                };
            }
        });
    </script>
</body>
</html>