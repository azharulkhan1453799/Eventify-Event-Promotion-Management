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

      <!-- Article Start -->
      <div class="relative">
        <img class="w-full h-50 object-cover" src="images/Corporate News img 6.jpg" alt="Ganz Security by CBC Group">

        <div class="p-6">

          <!-- Category Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-blue-600 hover:underline">Security Solutions</a>
            <span class="px-1">/</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Introducing- Ganz Security by CBC Group
          </h1>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">

            <p>
              Ganz Security is a global leader in designing, developing, and manufacturing world-class intelligent security solutions. The Ganz brand offers integrated system architecture across multiple market segments, including CORTROL video management software, AI video analytics, 3D surveillance systems, AI, IoT systems, and supporting devices. With millions of network systems and camera installations globally, we continually set innovation, quality, and value standards.
            </p>

            <p>
              Our extensive selection of intelligent security solutions serves every industry requiring state-of-the-art video surveillance and emergency communications systems. Ganz CORTROL VMS is the core command centre of your security installation. CORTROL unifies video surveillance, access control, video analytics, IoT sensors, license plate recognition, intercom communications, biometrics, and other IP systems to provide real-time situational awareness. Its flexibility and scalability cater to organizations of all sizes, from small businesses to government agencies with extensive surveillance needs. The system’s “Premier edition” offers a stand-alone solution for up to 96 video channels, while the “Global edition” supports unlimited channels, making it ideal for large-scale operations and critical security environments.
            </p>

            <p>
              In addition to the VMS, CBC Group introduces the revolutionary Ganz AI Box, which leverages artificial intelligence to transform traditional surveillance systems into smart, proactive solutions. This AI-powered device integrates effortlessly with existing camera infrastructure, eliminating the need for costly upgrades. With features like pose estimation, smart scene detection, license plate recognition, and false alarm reduction, the Ganz AI Box enhances the efficiency of security systems. The AI Box enhances surveillance accuracy and minimizes false alarms, making them indispensable for businesses seeking proactive security measures.
            </p>

            <p>
              CBC Group camera series remain integral to its offering, blending advanced technology with versatility, NDAA compliance, and adherence to strict cyber security. This makes us a pioneer in the field of surveillance. Whether monitoring retail environments for customer behaviour or detecting natural disasters like floods and wildfires, these cameras showcase their versatility and reliability, demonstrating the evolving role of surveillance in enhancing safety and operational efficiency.
            </p>

            <p>
              CBC Group continues to lead the way with ever-evolving surveillance technology, redefining security with intelligent, integrated solutions that meet the demands of a rapidly changing world.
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
