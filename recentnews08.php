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
        <img class="w-full h-50 object-cover" src="images/Knowledge News img 3.jpg" alt="Sachin Tendulkar Launching Safety Initiatives">

        <div class="p-6">

          <div class="text-sm text-gray-500 mb-3">
            <a href="#" class="text-blue-600 hover:underline">News</a>
            <span class="px-1">/</span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Sachin Tendulkar! Launches Two Security Initiatives by Mumbai Railway Police, and Asked the Daily Commuters to Abide by all the Rules to be Safe
          </h1>
          <h2 class="text-gray-600 mb-6">
            Cricketing legend urges commuters to follow all rules for safer travel
          </h2>

          <div class="prose max-w-none text-gray-800">

            <p class="mb-6">
              Sachin Tendulkar on Wednesday launched two initiatives by Mumbai Railway Police — SAMEEP (Safety Alert Messages Exclusively For Passengers) and B-Safe. (Sachin Tendulkar's New Year Message to Kids: Shun Twenty20 Cricket) "The numbers, what I saw, was 700 people last year died because they fell out of the train, which is really unfortunate, and 1,600 people lost their lives while crossing tracks. I feel in today's world every minute matters, there is competition everywhere," the 42-year-old cricketing great said here at the launch. (Sachin Tendulkar Pays Tribute to Martyrs of Pathankot Terror Attack)
            </p>

            <p class="mb-6">
              "I feel a lot of time (the thinking is), if we cross railway tracks, then we will reach quicker, there will be benefit of five minutes instead of crossing the bridge while going to the other platform. These are small things — one, you are breaking the law, and you are risking life for five minutes. (Sachin Tendulkar Gifts His Bat to Record-Breaker Pranav Dhanawade) Your family and friends are waiting for you back home and if you reach there five minutes later it really does not matter. It is important to be there, safe and sound, rather than be in hospital," he said. "I will request, do not sit on the train roof and travel if the train is crowded. Everyone is hard pressed for time, but still (I ask you), leave that train, be patient and do not break rules," he said.
            </p>

            <p class="mb-6">
              Tendulkar also recalled how, as a schoolboy, he and his friends once had a scary experience trying to cross the tracks. "Right from the age of 11, I travelled by trains in Mumbai. When I travelled I had a kit-bag. I have also experienced jostling, being pushed in and out of trains, these experiences will stay with me," he added. "In school, I had gone to Vile Parle to a friend's place. We — five or six boys — had practised in the morning and had gone to his place for lunch. Then we decided to watch a movie. After watching the movie, we got late for practice and hence we decided to cross railway tracks and go to the platform and board the train at Dadar. While crossing the tracks, halfway, we realised that trains were coming fast on all the tracks. We ended up crouching on our knees in between the tracks with our kits. That was a scary experience and then onwards we never crossed train tracks," he said.
            </p>

            <p class="mb-6">
              Talking about the two safety initiatives, Mumbai Railway Police said, "SAMEEP is an effort towards instant communication with railway passengers in case of any eventuality. Under this scheme, we invite commuters to give a missed call on <strong>7208015207</strong> or SMS <strong>MH RLY COP</strong> to <strong>166</strong> to get registered. Those who get registered will be sent an SMS when required about important developments/disruptions, safety advisories, women security updates, correct information to dispel any rumours," an official release said.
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
