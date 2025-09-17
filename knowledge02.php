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
       Knowledges Details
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
        <img class="w-full h-50 object-cover" src="images/Knowledge News img 2.jpg" alt="Smart Cities in India">

        <div class="p-6">

          <!-- Category Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-blue-600 hover:underline">Knowledge</a>
            <span class="px-1">/</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Smart Cities in India: Knowledge and Insights
          </h1>
          <h2 class="text-gray-600 mb-4">
            How urban regions are transforming with technology, sustainability, and governance
          </h2>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">

            <h3 class="text-xl font-semibold text-gray-900 mt-6">What is a Smart City?</h3>
            <p>
              A 'smart city' is an urban region that is highly advanced in infrastructure, sustainable real estate, communications, and market viability. Information technology serves as the principal infrastructure for delivering essential services. These cities leverage platforms like automated sensor networks and data centers to make economic development rational, incremental, and sustainable.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Origins of the Concept</h3>
            <p>
              The idea of smart cities emerged during the global economic crisis of 2008. IBM’s Smarter Planet initiative introduced the 'smarter cities' concept, inspiring nations worldwide, including South Korea, UAE, and China, to invest heavily in research and development. Today, Indian planners can learn from examples in Vienna, Aarhus, Amsterdam, Cairo, Málaga, Malta, Songdo near Seoul, and Verona.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Smart Cities in India</h3>
            <p>
              Cities currently proposed or under development include Kochi (Kerala), Ahmedabad (Gujarat), Aurangabad (Maharashtra), Manesar (Delhi NCR), Khushkera (Rajasthan), Krishnapatnam (Andhra Pradesh), Ponneri (Tamil Nadu), and Tumkur (Karnataka). Many will feature special investment regions with favorable regulations and tax incentives to attract foreign investment, as much funding is expected from private developers and overseas sources.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Challenges in Implementation</h3>
            <p>
              Smart city success depends on active participation by residents, entrepreneurs, and visitors in energy saving and technology adoption. While technology can improve sustainability in residential, commercial, and public spaces, much energy consumption relies on user behavior. Additionally, building these cities may take 20–30 years to fully realize.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Core Infrastructure Components</h3>
            <ul class="list-disc pl-6 mb-6">
              <li>Adequate water supply</li>
              <li>Assured electricity supply</li>
              <li>Sanitation, including solid waste management</li>
              <li>Efficient urban mobility and public transport</li>
              <li>Affordable housing, especially for the poor</li>
              <li>Robust IT connectivity and digitalization</li>
              <li>Good governance, e-Governance, and citizen participation</li>
              <li>Sustainable environment</li>
              <li>Safety and security of citizens, particularly women, children, and the elderly</li>
              <li>Health and education services</li>
            </ul>

            <p>
              Smart cities aim to provide economic, social, and environmental benefits to citizens, businesses, governments, and the broader ecosystem by integrating advanced infrastructure with sustainable development.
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
