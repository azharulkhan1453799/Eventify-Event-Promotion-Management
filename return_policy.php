<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Policy Form</title>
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
        
        .progress-container {
            background: #e0e0e0;
            height: 10px;
            width: 100%;
        }
        
        .progress-bar {
            height: 100%;
            width: 33.33%;
            transition: width 0.5s ease;
        }
        
        .form-container {
            padding: 30px;
        }
        
        .form-section {
            display: none;
        }
        
        .form-section.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        h2 {
            color:  #221e1d;
            margin-bottom: 20px;
            font-size: 22px;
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
            border-color: #4e54c8;
            outline: none;
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .btn-container {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        button {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-prev {
            background: #221e1d;
            color: #495057;
        }
        
        .btn-prev:hover {
            background: #dee2e6;
        }
        
        .btn-next, .btn-submit {
            background:  #221e1d;
            color: white;
        }
        
        .btn-next:hover, .btn-submit:hover {
            background: #3a3eb3;
            transform: translateY(-2px);
        }
        
        .summary-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .summary-item h3 {
            font-size: 16px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .summary-item p {
            font-size: 18px;
            color: #333;
        }
        
        .success-message {
            text-align: center;
            padding: 40px;
        }
        
        .success-message i {
            font-size: 60px;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        
        .success-message h2 {
            color: #4CAF50;
            margin-bottom: 15px;
        }
        
        .required {
            color: #e74c3c;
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
            
            .btn-container {
                flex-direction: column;
                gap: 10px;
            }
            
            button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Product Return Request</h1>
            <p>Please fill out this form to process your return</p>
        </div>
        
        <div class="progress-container">
            <div class="progress-bar" id="progress"></div>
        </div>
        
        <div class="form-container">
            <!-- Section 1: Personal Information -->
            <div class="form-section active" id="section1">
                <h2>Personal Information</h2>
                
                <div class="form-group">
                    <label for="fullName">Full Name <span class="required">*</span></label>
                    <input type="text" id="fullName" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input type="email" id="email" placeholder="Enter your email address" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number <span class="required">*</span></label>
                    <input type="tel" id="phone" placeholder="Enter your phone number" required>
                </div>
                
                <div class="btn-container">
                    <div></div> <!-- Empty div for spacing -->
                    <button class="btn-next" onclick="nextSection(1)">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            
            <!-- Section 2: Return Details -->
            <div class="form-section" id="section2">
                <h2>Return Details</h2>
                
                <div class="form-group">
                    <label for="orderNumber">Order Number <span class="required">*</span></label>
                    <input type="text" id="orderNumber" placeholder="Enter your order number" required>
                </div>
                
                <div class="form-group">
                    <label for="productName">Product Name <span class="required">*</span></label>
                    <input type="text" id="productName" placeholder="Enter product name" required>
                </div>
                
                <div class="form-group">
                    <label for="purchaseDate">Purchase Date <span class="required">*</span></label>
                    <input type="date" id="purchaseDate" required>
                </div>
                
                <div class="form-group">
                    <label for="reason">Reason for Return <span class="required">*</span></label>
                    <select id="reason" required>
                        <option value="">Select a reason</option>
                        <option value="defective">Defective Product</option>
                        <option value="wrong">Wrong Item Sent</option>
                        <option value="size">Incorrect Size</option>
                        <option value="color">Wrong Color</option>
                        <option value="not-needed">No Longer Needed</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div class="btn-container">
                    <button class="btn-prev" onclick="prevSection(2)"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn-next" onclick="nextSection(2)">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            
            <!-- Section 3: Additional Information -->
            <div class="form-section" id="section3">
                <h2>Additional Information</h2>
                
                <div class="form-group">
                    <label for="comments">Additional Comments</label>
                    <textarea id="comments" placeholder="Please provide any additional information about your return"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="refundPreference">Refund Preference <span class="required">*</span></label>
                    <select id="refundPreference" required>
                        <option value="">Select preference</option>
                        <option value="original">Original Payment Method</option>
                        <option value="store-credit">Store Credit</option>
                        <option value="gift-card">Gift Card</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" id="terms" required>
                        I agree to the terms and conditions of the return policy <span class="required">*</span>
                    </label>
                </div>
                
                <div class="btn-container">
                    <button class="btn-prev" onclick="prevSection(3)"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn-next" onclick="nextSection(3)">Review Request</button>
                </div>
            </div>
            
            <!-- Section 4: Review and Submit -->
            <div class="form-section" id="section4">
                <h2>Review Your Return Request</h2>
                
                <div class="summary-item">
                    <h3>Personal Information</h3>
                    <p id="summary-name"></p>
                    <p id="summary-email"></p>
                    <p id="summary-phone"></p>
                </div>
                
                <div class="summary-item">
                    <h3>Return Details</h3>
                    <p id="summary-order"></p>
                    <p id="summary-product"></p>
                    <p id="summary-date"></p>
                    <p id="summary-reason"></p>
                </div>
                
                <div class="summary-item">
                    <h3>Additional Information</h3>
                    <p id="summary-comments"></p>
                    <p id="summary-refund"></p>
                </div>
                
                <div class="btn-container">
                    <button class="btn-prev" onclick="prevSection(4)"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn-submit" onclick="submitForm()">Submit Request</button>
                </div>
            </div>
            
            <!-- Section 5: Success Message -->
            <div class="form-section" id="section5">
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <h2>Return Request Submitted Successfully!</h2>
                    <p>Thank you for submitting your return request. We have sent a confirmation email to your inbox.</p>
                    <p>Your return ID: <strong>RTN-<span id="return-id"></span></strong></p>
                    <br>
                    <p>We will process your request within 2-3 business days.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentSection = 1;
        const totalSections = 4;
        
        // Update progress bar
        function updateProgress() {
            const progress = (currentSection / totalSections) * 100;
            document.getElementById('progress').style.width = `${progress}%`;
        }
        
        // Show specific section
        function showSection(sectionNumber) {
            document.querySelectorAll('.form-section').forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById(`section${sectionNumber}`).classList.add('active');
            currentSection = sectionNumber;
            updateProgress();
        }
        
        // Navigate to next section
        function nextSection(current) {
            // Validate required fields in current section
            let isValid = true;
            document.querySelectorAll(`#section${current} [required]`).forEach(field => {
                if (!field.value) {
                    field.style.borderColor = '#e74c3c';
                    isValid = false;
                } else {
                    field.style.borderColor = '#ddd';
                }
            });
            
            if (!isValid) {
                alert('Please fill in all required fields.');
                return;
            }
            
            if (current === 3) {
                updateSummary();
            }
            
            showSection(current + 1);
        }
        
        // Navigate to previous section
        function prevSection(current) {
            showSection(current - 1);
        }
        
        // Update summary section
        function updateSummary() {
            document.getElementById('summary-name').textContent = `Name: ${document.getElementById('fullName').value}`;
            document.getElementById('summary-email').textContent = `Email: ${document.getElementById('email').value}`;
            document.getElementById('summary-phone').textContent = `Phone: ${document.getElementById('phone').value}`;
            document.getElementById('summary-order').textContent = `Order #: ${document.getElementById('orderNumber').value}`;
            document.getElementById('summary-product').textContent = `Product: ${document.getElementById('productName').value}`;
            document.getElementById('summary-date').textContent = `Purchase Date: ${document.getElementById('purchaseDate').value}`;
            document.getElementById('summary-reason').textContent = `Reason: ${document.getElementById('reason').options[document.getElementById('reason').selectedIndex].text}`;
            document.getElementById('summary-comments').textContent = `Comments: ${document.getElementById('comments').value || 'None'}`;
            document.getElementById('summary-refund').textContent = `Refund Preference: ${document.getElementById('refundPreference').options[document.getElementById('refundPreference').selectedIndex].text}`;
        }
        
        // Submit form
        function submitForm() {
            // Generate random return ID
            const returnId = Math.floor(100000 + Math.random() * 900000);
            document.getElementById('return-id').textContent = returnId;
            
            showSection(5);
            
            // Here you would typically send the form data to a server
            console.log('Form submitted with return ID:', returnId);
        }
        
        // Initialize progress bar
        updateProgress();
    </script>
</body>
</html>