<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upcoming Events</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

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
          Events
        </li>
      </ol>
    </nav>
  </div>
</div>

<section class="max-w-6xl mx-auto px-4 py-12">
  <div class="grid md:grid-cols-4 gap-6">

  <!-- Main Content (3/4 width) -->
  <div class="md:col-span-3 space-y-6">

    <!-- Section Title -->
    <h2 class="text-3xl font-extrabold text-dark gray-700 uppercase mb-8 border-b-4 border-dark gray-500 pb-2">Upcoming Events</h2>

    <!-- Event Cards -->
    <!-- Repeat this block for each event -->
    <div class="flex bg-white rounded-lg shadow-lg hover:shadow-xl transition-shadow border border-gray-200 overflow-hidden group">
      <a href="event-details/ibex-india-2025.html">
        <img src="images/download.jpg" alt="IBEX INDIA 2025" class="w-44 h-44 object-cover p-2 transition-transform duration-300 group-hover:scale-105">
      </a>
      <div class="p-5 flex-1">
        <p class="text-xs text-gray-400 uppercase mb-1 tracking-wide">Exhibition</p>
        <a href="https://ibexindia.com/" class="hover:underline">
          <h3 class="text-xl font-semibold text-gray-800 mb-1">IBEX INDIA 2025</h3>
        </a>
        <p class="text-sm text-dark gray-600 font-bold mb-1">📅 13-14 February 2025</p>
        <p class="text-sm text-gray-600"><span class="font-semibold">📍 Venue:</span> Jio World Convention Centre, Mumbai, India.</p>
      </div>
    </div>

    <!-- Event 2 -->
    <div class="flex bg-white rounded-lg shadow-lg hover:shadow-xl transition-shadow border border-gray-200 overflow-hidden group">
      <a href="event-details/smart-home-expo-2025.html">
        <img src="images/JSRJRSJWRJWJ.jpg" alt="Smart Home Expo 2025" class="w-44 h-44 object-cover p-2 transition-transform duration-300 group-hover:scale-105">
      </a>
      <div class="p-5 flex-1">
        <p class="text-xs text-gray-400 uppercase mb-1 tracking-wide">Exhibition</p>
        <a href="https://smarthomeexpo.in.messefrankfurt.com/mumbai/en.html" class="hover:underline">
          <h3 class="text-xl font-semibold text-gray-800 mb-1">Smart Home Expo 2025</h3>
        </a>
        <p class="text-sm text-dark gray-600 font-bold mb-1">📅 08 - 10 May 2025</p>
        <p class="text-sm text-gray-600"><span class="font-semibold">📍 Venue:</span> Jio World Convention Centre, Mumbai, India.</p>
      </div>
    </div>

    <!-- Event 3 -->
    <div class="flex bg-white rounded-lg shadow-lg hover:shadow-xl transition-shadow border border-gray-200 overflow-hidden group">
      <a href="event-details/international-police-expo-2025.html">
        <img src="images/images (1).jpg" alt="International Police Expo 2025" class="w-44 h-44 object-cover p-2 transition-transform duration-300 group-hover:scale-105">
      </a>
      <div class="p-5 flex-1">
        <p class="text-xs text-gray-400 uppercase mb-1 tracking-wide">Exhibition</p>
        <a href="https://internationalpoliceexpo.com/" class="hover:underline">
          <h3 class="text-xl font-semibold text-gray-800 mb-1">International Police Expo 2025</h3>
        </a>
        <p class="text-sm text-dark gray-600 font-bold mb-1">📅 31 July - 1 August 2025</p>
        <p class="text-sm text-gray-600"><span class="font-semibold">📍 Venue:</span> Bharat Mandapam, New Delhi, India.</p>
      </div>
    </div>

    <!-- Event 4 -->
    <div class="flex bg-white rounded-lg shadow-lg hover:shadow-xl transition-shadow border border-gray-200 overflow-hidden group">
      <a href="event-details/international-police-expo-2025.html">
        <img src="images/images.jpg" alt="FSD EXPO 2025" class="w-44 h-44 object-cover p-2 transition-transform duration-300 group-hover:scale-105">
      </a>
      <div class="p-5 flex-1">
        <p class="text-xs text-gray-400 uppercase mb-1 tracking-wide">Exhibition</p>
        <a href="https://www.fsdexpo.in/" class="hover:underline">
          <h3 class="text-xl font-semibold text-gray-800 mb-1">FSD EXPO 2025</h3>
        </a>
        <p class="text-sm text-dark gray-600 font-bold mb-1">📅 31 July - 1 August 2025</p>
        <p class="text-sm text-gray-600"><span class="font-semibold">📍 Venue:</span> Bharat Mandapam, New Delhi, India.</p>
      </div>
    </div>

  </div>

  <!-- Sidebar -->
  <div class="md:col-span-1">
    <?php include 'sidebar.php'; ?>
  </div>
</div>

</section>



  <?php include 'footer.php'; ?>
</body>
</html>
