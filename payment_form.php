<!DOCTYPE html>
<html lang="en">

<head>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<?php include 'header.php'; ?>


<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 sm:px-6 lg:px-8">
  <div class="max-w-7xl mx-auto">
    <div class="flex flex-col lg:flex-row gap-8">
      <!-- Main Content -->
      <div class="lg:w-2/3">
        <!-- Header with elegant gradient -->
        <div class="text-center mb-12">
          <h1 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 pb-3 border-b-2 border-yellow-500 inline-block px-8">
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-600 to-yellow-800">Advertisement Form</span>
          </h1>
          <p class="mt-4 text-gray-600 italic font-light">Premium Advertising Solutions for Discerning Clients</p>
        </div>

        <!-- Form Container with refined styling -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
          <form name="" action="advertisemail.php" method="post" class="p-6 md:p-8 lg:p-10">
            <div class="space-y-6">
              <!-- Form Fields with improved spacing -->
              <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6 items-center">
                <label class="md:col-span-1 font-medium text-gray-700">
                  Company Name <span class="text-red-600">*</span>
                </label>
                <div class="md:col-span-3">
                  <input name="Name" placeholder="Enter your company name" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all placeholder-gray-400" 
                    type="text" required>
                </div>
              </div>

              <!-- Person Name -->
              <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6 items-center">
                <label class="md:col-span-1 font-medium text-gray-700">
                  Person Name <span class="text-red-600">*</span>
                </label>
                <div class="md:col-span-3">
                  <input name="personName" placeholder="Enter contact person name" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all placeholder-gray-400" 
                    type="text" required>
                </div>
              </div>

              <!-- Address -->
              <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6 items-center">
                <label class="md:col-span-1 font-medium text-gray-700">
                  Address <span class="text-red-600">*</span>
                </label>
                <div class="md:col-span-3">
                  <input name="address" placeholder="Enter company address" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all placeholder-gray-400" 
                    type="text" required>
                </div>
              </div>

              <!-- Email -->
              <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6 items-center">
                <label class="md:col-span-1 font-medium text-gray-700">
                  Email <span class="text-red-600">*</span>
                </label>
                <div class="md:col-span-3">
                  <input name="email" placeholder="Enter email address" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all placeholder-gray-400" 
                    type="email" required>
                </div>
              </div>

              <!-- Contact No -->
              <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6 items-center">
                <label class="md:col-span-1 font-medium text-gray-700">
                  Contact No <span class="text-red-600">*</span>
                </label>
                <div class="md:col-span-3">
                  <input name="ComContact" placeholder="Enter contact number" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all placeholder-gray-400" 
                    type="tel" required>
                </div>
              </div>

              <!-- Website -->
              <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6 items-center">
                <label class="md:col-span-1 font-medium text-gray-700">
                  Website <span class="text-red-600">*</span>
                </label>
                <div class="md:col-span-3">
                  <input name="website" placeholder="Enter website URL" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all placeholder-gray-400" 
                    type="url" required>
                </div>
              </div>

              <!-- Size/Price with elegant dropdown -->
           <!-- Size/Price -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6 items-center">
  <label class="md:col-span-1 font-medium text-gray-700">
    Size/Price <span class="text-red-600">*</span>
  </label>
  <div class="md:col-span-3 relative">
    <select name="size_price" required
      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 appearance-none bg-white pr-8">
      <option value="" disabled selected>Select an advertisement option</option>
      <option value="5cm X 4cm / Rs.4500">5cm X 4cm / Rs.4500</option>
      <option value="7cm X 8cm Color / Rs.6000">7cm X 8cm Color / Rs.6000</option>
      <option value="25cm X 6.5cm Color / Rs.18000">25cm X 6.5cm Color / Rs.18000</option>
      <option value=" 27cm X 38cm / Rs.30000">27cm X 38cm / Rs.30000 </option>
	                <option value=" Full Page 27cm X 18.5cm Horizontal / Rs.30000">Full Page 27cm X 18.5cm Horizontal / Rs.30000 </option>
                    <option value=" Half Page 13.5cm X 38cm Horizontal / Rs.18000">Half Page 13.5cm X 38cm Horizontal / Rs.18000</option>
                    <option value=" Quarter Page 13.5cm X 13cm Horizontal / Rs.10000">Quarter Page 13.5cm X 13cm Horizontal / Rs.10000</option>
                    <option value=" Classified 7.5cm X 9.5cm Color / Rs.10000">Classified 7.5cm X 9.5cm Color / Rs.10000</option>
                    <option value=" Classified 7.5cm X 9.5cm B/W / Rs.7000">Classified 7.5cm X 9.5cm B/W / Rs.7000</option>
                    <option value=" Classified 13cm X 8cm Color / Rs.12000">Classified 13cm X 8cm Color / Rs.12000</option>
                    <option value=" Classified 13cm X 8cm B/W / Rs.8000">Classified 13cm X 8cm B/W / Rs.8000</option>
                    <option value=" Classified 13cm X 8cm B/W / Rs.8000">Classified 7cm X 10.5cm / Rs.7500</option>
                    <option value=" Classified 13cm X 8cm / Rs.11000">Classified 13cm X 8cm / Rs.11000</option>
                    <option value=" Classified 13cm X 15cm / Rs.15000">Classified 13cm X 15cm / Rs.15000</option>
    </select>
  </div>
</div>


              <!-- Additional Options Note -->
              <div class="md:col-span-4 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
                <p class="text-yellow-700 italic">
                  Six months/Annual (yearly) options are also available. <br>
                  Kindly mail us @ <a href="mailto:media2vision@gmail.com" class="text-yellow-600 hover:underline font-medium">media2vision@gmail.com</a>
                </p>
              </div>

              <!-- Message -->
              <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6">
                <label class="md:col-span-1 font-medium text-gray-700">
                  Message <span class="text-red-600">*</span>
                </label>
                <div class="md:col-span-3">
                  <textarea name="adertisement" placeholder="Enter your advertisement message" rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all placeholder-gray-400"></textarea>
                </div>
              </div>

              <!-- GST No -->
              <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6 items-center">
                <label class="md:col-span-1 font-medium text-gray-700">
                  GST No <span class="text-red-600">*</span>
                </label>
                <div class="md:col-span-3">
                  <input name="gstNo" placeholder="Enter GST number" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all placeholder-gray-400" 
                    type="text" required>
                </div>
              </div>

              <!-- Submit Button with hover effects -->
              <div class="pt-6 text-center">
                <button type="submit" 
                  class="bg-gradient-to-r from-yellow-500 to-yellow-700 text-white px-8 py-3 rounded-lg shadow-md hover:from-yellow-600 hover:to-yellow-800 transition-all transform hover:scale-105 font-medium">
                  Submit Advertisement
                </button>
              </div>

              <!-- Queries Button -->
              <div class="text-center">
                <a href="#popup1" class="inline-block mt-4 text-yellow-600 hover:text-yellow-700 font-medium">
                  Any Queries? Contact Us
                </a>
              </div>
            </div>
          </form>
        </div>

        <!-- Payment Information Section -->
        <div class="mt-8 bg-white rounded-xl shadow-lg p-6 border border-gray-200">
          <h2 class="text-xl md:text-2xl font-bold text-gray-800 border-b pb-3 mb-4">
            Payment Information
          </h2>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <h3 class="text-lg font-semibold text-gray-800 mb-3">Cheque in Favour of:</h3>
              <p class="text-gray-900 font-medium mb-3">M/S. VISION MEDIA HITECH PVT. LTD.</p>
              
              <div class="space-y-2 text-gray-700">
                <p><span class="font-medium">A/C NO:</span> 50200005022206</p>
                <p><span class="font-medium">Bank Name:</span> HDFC Bank</p>
                <p><span class="font-medium">NEFT/RTGS IFSC:</span> HDFC0000322</p>
                <p><span class="font-medium">PAN NO:</span> 27AAECV7628</p>
                <p><span class="font-medium">Swift Code:</span> HDFCINBB</p>
                <p><span class="font-medium">GST NO:</span> 27AAECV7628Q1ZG</p>
                <p class="text-red-600 font-medium">(Extra 5% GST Applicable.)*</p>
              </div>
            </div>
            
            <div class="flex items-center justify-center">
              <div class="bg-white p-3 rounded-lg shadow-inner border border-gray-200">
                <a href="images/barcode.jpg" class="block hover:opacity-90 transition-opacity">
                  <img src="images/barcode.jpg" alt="Bank Barcode" class="w-full h-auto max-w-xs mx-auto">
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Back Button -->
        <div class="mt-6 text-center">
          <a href="advertisements.php" class="inline-block">
            <button class="bg-gray-700 text-white px-6 py-2 rounded-lg shadow hover:bg-gray-800 transition-all font-medium flex items-center gap-2 mx-auto">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
              </svg>
              Back to Advertisement
            </button>
          </a>
        </div>
      </div>

      <!-- Sidebar -->
   <div class="md:col-span-1">
    <?php include 'sidebar.php'; ?>
  </div>
</div>
    </div>
  </div>
</div>

<!-- Popup for Queries -->
<div id="popup1" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
  <div class="bg-white rounded-xl shadow-xl overflow-hidden w-full max-w-md mx-4">
    <div class="p-6 text-center">
      <a href="#" class="close float-right text-gray-500 hover:text-gray-700 text-xl">&times;</a>
      
      <h3 class="text-xl font-bold text-gray-800 mb-4">Contact For Inquiry</h3>
      
      <div class="space-y-4">
        <div class="flex items-center justify-center gap-3">
          <img src="images/whatsapp.png" alt="WhatsApp" class="w-8 h-8">
          <a href="https://api.whatsapp.com/send?phone=+918169967502&text=." class="text-gray-800 hover:text-yellow-600">
            +91-8169967502
          </a>
        </div>
        
        <hr class="border-gray-200">
        
        <div class="flex items-center justify-center gap-3">
          <img src="images/call-me.jpg" alt="Phone" class="w-8 h-8">
          <a href="tel:+91-8169967502" class="text-gray-800 hover:text-yellow-600">
            +91-8169967502
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Simple popup toggle functionality
  document.querySelector('a[href="#popup1"]').addEventListener('click', function(e) {
    e.preventDefault();
    document.getElementById('popup1').classList.remove('hidden');
  });

  document.querySelector('.close').addEventListener('click', function(e) {
    e.preventDefault();
    document.getElementById('popup1').classList.add('hidden');
  });
</script>


<?php include 'footer.php'; ?>
</body>

</html>
