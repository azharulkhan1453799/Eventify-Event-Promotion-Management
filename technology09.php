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
        Technologys Details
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
        <img class="w-full h-50 object-cover" src="images/" alt="Hikvision eDVR Series with eSSD">

        <div class="p-6">
          <!-- Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-red-600 hover:underline">Product Spotlight</a>
            <span class="px-1">/</span>
            <span>Hikvision eDVR Series</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Hikvision India introduces the evolutionary eDVR Series with eSSD technology for SMB Segment
          </h1>
          <h2 class="text-gray-600 mb-4">
            Smarter, faster, more durable, and eco-friendly DVR solution designed for SMBs and residential applications
          </h2>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">
            <p>
              Hikvision recently introduced the <strong>eDVR Series</strong> into its expanding portfolio of security solutions for SMBs in India. 
              Powered by <strong>embedded solid state drive (eSSD) technology</strong>, Hikvision's eDVRs are compact, durable, easy-to-use, and energy-efficient. 
              All this means they are ideal for <strong>small-to-medium-sized businesses</strong> and residential applications.
            </p>

            <p>
              "The eDVR Series is smarter, faster, more durable and more energy efficient than anything that's gone before, 
              not only helping to minimize negative environmental impacts, but also delivering major energy and cost savings for our customers" 
              says <strong>Ashish P. Dhakan, MD & CEO, Prama Hikvision India Pvt. Ltd.</strong>
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">New Possibilities for Efficiency and Sustainability</h3>

            <h4 class="text-lg font-semibold text-gray-900 mt-4">Eco-friendliness and 45% Energy Saving</h4>
            <p>
              The ultra-low power consumption of chip-level eSSDs makes Hikvision eDVRs more sustainable. 
              Since these devices don't have spindle motor engines built in, their energy consumption is <strong>45% lower</strong> than that of conventional DVRs, 
              not only helping users save on electricity bills, but also reducing carbon emissions.
            </p>
            <p>
              In addition, the use of eSSDs makes the products more durable than HDD-based DVRs. 
              With fewer moving parts, the eDVR Series delivers longer life cycles, contributing to eco-efficiency and sustainability.
            </p>

            <h4 class="text-lg font-semibold text-gray-900 mt-4">Endurable Storage with 25% Improved Efficiency</h4>
            <p>
              Being powered by <strong>eSSD technology</strong> down to chip level, Hikvision eDVRs deliver exceptional stability and storage efficiency. 
              With <strong>scene adaptive bitrate control</strong>, the system automatically optimizes encoding for video footage and improves coding efficiency by 25%.
            </p>
            <p>
              Complex scenes with human or vehicle movement get higher bitrates for great video quality, 
              while low-motion scenes are allocated lower bitrates, optimizing storage efficiency.
            </p>

            <h4 class="text-lg font-semibold text-gray-900 mt-4">Compact Design for Ease of Use</h4>
            <p>
              Embedded with SSDs and featuring a screwless design, Hikvision eDVRs allow <strong>tool-free installation</strong>. 
              Unlike HDD-based DVRs, they are easier to assemble and set up, reducing maintenance and installation costs. 
              Their <strong>compact format</strong> makes them space-saving, fitting neatly behind monitors, under tables, on bookshelves, or inside stands.
            </p>

            <h4 class="text-lg font-semibold text-gray-900 mt-4">Smart Motion Detection</h4>
            <p>
              Equipped with <strong>Motion Detection 2.0 technology</strong>, the eDVR Series can differentiate between humans, vehicles, and other objects. 
              This helps property owners respond quickly to security events and search footage efficiently based on people or vehicles, 
              saving both time and costs.
            </p>

            <div class="bg-gray-50 border rounded-lg p-5 mt-4">
              <h4 class="text-lg font-semibold text-gray-900">Effective for Residential and SMB Applications</h4>
              <p>
                Hikvision’s innovative eDVR Series is designed for residential, SMB, and commercial applications alike. 
                Users benefit from easy installation, low energy consumption, minimal maintenance, and high-performance video recording and storage.
              </p>
              <p>
                The devices run quietly, produce minimal heat, and deliver excellent performance — making them ideal for homes as well as SMBs 
                like convenience stores, restaurants, workshops, and retail outlets.
              </p>
            </div>

            <p class="mt-6 font-semibold text-gray-900">
              For more information, visit: <a href="https://www.hikvisionindia.com" class="text-red-600 hover:underline">www.hikvisionindia.com</a>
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

</div>

<?php
include 'footer.php';
?>
