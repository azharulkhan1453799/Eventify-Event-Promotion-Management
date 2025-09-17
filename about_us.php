<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-b from-gray-50 to-white">
  <?php include 'header.php'; ?>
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
          Abouts
        </li>
      </ol>
    </nav>
  </div>
</div>
  <section class="py-16 px-6">
    <div class="max-w-7xl mx-auto px-4">
      <!-- Grid Layout -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

        <!-- Main Content -->
        <div class="md:col-span-2">
          <div class="relative bg-white rounded-3xl shadow-2xl border border-gray-400 p-10 lg:p-14 overflow-hidden">
            
            <!-- 🔴 Top Strip (can keep or remove if you want clean) -->
            <div class="absolute top-0 left-0 w-full h-2 bg-gray-400 rounded-t-3xl"></div>

            <!-- Title -->
            <h2 class="text-4xl font-bold text-center mb-10 tracking-tight 
                       text-gray-700 uppercase">
              About Us
            </h2>

            <!-- Paragraphs -->
            <div class="space-y-6 text-lg leading-relaxed text-gray-700">
              <p>
                <span class="font-semibold text-gray-900">Secure Cities Review</span> is published by 
                <strong class="text-indigo-700">VISION MEDIA HITECH PVT. LTD.</strong>, supported by 
                <strong class="text-blue-600">SAFE SECURE monthly magazine</strong> which covers leading topics on 
                <span class="font-semibold text-red-600">commercial & homeland security</span>, 
                fire safety products, and high-tech services.
              </p>

              <p>
                In today’s fast-paced world where safety concerns are rising, our mission is to 
                <span class="font-semibold text-green-700">educate, inform & empower</span> individuals and organizations.  
                Our focus is on <span class="font-semibold text-indigo-600">residential</span> and 
                <span class="font-semibold text-indigo-600">government sectors</span>.
              </p>

              <p>
                <strong class="text-indigo-700">Secure Cities Review</strong> is available in both 
                <strong class="text-indigo-700">Hindi</strong> and <strong class="text-indigo-700">English</strong>.  
                With a free circulation of <span class="font-bold text-green-600">Five Lakhs</span> copies across Mumbai,  
                it offers an unmatched opportunity for small & mid-sized businesses to 
                <span class="font-semibold text-red-600">build new connections</span> and 
                strengthen existing partnerships.
              </p>
            </div>
          </div>

          <!-- Chart / Image -->
          <div class="bg-gray-100 p-6 rounded-xl shadow-md text-center mt-10 border border-gray-300">
            <img src="images/about.png" alt="Circulation Breakdown" class="mx-auto w-full max-w-lg rounded-lg shadow-md">
            <p class="mt-3 text-gray-600 text-sm">📊 Our Circulation Reach in Mumbai</p>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="md:col-span-1">
          <?php include 'sidebar.php'; ?>
        </div>

      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>
</body>
</html>
