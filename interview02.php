<?php
include 'header.php';
?>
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
         Interview Details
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

    <!-- News Detail Start -->
    <div class="relative">
      <img class="w-full h-50 object-cover" src="images/BHANU PRATAP SINGH.jpg" alt="COREPRIX CCTV Leader">

      <div class="p-6">
        <!-- Breadcrumb -->
        <div class="text-sm text-gray-500 mb-3">
          <a href="#" class="text-blue-600 hover:underline">Exclusive Interview</a>
          <span class="px-1">/</span>
        </div>

        <!-- Title -->
        <h1 class="text-2xl font-bold text-gray-900 mb-2">
          THE CCTV LEADER - COREPRIX
        </h1>
        <h2 class="text-gray-600 mb-4">
          Interview with Mr. Singh, Founder of COREPRIX
        </h2>

        <!-- Article Content -->
        <div class="prose max-w-none text-gray-800">
          
          <h3 class="text-xl font-semibold text-gray-900 mt-6">Can you start by telling us a bit about your company?</h3>
          <p>
            Absolutely! Team COREPRIX is always ready to serve the best products and services to the Indian market. Since 2012, we have consistently provided strong support and services. We aim to deliver the best quality products, specializing in IP Cameras, HD Cameras, DVR, NVR, Wi-Fi & 4G Cameras, Routers, and more.
          </p>

          <h3 class="text-xl font-semibold text-gray-900 mt-6">What inspired you to start this business?</h3>
          <p>
            Looking at the population growth of India and the pace of crime, it became clear that electronic security devices would be in high demand. In 2012, I decided that we should contribute to making the country secure through electronic devices, and that journey continues today.
          </p>

          <h3 class="text-xl font-semibold text-gray-900 mt-6">What were some of the biggest challenges you faced in the early days?</h3>
          <p>
            Whenever you try to do something big, challenges are bound to come. But when dreams are bigger, challenges seem smaller. We faced some issues in the beginning, but nothing that could weaken our courage. The COREPRIX team has always thought big and has delivered big results.
          </p>

          <h3 class="text-xl font-semibold text-gray-900 mt-6">How do you differentiate your company from competitors?</h3>
          <p>
            COREPRIX is not purely business-conscious; our main motto is customer satisfaction. We believe business automatically grows when customers are satisfied. We don’t consider anyone as competitors — every company has its own way of working, and we wish growth to all in this industry.
          </p>

          <h3 class="text-xl font-semibold text-gray-900 mt-6">What role does customer feedback play in your business strategy?</h3>
          <p>
            Customer feedback is very important to us. We design our products according to customer requirements, ensuring good quality at affordable prices. This approach has earned us the tagline in the market:
          </p>
          <p class="font-semibold text-gray-900 text-lg">“COREPRIX is Value for Money.”</p>

          <h3 class="text-xl font-semibold text-gray-900 mt-6">What trends do you see impacting your industry in the next few years?</h3>
          <p>
            Artificial Intelligence has already made its mark in the CCTV and surveillance industry. Last year, COREPRIX introduced several AI-based products to the Indian market. Our R&D team is actively working to create more advanced AI-powered security solutions for the future.
          </p>

          <h3 class="text-xl font-semibold text-gray-900 mt-6">How do you envision the future of your company?</h3>
          <p>
            The demand for safety products is only going to increase. At COREPRIX, we feel the responsibility of the country’s security on our shoulders, and we are committed to putting in more effort to keep India safe.
          </p>

          <h3 class="text-xl font-semibold text-gray-900 mt-6">Thank you for your time, Mr. Singh. Is there anything else you would like to add?</h3>
          <p>
            You’re welcome, and thank you for exploring our thoughts publicly. I would like to say that no goal is ever too big or impossible if pursued with good intentions and great thinking.
          </p>

          <p class="mt-6 font-semibold text-gray-900">
            COREPRIX – Always ready to serve India with the best products, services, and innovations.
          </p>
        </div>
      </div>
    </div>
    <!-- News Detail End -->

  </div>
</div>

  <!-- Sidebar -->
 <div class="md:col-span-1">
    <?php include 'sidebar.php'; ?>
  </div>

</div>

<?php
include 'footer.php';
?>
