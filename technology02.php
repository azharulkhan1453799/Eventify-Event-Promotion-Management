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
        <img class="w-full h-50 object-cover" src="images/Monitor & Control CO NO2.jpg" alt="Monitor & Control CO/NO2 in Underground Parking Area">

        <div class="p-6">
          <!-- Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-red-600 hover:underline">Application Note</a>
            <span class="px-1">/</span>
            <span>Gas Detection</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Monitor &amp; Control CO/NO<sub>2</sub> in Underground Parking Area
          </h1>
          <h2 class="text-gray-600 mb-4">
            – Ambetronics Engineers Pvt. Ltd.
          </h2>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">
            <p>
              Owing to modernization and increased population, underground parking areas have become an integral part of large facilities. However, these parking lots can accumulate poisonous gases like Carbon Monoxide (CO) and oxides of Nitrogen (NO/NO<sub>2</sub>). Unchecked gases and improper ventilation may lead to hazardous, even life-threatening, conditions.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">What’s the usual solution?</h3>
            <p>
              <strong>Ventilation fans.</strong> Both underground and surface car parks are often equipped with large exhaust fans that run continuously to ventilate hazardous gases. But running high-power fans 24/7 is costly and energy-inefficient.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Ambetronics – A Smarter, Demand-Based Approach</h3>
            <p>
              Ambetronics Engineers Pvt. Ltd. offers high-quality, precise <strong>Gas Detectors</strong> and <strong>Gas Monitors</strong> to track Carbon Monoxide (CO), Nitrogen Dioxide (NO<sub>2</sub>) and CNG gas levels. These detectors integrate with exhaust fans so that when gas concentration exceeds safe limits, the system triggers ventilation automatically—reducing energy use while maintaining safety.
            </p>

            <div class="bg-gray-50 border rounded-lg p-5">
              <h4 class="text-lg font-semibold text-gray-900">Detection Ranges &amp; Resolution</h4>
              <ul class="list-disc pl-6 mt-2">
                <li><strong>Carbon Monoxide (CO):</strong> 0–1000 PPM <em>or</em> 0–500 PPM (resolution: 1 PPM)</li>
                <li><strong>Nitrogen Dioxide (NO<sub>2</sub>):</strong> 0–20 PPM (resolution: 0.01 PPM)</li>
              </ul>
            </div>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Detector Placement Guidelines</h3>
            <p>
              The distance between the detector and potential gas sources is crucial. For optimal accuracy, polluted air must physically contact the sensors. Ambetronics Gas Detectors are installed at a height of <strong>3–5 feet</strong> from the floor.
            </p>
            <p>
              A single detector can cover up to <strong>75 sq. m.</strong>, based on a <strong>5-meter radius</strong> of operation (site conditions may vary).
            </p>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-5">
              <h4 class="text-lg font-semibold text-gray-900">Why Demand-Controlled Ventilation?</h4>
              <ul class="list-disc pl-6 mt-2">
                <li>Reduces energy costs by running fans only when required</li>
                <li>Maintains air quality within safe limits</li>
                <li>Improves equipment life with fewer continuous-run hours</li>
              </ul>
            </div>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Driven by R&amp;D</h3>
            <p>
              Understanding our customers’ needs inspires us to pursue R&amp;D and deliver innovative products that enhance human and industrial safety.
            </p>

            <div class="mt-8 border-t pt-6">
              <p class="font-semibold">Ashish Shah</p>
              <p class="text-gray-600">Managing Director, Ambetronics Engineers Pvt. Ltd.</p>
            </div>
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
