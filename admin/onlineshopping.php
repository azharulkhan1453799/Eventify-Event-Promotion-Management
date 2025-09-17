<?php
include 'db.php';
include 'sidebar.php';
include 'header.php';

// Fetch online shopping data
$result = $conn->query("SELECT * FROM onlineshopping ORDER BY poductId DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Shopping Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="ml-64 p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Online Shopping Products</h1>

    <div class="bg-white shadow-md rounded-lg overflow-auto">
        <table class="w-full border border-gray-300 text-sm text-left">
            <thead>
                <tr class="bg-gray-100 text-gray-800">
                    <th class="p-3 border border-gray-300">ID</th>
                    <th class="p-3 border border-gray-300">Category</th>
                    <th class="p-3 border border-gray-300">Product Name</th>
                    <th class="p-3 border border-gray-300">Description</th>
                    <th class="p-3 border border-gray-300">Picture</th>
                    <th class="p-3 border border-gray-300">Website</th>
                    <th class="p-3 border border-gray-300">Price</th>
                    <th class="p-3 border border-gray-300">Post Date</th>
                    <th class="p-3 border border-gray-300">Active</th>
                    <th class="p-3 border border-gray-300">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border border-gray-300"><?php echo $row['poductId']; ?></td>
                    <td class="p-3 border border-gray-300"><?php echo htmlspecialchars($row['productCategory']); ?></td>
                    <td class="p-3 border border-gray-300"><?php echo htmlspecialchars($row['productName']); ?></td>
                    <td class="p-3 border border-gray-300">
                        <?php echo htmlspecialchars(substr(strip_tags($row['productDescription']), 0, 100)) . '...'; ?>
                    </td>
                    <td class="p-3 border border-gray-300">
                        <?php if (!empty($row['productPicture'])): ?>
                            <img src="<?php echo htmlspecialchars($row['productPicture']); ?>" 
                                 alt="Product Image" class="w-24 h-auto rounded">
                        <?php else: ?>
                            <span class="text-gray-500">No image</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-3 border border-gray-300">
                        <?php echo htmlspecialchars($row['Website']); ?>
                    </td>
                    <td class="p-3 border border-gray-300"><?php echo htmlspecialchars($row['Price']); ?></td>
                    <td class="p-3 border border-gray-300"><?php echo htmlspecialchars($row['postDate']); ?></td>
                    <td class="p-3 border border-gray-300">
                        <?php echo $row['isActive'] ? 'Yes' : 'No'; ?>
                    </td>
                    <td class="p-3 border border-gray-300 text-center">
                        <a href="edit_product.php?id=<?php echo $row['poductId']; ?>" 
                           class="bg-blue-600 text-white px-3 py-1 rounded-md hover:bg-blue-700 transition">
                           Edit
                        </a>
                        <a href="delete_product.php?id=<?php echo $row['poductId']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this product?');"
                           class="bg-red-600 text-white px-3 py-1 rounded-md hover:bg-red-700 transition">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
