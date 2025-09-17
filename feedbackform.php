<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Feedback Form</title>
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
            max-width: 700px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .header {
            background:  #333;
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
            border-color: #185a9d;
            outline: none;
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .rating {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
        }
        
        .rating input {
            display: none;
        }
        
        .rating label {
            cursor: pointer;
            width: 50px;
            height: 50px;
            background: #f1f1f1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 24px;
            transition: all 0.3s ease;
        }
        
        .rating label:hover {
            background: #185a9d;
            color: white;
            transform: scale(1.1);
        }
        
        .rating input:checked + label {
            background: #185a9d;
            color: white;
            transform: scale(1.1);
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
            background: #221e1d;
            color: white;
            box-shadow: 0 4px 10px rgba(24, 90, 157, 0.3);
        }
        
        button:hover {
            background: #134880;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(24, 90, 157, 0.4);
        }
        
        .required {
            color: #e74c3c;
        }
        
        .success-message {
            text-align: center;
            padding: 40px;
            display: none;
        }
        
        .success-message i {
            font-size: 60px;
            color: #43cea2;
            margin-bottom: 20px;
        }
        
        .success-message h2 {
            color: #43cea2;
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
            
            .rating {
                flex-wrap: wrap;
                gap: 10px;
                justify-content: center;
            }
            
            .rating label {
                width: 40px;
                height: 40px;
                font-size: 18px;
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
            <h1>Customer Feedback Form</h1>
            <p>We value your opinion! Please share your experience with us.</p>
        </div>
        
        <div class="form-container">
            <h2>Share Your Feedback</h2>
            
            <form id="feedbackForm">
                <div class="form-group">
                    <label for="fullName">Full Name <span class="required">*</span></label>
                    <input type="text" id="fullName" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input type="email" id="email" placeholder="Enter your email address" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" placeholder="Enter your phone number">
                </div>
                
                <div class="form-group">
                    <label>How would you rate your overall experience? <span class="required">*</span></label>
                    <div class="rating">
                        <input type="radio" id="star1" name="rating" value="1" required>
                        <label for="star1">1</label>
                        
                        <input type="radio" id="star2" name="rating" value="2">
                        <label for="star2">2</label>
                        
                        <input type="radio" id="star3" name="rating" value="3">
                        <label for="star3">3</label>
                        
                        <input type="radio" id="star4" name="rating" value="4">
                        <label for="star4">4</label>
                        
                        <input type="radio" id="star5" name="rating" value="5">
                        <label for="star5">5</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="category">Feedback Category <span class="required">*</span></label>
                    <select id="category" required>
                        <option value="">Select a category</option>
                        <option value="product">Product Quality</option>
                        <option value="service">Customer Service</option>
                        <option value="website">Website Experience</option>
                        <option value="delivery">Delivery Experience</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="message">Your Feedback <span class="required">*</span></label>
                    <textarea id="message" placeholder="Please share your detailed feedback here..." required></textarea>
                </div>
                
                <div class="form-group">
                    <label>How did you hear about us?</label>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="socialMedia">
                            <label for="socialMedia">Social Media</label>
                        </div>
                        
                        <div class="checkbox-item">
                            <input type="checkbox" id="friend">
                            <label for="friend">Friend Recommendation</label>
                        </div>
                        
                        <div class="checkbox-item">
                            <input type="checkbox" id="search">
                            <label for="search">Search Engine</label>
                        </div>
                        
                        <div class="checkbox-item">
                            <input type="checkbox" id="advertisement">
                            <label for="advertisement">Advertisement</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="improvement">Suggestions for Improvement</label>
                    <textarea id="improvement" placeholder="What can we do to improve?"></textarea>
                </div>
                
                <div class="btn-container">
                    <button type="submit">Submit Feedback</button>
                </div>
            </form>
            
            <div class="success-message" id="successMessage">
                <i class="fas fa-check-circle"></i>
                <h2>Thank You for Your Feedback!</h2>
                <p>We appreciate you taking the time to share your experience with us.</p>
                <p>Your feedback helps us improve our products and services.</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form submission handler
            document.getElementById('feedbackForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Validate required fields
                const fullName = document.getElementById('fullName').value;
                const email = document.getElementById('email').value;
                const rating = document.querySelector('input[name="rating"]:checked');
                const category = document.getElementById('category').value;
                const message = document.getElementById('message').value;
                
                if (!fullName || !email || !rating || !category || !message) {
                    alert('Please fill in all required fields.');
                    return;
                }
                
                // If validation passes, show success message
                document.getElementById('feedbackForm').style.display = 'none';
                document.getElementById('successMessage').style.display = 'block';
                
                // Here you would typically send the form data to a server
                console.log('Feedback submitted by:', fullName, email, 'Rating:', rating.value);
            });
            
            // Add some interactive effects to form elements
            const inputs = document.querySelectorAll('input, textarea, select');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateX(5px)';
                    this.parentElement.style.transition = 'transform 0.3s ease';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateX(0)';
                });
            });
        });
    </script>
</body>
</html>