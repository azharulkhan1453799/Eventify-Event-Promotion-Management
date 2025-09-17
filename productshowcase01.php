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
          Products Showcase Details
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
        <img class="w-full h-50 object-cover" src="images/All Round Solution.jpg" alt="ZKTeco India Technology Leadership">

        <div class="p-6">

          <!-- Category Breadcrumb -->
          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-blue-600 hover:underline">Biometrics & Security</a>
            <span class="px-1">/</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Technology Leadership in Biometrics & Electronic Security Industry
          </h1>

          <!-- Article Content -->
          <div class="prose max-w-none text-gray-800">

            <p>
              Keeping children safe online presents a real challenge for parents today. Whether you're worried about what they might see on YouTube or who they might speak to on Facebook, we have the best tips for security settings as well as ground rules that can help you protect kids from the nasty side of the internet.
            </p>

            <p>
              ZKTeco India has been the leading manufacturer of wide range of Biometric Products and Electronic Security Solutions including Mask & Temperature Detection Devices, Time Attendance, Access Control, Entrance Control, Smart Parking, Security Inspection, Smart Locks, IoT-Smart Home Automation to name a few. It has been a well-recognized enterprise with an excellent track record for the best customer satisfaction with 13 Branch Offices across India alongside a Global R&D Centre, International Technical Centre as well as an ultra-modern Manufacturing Facility, all of which located in the Silicon Valley of India – Bengaluru. In addition to these, it also contains Multiple RMA Centres and an extensive sales channel system with strong Logistic Network.
            </p>

            <p>
              Over the past decade, the organization has gone through several milestones and has developed some of the world's leading breakthrough technologies in the biometric and security segments. ZKTeco's firm belief in indigenous manufacturing is reflected in its continuous support towards the 'Make in India' mission via its state-of-the-art production facility thereby contributing to the local content development. This framework could potentially enhance the manufacturing sector of the country in Biometric and Security Solutions Segments.
            </p>

            <p>
              The R&D Centre represents a full-fledged design centre for developing advanced solutions employing cutting-edge technologies such as AIoT and Cloud Computing and serves as a technology hub for driving engineering and innovation underlining various industry-related trends to approach in parallel with the rapidly growing Indian economy while also focusing on new and emerging technologies.
            </p>

            <p>
              Given the unique blend of intellectual design and modernization with its state-of-the-art facilities, it offers tremendous opportunities for remarkable research outputs as well as revolutionary software solutions with skilled engineers and technology prowess as its core competency.
            </p>

            <p>
              For instance, Intelligent Time Cloud-Based Attendance Software, Cloud Visitor, Cloud Access, easy TimePro Web-Based Time Attendance Software, and ZKBioSecurity – All in One Biometric Security Solution, etc. Their products and solutions are based on system progressiveness and technology integration offering numerous advantages over conventional systems. In this way, they are advancing towards the next stage of growth-oriented development.
            </p>

            <p>
              The organization also has both national and international recognitions and certifications. It has achieved this through perseverance, excellence, and quality of its products and solutions representing the upper end of technology spectrum forefronting the industry with an array of new capabilities and stunning features. In addition, they focus on various sectors ranging from Finance, Education, Corporate, Government, Manufacturing, Healthcare, Hospitality, etc., and to meet the requirements of these different verticals, ZKTeco has extensively diversified its products with multitude of options, specialized functions, and specifications.
            </p>

            <p>
              Today, ZKTeco demonstrates technology leadership driving performance to the new levels in science and technology as a world-leading solution provider in the fields of Multi-Biometrics and Smart Security Management.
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
