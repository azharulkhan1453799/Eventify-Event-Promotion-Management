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
        <img class="w-full h-50 object-cover" src="images/Rozetatech.jpg" alt="Hikvision AX Hybrid Alarm Security Control Panel">

        <div class="p-6">
          <!-- Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-red-600 hover:underline">Product Spotlight</a>
            <span class="px-1">/</span>
            <span>Hikvision AX Hybrid Panel</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Hikvision Introduces New Series of AX Hybrid Alarm Security Control Panel
          </h1>
          <h2 class="text-gray-600 mb-4">
            Advanced intrusion alarm solution for SMEs with wired & wireless expansion, multi-path communication, and smart video verification
          </h2>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">
            <p>
              Hikvision has introduced its new <strong>AX Hybrid Security Control Panel (DS-PHA series)</strong> in India. 
              Designed to support both wired and wireless alarm inputs and outputs, the system provides robust and flexible intrusion protection. 
              It is a best-in-class solution particularly suited for <strong>SME (Small & Medium Enterprises)</strong> across markets, stores, houses, factories, warehouses, and offices.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Key Communication Features</h3>
            <p>
              The AX Hybrid series supports multiple communication methods including <strong>Wi-Fi, LAN, GPRS, and 3G/4G</strong>. 
              It also complies with protocols such as <strong>ISAPI, Ehome 5.0, and SIA DC09</strong>, ensuring seamless integration with monitoring centers.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6">Panel Capabilities</h3>
            <ul class="list-disc pl-6">
              <li><strong>Dual path communication</strong> of alarm events and system signals over LAN, PSTN, Wi-Fi & GPRS.</li>
              <li><strong>4/8 onboard wired zones</strong>, expandable up to <strong>20/64 wired zones</strong>.</li>
              <li><strong>Camera integration</strong> for real-time monitoring and verification.</li>
              <li><strong>Video verification</strong> with pre-alarm (5s) and post-alarm (2s) recording via mobile app.</li>
              <li>Uploads alarm events directly to an alarm receiving center.</li>
              <li>Sends push notifications via messages and email.</li>
              <li><strong>AES-128-bit encryption</strong> ensures data security.</li>
              <li>Supports <strong>RS-485 input/output expanders</strong> for greater scalability.</li>
              <li>Backup with lithium battery for reliable operation during power failures.</li>
            </ul>

            <div class="bg-gray-50 border rounded-lg p-5 mt-4">
              <h4 class="text-lg font-semibold text-gray-900">Best suited for SMEs</h4>
              <p>
                With its hybrid flexibility, multi-path communication, and built-in video verification, 
                the AX Hybrid Control Panel is a powerful intrusion alarm solution tailored to the specific needs of small and medium businesses.
              </p>
            </div>

            <p class="mt-6 font-semibold text-gray-900">
              For more information, visit: <a href="https://www.hikvisionindia.com" class="text-red-600 hover:underline">www.hikvisionindia.com</a>
            </p>
          </div>
        </div>
      </div>
      <!-- News Detail End -->

      <!-- Rozetatech Article Start -->
      <div class="p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Rozetatech: Touchstone of Advanced Technologies</h2>
        <p>
          Rozetatech is an established Korean original equipment manufacturer, focussing on developing solutions in the future technologies arena that addresses critical issues on implementation and user experience of vertical industries. 
          Our Wireless IoT Fire Detection offering uses advanced digital sensors and sends real-time information to mobile phones and to emergency response authorities. Rozetatech IoT Smart Fire Alarm System has been designated as "Excellent Product" in accordance with the Government Procurement Act, Korea.
        </p>
        <p class="mt-4">
          Rozetatech is a globally renowned provider of edge Internet of Things (IoT) fire detection solution that uses advanced digital sensors and sends real time information through mobile phones to the concerned safety and emergency services. 
          The company provides an intelligent fire detector with a technology that notifies the occurrence of fire by itself and operates firefighting equipment such as sprinklers, providing their clients with IoT based fire detectors. 
          Adapting with the emerging trends, Rozetatech Fire Protection solution offerings are now blended to work with Digital Twin and Metaverse technologies seamlessly.
        </p>
        <p class="mt-4 font-semibold text-red-700">
          IoT Fire detection system will save you and your family’s life!
        </p>
        <p class="mt-4">
          The most common disasters in modern life are fire, building collapses, and car accidents. Especially, the effect of the fire occurred in a building is the most deadliest one.
          If there was a system that could respond early, it would have been able to respond in early stage of the fire event. 
          Just five minutes after a fire occurs, the fire becomes worse and worse. The five minutes, before the fire becomes serious is called “The 5 minutes of Golden time".
        </p>
        <p class="mt-4">
          It is easy to extinguish the fire and escape to safe places within the Golden time.
          That's why we are introducing our new fire systems to new apartments and villas, buildings, detached houses, street halls also traditional markets.
        </p>
        <p class="mt-4 font-semibold">
          Would you think that you are safe from fire?<br>
          Would you leave your life, lovely family, and precious properties to the minimum legal standards?
        </p>
        <p class="mt-4">
          Within the golden time, fires, collapses and accidents can be prevented before getting serious and the Golden time will protect you and your family from disaster. 
          From now on, our “Smartcol IoT System" will take care of it.
        </p>
        <h3 class="text-xl font-semibold text-gray-900 mt-6">Advantages :</h3>
        <ul class="list-disc pl-6">
          <li>Easy to install</li>
          <li>Long range of RF transmission</li>
          <li>Prevent interference of RF signal</li>
          <li>Real time data transmit to IoT server</li>
          <li>Transmitting data of the fire and alert message to fire station</li>
          <li>Displaying address of the fire point</li>
        </ul>
        <p class="mt-6 font-semibold text-gray-900">
          For more information visit: <a href="http://www.rozetatech.co.kr" class="text-red-600 hover:underline">www.rozetatech.co.kr</a>
        </p>
      </div>
      <!-- Rozetatech Article End -->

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
