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

      <!-- News Detail Start -->
      <div class="relative">
        <img class="w-full h-50 object-cover" src="images/Corporate News img 2.jpg" alt="Hikvision Secutech India 2016">

        <div class="p-6">

          <!-- Category Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-blue-600 hover:underline">Events</a>
            <span class="px-1">/</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Hikvision to Participate in 'Secutech India 2016' in a Big Way
          </h1>
          <h2 class="text-gray-600 mb-4">
            April-May 2016 – To Launch Ultra Modern Security Solutions
          </h2>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">

            <p><strong>Key Highlights:</strong></p>
            <ul class="list-disc ml-6">
              <li>To Showcase Latest Cutting-edge Security Solutions Across Different Segments.</li>
              <li>To Conduct Security Training Sessions & Award Fabulous Prizes To Quiz Winners.</li>
              <li>To Attract Record Footfall.</li>
            </ul>

            <p><strong>Location:</strong> Mumbai</p>

            <p>
              Encouraged by the continued success it has been registering from earlier presences, Hikvision, the global leader in innovative video surveillance products and solutions, announces today that it will participate in Secutech India 2016 in a big way. The company has taken up a huge pavilion to showcase its wide range of products, technologies, solutions and services. There will also be a live demo by Hikvision's technical team to visitors and prospective customers on the operations and utility of its products.
            </p>

            <p>
              Talking to mediapersons, Mr. Ashish Dhakan, MD & CEO, Pramahikvision (India) Pvt. Ltd. said: 
              <em>“Secutech India always gives us a plenty of opportunities to look into the future by sharing insights into the trends that are going to emerge. It will be a show of all shows for the security industry in the country. We are proud to participate for the fifth consecutive year as the exhibition provides us an ideal platform both to launch new products and demonstrate our popular products to a large audience. I anticipate a record footfall this time.”</em>
            </p>

            <p>
              Hikvision will be showcasing a wide range of cutting-edge security products and solutions in banking, home, mobile and enterprise segments. New product launch, live demos, dealers' meet, security quiz program and lucky draws are also on the cards at this exciting event.
            </p>

            <p><strong>Training Sessions:</strong> Each day there will be training sessions on security. At the end of the day questions related to security products, solutions, brands, technologies and services will be posed to the participants. Those who score maximum points will be adjudged as the winner and awarded a fabulous prize. There are also runners up for the second and third position who will also be suitably rewarded.</p>

            <p>
              The three-day mega exhibition will be inaugurated by Hon Governor of Maharashtra Mr. Vidyasagar Rao on Thursday, April 2016 at the Bombay Convention and Exhibition Centre, Goregaon, Mumbai. It will bring together over 125 exhibitors from more than 15 countries under a fair space of more than 10,000 sq. meters. It will be jointly organised by Messe Frankfurt New Era Business Media Ltd and with support from the Government of Maharashtra and various leading industry organizations. It is expected to attract 50,000 visitors. Captains of industry, security and intelligence professionals, government officials, manufacturers, suppliers, decision makers and policy influencers will be present at the three-day exhibition.
            </p>

            <p><strong>Secutech India 2016:</strong></p>

            <p>
              The Secutech India is an offshoot of the Intersec in Frankfurt, Germany and has developed in India as one of the leading trade fairs for electronic security, home security and fire protection industries. The largest of its kind, Secutech India opens up access to the Indian security market for the exhibiting companies. International exhibitors present the latest technologies, equipment and services in the areas of personal protection, public safety and fire and building safety at this fair.
            </p>

            <p>
              It provides a complete range of solutions for smart cities, real estates, infrastructure developments, retail, property management and homeland security. In addition, the Secutech India offers a number of interesting seminars and events where industry experts provide among others new ideas in relation to corporate security and management. There also exists the opportunity to exchange ideas and to attend discussions. The Secutech India is accompanied by the conference SISSC - India Secutech Safety & Sec.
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
