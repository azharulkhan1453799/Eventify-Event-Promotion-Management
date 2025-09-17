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

      <!-- News Detail Start -->
      <div class="relative">
        <img class="w-full h-50 object-cover" src="images/Corporate News img 3.jpg" alt="Union Budget 2016-17 Security Industry">

        <div class="p-6">

          <!-- Category Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-blue-600 hover:underline">Industry News</a>
            <span class="px-1">/</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            UNION BUDGET 2016-17 REACTION: SECURITY INDUSTRY
          </h1>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">

            <p>
              Union Budget 2016-17 has come up with landmark notification for Electronic Security Industry specially for CCTV. Basic Custom Duty (BCD), Counter Veiling Duty (CVD) and Special Additional Duty (SAD) on all the components of CCTV Cameras, IP Cameras, Digital Video Recorder (DVR) and Network Video (NVR) have been removed. Excise duty on finished equipment would be 4% if input credit is claimed. This move is going to promote manufacturing of surveillance equipment in India in a manner similar to that of Mobile Phone Manufacturing. It will make product cheaper and affordable in the market from the consumer's perspective. It brings an opportunity for existing players and encourages new entrants to make their presence in this segment and cater to the audience more efficiently. This move in coming years will make way for other equipment like Alarm system, Access control, etc. to be included in this list.
            </p>

            <p>
              As of now a very little manufacturing is happening in India, mostly assembling is being done. With these changes assembling too would be promoted, if government brings in duty on assembled PCB as has been done for Mobile phones in this budget after giving relaxation on SKD for an year. Once this happens, then all assemblers would be forced to move to manufacturing in CKD, which would not be easy. This will definitely make way for manufacturers from China and other parts of the world for setting up manufacturing shops in India.
            </p>

            <p>
              The products would be become affordable for end users. It would bring the CCTV product within reach of large number of home users and small offices who have ignored their security needs because of the pricing.
            </p>

            <p>
              With increasing focus on Electronic Security Industry, there lies huge opportunity in times to come. The government has been initiating important steps to boost electronic manufacturing in India and hence the first major step came in the form of CCTV Cameras inclusion in generic product category for PMA Policy of Deity. And then followed up by addition of Electronic Security Equipment like CCTV, Access control, Alarm system, etc. as separate category in amended MSIPS Policy of Deity under National Policy on Electronics and further clarification on PMA Policy for CCTV and Alarm system stating 100% preference to be provided to domestically manufactured products. The Union Budget 2016-17 notifications has finally brought Electronic Security Industry in main league.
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
