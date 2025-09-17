<!DOCTYPE html>
<html lang="en">

<head>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<?php include 'header.php'; ?>


       <div class="max-w-[1500px] mx-auto mt-6 px-4 grid grid-cols-1 md:grid-cols-3 gap-6">

  <!-- Main Content (2/3 width on md+) -->
  <div class="md:col-span-2">
    <!-- Ad Size Images Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6">

      <!-- Ad Item -->
      <div class="bg-white shadow rounded overflow-hidden text-center">
        <div class="py-4">
          <a href="payment_form.php">
            <img src="images/01.jpg" class="mx-auto" />
          </a>
        </div>
      </div>

      <!-- Ad Item -->
      <div class="bg-white shadow rounded overflow-hidden text-center">
        <div class="py-4">
          <a href="payment_form.php">
            <img src="images/02.jpg" class="mx-auto" />
          </a>
        </div>
      </div>

      <!-- Ad Item -->
      <div class="bg-white shadow rounded overflow-hidden text-center">
        <div class="py-4">
          <a href="payment_form.php">
            <img src="images/03.jpg" class="mx-auto" />
          </a>
        </div>
      </div>

      <!-- Ad Item -->
      <div class="bg-white shadow rounded overflow-hidden text-center">
        <div class="py-4">
          <a href="payment_form.php">
            <img src="images/04.jpg" class="mx-auto" />
          </a>
        </div>
      </div>

      <!-- Ad Item -->
      <div class="bg-white shadow rounded overflow-hidden text-center">
        <div class="py-4">
          <a href="payment_form.php">
            <img src="images/05.jpg" class="mx-auto" />
          </a>
        </div>
      </div>

    </div>
  </div>

  <!-- Sidebar (1/3 width on md+) -->
 <div class="md:col-span-1">
    <?php include 'sidebar.php'; ?>
  </div>
</div>




<?php include 'footer.php'; ?>
</body>

</html>
