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
        <img class="w-full h-64 object-cover" src="img/zkteco-india.jpg" alt="ZKTeco India">

        <div class="p-6">
          <!-- Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-dark gray-600 hover:underline">Corporate News</a>
            <span class="px-1">/</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            ZKTeco India - Driving Excellence in Manufacturing Biometric Products and Electronic Security Solutions
          </h1>
          <h2 class="text-gray-600 mb-4">
            - ZKTeco India Leadership Team
          </h2>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Company Overview & Core Competencies</h3>
            <p>
              ZKTeco India has been the leading manufacturer of a wide range of Biometric Products and Electronic Security Solutions in India. With 12 Branch Offices across the nation, a Global R&D Center, a Global Technical Center, and two state-of-the-art Manufacturing Units in Bengaluru, ZKTeco has built a robust ecosystem to deliver excellence in safety and security solutions.
            </p>
            <p>
              Our facilities integrate advanced machinery and specialized divisions including Biometric Device Assembly, Controllers Assembly, Raw & Heavy Materials Sections, Quality Control, Packing, Warehouse, Service Centers, and more. This holistic infrastructure enables us to support the ‘Make in India’ initiative and ensure superior customer satisfaction through indigenous manufacturing.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Technological Innovation</h3>
            <p>
              As a pioneer in Biometric Technology, ZKTeco India introduced the industry’s first Multi-Biometric Authentication Terminal with SIP Video Intercom Compatibility for residential security. This innovation allows seamless visitor management, two-way audio communication, and one-way video verification through the VT07-B01 Indoor Monitor.
            </p>
            <p>
              Beyond access control and attendance management, this system enhances real-time interaction between residents, visitors, and security personnel—ensuring improved safety and operational efficiency.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Flagship Software Platform: ZKBio CVSecurity</h3>
            <p>
              Our web-based ZKBio CVSecurity platform integrates Hybrid Biometrics and Computer Vision, offering modules such as Personnel Management, Time Attendance, Visitor Management, Access Control, Parking Management, Video Analytics, Guard Patrol, Intrusion Alarm, and more.
            </p>
            <p>
              Built on a micro-service framework, it ensures high availability, scalability, and seamless integration with third-party systems. By combining video surveillance with intelligent analysis, it enables proactive incident responses and creates a secure ecosystem aligned with international security standards.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">System Integration & Compatibility</h3>
            <p>
              ZKTeco products support open architecture and industry-standard protocols like TCP/IP and Wiegand, ensuring seamless integration with diverse IT infrastructures. Our centralized platforms, such as ZKBio CVSecurity, provide unified control across multiple security functions, allowing businesses to scale and customize security operations without major infrastructure changes.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Client Concerns & Our Response</h3>
            <p>
              Clients seek reliability, scalability, ease of use, cost-effectiveness, and compliance. We respond with modular solutions powered by advanced algorithms, intuitive interfaces, and flexible product ranges—from cost-efficient to premium offerings—ensuring long-term value and adherence to international standards.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Adherence to Global Standards</h3>
            <p>
              ZKTeco India complies with CE, FCC, UL, RoHS, BIS, and ISO certifications, with regular audits by our QC team. Our X-Ray Baggage Scanners are AERB certified, and our products align with SUS304 compliance standards. Recognition includes Engineering Excellence Awards in 2022 and 2023, and ranking among the “Top 15 Global Security Companies” by a&s Magazine.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Emergency Response Features</h3>
            <p>
              Our InBio Pro and InBio Pro Plus Access Controllers provide advanced features like Global Anti-Passback, Interlock, and Fire Panel Linkage. In case of emergencies, doors automatically unlock for safe evacuation, and elevators are disabled to prevent risks—ensuring comprehensive emergency response.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Role in Society & Secure Future</h3>
            <p>
              ZKTeco contributes to societal progress by delivering innovative, reliable, and scalable security solutions that enhance safety for individuals, businesses, and communities. Through continuous R&D, adherence to global standards, and commitment to “Make in India,” we ensure a secure future while driving technological excellence and fostering trust in every solution we provide.
            </p>

            <p class="mt-6 font-semibold text-gray-900">
              ZKTeco India remains committed to innovation, indigenous manufacturing, and customer satisfaction while shaping the next era of biometric and smart security solutions in India.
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
