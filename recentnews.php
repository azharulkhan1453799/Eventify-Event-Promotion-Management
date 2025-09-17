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
         Recents News
        </li>
      </ol>
    </nav>
  </div>
</div>


<div class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 md:grid-cols-3 gap-6">
  
  <!-- Articles Section -->
  <div class="md:col-span-2">
    <div class="flex items-center justify-between bg-gray-100 py-2 px-4 mb-4 rounded">
      <h3 class="text-lg font-bold">RECENT NEWS</h3>
    </div>

    <!-- Article Card 1 -->
   <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <!-- Article Card 1 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/Corporate News img 1.jpg" alt="revolutionizing plastic" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Recent News</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/gmeq/#p=28" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="recentnews01.php" class="block text-lg font-semibold blue">
       Vimal Fire Control Proves its Innovation Capabilities, Wins Award for Innovation at FIST Awards!
      </a>
      <!-- Read More -->
      <a href="recentnews01.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Article Card 2 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/Corporate News img 2.jpg" alt="plastic sealing" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Recent News</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/dgcy/#p=24" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="recentnews02.php" class="block text-lg font-semibold blue">Hikvision to Paticipate in 'Secutech India 2016' in a Big Way April-May 2016</a>
      <!-- Read More -->
      <a href="recentnews02.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Article Card 3 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/Corporate News img 3.jpg" alt="cementitious science" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Recent News</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/dgcy/#p=14" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="recentnews03.php" class="block text-lg font-semibold blue">UNION BUDGET 2016-17 REACTION: SECURITY INDUSTRY</a>
      <!-- Read More -->
      <a href="recentnews03.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Article Card 4 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/Corporate News img 4.jpg" alt="fire retardant coating" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Recent News</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/dgcy/#p=10" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="recentnews04.php" class="block text-lg font-semibold blue">UBio-X Face Premium</a>
      <!-- Read More -->
      <a href="recentnews04.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>
</div>

<!-- Small Horizontal Article -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

  <!-- Card 1 -->
  <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="article-20.php">
      <img src="images/Corporate News img 5.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Recent News</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="recentnews05.php" class="text-sm font-semibold blue">
       Hikvision's Effective Security Surveillance in High Rise Buildings
      </a>
      <a href="recentnews05.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Card 2 -->
  <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="images/Corporate News img 6.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Recent News</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="recentnews06.php" class="text-sm font-semibold blue">
       Introducing- Ganz Security by CBC Group
      </a>
      <a href="recentnews06.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="images/Prama India.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Recent News</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="recentnews07.php" class="text-sm font-semibold blue">
      PRAMA Presents Indigenous Ranginview Cameras, ATMS and Vertical Solutions at Security and Fire Expo (SAFE) West India
      </a>
      <a href="recentnews07.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>




  <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="images/Knowledge News img 3.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Recent News</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="recentnews08.php" class="text-sm font-semibold blue">
            Sachin Tendulkar! Launches Two Security Initiatives by Mumbai Railway Police, and Asked the Daily Commuters to Abide by all the Rules to be Safe

      </a>
      <a href="recentnews08.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="images/Prama India.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Recent News</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="recentnews09.php" class="text-sm font-semibold blue">
       Hikvision India is taking AIoT Security Solutions to the next level with ‘Make -in-India’ 2.0 vision:
      </a>
      <a href="recentnews09.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


  <!-- Add more cards here... -->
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
