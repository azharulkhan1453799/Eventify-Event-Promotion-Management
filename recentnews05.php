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
        <img class="w-full h-50 object-cover" src="images/Corporate News img 5.jpg" alt="Hikvision High Rise Surveillance">

        <div class="p-6">

          <!-- Category Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-blue-600 hover:underline">Security Solutions</a>
            <span class="px-1">/</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Hikvision's Effective Security Surveillance in High Rise Buildings
          </h1>
          <h2 class="text-gray-600 mb-4">
            Provides Safety – Prevents Crime – Protects Properties
          </h2>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">

            <p>
              A high rise building is a sitting duck for the terrorists. In the aftermath of September 11, 2001 in New York and November 26, 2008 in Mumbai, authorities in high-rise buildings are beefing up their surveillance systems to prevent any untoward incident in their premises. The installation of surveillance cameras acts as an effective safeguard and deterrent to protect people and property inside and around a high rise building. Surveillance is not only about cameras but also devices that monitor the entry and exit of individuals, detect an unexpected presence using motion detectors, and identify the potential threat from fire and smoke. They all complement an effective surveillance system. The surveillance solutions must be simple in operations, non-intrusive and highly integrated.
            </p>

            <h3>Video Surveillance</h3>
            <p>
              Video surveillance is essential to protect occupant safety from virtually any threat. Designers of high rise buildings rely on an expert security surveillance company to develop systems that monitor unauthorized intrusions or provide early warning in case of fire, smoke or gas leak outbreak. During incidents that require occupant evacuation, an effective surveillance system can facilitate orderly evacuation and ensure all occupants have safely exited.
            </p>
            <p>
              A design that strategically places the right surveillance equipment or device throughout the building will provide a complete system to detect all threats inside and outside the building.
            </p>

            <h3>Objectives</h3>
            <ul class="list-disc ml-6">
              <li>To provide safety and security to the people</li>
              <li>To prevent crime</li>
              <li>To reduce the fear of crime</li>
              <li>To improve property security</li>
              <li>To safeguard women, children & senior citizens</li>
              <li>To create a safe & vibrant atmosphere</li>
            </ul>

            <h3>Areas & Solutions</h3>
            <table class="table-auto border-collapse border border-gray-300 w-full mb-4">
              <thead>
                <tr class="bg-gray-100">
                  <th class="border border-gray-300 px-3 py-2 text-left">Areas</th>
                  <th class="border border-gray-300 px-3 py-2 text-left">Solutions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="border border-gray-300 px-3 py-2">Large Area</td>
                  <td class="border border-gray-300 px-3 py-2">Hikvision HD Multi Optical Zooming PTZ Cameras</td>
                </tr>
                <tr>
                  <td class="border border-gray-300 px-3 py-2">Perimeter</td>
                  <td class="border border-gray-300 px-3 py-2">Hikvision Bullet Type IP Camera</td>
                </tr>
                <tr>
                  <td class="border border-gray-300 px-3 py-2">Vehicle Entrance /Exit</td>
                  <td class="border border-gray-300 px-3 py-2">Hikvision IP Cameras with HLC(Highlight Compensation) Technology</td>
                </tr>
                <tr>
                  <td class="border border-gray-300 px-3 py-2">Entrance</td>
                  <td class="border border-gray-300 px-3 py-2">Hikvision WDR IP Cameras</td>
                </tr>
                <tr>
                  <td class="border border-gray-300 px-3 py-2">Hallway</td>
                  <td class="border border-gray-300 px-3 py-2">Hikvision Smart IP Cameras</td>
                </tr>
                <tr>
                  <td class="border border-gray-300 px-3 py-2">Lobby</td>
                  <td class="border border-gray-300 px-3 py-2">Hikvision Fisheye + PTZ Cameras</td>
                </tr>
                <tr>
                  <td class="border border-gray-300 px-3 py-2">Access Control</td>
                  <td class="border border-gray-300 px-3 py-2">Hikvision's Integrated surveillance Solution</td>
                </tr>
                <tr>
                  <td class="border border-gray-300 px-3 py-2">Basement</td>
                  <td class="border border-gray-300 px-3 py-2">Discreet Sized Fish Eye Camera or Mini PTZ Camera</td>
                </tr>
                <tr>
                  <td class="border border-gray-300 px-3 py-2">Low Light Area</td>
                  <td class="border border-gray-300 px-3 py-2">Hikvision Dark Fighter</td>
                </tr>
                <tr>
                  <td class="border border-gray-300 px-3 py-2">Multi-location Monitoring</td>
                  <td class="border border-gray-300 px-3 py-2">Hikvision's 46'' and 55'' LED Screen</td>
                </tr>
                <tr>
                  <td class="border border-gray-300 px-3 py-2">Car Parking Area In the Basement or Around The Building</td>
                  <td class="border border-gray-300 px-3 py-2">Hikvision's HD PTZ Cameras & iDS Cameras</td>
                </tr>
                <tr>
                  <td class="border border-gray-300 px-3 py-2">No Park Zone</td>
                  <td class="border border-gray-300 px-3 py-2">Hikvision Smart IP Cameras</td>
                </tr>
              </tbody>
            </table>

            <h3>Benefits of Surveillance</h3>
            <ol class="list-decimal ml-6">
              <li>Prevents Crime – deters and catches criminals</li>
              <li>Foils Theft – helps monitor suspicious visitors</li>
              <li>Acts as Useful Evidence – recordings serve as indisputable proof</li>
              <li>Helps Law Enforcement Solve Crime – footage can be shared with authorities</li>
              <li>Keeps An Eye On Children & Elderly Persons</li>
              <li>Protects All – physically and legally</li>
              <li>Encourages Good Behavior – promotes discipline among occupants and visitors</li>
              <li>Monitors High-risk Areas – alerts personnel for fire, gas, or water leaks</li>
              <li>Increases Visitors' & Occupants' Confidence – creates a sense of safety</li>
              <li>Saves Lives & Properties – alert mechanisms protect occupants and assets</li>
            </ol>

            <h3>Video Surveillance Management</h3>
            <p>
              Hikvision's iVMS-5200 Professional Video Management Software enables security personnel in high rise buildings to manage all security subsystems such as video surveillance, lobby, access control, staircases, rooftop, car parking and license plate recognition in one platform.
            </p>

            <h3>Video Surveillance Technologies</h3>
            <p>
              Hikvision's Video surveillance in high rise buildings has evolved significantly over the years. Its Digital Video Recorders (DVRs) made significant advances in features and functions. Hikvision's cameras today have embedded processors that enable video to be compressed within the device and transmitted real-time over IP networks to Network Video Recorders (NVRs) that centrally manage video feeds from many IP cameras. DVRs and NVRs have many advantages over older analog recording technology. Streaming video can be continuously recorded and discarded in cycles of days, weeks, or months. If an incident does occur, disk indexing and time-stamping make it simple to find video from a given date and time.
            </p>

            <p>
              In short, constant surveillance is the only way to ward off threats within and around a high rise building and keep it safe and secure. Go for Hikvision's time tested and proven security solutions to protect the high rise buildings.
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
