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
        <img class="w-full h-50 object-cover" src="images/" alt="Godrej Secure 4.0">

        <div class="p-6">
          <!-- Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-red-600 hover:underline">Product Spotlight</a>
            <span class="px-1">/</span>
            <span>Godrej Secure 4.0</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Godrej Secure 4.0: Illuminating the Future of Security
          </h1>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">
            <p>
              In an era defined by rapid technological advancements and evolving security threats, it is imperative for us to stay ahead of the curve. With this vision in mind, Godrej Security Solutions proudly presents Secure 4.0 – a testament to our unwavering commitment to innovation in the realm of security.
            </p>

            <p>
              Secure 4.0 embodies our relentless pursuit of excellence, showcasing the cutting-edge advancements that are shaping the future of security solutions. It serves as a platform to educate and empower consumers across diverse segments and industries, urging them to embrace the pinnacle of security measures.
            </p>

            <p>
              At the heart of Secure 4.0 lies our dedication to enhancing user awareness and fostering a culture of proactive security. As threats and burglaries continue to evolve, it becomes imperative for us to upgrade our security offerings with time. Through Secure 4.0, we aim to equip our customers with the knowledge and tools they need to safeguard their homes and institutions effectively.
            </p>

            <p>
              Our latest range of offerings underscores our commitment to delivering effective solutions that cater to the changing security requirements of our customers. From Home Lockers to Solar Powered Cameras, from Anti-Intrusion Fogging Devices like Smartfog to Gold Testing Machines, and Wi-Fi-enabled home cameras, our diverse portfolio ensures that we have solutions tailored to meet every need.
            </p>

            <p>
              In the words of Mr. Pushkar Gokhale Executive Vice President & Business Head Godrej Security Solutions , "Our journey at Godrej Security Solutions is marked by our commitment to innovation and the delivery of effective solutions that align with our customers' changing security requirements." The launch of our new range of products represents a significant leap forward in security solutions, bolstering the protection and peace of mind of both institutions and homes.
            </p>

            <p>
              As consumers prioritize upgrades in fashion, travel, and technology, we urge them to prioritize their home security as well. Our latest innovations in the home locker category offer enhanced security, complementing the modern aesthetics and lifestyle choices of our discerning consumers.
            </p>

            <p>
              With Secure 4.0, we've only just begun. We remain committed to persistently innovating with cutting-edge technologies to redefine the landscape of home security. Together, let's make security a priority and secure your happiness with Godrej.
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
