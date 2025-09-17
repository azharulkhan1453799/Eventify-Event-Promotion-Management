<?php
include 'db.php';
include 'sidebar.php';
include 'header.php';

$result = $conn->query("SELECT * FROM advertisements ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Advertisement Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="ml-64 p-6">
  <h1 class="text-3xl font-bold text-gray-800 mb-6">Advertisements</h1>

  <div class="bg-white shadow-md rounded-lg overflow-auto">
    <table class="w-full border border-gray-300 text-sm text-left">
      <thead>
        <tr class="bg-gray-100 text-gray-800">
          <th class="p-3 border">ID</th>
          <th class="p-3 border">Company</th>
          <th class="p-3 border">Person</th>
          <th class="p-3 border">Email</th>
          <th class="p-3 border">Contact</th>
          <th class="p-3 border">Website</th>
          <th class="p-3 border">Size/Price</th>
          <th class="p-3 border">Message</th>
          <th class="p-3 border">GST</th>
          <th class="p-3 border">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr class="hover:bg-gray-50">
          <td class="p-3 border"><?php echo $row['id']; ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['company_name']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['person_name']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['email']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['contact_no']); ?></td>
          <td class="p-3 border"><a href="<?php echo $row['website']; ?>" target="_blank" class="text-blue-600 hover:underline"><?php echo htmlspecialchars($row['website']); ?></a></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['size_price']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['message']); ?></td>
          <td class="p-3 border"><?php echo htmlspecialchars($row['gst_no']); ?></td>
          <td class="p-3 border text-center">
            <a href="delete_ad.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this ad?');" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
