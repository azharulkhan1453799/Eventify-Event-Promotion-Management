<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms and Conditions Agreement</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
          
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 800px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .header {
            background: #333;
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .form-container {
            padding: 30px;
        }
        
        h2 {
            color: #221e1d;
            margin-bottom: 20px;
            font-size: 22px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f1f1f1;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color: #221e1d;
            outline: none;
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }
        
        .checkbox-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            width: 100%;
        }
        
        .checkbox-item input {
            width: auto;
            margin-right: 10px;
        }
        
        .btn-container {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }
        
        button {
            padding: 14px 35px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #221e1d;
            color: white;
            box-shadow: 0 4px 10px rgba(255, 126, 95, 0.3);
        }
        
        button:hover {
            background: #e5674f;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(255, 126, 95, 0.4);
        }
        
        .required {
            color: #e74c3c;
        }
        
        .terms-content {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #eee;
        }
        
        .terms-content p {
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        .success-message {
            text-align: center;
            padding: 40px;
            display: none;
        }
        
        .success-message i {
            font-size: 60px;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        
        .success-message h2 {
            color: #4CAF50;
            margin-bottom: 15px;
            border: none;
        }
        
        @media (max-width: 600px) {
            .container {
                border-radius: 10px;
            }
            
            .header {
                padding: 20px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .checkbox-group {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Terms and Conditions Agreement</h1>
            <p>Please review and accept our terms and conditions to continue</p>
        </div>
        
        <div class="form-container">
            <h2>Terms and Conditions Overview</h2>
            
            <div class="terms-content">
                <p><strong>Last Updated:</strong> October 15, 2023</p>
                
                <p>Welcome to our website. By accessing or using our website, you agree to be bound by these Terms and Conditions. Please read them carefully.</p>
                
                <p><strong>1. Acceptance of Terms</strong></p>
                <p>By accessing this website, you are agreeing to be bound by these website Terms and Conditions, all applicable laws, and regulations.</p>
                
                <p><strong>2. Use License</strong></p>
                <p>Permission is granted to temporarily use the materials on our website for personal, non-commercial transitory viewing only.</p>
                
                <p><strong>3. Disclaimer</strong></p>
                <p>The materials on our website are provided on an 'as is' basis. We make no warranties, expressed or implied, and hereby disclaim and negate all other warranties including, without limitation, implied warranties or conditions of merchantability.</p>
                
                <p><strong>4. Limitations</strong></p>
                <p>In no event shall we or our suppliers be liable for any damages arising out of the use or inability to use the materials on our website.</p>
                
                <p><strong>5. Revisions and Errata</strong></p>
                <p>The materials appearing on our website could include technical, typographical, or photographic errors. We do not warrant that any of the materials on its website are accurate, complete or current.</p>
                
                <p><strong>6. Governing Law</strong></p>
                <p>These terms and conditions are governed by and construed in accordance with the laws of the United States and you irrevocably submit to the exclusive jurisdiction of the courts in that location.</p>
            </div>
            
            <form id="termsForm">
                <div class="form-group">
                    <label for="fullName">Full Name <span class="required">*</span></label>
                    <input type="text" id="fullName" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input type="email" id="email" placeholder="Enter your email address" required>
                </div>
                
                <div class="form-group">
                    <label for="company">Company Name</label>
                    <input type="text" id="company" placeholder="Enter your company name (if applicable)">
                </div>
                
                <div class="form-group">
                    <label>Agreement Options <span class="required">*</span></label>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="termsAgree" required>
                            <label for="termsAgree">I have read and agree to the Terms and Conditions</label>
                        </div>
                        
                        <div class="checkbox-item">
                            <input type="checkbox" id="ageVerification" required>
                            <label for="ageVerification">I confirm that I am at least 18 years of age</label>
                        </div>
                        
                        <div class="checkbox-item">
                            <input type="checkbox" id="liability">
                            <label for="liability">I understand and accept the liability limitations</label>
                        </div>
                        
                        <div class="checkbox-item">
                            <input type="checkbox" id="dispute">
                            <label for="dispute">I agree to the dispute resolution process outlined in the terms</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="agreementDate">Date of Agreement <span class="required">*</span></label>
                    <input type="date" id="agreementDate" required>
                </div>
                
                <div class="btn-container">
                    <button type="submit">Accept Terms</button>
                </div>
            </form>
            
            <div class="success-message" id="successMessage">
                <i class="fas fa-check-circle"></i>
                <h2>Terms and Conditions Accepted!</h2>
                <p>Thank you for reviewing and accepting our terms and conditions.</p>
                <p>You may now proceed to use our services.</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set today's date as default for agreement date
            const today = new Date();
            const yyyy = today.getFullYear();
            let mm = today.getMonth() + 1;
            let dd = today.getDate();
            
            if (dd < 10) dd = '0' + dd;
            if (mm < 10) mm = '0' + mm;
            
            const formattedToday = `${yyyy}-${mm}-${dd}`;
            document.getElementById('agreementDate').value = formattedToday;
            
            // Form submission handler
            document.getElementById('termsForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Validate required fields
                const fullName = document.getElementById('fullName').value;
                const email = document.getElementById('email').value;
                const termsAgree = document.getElementById('termsAgree').checked;
                const ageVerification = document.getElementById('ageVerification').checked;
                const agreementDate = document.getElementById('agreementDate').value;
                
                if (!fullName || !email || !termsAgree || !ageVerification || !agreementDate) {
                    alert('Please fill in all required fields.');
                    return;
                }
                
                // If validation passes, show success message
                document.getElementById('termsForm').style.display = 'none';
                document.getElementById('successMessage').style.display = 'block';
                
                // Here you would typically send the form data to a server
                console.log('Terms and conditions accepted by:', fullName, email);
            });
        });
    </script>
</body>
</html>