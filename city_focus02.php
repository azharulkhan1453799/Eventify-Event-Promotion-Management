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
        <img class="w-full h-50 object-cover" src="images/City News img 2.jpg"" alt="Fire Service Week Mumbai">

        <div class="p-6">

          <!-- Category Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-blue-600 hover:underline">Events</a>
            <span class="px-1">/</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Fire Service Week (FSW)
          </h1>
          <h2 class="text-gray-600 mb-4">
            Mumbai Fire Brigade Celebrates FSW with Bollywood Star Randeep Hooda
          </h2>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">
            <p>
              The Fire Service Week (FSW) is observed nation-wide under the guidance of the Fire Adviser, Ministry of Home Affairs, Govt. of India during April 14 - 20. This is in remembrance of the lives lost in the devastating fire and subsequent explosions on 14th April, 1944 at the Victoria Dock in the Bombay Port, and also to promote fire prevention across all industries.
            </p>

            <p>
              The National Safety Council (NSC) has been promoting the FSW Campaign since 1999 to propagate fire safety awareness among employees, their families, and the general public.
            </p>

            <p>
              For the first time in 127 years, the Mumbai Fire Brigade appointed a Bollywood star as their brand ambassador — Randeep Hooda. The actor participated in a campaign with fire brigade personnel, discussing fire safety tips and the risks faced by firefighters. Hooda admitted that wearing the uniform was an honor, but challenging in Mumbai's heat.
            </p>

            <p>
              The fire brigade also revamped vintage fire trucks, including one destroyed in the 1944 bomb blast. Randeep Hooda shot a video at Colaba's defunct Mukesh Mill portraying a firefighter rescuing a seven-year-old girl trapped in flames. Hooda will feature as the brand ambassador for events during the Fire Safety Week in Mumbai.
            </p>

            <p>
              Events during the FSW include fire drills at command centres in Vikhroli, Byculla, Wadala, and Mankhurd, along with rallies and lectures about fire services. Chief Fire Officer P. Rahangdale said, "The actor very readily agreed to shoot visuals and videos, which will be used during various events to encourage more people to join our volunteer service. Citizens are trained for one day in basic firefighting and use of fire equipment like extinguishers."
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
