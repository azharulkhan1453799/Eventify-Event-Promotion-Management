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
        <img class="w-full h-50 object-cover" src="images/" alt="Eye Protection at Workplace">

        <div class="p-6">
          <!-- Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-red-600 hover:underline">Safety Spotlight</a>
            <span class="px-1">/</span>
            <span>Workplace Eye Protection</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Wearing Eye Protection can Prevent 90 Percent of Work-Related Eye Injuries, Experts Suggest.
          </h1>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">
            <p>
              Every day in the India, roughly 2,000 workers experience an eye injury serious enough to require medical attention, according. Although the majority of these injuries involve small particles striking or abrading the eye, some are far more serious and result in permanent blindness. However, eye injuries are preventable if proper personal protective equipment is worn correctly and consistently.
            </p>

            <p>
              A worker's eyes can be damaged in a variety of ways. Causes of work-related eye injuries include:
            </p>

            <ul class="list-disc pl-6">
              <li>Getting particles in the eye due to grinding, sanding and hammering.</li>
              <li>Being splashed during chemical handling.</li>
              <li>Being exposed to arc flashes when welding.</li>
              <li>Working in dusty conditions.</li>
              <li>Walking through a work zone without wearing PPE.</li>
            </ul>

            <p>
              Five main types of eye protection and recommends that workers consider the hazards that are present before selecting which type to wear:
            </p>

            <ol class="list-decimal pl-6">
              <li>
                General safety glasses (including hybrid safety glasses or goggles):  
                This type of eye protection is ideal for general work that exposes workers to dust and flying particles. Ensure safety glasses feature anti-fogging capabilities and side protection. For added protection, wear safety glasses that have foam or rubber around the lenses to help keep particles out.
              </li>
              <li>
                Safety goggles: safety goggles are a good choice to help protect workers from high impacts, chemical splashes and welding light. When selecting safety goggles, look for goggles with ample airflow, little fogging and maximum splash protection.
              </li>
              <li>
                Face shields: Face shields help protect workers from high-impact, chemical and blood borne hazards. Select face shields that are tinted or have a metal coating for heat protection. Be aware that you should still wear safety glasses or goggles underneath a face shield, as the curve of it can direct chemicals and particles into the eyes.
              </li>
              <li>
                Full-face piece respirators: This is the best form of eye protection from smoke, dust and chemical. However, note that these types of respirators do not seal completely over regular or safety glasses. If you need to wear a full-face piece respirator and glasses, ensure you obtain prescription inserts that are compatible with a respirator and approved for use with your specific respirator.
              </li>
              <li>
                Welding eye protection (including helmets, goggles, face shields and respirators): Welding can expose workers to light that can seriously burn the eyes. Workers should always wear safety goggles or glasses underneath welding helmets or face shields for additional protection. Ensure workers near welding operations wear appropriate eye protection as well.
              </li>
            </ol>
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
