<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Premium Fire Safety Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #fafafa;
        }
        .luxury-heading {
            font-family: 'Playfair Display', serif;
        }
        /* 🔴 Gold → Light Black Gradient */
        .dark-gradient {
            background: linear-gradient(135deg, #4b5563 0%, #374151 50%, #1f2937 100%);
        }
        .dark-text {
            background: linear-gradient(135deg, #4b5563 0%, #374151 50%, #1f2937 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .contact-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .form-input:focus {
            box-shadow: 0 0 0 3px rgba(75, 85, 99, 0.3);
        }
        .decorative-border {
            border-image: linear-gradient(135deg, #4b5563 0%, #374151 50%, #1f2937 100%);
            border-image-slice: 1;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-b from-gray-50 to-gray-100">
    <!-- Header Placeholder -->
   <?php include('header.php'); ?>
    <!-- Main Content -->
     <div class="w-full bg-gradient-to-r from-gray-50 to-gray-100 py-4 shadow-sm">
  <div class="max-w-7xl mx-auto px-4">
    <nav class="flex text-sm text-gray-600" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-3">
        
        <!-- Home -->
        <li class="inline-flex items-center">
          <a href="index.php" 
             class="flex items-center px-3 py-1 bg-white rounded-lg shadow hover:bg-gray-100 text-gray-700 hover:text-gray-900 transition duration-200">
            <svg class="w-4 h-4 mr-1 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10 2L2 8h2v8h4V12h4v4h4V8h2L10 2z" />
            </svg>
            Home
          </a>
        </li>

        <!-- Separator -->
        <li>
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </li>

        <!-- Category -->
        <li>
          <a href="#" 
             class="px-3 py-1 bg-white rounded-lg shadow hover:bg-gray-100 text-gray-700 hover:text-gray-900 transition duration-200">
            Category
          </a>
        </li>

        <!-- Separator -->
        <li>
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </li>

        <!-- Active Page -->
        <li class="px-3 py-1 bg-indigo-100 text-indigo-700 font-medium rounded-lg shadow-sm">
       Contact
        </li>
      </ol>
    </nav>
  </div>
</div>
    <main class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold luxury-heading mb-4">Get In <span class="dark-text">Touch</span></h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Reach out to India's premier Secure Cities Review. We're here to assist with editorial inquiries, advertising opportunities, and subscription services.</p>
            </div>

            <!-- Contact Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-20">
                <!-- Left: Office Info -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-xl contact-card">
                    <div class="p-8">
                        <div class="flex items-center mb-8">
                            <div class="w-14 h-14 rounded-full bg-indigo-50 flex items-center justify-center mr-4">
                                <i class="fas fa-crown text-indigo-600 text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold luxury-heading">Corporate <span class="dark-text">Office</span></h3>
                        </div>
                        
                        <p class="text-gray-700 text-lg mb-8 italic border-l-4 border-indigo-500 pl-4">India's 1st Magazine on Passive Fire Protection.</p>

                        <!-- Address -->
                        <div class="flex items-start mb-8">
                            <div class="w-12 h-12 dark-gradient rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 text-lg mb-1">Address</h3>
                                <p class="text-gray-600">
                                    Vision Media Hitech Pvt. Ltd., Neminath Square, Chaitanya, 506, 5th floor, Opp. Ram Mandir Signal, S. V. Road, Goregaon (W), Mumbai - 400104, Maharashtra, India.
                                </p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-center mb-8">
                            <div class="w-12 h-12 dark-gradient rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-envelope text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 text-lg mb-1">Email Us</h3>
                                <p class="text-gray-600">securecitiesreview@gmail.com</p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="flex items-center">
                            <div class="w-12 h-12 dark-gradient rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-phone-alt text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 text-lg mb-1">Call Us</h3>
                                <p class="text-gray-600">+91 8169967502</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Contact Form -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-xl contact-card">
                    <div class="p-8">
                        <div class="flex items-center mb-8">
                            <div class="w-14 h-14 rounded-full bg-indigo-50 flex items-center justify-center mr-4">
                                <i class="fas fa-pen-fancy text-indigo-600 text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold luxury-heading">Send a <span class="dark-text">Message</span></h3>
                        </div>
                        
                        <form class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-700 mb-2">Your Name</label>
                                    <input type="text" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none form-input" placeholder="Full Name">
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-2">Your Email</label>
                                    <input type="email" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none form-input" placeholder="email@example.com">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-2">Subject</label>
                                <input type="text" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none form-input" placeholder="Subject of your message">
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-2">Message</label>
                                <textarea rows="5" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none form-input" placeholder="Your message..."></textarea>
                            </div>
                            <button class="w-full dark-gradient text-white font-medium py-3 rounded-lg transition-all hover:shadow-lg">
                                Send Message <i class="fas fa-paper-plane ml-2"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Team Contacts -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                <!-- Editorial & Media -->
                <div class="bg-white rounded-2xl p-6 shadow-lg contact-card">
                    <div class="w-16 h-16 dark-gradient rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-newspaper text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-center text-gray-800 mb-2">Editorial & Media</h3>
                    <p class="text-center text-gray-700 font-medium mb-1">Shilpa Sethi</p>
                    <p class="text-center text-gray-600 mb-2">+91-8169967502</p>
                    <p class="text-center text-gray-600 text-sm">
                    <a href="mailto:editor@securecitiesreview@gmail.com?subject=Hello&body=Hi%20there" class="text-center text-gray-600 text-sm hover:underline">
                        editor@securecitiesreviews@gmail.com
                    </a>
                            </p>

                </div>

                <!-- Advertising, Branding & Subscription -->
                <div class="bg-white rounded-2xl p-6 shadow-lg contact-card">
                    <div class="w-16 h-16 dark-gradient rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-ad text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-center text-gray-800 mb-2">Advertising & Subscription</h3>
                    <p class="text-center text-gray-700 font-medium mb-1">Yogita Mundhe</p>
                    <p class="text-center text-gray-600 mb-2">+91 9324482435</p>
                   <p class="text-center text-gray-600 text-sm">
                   <a href="mailto: yugita@securecitiesreview@gmail.com" class="hover:underline">
                    yogita@securecitiesreviews@gmail.com
                    </a>
                        </p>
                </div>

                <!-- Published By -->
                <div class="bg-white rounded-2xl p-6 shadow-lg contact-card">
                    <div class="w-16 h-16 dark-gradient rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-building text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-center text-gray-800 mb-2">Published By</h3>
                    <p class="text-center text-gray-700 font-medium mb-1">Vision Media Hitech Pvt. Ltd.</p>
                    <p class="text-center text-gray-600 text-sm mb-2">(An Infomedia of Commercial Publication)</p>
                    <a href="https://www.visionmediahitech.com" class="text-center text-indigo-600 text-sm hover:underline block">www.visionmediahitech.com</a>
                </div>
            </div>

        </div>
        
    </main>
     	
 <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3768.9866636347087!2d72.84216495075253!3d19.152061054489963!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b649ebb50007%3A0xfa61005ff8559aab!2sVision+Media+Hitech+Pvt.+Ltd.!5e0!3m2!1sen!2sin!4v1495449970368" width="1900" height="450" frameborder="0" style="border:4px;" allowfullscreen></iframe>

    <?php include('footer.php'); ?>
</body>
</html>
