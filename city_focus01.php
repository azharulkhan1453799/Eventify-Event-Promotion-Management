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
          City Focus Details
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
        <img class="w-full h-64 object-cover" src="images/City News img 1.jpg"" alt="Demonetisation Crime Rate Fall">

        <div class="p-6">

          <!-- Category Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-blue-600 hover:underline">News</a>
            <span class="px-1">/</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Demonetisation Triggers Happiness as Crime Rate Falls
          </h1>
          <h2 class="text-gray-600 mb-4">
            Mumbai sees a 20-25% drop in crimes post-demonetisation
          </h2>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">

            <p>
              MUMBAI: Opposition parties may have criticized Prime Minister Narendra Modi's decision on demonetisation, but security agencies are happy as the crime rate has gone down. Mumbai witnessed a 20-25% fall in crime in the last three months, compared to figures in 2015-16 in that same period.
            </p>

            <p>
              Police analysed crime post-demonetisation, taking into account figures from November 8, 2016, till January 31, 2017, and compared them with figures from November 2015-January 31, 2016. Murder cases dropped from 50 to 35, attempts to murder decreased from 47 to 39, robberies reduced from 195 to 160, and chain-snatching cases fell drastically from 213 to 53.
            </p>

            <p>
              Several youths became unemployed due to demonetisation and there was a "financial crisis," but chain-snatching cases were fewer, probably due to the greater presence of policemen on roads and increased public awareness, officials said. Crime branch officials noted that the underworld was also impacted. The anti-extortion cell reported that calls fell from 69 to 28, most from petty criminals using mentors’ names to threaten businessmen.
            </p>

            <p>
              In December 2016, extortion calls were almost zero as criminals were confused about whether to demand old Rs 500 and Rs 1,000 notes, which were banned. Similarly, the Anti-Corruption Bureau (ACB) recorded only 126 corruption cases between January-February 2017, almost 50% fewer compared to 203 offences in the same period in 2016.
            </p>

            <p>
              Pickpocketing cases also fell from 54 to 19 in 2016-17 due to cash shortages and the increase in cashless transactions. The only offence that demonetisation did not impact was rape, with 151 offences reported in 2016-17 and 147 in 2015-16 during the same period.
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
