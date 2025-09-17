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
          Products Showcase Details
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

      <!-- Article Start -->
      <div class="relative">
        <img class="w-full h-50 object-cover" src="images/camera01.jpg" alt="Hikvision SAFE West India">

        <div class="p-6">

          <!-- Category Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-blue-600 hover:underline">Events & Expo</a>
            <span class="px-1">/</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Unveils 4G Solar Camera, eNVR, Smart Hybrid Camera and PT Solutions
          </h1>

          <h2 class="text-gray-600 mb-4">
            Introduces Latest AIoT Video Security Products at Security and Fire Expo (SAFE) West
          </h2>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">

            <p>
              Hikvision India has premiered its advanced security products and solutions with a smart display at the Security and Fire Expo (SAFE) West India. The latest trending technologies such as Artificial Intelligence (AI), Robotics and IoT Security Tech are on display for the visitors at Hall No.2, Stall No. A-05.
            </p>

            <p>
              While commenting about being at the Security and Fire Expo, Ashish P. Dhakan, MD & CEO, Prama Hikvision India Private Limited said, “We are participating in the Security and Fire Expo (SAFE) West India with a great spirit to connect with the esteemed end-users and valuable partners. This time the event is special due to unveiling of 4G Solar Camera, eNVR, Smart Hybrid camera and PT Solutions. We cordially invite security industry specific visitors, esteemed partners, government representatives and experts to visit our stall and experience.”
            </p>

            <p>
              He further added, “Hikvision India is showcasing latest technological innovations in Artificial Intelligence (AI) and Robotics Technologies. We unveiled the latest products and solutions in the Video Security, Access Control, Intrusion Alarm, Inspection and Perimeter Security segments. We have also introduced Mobile Robot Products, Machine Vision Products and Logistic Vision Solutions.”
            </p>

            <p>
              The key highlights of the technologies and solutions on display at Hikvision India booth included AI Cameras, Smart Hybrid Camera, ColorVu, Thermal and AcuSense Cameras, Audio Sensor, eDVR and eNVR. The product categories on display are Access Control, Command Control, Hikcentral, Intelligent Traffic Management System (ITMS), Video Door Phone & Intercom, Security Inspection Products, AX-PRO, AX-Hybrid PRO Series Alarm System, Energy Solutions, Thermal solutions, Commercial Display, HikRobot, Professional Transmission Solution, and Smart Storage Solutions. The ornately designed booth is showcasing vertical solutions for Banking, Retail, Education, Industry, Smart Mobility, Healthcare and Hospitality verticals.
            </p>

            <p>
              Hikvision India booth is showcasing its advanced security solutions across product categories and conducted various fringe programs, including quiz contests to engage the visitors.
            </p>

          </div>
        </div>
      </div>
      <!-- Article End -->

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
