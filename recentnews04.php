<?php
include 'header.php';
?>

<!-- Breadcrumb -->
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
         Recents News Details
        </li>
      </ol>
    </nav>
  </div>
</div>
<!-- Page Container -->
<div class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 md:grid-cols-3 gap-6">

  <!-- Main Content -->
  <div class="md:col-span-2">
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">

      <!-- Product Detail Start -->
      <div class="relative">
        <img class="w-full h-50 object-cover" src="images/Corporate News img 4.jpg" alt="UBio-X Face Premium">

        <div class="p-6">

          <!-- Category Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-blue-600 hover:underline">Products</a>
            <span class="px-1">/</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            UBio-X Face Premium
          </h1>
          <h2 class="text-gray-600 mb-4">
            Walk through & Multi Modal Face Recognition Terminal with 8” HD Display
          </h2>

          <!-- Product Features -->
          <div class="prose max-w-none text-gray-800">

            <p><strong>Key Features:</strong></p>
            <ul class="list-disc ml-6">
              <li><strong>Biggest Screen:</strong> 8” HD Display</li>
              <li><strong>Widest authentication modes:</strong> Unique 6 factors Authentication – Face / Finger / Card / Mobile Key / QR / PIN</li>
              <li><strong>Longest distance Walk-through face authentication:</strong> up to 4 meters</li>
              <li><strong>Highest Users & Logs capacity:</strong> up to 50,000 Face (1:N) & 10 Million logs</li>
              <li><strong>Liveness Detection:</strong> Anti-spoofing attacks against photos, videos & 3D mask</li>
            </ul>

            <p>
              For more information visit: 
              <a href="https://www.virditech.in" class="text-blue-600 hover:underline" target="_blank">www.virditech.in</a>
            </p>

          </div>
        </div>
      </div>
      <!-- Product Detail End -->

    </div>
  </div>

  <!-- Sidebar -->
 <div class="md:col-span-1">
    <?php include 'sidebar.php'; ?>
  </div>
</div>

</div>

<?php
include 'footer.php';
?>
