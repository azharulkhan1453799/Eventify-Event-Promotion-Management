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
         Knowledges
        </li>
      </ol>
    </nav>
  </div>
</div>


<div class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 md:grid-cols-3 gap-6">
  
  <!-- Articles Section -->
  <div class="md:col-span-2">
    <div class="flex items-center justify-between bg-gray-100 py-2 px-4 mb-4 rounded">
      <h3 class="text-lg font-bold">Knowledge</h3>
    </div>

    <!-- Article Card 1 -->
   <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <!-- Article Card 1 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/Knowledge News img 1.jpg" alt="revolutionizing plastic" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Knowledges</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/gmeq/#p=28" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="knowledge01.php" class="block text-lg font-semibold hover:text-dark gray-700">
       Online Safety: How to keep Children Safe on Facebook, Instant Messaging Apps and other Online Dangers
      </a>
      <!-- Read More -->
      <a href="knowledge01.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Article Card 2 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/Knowledge News img 2.jpg" alt="plastic sealing" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Knowledges</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/dgcy/#p=24" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="knowledge02.php" class="block text-lg font-semibold hover:text-dark gray-700">Knowledge</a>
      <!-- Read More -->
      <a href="knowledge02.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Article Card 3 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/Knowledge News img 3.jpg" alt="cementitious science" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Knowledges</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/dgcy/#p=14" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="knowledge03.php" class="block text-lg font-semibold hover:text-dark gray-700">Sachin Tendulkar! Launches Two Security Initiatives by Mumbai Railway Police, and Asked the Daily Commuters to Abide by all the Rules to be Safe and S</a>
      <!-- Read More -->
      <a href="knowledge03.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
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




<?php include 'footer.php'; ?>
</body>

</html>
