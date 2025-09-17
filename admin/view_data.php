<?php
include 'db.php';
include 'sidebar.php';
include 'header.php';

$result = $conn->query("SELECT * FROM payments ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="ml-64 p-6">
  <h1 class="text-3xl font-bold text-gray-800 mb-6">Payments</h1>

  <div class="bg-white shadow-md rounded-lg overflow-auto">
    <table class="w-full border border-gray-300 text-sm text-left">
      <thead>
        <tr class="bg-gray-100 text-gray-800">
          <th class="p-3 border">ID</th>
          <th class="p-3 border">Type</th>
          <th class="p-3 border">Term</th>
          <th class="p-3 border">Amount</th>
          <th class="p-3 border">Name</th>
          <th class="p-3 border">Designation</th>
          <th class="p-3 border">Company</th>
          <th class="p-3 border">Office No</th>
          <th class="p-3 border">Mobile</th>
          <th class="p-3 border">Email</th>
          <th class="p-3 border">Website</th>
          <th class="p-3 border">Payment Mode</th>
          <th class="p-3 border">Date</th>
          <th class="p-3 border">GST Confirm</th>
          <th class="p-3 border">GSTIN</th>
          <th class="p-3 border">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr class="hover:bg-gray-50">
          <td class="p-3 border"><?php echo $row['id']; ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['type']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['term']); ?></td>
          <td class="p-3 border font-bold text-yellow-700"><?php echo htmlspecialchars($row['amount']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['name']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['designation']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['company']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['office_no']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['mobile']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['email']); ?></td>
          <td class="p-3 border"><a href="<?php echo $row['website']; ?>" target="_blank" class="text-blue-600 hover:underline"><?php echo htmlspecialchars($row['website']); ?></a></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['payment_mode']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['date']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['confirmation']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['user_gstin']); ?></td>
          <td class="p-3 border text-center">
            <a href="delete_payment.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this record?');" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
