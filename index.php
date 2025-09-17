<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
</head>
<body>
    <?php include 'header.php'; ?>

<div class="max-w-[1700px] mx-auto px-4 py-6 grid grid-cols-1 md:grid-cols-4 gap-6">

    <!-- Main Content -->
    <div class="md:col-span-3 rounded-2xl p-6">
      <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-border {
            position: relative;
            z-index: 0;
            border-radius: 1rem;
            overflow: hidden;
            padding: 1px;
        }
        .gradient-border::before {
            content: '';
            position: absolute;
            z-index: -2;
            left: -50%;
            top: -50%;
            width: 200%;
            height: 200%;
            background-repeat: no-repeat;
            background-position: 0 0;
            background-image: conic-gradient(from 0deg at 50% 50%, transparent 20%, #3b82f6, #8b5cf6, #ec4899, #f59e0b, #3b82f6);
            animation: rotate 4s linear infinite;
        }
        @keyframes rotate {
            100% {
                transform: rotate(1turn);
            }
        }
        .gradient-border-inner {
            border-radius: 1rem;
            background: white;
        }
        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 font-sans">
    <div class="max-w-7xl mx-auto px-6 py-6 space-y-10"> <!-- Further reduced overall spacing -->

        <!-- Category Block Component -->
        <!-- 1. Interview -->
        <div>
            <div class="flex justify-between items-center mb-4"> <!-- Further reduced margin-bottom -->
                <h2 class="text-3xl font-black tracking-tight text-gray-800 uppercase border-b-4 border-blue-600 inline-block pb-1 px-1 shadow-sm"> <!-- Reduced text size and padding -->
                    Interview
                </h2>
                <a href="interview.php"
                   class="group relative inline-flex items-center px-5 py-2 text-sm font-bold text-white bg-gray-800 rounded-xl shadow-xl hover:bg-gray-900 hover:shadow-2xl transition-all duration-500 hover:scale-105 overflow-hidden"> <!-- Reduced button size -->
                    <span class="relative z-10 flex items-center">
                        <span>See All</span>
                        <span class="ml-1 relative z-10 group-hover:translate-x-1 transition-transform duration-300">→</span> <!-- Reduced arrow spacing -->
                    </span>
                    <span class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 translate-x-[-100%] group-hover:translate-x-[100%] transition duration-1000 ease-out"></span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4"> <!-- Further reduced gap -->
                <!-- Card -->
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/BHANU PRATAP SINGH.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">THE CCTV LEADER - COREPRIX</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/Parthesh Dhaggal.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">ENCEPLON –RULER OF REMOTE MONITORING HEALTH SERVICE</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/Corporate News img 2.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">Hikvision's 'Make in India' Roadmap will Serve the Indian Market with Best-in-Class Products and Solutions: Ashish P. Dhakan</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Technology -->
        <div>
            <div class="flex justify-between items-center mb-4"> <!-- Further reduced margin-bottom -->
                <h2 class="text-3xl font-black tracking-tight text-gray-800 uppercase border-b-4 border-red-600 inline-block pb-1 px-1 shadow-sm"> <!-- Reduced text size and padding -->
                    Technology
                </h2>
                <a href="technology.php" 
                   class="group relative inline-flex items-center px-5 py-2 text-sm font-bold text-white bg-gray-800 rounded-xl shadow-xl hover:bg-gray-900 hover:shadow-2xl transition-all duration-500 hover:scale-105 overflow-hidden"> <!-- Reduced button size -->
                    <span class="relative z-10 flex items-center">
                        <span>See All</span>
                        <span class="ml-1 relative z-10 group-hover:translate-x-1 transition-transform duration-300">→</span> <!-- Reduced arrow spacing -->
                    </span>
                    <span class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 translate-x-[-100%] group-hover:translate-x-[100%] transition duration-1000 ease-out"></span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4"> <!-- Further reduced gap -->
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/Prama India.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">PRAMA Introduces Innovative Video Security Products and Vertical Solutions at IFSEC India</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/Monitor & Control CO NO2.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">Monitor & Control CO/NO2 in Underground Parking Area</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/x1ll2lw2la8wkg4wkg.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">Hikvision ColorVu Cameras : 24X7 Colourful Imaging</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Knowledge -->
        <div>
            <div class="flex justify-between items-center mb-4"> <!-- Further reduced margin-bottom -->
                <h2 class="text-3xl font-black tracking-tight text-gray-800 uppercase border-b-4 border-green-600 inline-block pb-1 px-1 shadow-sm"> <!-- Reduced text size and padding -->
                    Knowledge
                </h2>
                <a href="knowledge.php" 
                   class="group relative inline-flex items-center px-5 py-2 text-sm font-bold text-white bg-gray-800 rounded-xl shadow-xl hover:bg-gray-900 hover:shadow-2xl transition-all duration-500 hover:scale-105 overflow-hidden"> <!-- Reduced button size -->
                    <span class="relative z-10 flex items-center">
                        <span>See All</span>
                        <span class="ml-1 relative z-10 group-hover:translate-x-1 transition-transform duration-300">→</span> <!-- Reduced arrow spacing -->
                    </span>
                    <span class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 translate-x-[-100%] group-hover:translate-x-[100%] transition duration-1000 ease-out"></span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4"> <!-- Further reduced gap -->
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/Knowledge News img 1.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg"> Online Safety: How to keep Children Safe on Facebook, Instant Messaging Apps and other Online Dangers</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/Knowledge News img 2.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">Knowledge</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/Knowledge News img 3.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">Sachin Tendulkar! Launches Two Security Initiatives by Mumbai Railway Police, and Asked the Daily Commuters to Abide by all the Rules to be Safe and S</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. City Focus -->
        <div>
            <div class="flex justify-between items-center mb-4"> <!-- Further reduced margin-bottom -->
                <h2 class="text-3xl font-black tracking-tight text-gray-800 uppercase border-b-4 border-purple-600 inline-block pb-1 px-1 shadow-sm"> <!-- Reduced text size and padding -->
                    City Focus
                </h2>
                <a href="city_focus.php" 
                   class="group relative inline-flex items-center px-5 py-2 text-sm font-bold text-white bg-gray-800 rounded-xl shadow-xl hover:bg-gray-900 hover:shadow-2xl transition-all duration-500 hover:scale-105 overflow-hidden"> <!-- Reduced button size -->
                    <span class="relative z-10 flex items-center">
                        <span>See All</span>
                        <span class="ml-1 relative z-10 group-hover:translate-x-1 transition-transform duration-300">→</span> <!-- Reduced arrow spacing -->
                    </span>
                    <span class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 translate-x-[-100%] group-hover:translate-x-[100%] transition duration-1000 ease-out"></span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4"> <!-- Further reduced gap -->
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/City News img 1.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">Demonetisation Triggers Happiness as Crime Rate Falls</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/City News img 2.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">Fire Service Week (FSW)</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/city3.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg"></h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Recent News -->
        <div>
            <div class="flex justify-between items-center mb-4"> <!-- Further reduced margin-bottom -->
                <h2 class="text-3xl font-black tracking-tight text-gray-800 uppercase border-b-4 border-yellow-500 inline-block pb-1 px-1 shadow-sm"> <!-- Reduced text size and padding -->
                    Recent News
                </h2>
                <a href="recentnews.php" 
                   class="group relative inline-flex items-center px-5 py-2 text-sm font-bold text-white bg-gray-800 rounded-xl shadow-xl hover:bg-gray-900 hover:shadow-2xl transition-all duration-500 hover:scale-105 overflow-hidden"> <!-- Reduced button size -->
                    <span class="relative z-10 flex items-center">
                        <span>See All</span>
                        <span class="ml-1 relative z-10 group-hover:translate-x-1 transition-transform duration-300">→</span> <!-- Reduced arrow spacing -->
                    </span>
                    <span class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 translate-x-[-100%] group-hover:translate-x-[100%] transition duration-1000 ease-out"></span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4"> <!-- Further reduced gap -->
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/Corporate News img 1.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg"> Vimal Fire Control Proves its Innovation Capabilities, Wins Award for Innovation at FIST Awards!</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/Corporate News img 2.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">Hikvision to Paticipate in 'Secutech India 2016' in a Big Way April-May 2016</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/Corporate News img 3.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">UNION BUDGET 2016-17 REACTION: SECURITY INDUSTRY</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Product Showcase -->
        <div>
            <div class="flex justify-between items-center mb-4"> <!-- Further reduced margin-bottom -->
                <h2 class="text-3xl font-black tracking-tight text-gray-800 uppercase border-b-4 border-teal-600 inline-block pb-1 px-1 shadow-sm"> <!-- Reduced text size and padding -->
                    Product Showcase
                </h2>
                <a href="product_showcase.php" class="group relative inline-flex items-center px-5 py-2 text-sm font-bold text-white bg-gray-800 rounded-xl shadow-lg hover:bg-gray-900 hover:shadow-2xl transition-all duration-500 hover:scale-105 overflow-hidden"> <!-- Reduced button size -->
                    <span class="relative z-10 flex items-center">
                        <span>See All</span>
                        <span class="ml-1 relative z-10 group-hover:translate-x-1 transition-transform duration-300">→</span> <!-- Reduced arrow spacing -->
                    </span>
                    <span class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 translate-x-[-100%] group-hover:translate-x-[100%] transition duration-1000 ease-out"></span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4"> <!-- Further reduced gap -->
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/All Round Solution.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg"> Technology Leadership in Biometrics & Electronic Security Industry</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/camera01.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">Unveils 4G Solar Camera, eNVR, Smart Hybrid camera and PT Solutions</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gradient-border group">
                    <div class="gradient-border-inner overflow-hidden rounded-2xl shadow-2xl hover:shadow-3xl card-hover">
                        <div class="relative overflow-hidden">
                            <img src="images/iot1.jpg" class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"> <!-- Further reduced height -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-4"> <!-- Further reduced padding -->
                                <h3 class="text-white font-bold text-lg leading-tight drop-shadow-lg">IoT Enabled Security Locks</h3> <!-- Reduced text size -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    </div>

    <!-- Sidebar -->
    <div class="p-4 md:col-span-1">
      <?php include 'sidebar.php'; ?>
    </div>

</div>

<!----Clients Ad------>


<div class="w-full max-w-7xl mx-auto">
        <div class="premium-border p-8">
            <div class="ad-container">
                <div class="section-header text-center">
                    <h1 class="premium-title">Clients Advertisement</h1>
                    <a href="advertisegallery.php" class="read-more-btn">
                        View All <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="mt-10">
                    <div class="owl-carousel owl-theme ads-carousel">
                        <div class="ad-item">
                            <img src="images/001.jpg" alt="Premium Ad 1">
                        </div>
                        <div class="ad-item">
                            <img src="images/002.jpg" alt="Premium Ad 2">
                        </div>
                        <div class="ad-item">
                            <img src="images/003.jpg" alt="Premium Ad 3">
                        </div>
                        <div class="ad-item">
                            <img src="images/004.jpg" alt="Premium Ad 4">
                        </div>
                        <div class="ad-item">
                            <img src="images/005.jpg" alt="Premium Ad 5">
                        </div>
                        <div class="ad-item">
                            <img src="images/006.jpg" alt="Premium Ad 6">
                        </div>
                        <div class="ad-item">
                            <img src="images/007.jpg" alt="Premium Ad 7">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            $(".ads-carousel").owlCarousel({
                loop: true,
                margin: 20,
                nav: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                navText: [
                    '<i class="fas fa-chevron-left"></i>', 
                    '<i class="fas fa-chevron-right"></i>'
                ],
                responsive: {
                    0: { items: 2 },
                    576: { items: 3 },
                    768: { items: 4 },
                    992: { items: 5 },
                    1200: { items: 6 }
                }
            });
        });
    </script>





<!---Our Clients--->


    <div id="ourclients"> 
  <div class="container">
    <h2>Our Clients</h2>
    <div class="clients-wrap">
     <ul id="clientlogo" class="clearfix">
      <li><a href="https://www.acetech-india.com/"><img src="images/acetech.png" alt="Logo"></a></li>
      <li><a href="https://ambetronics.com/"><img src="images/ambetronic.png" alt="Logo"></a></li>
      <li><a href="https://atss.in/"><img src="images/atss-logo.png" alt="Logo"></a></li>
      <li><a href="https://www.cloudcctv.app/"><img src="images/cloud-cctv.jpg" alt="Logo"></a></li>
      <li><a href="https://www.coreprix.com/"><img src="images/CorePix.png" alt="Logo"></a></li>
      <li><a href="https://cortrol.eu/who-we-are/"><img src="images/CBC-GROUP.jpg" alt="Logo"></a></li>
      <li><a href="https://dhreey-electronics-llp-distributor-unv.business.site/"><img src="images/dhreeya.png" alt="Logo"></a></li>
      <li><a href="https://evisionindia.com/"><img src="images/Evision.png" alt="Logo"></a></li>
      <li><a href="http://esai.in/"><img src="images/ELECTRONIC-SECURITY.jpg" alt="Logo"></a></li>
      <li><a href="https://www.enceplon.com/solution.php"><img src="images/enceplon.jpg" alt="Logo"></a></li>
      <li><a href="https://www.esslsecurity.com/"><img src="images/esslogo.png" alt="Logo"></a></li>
      <li><a href="https://ganzsecurity.com/"><img src="images/ganz.png" alt="Logo"></a></li>
      <li><a href="https://www.gujar.in/all-products/1"><img src="images/gi-protection.jpg" alt="Logo"></a></li>
      <li><a href="https://shop.godrejsecure.com/"><img src="images/godrej.jpg" alt="Logo"></a></li>
      <li><a href="https://www.hikvisionindia.com/"><img src="images/hikvision-logo.png" alt="Logo"></a></li>
      <li><a href="https://www.hopesecurity.org/"><img src="images/hope security.jpg" alt="Logo"></a></li>
      <li><a href="http://imccit.co.in/"><img src="images/imcc & co..png" alt="Logo"></a></li>
      <li><a href="https://innovative.in/"><img src="images/innovative.png" alt="Logo"></a></li>
      <li><a href="https://www.kiam.in/"><img src="images/KIAM.png" alt="Logo"></a></li>
      <li><a href="https://kapricorp.com/"><img src="images/Kapri-Corp-Logo.png" alt="Logo"></a></li>
      <li><a href="http://www.madebyindians.net/"><img src="images/krish.png" alt="Logo"></a></li>
      <li><a href="https://looksecurecctv.com/"><img src="images/look secure.png" alt="Logo"></a></li>
      <li><a href="https://www.leaptor.com/"><img src="images/leaptor.png" alt="Logo"></a></li>
      <li><a href="https://matchdigi.com/"><img src="images/match.png" alt="Logo"></a></li>
      <li><a href="https://www.maxinfocom.com/"><img src="images/max infocom.png" alt="Logo"></a></li>
      <li><a href="https://mresmps.com/"><img src="images/mre.png" alt="Logo"></a></li>
      <li><a href="https://www.mayurmicrotech.net/"><img src="images/MAYUR.jpg" alt="Logo"></a></li>
      <li><a href="https://neptuneautomatic.com/"><img src="images/neptune.png" alt="Logo"></a></li>
      <li><a href="https://www.pramaindia.in/"><img src="images/Prama-Logo_cropped.png" alt="Logo"></a></li>
      <li><a href="https://www.quippy.ai/"><img src="images/quippy.png" alt="Logo"></a></li>
      <li><a href="https://ravelfire.com/about-us/"><img src="images/revel.jpg" alt="Logo"></a></li>
      <li><a href="https://realtimebiometrics.com/"><img src="images/REALTIME.jpg" alt="Logo"></a></li>
      <li><a href="http://rozetatech.co.kr/sub/index.php"><img src="images/rozeta tech.png" alt="Logo"></a></li>
      <li><a href="https://www.spycamera.co.in/"><img src="images/safety-net.jpg" alt="Logo"></a></li>
      <li><a href="https://www.seagate.com/in/en/"><img src="images/seagate.png" alt="Logo"></a></li>
      <li><a href="https://www.securizen.in/"><img src="images/securizen.png" alt="Logo"></a></li>
      <li><a href="https://www.securityshells.com/"><img src="images/SECUTITY SHELLS.jpg" alt="Logo"></a></li>
      <li><a href="https://saplpune.com/"><img src="images/Shatakshi-Automation-R-logo.jpg" alt="Logo"></a></li>
      <li><a href="https://www.sparshsecuritech.com/"><img src="images/sparsh.png" alt="Logo"></a></li>
      <li><a href="https://toshiba-storage.asia/"><img src="images/tishiba.png" alt="Logo"></a></li>
      <li><a href="https://trassir.com/"><img src="images/trassir.jpg" alt="Logo"></a></li>
      <li><a href="https://www.uniarch.cn/"><img src="images/Uniarch.png" alt="Logo"></a></li>
      <li><a href="https://wyse.co.in/"><img src="images/Visi master.png" alt="Logo"></a></li>
      <li><a href="https://www.vighnaharta.in/"><img src="images/vighnaharta.jpg" alt="Logo"></a></li>
      <li><a href="https://www.virditech.com/"><img src="images/virdi.jpg" alt="Logo"></a></li>
      <li><a href="https://www.wyse.co.in/"><img src="images/wyse-biometrics.jpg" alt="Logo"></a></li>
      <li><a href="https://zicom.com/"> <img src="images/zicom.png" alt="Logo"></a></li>
      <li><a href="https://zimaxxtech.com/"><img src="images/Zimaxx.png" alt="Logo"></a></li>
      <li><a href="https://www.zkdigimax.com/"><img src="images/zk-digimax.jpg" alt="Logo"></a></li>
      <li><a href="https://www.zkteco.com/en/"><img src="images/zkteco.png" alt="Logo"></a></li>

    </ul>

       
      </ul>
    </div>
  </div>
</div>


<script>
  $(document).ready(function(){
    $(".ads-carousel").owlCarousel({
      loop:true,
      margin:20,
      nav:true,
      dots:false,
      autoplay:true,
      autoplayTimeout:3000,
      autoplayHoverPause:true,
      responsive:{
        0:{ items:1 },
        600:{ items:2 },
        1000:{ items:4 }
      }
    });
  });
</script>

    <?php include 'footer.php'; ?>
</body>
</html>