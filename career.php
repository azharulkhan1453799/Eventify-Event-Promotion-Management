<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Application Form</title>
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
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            max-width: 1000px;
            width: 100%;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        
        header {
            background: #333;
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        
        header h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .form-container {
            display: flex;
            flex-wrap: wrap;
            padding: 30px;
        }
        
        .left-column {
            flex: 1;
            min-width: 300px;
            padding-right: 20px;
        }
        
        .right-column {
            flex: 1;
            min-width: 300px;
            padding-left: 20px;
            border-left: 1px solid #eee;
        }
        
        .form-section {
            margin-bottom: 25px;
        }
        
        .form-section h3 {
            font-size: 18px;
            margin-bottom: 15px;
            color:  #221e1d;
            padding-bottom: 5px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .input-group {
            margin-bottom: 15px;
        }
        
        .input-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
        }
        
        .input-group input, 
        .input-group select, 
        .input-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        .input-group input:focus, 
        .input-group select:focus, 
        .input-group textarea:focus {
            outline: none;
            border-color: #8e2de2;
            box-shadow: 0 0 0 3px rgba(142, 45, 226, 0.2);
        }
        
        .input-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .file-upload {
            position: relative;
            margin-top: 10px;
        }
        
        .file-upload input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-upload label {
            display: inline-block;
            padding: 12px 20px;
            background: #f8f9fa;
            border: 1px dashed #ccc;
            border-radius: 8px;
            text-align: center;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .file-upload label:hover {
            background: #e9ecef;
            border-color: #8e2de2;
        }
        
        .file-upload span {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: #777;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .checkbox-group input {
            margin-right: 10px;
        }
        
        .submit-btn {
            background:  #221e1d;
            color: white;
            border: none;
            padding: 15px 25px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(142, 45, 226, 0.4);
        }
        
        .required::after {
            content: " *";
            color: #e74c3c;
        }
        
        .form-note {
            font-size: 13px;
            color: #777;
            margin-top: 5px;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: center;
            display: none;
        }
        
        @media (max-width: 768px) {
            .left-column, .right-column {
                padding: 0;
                border-left: none;
            }
            
            .form-container {
                padding: 20px;
            }
        }
        
        .skill-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        
        .skill-tag {
            background: #f1f1f1;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
        }
        
        .skill-tag i {
            margin-left: 5px;
            cursor: pointer;
            color: #777;
        }
        
        .skill-tag i:hover {
            color: #e74c3c;
        }
        
        .salary-preview {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 8px;
            margin-top: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-briefcase"></i> Career Application</h1>
            <p>Join our team and help us shape the future</p>
        </header>
        
        <div class="form-container">
            <div class="left-column">
                <div class="form-section">
                    <h3>Personal Information</h3>
                    <div class="input-group">
                        <label for="fullname" class="required">Full Name</label>
                        <input type="text" id="fullname" placeholder="Enter your full name">
                    </div>
                    
                    <div class="input-group">
                        <label for="email" class="required">Email Address</label>
                        <input type="email" id="email" placeholder="Enter your email">
                    </div>
                    
                    <div class="input-group">
                        <label for="phone" class="required">Phone Number</label>
                        <input type="tel" id="phone" placeholder="Enter your phone number">
                    </div>
                    
                    <div class="input-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" placeholder="Enter your address">
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Professional Information</h3>
                    <div class="input-group">
                        <label for="position" class="required">Desired Position</label>
                        <select id="position">
                            <option value="">Select a position</option>
                            <option value="frontend">Frontend Developer</option>
                            <option value="backend">Backend Developer</option>
                            <option value="fullstack">Full Stack Developer</option>
                            <option value="uiux">UI/UX Designer</option>
                            <option value="devops">DevOps Engineer</option>
                            <option value="data">Data Scientist</option>
                        </select>
                    </div>
                    
                    <div class="input-group">
                        <label for="experience" class="required">Years of Experience</label>
                        <select id="experience">
                            <option value="">Select experience level</option>
                            <option value="0-2">0-2 years</option>
                            <option value="2-5">2-5 years</option>
                            <option value="5-10">5-10 years</option>
                            <option value="10+">10+ years</option>
                        </select>
                    </div>
                    
                    <div class="input-group">
                        <label for="education" class="required">Highest Education</label>
                        <select id="education">
                            <option value="">Select education level</option>
                            <option value="highschool">High School</option>
                            <option value="associate">Associate Degree</option>
                            <option value="bachelor">Bachelor's Degree</option>
                            <option value="master">Master's Degree</option>
                            <option value="phd">PhD</option>
                        </select>
                    </div>
                    
                    <div class="input-group">
                        <label for="salary">Expected Salary (USD)</label>
                        <input type="range" id="salary" min="30000" max="150000" step="10000" value="60000">
                        <div class="salary-preview">
                            <span id="salary-value">$60,000</span> per year
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="right-column">
                <div class="form-section">
                    <h3>Skills & Qualifications</h3>
                    <div class="input-group">
                        <label for="skills">Add Your Skills</label>
                        <input type="text" id="skills-input" placeholder="Type a skill and press Enter">
                        <div class="form-note">Press Enter to add each skill</div>
                    </div>
                    
                    <div class="skill-tags" id="skills-container">
                        <!-- Skills will be added here dynamically -->
                    </div>
                    
                    <div class="input-group">
                        <label for="coverletter">Cover Letter</label>
                        <textarea id="coverletter" placeholder="Tell us why you're a good fit for this position..."></textarea>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Resume & Documents</h3>
                    <div class="input-group">
                        <label for="resume" class="required">Upload Your Resume</label>
                        <div class="file-upload">
                            <input type="file" id="resume" accept=".pdf,.doc,.docx">
                            <label for="resume"><i class="fas fa-upload"></i> Choose File</label>
                            <span id="file-name">No file chosen</span>
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <label for="portfolio">Portfolio Link (if any)</label>
                        <input type="url" id="portfolio" placeholder="https://yourportfolio.com">
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Additional Information</h3>
                    <div class="checkbox-group">
                        <input type="checkbox" id="relocation">
                        <label for="relocation">Willing to relocate</label>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="remote">
                        <label for="remote">Interested in remote work</label>
                    </div>
                    
                    <div class="input-group">
                        <label for="referral">How did you hear about us?</label>
                        <select id="referral">
                            <option value="">Select an option</option>
                            <option value="linkedin">LinkedIn</option>
                            <option value="jobboard">Job Board</option>
                            <option value="friend">Friend/Colleague</option>
                            <option value="social">Social Media</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn" id="submit-application">Submit Application</button>
                
                <div class="success-message" id="success-message">
                    <i class="fas fa-check-circle"></i> Your application has been submitted successfully!
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Salary range preview
            const salarySlider = document.getElementById('salary');
            const salaryValue = document.getElementById('salary-value');
            
            salarySlider.addEventListener('input', function() {
                const value = parseInt(this.value).toLocaleString();
                salaryValue.textContent = `$${value}`;
            });
            
            // File upload name display
            const resumeInput = document.getElementById('resume');
            const fileName = document.getElementById('file-name');
            
            resumeInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    fileName.textContent = this.files[0].name;
                } else {
                    fileName.textContent = 'No file chosen';
                }
            });
            
            // Skills input
            const skillsInput = document.getElementById('skills-input');
            const skillsContainer = document.getElementById('skills-container');
            
            skillsInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && this.value.trim() !== '') {
                    e.preventDefault();
                    
                    const skill = this.value.trim();
                    const skillTag = document.createElement('div');
                    skillTag.className = 'skill-tag';
                    skillTag.innerHTML = `
                        ${skill} 
                        <i class="fas fa-times" onclick="this.parentElement.remove()"></i>
                    `;
                    
                    skillsContainer.appendChild(skillTag);
                    this.value = '';
                }
            });
            
            // Form submission
            const form = document.querySelector('.form-container');
            const successMessage = document.getElementById('success-message');
            
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Basic validation
                const fullname = document.getElementById('fullname').value;
                const email = document.getElementById('email').value;
                const phone = document.getElementById('phone').value;
                const position = document.getElementById('position').value;
                const experience = document.getElementById('experience').value;
                const education = document.getElementById('education').value;
                const resume = document.getElementById('resume').files.length;
                
                if (!fullname || !email || !phone || !position || !experience || !education || !resume) {
                    alert('Please fill in all required fields');
                    return;
                }
                
                // Email validation
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(email)) {
                    alert('Please enter a valid email address');
                    return;
                }
                
                // Show success message
                successMessage.style.display = 'block';
                
                // Scroll to success message
                successMessage.scrollIntoView({ behavior: 'smooth' });
                
                // Reset form after 3 seconds
                setTimeout(() => {
                    form.reset();
                    skillsContainer.innerHTML = '';
                    fileName.textContent = 'No file chosen';
                    salaryValue.textContent = '$60,000';
                    successMessage.style.display = 'none';
                }, 3000);
            });
        });
    </script>
</body>
</html>