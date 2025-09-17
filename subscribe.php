<!DOCTYPE html>
<html lang="en">

<head>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
         Subscribtion 
        </li>
      </ol>
    </nav>
  </div>
</div>
<section class="bg-gray-100 py-10 px-6">
<div class="max-w-7xl mx-auto px-4">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      
      <!-- Main Form Content (2/3 width on md+) -->
      <div class="md:col-span-2">
        
        <!-- Top Button - Luxurious Gold Style -->
       <div class="flex justify-center mb-8">
  <a href="subscription01.php"
    class="bg-gradient-to-r from-gray-600 to-gray-800 text-white px-8 py-4 rounded-full shadow-2xl 
           flex items-center gap-3 hover:from-gray-700 hover:to-gray-900 transition-all transform hover:scale-105 
           font-serif text-lg border-2 border-gray-400">
    <span class="text-2xl">📄</span> 
    View Advertisements & Subscription Payments Details Form
  </a>
</div>

        <!-- Form Container - Luxurious Card -->
        <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-8 rounded-3xl shadow-xl border border-gray-200">
          <!-- Luxurious Header -->
          <div class="text-center mb-8">
            <h2 class="text-3xl font-serif font-bold text-gray-800 pb-3 border-b-2 border-yellow-500 inline-block px-6">
              <span class="text-yellow-600">Subscription</span> / <span class="text-indigo-600">Advertisement</span> Form
            </h2>
            <p class="mt-2 text-gray-600 italic">Please fill in your details with care</p>
          </div>

          <form action="save_data.php" method="POST" class="mt-6 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

              <!-- Type - Luxurious Select -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Type</label>
                <select name="type" id="typeSelect"
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 bg-white shadow-sm transition-all">
                  <option value="" class="text-gray-400">-- Select Type --</option>
                  <option value="Subscription" class="text-indigo-600">Subscription</option>
                  <option value="Advertisement" class="text-purple-600">Advertisement</option>
                </select>
              </div>

              <!-- Term - Matching Style -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Term</label>
                <select name="term" id="termSelect"
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 bg-white shadow-sm">
                  <option value="" class="text-gray-400">-- Select Term --</option>
                </select>
              </div>

              <!-- Amount - Gold Highlight -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Amount</label>
                <div class="relative">
                  <span class="absolute left-3 top-3 text-yellow-600 font-bold"></span>
                  <input type="number" name="amount" id="amountInput"
                    class="w-full border-2 border-gray-300 rounded-xl p-3 pl-10 bg-gray-50 font-bold text-yellow-700 shadow-inner">
                </div>
              </div>

              <!-- Name - Elegant Input -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Name</label>
                <input type="text" name="name" 
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm transition-all placeholder-gray-400">
              </div>

              <!-- Designation -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Designation</label>
                <input type="text" name="designation" 
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm placeholder-gray-400">
              </div>

              <!-- Company Name -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Company Name</label>
                <input type="text" name="company" 
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm placeholder-gray-400">
              </div>

              <!-- Office No -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Office No</label>
                <input type="text" name="office_no" 
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm placeholder-gray-400">
              </div>

              <!-- Mobile - Important Field -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Mobile <span class="text-red-500">*</span></label>
                <input type="text" name="mobile" 
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-red-500 focus:border-red-500 shadow-sm placeholder-gray-400" required>
              </div>

              <!-- Email -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Email</label>
                <input type="email" name="email" 
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm placeholder-gray-400">
              </div>

              <!-- Website -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Website</label>
                <input type="text" name="website" 
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm placeholder-gray-400">
              </div>

              <!-- Payment Mode - Elegant Select -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Payment Mode</label>
                <select name="payment_mode" 
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 bg-white shadow-sm">
                  <option value="" class="text-gray-400">-- Select Mode --</option>
                  <option value="UPI" class="text-green-600">UPI</option>
                  <option value="NEFT" class="text-blue-600">NEFT</option>
                  <option value="Cheque" class="text-purple-600">Cheque</option>
                </select>
              </div>

              <!-- Date of Payment -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Date of Payment</label>
                <input type="date" name="date" 
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm text-gray-700">
              </div>

              <!-- GST Confirmation -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">GST Confirmation</label>
                <select name="confirmation" 
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                  <option value="Yes" class="text-green-600">Yes</option>
                  <option value="No" class="text-red-600">No</option>
                </select>
              </div>

              <!-- GSTIN Number -->
              <div>
                <label class="block font-medium mb-2 text-gray-700 font-serif">Your GSTIN Number</label>
                <input type="text" name="user_gstin" placeholder="Enter your GST Number"
                  class="w-full border-2 border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm placeholder-gray-400">
              </div>
            </div>

            <!-- Submit Button - Gold Luxury -->
            <div class="text-center pt-6">
  <button type="submit"
    class="bg-gradient-to-r from-gray-600 to-gray-800 text-white px-10 py-4 rounded-full shadow-xl 
           hover:from-gray-700 hover:to-gray-900 transition-all transform hover:scale-105 
           font-serif text-lg border-2 border-gray-400 hover:shadow-2xl">
    Submit Form
  </button>
</div>
          </form>
        </div>
        
      </div>

      <!-- Sidebar (1/3 width on md+) -->
    <div class="md:col-span-1">
    <?php include 'sidebar.php'; ?>
  </div>
</div>
    </div>
</div>
</section>

<script>
  const typeSelect = document.getElementById('typeSelect');
  const termSelect = document.getElementById('termSelect');
  const amountInput = document.getElementById('amountInput');

  const subscriptionOptions = {
    "1 Year": 1200,
    "3 Years": 2500,
    "5 Years": 4500,
    "7 Years": 6500
  };

  const advertisementOptions = {
    "Get Fold (INR 65000)": 65000,
    "Double Spread (INR 110000)": 110000,
    "Cover Page (INR 100000)": 100000,
    "Front Inner Page (INR 65000)": 65000,
    "Back Inner Page (INR 65000)": 65000,
    "Full Page (INR 30000)": 30000,
    "Half Page (INR 20000)": 20000,
    "Quarter Page (INR 10000)": 10000
  };

  typeSelect.addEventListener('change', function () {
    const selectedType = this.value;
    termSelect.innerHTML = '<option value="">-- Select Term --</option>';
    amountInput.value = '';

    const options = selectedType === "Subscription" ? subscriptionOptions :
      selectedType === "Advertisement" ? advertisementOptions : {};

    for (let label in options) {
      const option = document.createElement('option');
      option.value = label;
      option.textContent = label;
      termSelect.appendChild(option);
    }
  });

  termSelect.addEventListener('change', function () {
    const selectedTerm = this.value;
    const selectedType = typeSelect.value;

    const price = selectedType === "Subscription"
      ? subscriptionOptions[selectedTerm]
      : advertisementOptions[selectedTerm];

    amountInput.value = price || '';
  });
</script>

<?php include 'footer.php'; ?>
</body>

</html>
