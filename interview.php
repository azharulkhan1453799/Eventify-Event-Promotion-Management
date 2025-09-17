<!DOCTYPE html>
<html lang="en">

<head>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<?php include 'header.php'; ?>
<!-- Breadcrumb Start -->
 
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
          Interview
        </li>
      </ol>
    </nav>
  </div>
</div>


<div class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 md:grid-cols-3 gap-6">
  
  <!-- Articles Section -->
  <div class="md:col-span-2">
    <div class="flex items-center justify-between bg-gray-100 py-2 px-4 mb-4 rounded">
      <h3 class="text-lg font-bold">INTERVIEWS</h3>
    </div>

    <!-- Article Card 1 -->
   <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <!-- Article Card 1 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/" alt="revolutionizing plastic" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/gmeq/#p=28" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="interview01.php" class="block text-lg font-semibold blue">
        Hikvision's 'Make in India' Roadmap will Serve the Indian Market with Best-in-Class Products and Solutions: Ashish P. Dhakan
      </a>
      <!-- Read More -->
      <a href="interview01.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Article Card 2 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="images/BHANU PRATAP SINGH.jpg" alt="plastic sealing" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/dgcy/#p=24" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="interview02.php" class="block text-lg font-semibold blue">THE CCTV LEADER - COREPRIX</a>
      <!-- Read More -->
      <a href="interview02.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Article Card 3 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="img/artical/understanding the science.jpg" alt="cementitious science" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/dgcy/#p=14" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="interview03.php" class="block text-lg font-semibold blue">ZKTeco India - Driving Excellence in manufacturing Biometric products and Electronic Security Solutions</a>
      <!-- Read More -->
      <a href="interview03.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Article Card 4 -->
  <div class="relative bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
    <img src="img/artical/the protective.jpg" alt="fire retardant coating" class="w-full h-50 object-cover">
    <div class="p-4 bg-gray-50">
      <div class="text-sm mb-2">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/dgcy/#p=10" class="text-gray-600 hover:underline"></a>
      </div>
      <a href="interview04.php" class="block text-lg font-semibold blue">Hikvision India Stands Committed to Make-in-India 2.0, Offers Cutting-edge AIoT Technology and Bespoke Vertical Solutions</a>
      <!-- Read More -->
      <a href="interview04.php" class="inline-block mt-3 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>
</div>

<!-- Small Horizontal Article -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

  <!-- Card 1 -->
  <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview05.php" class="text-sm font-semibold blue">
        Career in Security and Surveillance Industry
      </a>
      <a href="interview05.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Card 2 -->
  <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview06.php" class="text-sm font-semibold blue">
        CP PLUS, Made-in-Bharat, Celebrates the Potential of the Growing India
      </a>
      <a href="interview06.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

  <!-- Card 3 -->
  <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="images/BHANU PRATAP SINGH.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview07.php" class="text-sm font-semibold blue">THE CCTV LEADER - COREPRIX</a>
      <a href="interview07.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>

<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview08.php" class="text-sm font-semibold blue">THikvision India Stands Committed to Make-in-India 2.0, Offers Cutting-edge AIoT Technology and Bespoke Vertical Solutions</a>
      <a href="interview08.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="images/Parthesh Dhaggal.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview09.php" class="text-sm font-semibold blue">ENCEPLON –RULER OF REMOTE MONITORING HEALTH SERVICE</a>
      <a href="interview09.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview10.php" class="text-sm font-semibold blue">Jiten Mahapatra, Vice President ZKTeco India</a>
      <a href="interview10.php.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview11.php" class="text-sm font-semibold blue">Betting Big on AI, Robotics, Machine Vision and IoT 'Make-in-India' 2.0 is Driving a Significant Growth and Innovation</a>
      <a href="interview11.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="ainterview12.php" class="text-sm font-semibold blue">Prama Hikvision's Mission Make in India 2.0:</a>
      <a href="interview012.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>



<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview13.php" class="text-sm font-semibold blue">Zicom back on track with another pioneering biz model - 3.0</a>
      <a href="interview13.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>



<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview14.php" class="text-sm font-semibold blue">An Exclusive Interview with Haresh Radhakrishnani Director of MRE</a>
      <a href="interview14.php.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


<div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview15.php" class="text-sm font-semibold blue"> An Exclusive Interview of Rahul Mutha Managing Director Isha Enterprises (Pune)</a>
      <a href="interview15.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>



  <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview16.php" class="text-sm font-semibold blue">An Exclusive Interview of Managing Director Ganesh Jivani Matrix Comsec Pvt. Ltd.</a>
      <a href="interview16.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>



 <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview17.php" class="text-sm font-semibold blue">Interview with P Sengupta, CEO, EMTAC Laboratories Pvt. Ltd.</a>
      <a href="interview17.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>





   <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview18.php" class="text-sm font-semibold blue">Hikvision Will Continue To Lead</a>
      <a href="interview18.php.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>




     <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview19.php" class="text-sm font-semibold blue">An Exclusive Interview of T. P. Singh Sales Director - India, Middle East, CIS, Turkey, SS Africa. Flir Systems India Pvt. Ltd.</a>
      <a href="interview19.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


        <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview20.php" class="text-sm font-semibold blue">An Exclusive Interview of Rahul Mutha Managing Director Isha Enterprises (Pune)</a>
      <a href="interview20.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


   <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview21.php" class="text-sm font-semibold blue">An Exclusive Interview of Rahul Mutha Managing Director Isha Enterprises (Pune)</a>
      <a href="interview21.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>



   <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview22.php" class="text-sm font-semibold blue">An Exclusive Interview of Rahul Mutha Managing Director Isha Enterprises (Pune)</a>
      <a href="interview22.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>





     <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview23.php" class="text-sm font-semibold blue">An Exclusive Interview of Rahul Mutha Managing Director Isha Enterprises (Pune)</a>
      <a href="interview23.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


     <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview24.php" class="text-sm font-semibold blue">An Exclusive Interview of Rahul Mutha Managing Director Isha Enterprises (Pune)</a>
      <a href="interview24.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>



     <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview25.php" class="text-sm font-semibold blue">An Exclusive Interview of Rahul Mutha Managing Director Isha Enterprises (Pune)</a>
      <a href="interview25.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>




     <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview26.php" class="text-sm font-semibold blue">An Exclusive Interview of Rahul Mutha Managing Director Isha Enterprises (Pune)</a>
      <a href="interview26.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>





     <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview27.php" class="text-sm font-semibold blue">An Exclusive Interview of Rahul Mutha Managing Director Isha Enterprises (Pune)</a>
      <a href="interview27.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>




     <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview28.php" class="text-sm font-semibold blue">An Exclusive Interview of Rahul Mutha Managing Director Isha Enterprises (Pune)</a>
      <a href="interview28.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>



     <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview29.php" class="text-sm font-semibold blue">An Exclusive Interview of Rahul Mutha Managing Director Isha Enterprises (Pune)</a>
      <a href="interview29.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>


     <div class="flex items-center bg-white shadow rounded-lg overflow-hidden hover:shadow-lg">
    <a href="#">
      <img src="img/artical/fire walls vs.jpg" class="w-32 h-24 object-cover" alt="fire walls vs fire barrier">
    </a>
    <div class="flex-1 p-3">
      <div class="text-xs text-gray-500 mb-1">
        <a href="#" class="text-dark gray-600 hover:underline">Interviews</a>
        <span class="px-1">/</span>
        <a href="https://online.fliphtml5.com/fjnlz/rxmk/#p=20" class="hover:underline"></a>
      </div>
      <a href="interview30.php" class="text-sm font-semibold blue">An Exclusive Interview of Rahul Mutha Managing Director Isha Enterprises (Pune)</a>
      <a href="interview30.php" class="inline-block mt-2 text-dark gray-600 font-medium hover:text-dark gray-800">Read More →</a>
    </div>
  </div>




  <!-- Aise hi baaki cards yahin grid ke andar add kar do -->
</div>


  </div>

  <!-- Sidebar Section -->
  <div class="md:col-span-1">
    <?php include 'sidebar.php'; ?>
  </div>

</div>




<?php include 'footer.php'; ?>
</body>

</html>
