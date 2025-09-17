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

<!-- ✅ Page Container with Grid -->
<div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-6">

  <!-- Sidebar 1 -->
  <div class="md:col-span-2">
    
    <div class="bg-white shadow-lg rounded-lg p-6">
        <img class="w-full h-50 object-cover" src="images/" alt="Hikvision AI Robotics IoT Security Tech">
      <h2 class="text-xl font-bold text-gray-900 mb-4">LPG/CNG LEAKAGE DETECTION & AUTO ON OFF SYSTEM</h2>
      <p>
        Today we find that LPG is being used in almost all sectors, domestic and industrial. It has proved itself to be one of the most cost-effective, less hazardous, environment-friendly fuels. Still due to some of its properties, LPG uses have been marred by accidents, which cannot be termed as sporadic incidents. LPG has to be used in accordance with certain safety measures. Incorrect use of LPG can result in explosions, fires, lost of property and most importantly, loss of lives. Do not neglect issues like leaking gas cylinders or tubes, damaged regulators, incorrect method of storage of LPG cylinders, etc.
      </p>

      <h3 class="text-lg font-semibold text-gray-900 mt-4">Ambetronics Leak Detection System</h3>
      <p>
        This system helps you to upgrade your safety standards, comply statutory requirements on environmental commitments and most important and basic function being prevent accidents and protect life and property from disaster. The primary objects of the system are to provide a novel means for safely detecting any malfunction of a pressurized gas system in order to prevent accumulation of combustible gases so that damage or explosion due to such an accumulation of gases is prevented. 
      </p>
      <p>
        Another object of the present invention is to provide a novel safety means for detecting the leakage of gas into the area of an appliance when the appliance is in a shutdown condition and not in operation. Yet another object of the present invention is to provide a novel gas detection and monitoring system which is economical to manufacture and which may be readily installed in conventional trailers, boats or the like which are normally dependent upon a stored supply of pressurized gas. 
      </p>
      <p>
        Typical installation areas being gas yards (Bullets), gas banks with multi cylinders in manifold, user production departments / utility areas like kitchens. Ideal sensor for use to detect the presence of a dangerous LPG leak in your service station, storage tank environment. This unit can be easily incorporated into an alarm unit, to sound an alarm or give a visual indication of the LPG concentration. The sensor has excellent sensitivity combined with a quick response time. The sensor can also sense iso-butane, propane, LNG and cigarette smoke.
      </p>

      <p class="mt-4">
        The Ambetronics Gas Detectors (GT-4000, GT-2500 and IR-5000) ranges can be used on a stand alone basis or integrated into Plant management control systems. The Sensor Transmitter Integrated Monitor (GM-1100, GM-2200, TC-800 and RK-220) ranges can be provided continuous monitoring and universal outputs 4-20mA, RS485 and relays for auto On/Off through Solenoid Valve. Our systems locate fixed sensors in the area to be monitored with a hard wire connection back to the central controller, DCS, SCADA or BMS so that you have a continuous signal from the area.
      </p>
    </div>
  </div>

  <!-- ✅ Sidebar 2 (sidebar.php include) -->
  <div class="md:col-span-1">
    <?php include 'sidebar.php'; ?>
  </div>

</div>

<?php
include 'footer.php';
?>
