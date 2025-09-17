<?php
// header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure City Review</title>
    <!-- Tailwind CSS CDN -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Slider animation */
        .slide {
            transition: opacity 1s ease-in-out;
        }
        .hidden-slide {
            opacity: 0;
            position: absolute;
            inset: 0;
        }
        .active-slide {
            opacity: 1;
            position: relative;
        }
    </style>
</head>
<body class="bg-gray-50">

<!-- Social Media Top Bar -->
<div class="w-full max-w-[1700px] mx-auto bg-gradient-to-r from-red-900 via-black to-red-900 text-white py-1 border-t border-b border-red-600">
    <div class="flex flex-wrap justify-center space-x-2 md:space-x-4 px-4">
        <!-- Facebook -->
        <a href="https://www.facebook.com/safesecuremagzine" target="_blank" 
           class="group transition-all duration-300 hover:-translate-y-0.5 m-1">
            <div class="w-8 h-8 flex items-center justify-center bg-gray-800 rounded-full group-hover:bg-blue-600 transition-all duration-300 border border-gray-700 group-hover:border-blue-400">
                <i class="fab fa-facebook-f text-gray-400 group-hover:text-white"></i>
            </div>
        </a>

        <!-- Twitter -->
        <a href="https://x.com/SafeSecuremagz" target="_blank" 
           class="group transition-all duration-300 hover:-translate-y-0.5 m-1">
            <div class="w-8 h-8 flex items-center justify-center bg-gray-800 rounded-full group-hover:bg-blue-400 transition-all duration-300 border border-gray-700 group-hover:border-blue-300">
                <i class="fab fa-twitter text-gray-400 group-hover:text-white"></i>
            </div>
        </a>

        <!-- Instagram -->
        <a href="https://www.instagram.com/safesecuremagazine/?igshid=YmMyMTA2M2Y%3D" target="_blank" 
           class="group transition-all duration-300 hover:-translate-y-0.5 m-1">
            <div class="w-8 h-8 flex items-center justify-center bg-gray-800 rounded-full group-hover:bg-gradient-to-r from-purple-600 via-pink-600 to-yellow-500 transition-all duration-300 border border-gray-700 group-hover:border-pink-400">
                <i class="fab fa-instagram text-gray-400 group-hover:text-white"></i>
            </div>
        </a>

        <!-- LinkedIn -->
        <a href="https://www.linkedin.com/in/yogita-mundhe-79247236/?originalSubdomain=in" target="_blank" 
           class="group transition-all duration-300 hover:-translate-y-0.5 m-1">
            <div class="w-8 h-8 flex items-center justify-center bg-gray-800 rounded-full group-hover:bg-blue-700 transition-all duration-300 border border-gray-700 group-hover:border-blue-400">
                <i class="fab fa-linkedin-in text-gray-400 group-hover:text-white"></i>
            </div>
        </a>

        <!-- YouTube -->
        <a href="https://www.youtube.com/channel/UC997qZ0QmPf_c1aA6dW4yNA" target="_blank" 
           class="group transition-all duration-300 hover:-translate-y-0.5 m-1">
            <div class="w-8 h-8 flex items-center justify-center bg-gray-800 rounded-full group-hover:bg-red-600 transition-all duration-300 border border-gray-700 group-hover:border-red-400">
                <i class="fab fa-youtube text-gray-400 group-hover:text-white"></i>
            </div>
        </a>
    </div>
</div>




<!-- Advertisement Banner with 2 Images -->
<div class="flex flex-wrap justify-center items-center border border-gray-300 p-6 rounded-lg gap-6">
    <img src="images/secureNews-Logo.png" alt="MSME"
         class="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain">
   
    <img src="images/Vision 1.png" alt="Azadi ka Amrit Mahotsav"
         class="h-16 sm:h-20 md:h-24 lg:h-28 w-auto object-contain">
</div>







<!-- Navigation Bar -->
<div class="max-w-[1700px] mx-auto">
  <nav class="bg-black text-gray-200 shadow-2xl">
    <div class="container mx-auto px-6 py-2">  <!-- py-4 ko py-2 kar diya -->
      <div class="flex justify-center items-center">

        <!-- Main Navigation -->
        <ul class="hidden md:flex items-center space-x-10 font-semibold tracking-wide text-lg">
          <li>
            <a href="index.php" class="relative group text-gray-300 hover:text-cyan-400 transition duration-300">
              Home
              <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-cyan-400 transition-all duration-300 group-hover:w-full"></span>
            </a>
          </li>

          <li>
            <a href="about_us.php" class="relative group text-gray-300 hover:text-cyan-400 transition duration-300">
              About Us
              <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-cyan-400 transition-all duration-300 group-hover:w-full"></span>
            </a>
          </li>

          <!-- Editorial Dropdown -->
          <li class="relative">
            <button onclick="toggleSubmenu('editorialMenu')" class="relative text-gray-300 hover:text-cyan-400 transition duration-300">
              Editorial
              <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-cyan-400 transition-all duration-300 group-hover:w-full"></span>
            </button>
            <ul id="editorialMenu" 
              class="absolute hidden bg-gradient-to-b from-gray-900 via-gray-800 to-black text-gray-200 shadow-2xl mt-2 w-56 rounded-xl overflow-hidden z-50 border border-gray-700/60">
              <li><a href="interview.php" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">Interviews</a></li>
              <li><a href="technology.php" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">Technology</a></li>
              <li><a href="knowledge.php" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">Knowledge</a></li>
              <li><a href="city_focus.php" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">City Focus</a></li>
              <li><a href="product_showcase.php" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">Products Showcase</a></li>
              <li><a href="recentnews.php" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">Recent News</a></li>
            </ul>
          </li>

          <li>
            <a href="advertisements.php" class="relative group text-gray-300 hover:text-cyan-400 transition duration-300">
              Advertisements
              <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-cyan-400 transition-all duration-300 group-hover:w-full"></span>
            </a>
          </li>

          <li>
            <a href="subscribe.php" class="relative group text-gray-300 hover:text-cyan-400 transition duration-300">
              Subscribe
              <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-cyan-400 transition-all duration-300 group-hover:w-full"></span>
            </a>
          </li>

          <li>
            <a href="e-paper.php" class="relative group text-gray-300 hover:text-cyan-400 transition duration-300">
              E-Paper
              <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-cyan-400 transition-all duration-300 group-hover:w-full"></span>
            </a>
          </li>

          <!-- E-Magazine Dropdown -->
        <!---  <li class="relative">
            <button onclick="toggleSubmenu('emagazineMenu')" class="relative text-gray-300 hover:text-cyan-400 transition duration-300">
              E-Magazine
              <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-cyan-400 transition-all duration-300 group-hover:w-full"></span>
            </button>
            <ul id="emagazineMenu" 
              class="absolute hidden bg-gradient-to-b from-gray-900 via-gray-800 to-black text-gray-200 shadow-2xl mt-2 w-56 rounded-xl overflow-hidden z-50 border border-gray-700/60">
              <li><a href="#" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">E-Magazine 2025</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">E-Magazine 2024</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">E-Magazine 2023</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">E-Magazine 2022</a></li>
            </ul>
          </li> -->

          <li>
            <a href="events.php" class="relative group text-gray-300 hover:text-cyan-400 transition duration-300">
              Events
              <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-cyan-400 transition-all duration-300 group-hover:w-full"></span>
            </a>
          </li>

          <!-- Media Dropdown -->
          <li class="relative">
            <button onclick="toggleSubmenu('mediaMenu')" class="relative text-gray-300 hover:text-cyan-400 transition duration-300">
              Media
              <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-cyan-400 transition-all duration-300 group-hover:w-full"></span>
            </button>
            <ul id="mediaMenu" 
              class="absolute hidden bg-gradient-to-b from-gray-900 via-gray-800 to-black text-gray-200 shadow-2xl mt-2 w-56 rounded-xl overflow-hidden z-50 border border-gray-700/60">
              <li><a href="gallery.php" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">Photo Gallery</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">Videos Gallery</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-cyan-400 hover:text-black font-medium transition duration-300">Demos Videos</a></li>
            </ul>
          </li>

          <li>
            <a href="contact_us.php" class="relative group text-gray-300 hover:text-cyan-400 transition duration-300">
              Contact Us
              <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-cyan-400 transition-all duration-300 group-hover:w-full"></span>
            </a>
          </li>
        </ul>

        <!-- Mobile Menu Button -->
        <div class="md:hidden">
          <button class="text-gray-200 hover:text-cyan-400 focus:outline-none">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
          </button>
        </div>

      </div>
    </div>
  </nav>
</div>

<script>
  function toggleSubmenu(id) {
    const menu = document.getElementById(id);
    menu.classList.toggle("hidden");
  }
</script>





<!-- Slider -->
<!-- Banner Slider -->
<div class="flex flex-col lg:flex-row max-w-[1500px] h-auto mt-4 mx-auto gap-2">
  <!-- Slider Images -->
  <div class="relative w-full lg:w-2/3 h-60 sm:h-72 lg:h-80 overflow-hidden">
    <div class="slide active-slide w-full h-full bg-cover bg-center" style="background-image: url('images/scr web banner 1.jpg');"></div>
    <div class="slide hidden-slide w-full h-full bg-cover bg-center" style="background-image: url('images/scr web banner 2.jpg');"></div>
    <div class="slide hidden-slide w-full h-full bg-cover bg-center" style="background-image: url('images/slider-2.jpg');"></div>
    <div class="slide hidden-slide w-full h-full bg-cover bg-center" style="background-image: url('images/slider.jpg');"></div>
  </div>

  <!-- Right Side Image -->
  <div class="w-full lg:w-1/3 h-60 sm:h-72 lg:h-80">
    <a target="_blank" href="https://online.fliphtml5.com/fjnlz/uwjy/#p=1">
      <img src="images/cover page safe palm 2024-Recovered.png" alt="Right Side Image" class="w-full h-full object-contain" />
    </a>
  </div>
</div>



<!-- ⚫ Safety Marquee -->
<div class="w-full max-w-[1700px] mx-auto mt-2">
  <b class="block text-sm bg-gray-800 text-white py-2 px-3 leading-tight">
    <marquee behavior="scroll" scrollamount="5">
      It is Better to Be Safe than to Be Sorry. Prevent Accidents by Taking all the Precautions You Can.&nbsp;
    </marquee>
  </b>
</div>


<!-- Scrolling Banner -->
<div class="w-full max-w-[1500px] mx-auto overflow-hidden mt-4 relative">
  <div class="flex w-max animate-scroll-banner space-x-8">
    <a href="https://vmhwebsolutions.com/" target="_blank">
      <img src="images/Add a heading11.jpg" alt="Banner 1" class="h-[70px] sm:h-[80px] lg:h-[90px] object-contain" />
    </a>
    <a href="https://vmhwebsolutions.com/" target="_blank">
      <img src="images/Add a heading.jpg" alt="Banner 2" class="h-[70px] sm:h-[80px] lg:h-[90px] object-contain" />
    </a>
  </div>
</div>









<script>

        
    function toggleSubmenu(id) {
        const menu = document.getElementById(id);
        const allMenus = document.querySelectorAll('ul[id$="Menu"]');
        allMenus.forEach(m => {
            if (m !== menu) m.classList.add('hidden');
        });
        menu.classList.toggle('hidden');
    }

    // Optional: Click outside to close
    document.addEventListener('click', function (event) {
        const isClickInside = event.target.closest('li');
        if (!isClickInside) {
            document.querySelectorAll('ul[id$="Menu"]').forEach(menu => menu.classList.add('hidden'));
        }
    });



    // Simple auto slider
    let slides = document.querySelectorAll('.slide');
    let current = 0;

    setInterval(() => {
        slides[current].classList.remove('active-slide');
        slides[current].classList.add('hidden-slide');

        current = (current + 1) % slides.length;

        slides[current].classList.remove('hidden-slide');
        slides[current].classList.add('active-slide');
    }, 5000); // Change slide every 5 seconds
</script>
