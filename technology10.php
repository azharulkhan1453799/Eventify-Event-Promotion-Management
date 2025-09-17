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
        <img class="w-full h-50 object-cover" src="images/" alt="Hikvision AI Robotics IoT Security Tech">

        <div class="p-6">
          <!-- Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-red-600 hover:underline">Product Spotlight</a>
            <span class="px-1">/</span>
            <span>Hikvision AI Robotics IoT</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            AI, Robotics & IoT Security Tech Get Prioritized, Hikvision Premieres Latest AI Enabled Video Security Solutions at IFSEC India.
          </h1>
          <h2 class="text-gray-600 mb-4">
            Hikvision showcases advanced security products featuring Artificial Intelligence, Robotics, and IoT Security Tech with live demonstrations at IFSEC India 2022.
          </h2>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">
            <p>
              Hikvision India has premiered its advanced security products and solutions with a smart display at the IFSEC India Security Expo 2022. 
              The trending transformative technologies such as <strong>Artificial Intelligence (AI)</strong>, <strong>Robotics</strong> and <strong>IoT Security Tech</strong> are on display for the visitors at Booth No. C-02 Hall No.5. in IFSEC India Security Expo.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Leadership Insights</h3>
            <p>
              While speaking on the high octane IFSEC India experience, <strong>Mr. Ashish P. Dhakan, MD & CEO, Prama Hikvision India Pvt. Ltd.</strong> said, 
              “We are participating in the IFSEC India Security Expo 2022 with great expectations to connect with the key end-users and partners. 
              This time IFSEC India is special due our e-DVR launch. We are looking forward to meeting security industry specific visitors, 
              esteemed partners, government representatives and experts.”
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Technological Innovations</h3>
            <p>
              He further added, “Hikvision India is showcasing latest technological innovations in Artificial Intelligence (AI) and Robotics Technologies. 
              We unveiled the latest products and solutions in the Video Security, Access Control, Intrusion Alarm, Inspection and Perimeter Security segments. 
              We have also introduced Mobile Robot Products, Machine Vision Products and Logistic Vision Solutions.”
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Key Highlights</h3>
            <ul class="list-disc pl-6">
              <li>AI, ColorVu, Thermal and AcuSense Technologies.</li>
              <li>Command Control Center, Hikcentral, Intelligent Traffic System.</li>
              <li>Video Intercom, Security Inspection Products, AX Hub and AX-Hybrid Series Alarm System.</li>
              <li>HeatPro Thermal Cameras and Professional Transmission Solutions.</li>
              <li>Smart Storage Solutions for enterprises and SMEs.</li>
              <li>Smart Home Cameras (Solar and Battery), Next-Gen Outdoor PTZ Cameras and Smart Locks at the EZVIZ corner.</li>
              <li>Vertical solutions for Banking, Retail, Education, Industry, Smart Mobility, Healthcare and Hospitality.</li>
            </ul>

            <div class="bg-gray-50 border rounded-lg p-5 mt-4">
              <h4 class="text-lg font-semibold text-gray-900">Visitor Engagement</h4>
              <p>
                Hikvision India booth will be showcasing its advanced security solutions across product categories and 
                conducted various fringe programs, including quiz contests to engage the visitors.
              </p>
            </div>

            <!-- ✅ Extra Paragraph Added -->
            <p class="mt-6 text-gray-800">
              The IFSEC India Expo further highlighted Hikvision’s commitment to driving <strong>next-gen smart security ecosystems</strong>. 
              By integrating AI, IoT, and Robotics, the company aims to empower organizations with predictive intelligence, 
              efficient operations, and proactive security strategies for the future.
            </p>

            <p class="mt-6 font-semibold text-gray-900">
              For more information, visit: 
              <a href="https://www.hikvisionindia.com" class="text-red-600 hover:underline">www.hikvisionindia.com</a>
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
