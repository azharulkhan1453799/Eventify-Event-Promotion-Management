<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Events Gallery</title>

    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <!-- Lightbox2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
<?php include 'header.php'; ?>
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
        Gallery
        </li>
      </ol>
    </nav>
  </div>
</div>
<div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-4 gap-6">

    <!-- Main Content -->
    <div class="md:col-span-3">
        <h1 class="text-2xl md:text-3xl font-bold text-center mb-6">Events Gallery</h1>
        <hr class="mb-8">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
            $gallery = [
                "images/1.jpg", "images/2.jpg", "images/3.jpg", "images/4.jpg", "images/5.png",
                "images/6.png", "images/7.png", "images/8.png", "images/9.png", "images/10.png",
                "images/11.png", "images/12.png", "images/13.png", "images/14.png", "images/15.jpg",
                "images/16.jpg", "images/17.jpg", "images/18.jpg", "images/19.jpg", "images/20.jpg",
                "images/21.jpg"
            ];

            foreach ($gallery as $img) {
                echo '
                    <div class="bg-white rounded-2xl overflow-hidden transition-all duration-300 hover:scale-[1.02]" 
                         style="box-shadow: 0 4px 12px rgba(19, 20, 20, 0.7);">
                        <a href="'.$img.'" data-lightbox="events" data-title="Event Image">
                            <img src="'.$img.'" alt="Event Image" 
                                 class="w-full h-60 object-cover transition-transform duration-300">
                        </a>
                    </div>
                ';
            }
        ?>
        </div>
    </div>

    <!-- Sidebar -->
   <div class="md:col-span-1">
    <?php include 'sidebar.php'; ?>
  </div>
</div>

<?php include 'footer.php'; ?>

<!-- Lightbox2 JS (Load at bottom) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox-plus-jquery.min.js"></script>

<script>
    lightbox.option({
      'resizeDuration': 200,
      'wrapAround': true, // Next/Prev button enable
      'alwaysShowNavOnTouchDevices': true
    });
</script>

</body>
</html>
