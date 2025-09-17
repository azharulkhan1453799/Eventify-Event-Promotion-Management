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
        <img class="w-full h-50 object-cover" src="images/Hikvision.jpg" alt="Hikvision ColorVu Cameras: 24x7 Colourful Imaging">

        <div class="p-6">
          <!-- Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-red-600 hover:underline">Product Spotlight</a>
            <span class="px-1">/</span>
            <span>Hikvision ColorVu</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Hikvision ColorVu Cameras: 24x7 Colourful Imaging
          </h1>
          <h2 class="text-gray-600 mb-4">
            Cutting-edge low-light imaging with advanced lenses, high-sensitivity sensors and warm supplemental lighting
          </h2>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">
            <p>
              Hikvision ColorVu cameras deliver continuous, full-colour imaging even in ultra-low light conditions. Their powerful ability to capture details in low lighting
              stems from two hardware breakthroughs: advanced large-aperture lenses and high-sensitivity sensors — plus intelligently designed supplemental lighting.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">How ColorVu achieves colourful 24x7 imaging</h3>
            <p>
              Unlike conventional CCTV optics, ColorVu lenses use a super-aperture (up to <strong>ƒ/1.0</strong>) that lets in substantially more light. Combined with Hikvision’s advanced sensor architecture,
              ColorVu cameras collect and use light much more efficiently — producing bright, colourful images even where ordinary cameras would show only monochrome noise.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Key Features</h3>
            <ul class="list-disc pl-6">
              <li><strong>Large aperture:</strong> With an aperture of ƒ/1.0, ColorVu captures roughly four times more light than conventional cameras, yielding brighter images.</li>
              <li><strong>Advanced sensor:</strong> New sensor designs increase light-utilization efficiency, improving photovoltaic conversion and low-light responsiveness.</li>
              <li><strong>Supplemental light:</strong> Soft white LEDs provide warm, low-glare illumination so cameras can capture colour in total darkness while also providing deterrence and gentle walkway lighting.</li>
            </ul>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Optical improvements</h3>
            <p>
              ColorVu lenses include Broad-Band Anti-Reflection (BBAR) coatings and Extra-Low Dispersion (ED) optical glass to reduce flare and preserve image sharpness and colour saturation. These optical measures prevent loss of critical details that can be masked by glare or flare.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Imaging & ISP enhancements</h3>
            <p>
              ColorVu sensors use a new light-collection structure that significantly improves light utilization. Together with a self-adapting <strong>3D DNR</strong> algorithm in the ISP, ColorVu cameras deliver sharp, low-noise, high-quality colour images down to very low lux levels.
            </p>

            <div class="bg-gray-50 border rounded-lg p-5 mt-4">
              <h4 class="text-lg font-semibold text-gray-900">Designed for extreme low-light conditions</h4>
              <p>
                When external illumination is minimal (starlight, distant street lights, or complete darkness), ColorVu’s warm supplemental light guarantees colourful imaging while avoiding harsh discoloration. The lighting is environmentally friendly and softly illuminates the scene for accurate colour reproduction.
              </p>
            </div>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Why colour matters in surveillance</h3>
            <p>
              Colour information can be decisive in investigations and situational awareness. For example, when license plate data is missing or obscured, vehicle characteristics — especially colour — help identify suspects. ColorVu cameras retain that critical colour detail even in the darkest scenarios.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Application scenarios</h3>
            <p>
              ColorVu excels in use cases where colour adds operational value: public spaces with little or no lighting, industrial parks, traffic intersections at night, residential perimeters, retail exteriors, and anywhere detailed chromatic information is required 24/7.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Product families</h3>
            <p>
              Hikvision ColorVu technology is integrated across product lines, including the <strong>Turbo HD 5.0</strong> and <strong>Easy IP 4.0</strong> series, bringing full-colour low-light performance to both analog-over-coax and IP solutions.
            </p>

            <p class="mt-6 font-semibold text-gray-900">
              Hikvision ColorVu delivers bright, trustworthy colour imaging round the clock — turning dark scenes into actionable, colour-rich video.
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
