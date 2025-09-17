<!DOCTYPE html>
<html lang="en">

<head>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<?php include 'header.php'; ?>
<!-- Breadcrumb Start -->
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
         Technologys
        </li>
      </ol>
    </nav>
  </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 md:grid-cols-3 gap-6">
  
  <!-- Articles Section -->
  <div class="md:col-span-2">
    <div class="flex items-center justify-between bg-gray-100 py-2 px-4 mb-4 rounded">
      <h3 class="text-lg font-bold">Technology</h3>
    </div>

    <!-- Article Card 1 -->
   <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <!-- Article Card 1 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/Prama India.jpg" alt="revolutionizing plastic" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Technologys</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/gmeq/#p=28" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="technology01.php" class="block text-lg font-semibold hover:text-dark gray-700">
        PRAMA Introduces Innovative Video Security Products and Vertical Solutions at IFSEC India
      </a>
      <!-- Read More -->
      <a href="technology01.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Article Card 2 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/Monitor & Control CO NO2.jpg" alt="plastic sealing" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Technologys</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/dgcy/#p=24" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="technology02.php" class="block text-lg font-semibold hover:text-dark gray-700">Monitor & Control CO/NO2 in Underground Parking Area</a>
      <!-- Read More -->
      <a href="technology02.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Article Card 3 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/" alt="cementitious science" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Technologys</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/dgcy/#p=14" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="technology03.php" class="block text-lg font-semibold hover:text-dark gray-700">Hikvision ColorVu Cameras : 24X7 Colourful Imaging</a>
      <!-- Read More -->
      <a href="technology03.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Article Card 4 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/Hikvision.jpg" alt="fire retardant coating" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">technology</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/dgcy/#p=10" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="technology04.php" class="block text-lg font-semibold hover:text-dark gray-700">Hikvision Introduces New Series of AX Hybrid Alarm Security Control Panel</a>
      <!-- Read More -->
      <a href="technology04.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>
</div>

<!-- Small Horizontal Article -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

  <!-- Card 1 -->
  <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="article-20.php">
      <img src="images/Rozetatech.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Technologys</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="technology05.php" class="text-sm font-semibold hover:text-dark gray-700">
        Rozetatech: Touchstone of Advanced Technologies
      </a>
      <a href="technology05.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Card 2 -->
  <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="article-20.php">
      <img src="images/Prama India.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Technologys</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="technology06.php" class="text-sm font-semibold hover:text-dark gray-700">
       PRAMA's Trailblazing Saga of Manufacturing Indigenous Video Security Products and Bespoke Vertical Solutions
      </a>
      <a href="technology06.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Card 3 -->
  <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="article-20.php">
      <img src="images/All Round Solution.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Technologys</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="technology07.php" class="text-sm font-semibold hover:text-dark gray-700">Technology Leadership in Biometrics & Electronic Security Industry</a>
      <a href="technology07.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="article-20.php">
      <img src="" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Technologys</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="technology08.php" class="text-sm font-semibold hover:text-dark gray-700">Masters of Perimeter Security</a>
      <a href="technology08.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="article-20.php">
      <img src="" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Technologys</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="technology09.php" class="text-sm font-semibold hover:text-dark gray-700">Hikvision India introduces the evolutionary eDVR Series with eSSD technology for SMB Segment</a>
      <a href="technology09.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="article-20.php">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Technologys</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="technology10.php" class="text-sm font-semibold hover:text-dark gray-700">AI, Robotics & IoT Security Tech Get Prioritized, Hikvision Premieres Latest AI Enabled Video Security Solutions at IFSEC India.</a>
      <a href="technology10.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="article-20.php">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Technologys</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="technology11.php" class="text-sm font-semibold hover:text-dark gray-700">LPG/CNG LEAKAGE DETECTION & AUTO ON OFF SYSTEM</a>
      <a href="technology11.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="article-20.php">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Technologys</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="technology12.php" class="text-sm font-semibold hover:text-dark gray-700">Wearing Eye Protection can Prevent 90 Percent of Work-Related Eye Injuries, Experts Suggest.</a>
      <a href="technology12.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>



<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="article-20.php">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Technologys</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="technology13.php" class="text-sm font-semibold hover:text-dark gray-700">Godrej Secure 4.0: Illuminating the Future of Security</a>
      <a href="technology13.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>
  
  <!-- Add more -->
</div>


  </div>

  <!-- Sidebar Section -->
  <div class="md:col-span-1">
    <?php include 'sidebar.php'; ?>
  </div>
</div>

</div>




<?php include 'footer.php'; ?>
</body>

</html>
