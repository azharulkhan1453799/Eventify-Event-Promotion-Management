<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
           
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
            color:  #221e1d;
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
            border-color: #6c5ce7;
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
            background:  #221e1d;
            color: white;
            box-shadow: 0 4px 10px rgba(108, 92, 231, 0.3);
        }
        
        button:hover {
            background: #5649c5;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(108, 92, 231, 0.4);
        }
        
        .required {
            color: #e74c3c;
        }
        
        .policy-content {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #eee;
        }
        
        .policy-content p {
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
            <h1>Privacy Policy Agreement</h1>
            <p>Please review and accept our privacy policy to continue using our services</p>
        </div>
        
        <div class="form-container">
            <h2>Privacy Policy Overview</h2>
            
            <div class="policy-content">
                <p><strong>Last Updated:</strong> October 15, 2023</p>
                
                <p>We value your privacy and are committed to protecting your personal data. This privacy policy will inform you about how we look after your personal data when you visit our website and tell you about your privacy rights and how the law protects you.</p>
                
                <p><strong>1. Data We Collect</strong></p>
                <p>We may collect, use, store, and transfer different kinds of personal data about you which we have grouped together as follows:</p>
                <p>- Identity Data (name, username, date of birth, gender)</p>
                <p>- Contact Data (billing address, delivery address, email address, telephone numbers)</p>
                <p>- Technical Data (IP address, browser type, time zone, location)</p>
                
                <p><strong>2. How We Use Your Data</strong></p>
                <p>We will only use your personal data when the law allows us to. Most commonly, we will use your personal data in the following circumstances:</p>
                <p>- To register you as a new customer</p>
                <p>- To process and deliver your orders</p>
                <p>- To manage our relationship with you</p>
                <p>- To enable you to participate in a prize draw or competition</p>
                
                <p><strong>3. Data Security</strong></p>
                <p>We have put in place appropriate security measures to prevent your personal data from being accidentally lost, used, or accessed in an unauthorized way.</p>
                
                <p><strong>4. Your Legal Rights</strong></p>
                <p>Under certain circumstances, you have rights under data protection laws in relation to your personal data including the right to request access, correction, erasure, restriction, transfer, or to object to processing.</p>
            </div>
            
            <form id="privacyForm">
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
                    <label>Consent Options <span class="required">*</span></label>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="policyAgree" required>
                            <label for="policyAgree">I have read and agree to the Privacy Policy</label>
                        </div>
                        
                        <div class="checkbox-item">
                            <input type="checkbox" id="marketingConsent">
                            <label for="marketingConsent">I agree to receive marketing communications</label>
                        </div>
                        
                        <div class="checkbox-item">
                            <input type="checkbox" id="dataProcessing">
                            <label for="dataProcessing">I consent to the processing of my personal data</label>
                        </div>
                        
                        <div class="checkbox-item">
                            <input type="checkbox" id="thirdParty">
                            <label for="thirdParty">I agree to share my data with trusted third parties</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="consentDate">Date of Consent <span class="required">*</span></label>
                    <input type="date" id="consentDate" required>
                </div>
                
                <div class="btn-container">
                    <button type="submit">Submit Agreement</button>
                </div>
            </form>
            
            <div class="success-message" id="successMessage">
                <i class="fas fa-check-circle"></i>
                <h2>Privacy Policy Accepted!</h2>
                <p>Thank you for reviewing and accepting our privacy policy.</p>
                <p>A confirmation email has been sent to your inbox.</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set today's date as default for consent date
            const today = new Date();
            const yyyy = today.getFullYear();
            let mm = today.getMonth() + 1;
            let dd = today.getDate();
            
            if (dd < 10) dd = '0' + dd;
            if (mm < 10) mm = '0' + mm;
            
            const formattedToday = `${yyyy}-${mm}-${dd}`;
            document.getElementById('consentDate').value = formattedToday;
            
            // Form submission handler
            document.getElementById('privacyForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Validate required fields
                const fullName = document.getElementById('fullName').value;
                const email = document.getElementById('email').value;
                const policyAgree = document.getElementById('policyAgree').checked;
                const consentDate = document.getElementById('consentDate').value;
                
                if (!fullName || !email || !policyAgree || !consentDate) {
                    alert('Please fill in all required fields.');
                    return;
                }
                
                // If validation passes, show success message
                document.getElementById('privacyForm').style.display = 'none';
                document.getElementById('successMessage').style.display = 'block';
                
                // Here you would typically send the form data to a server
                console.log('Privacy policy accepted by:', fullName, email);
            });
        });
    </script>
</body>
</html>