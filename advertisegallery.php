<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
  <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Lightbox2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
<?php include 'header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- Heading -->
  <div class="flex justify-center mb-8">
  <h2 class="text-4xl font-bold italic text-center text-gray-900 tracking-wide relative inline-block">
      <span class="relative z-10">Clients Advertisement</span>
      <span class="absolute left-0 bottom-0 w-full h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-lg"></span>
  </h2>
</div>



    <!-- Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        <?php
            $ads = [
                "images/001.jpg", "images/002.jpg", "images/003.jpg",
                "images/004.jpg", "images/005.jpg", "images/006.jpg",
                "images/007.jpg", "images/008.jpg", "images/9.jpg",
                "images/010.jpg", "images/011.jpg", "images/012.jpg",
                "images/013.jpg", "images/014.jpg", "images/015.jpg",
                "images/016.jpg", "images/017.jpg", "images/018.jpg",
                "images/019.jpg", "images/020.jpg", "images/021.jpg",
                "images/022.jpg", "images/023.jpg", "images/024.jpg",
                "images/025.jpg"
            ];

            foreach ($ads as $ad) {
                echo '
                    <div class="bg-white border rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition duration-300 flex items-center justify-center p-2">
                        <a href="'.$ad.'" data-lightbox="clients" data-title="Client Ad" class="block w-full">
                            <img src="'.$ad.'" alt="Client Advertisement"
                                class="w-full h-[200px] object-contain bg-white">
                        </a>
                    </div>
                ';
            }
        ?>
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
