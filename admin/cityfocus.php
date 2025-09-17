<?php
include 'db.php';
include 'sidebar.php';
include 'header.php';

// Fetch cityfocus data
$result = $conn->query("SELECT * FROM cityfocus ORDER BY cityfoId DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Focus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="ml-64 p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">City Focus</h1>

    <div class="bg-white shadow-md rounded-lg overflow-auto">
        <table class="w-full border border-gray-300 text-sm text-left">
            <thead>
                <tr class="bg-gray-100 text-gray-800">
                    <th class="p-3 border border-gray-300">ID</th>
                    <th class="p-3 border border-gray-300">Title</th>
                    <th class="p-3 border border-gray-300">Date</th>
                    <th class="p-3 border border-gray-300">Text</th>
                    <th class="p-3 border border-gray-300">Image</th>
                    <th class="p-3 border border-gray-300">Detail Image</th>
                    <th class="p-3 border border-gray-300">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border border-gray-300"><?php echo $row['cityfoId']; ?></td>
                    <td class="p-3 border border-gray-300"><?php echo htmlspecialchars($row['cityfoTitle']); ?></td>
                    <td class="p-3 border border-gray-300">
    <?php 
    echo isset($row['cityfoDate']) ? htmlspecialchars($row['cityfoDate']) : 'N/A'; 
    ?>
</td>

                    <td class="p-3 border border-gray-300">
                        <?php 
                        // Render HTML content safely
                        echo $row['cityfoText']; 
                        ?>
                    </td>
                    <td class="p-3 border border-gray-300">
                        <?php if (!empty($row['cityfoImages'])): ?>
                            <img src="../../down_image/<?php echo htmlspecialchars($row['cityfoImages']); ?>" 
                                 alt="City Focus Image" class="w-24 h-auto rounded">
                        <?php else: ?>
                            <span class="text-gray-500">No image</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-3 border border-gray-300">
                        <?php if (!empty($row['detail_image'])): ?>
                            <img src="<?php echo htmlspecialchars($row['detail_image']); ?>" 
                                 alt="Detail Image" class="w-24 h-auto rounded">
                        <?php else: ?>
                            <span class="text-gray-500">No image</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-3 border border-gray-300 text-center">
                        <a href="edit_cityfocus.php?id=<?php echo $row['cityfoId']; ?>" 
                           class="bg-blue-600 text-white px-3 py-1 rounded-md hover:bg-blue-700 transition">
                           Edit
                        </a>
                        <a href="delete_cityfocus.php?id=<?php echo $row['cityfoId']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this entry?');"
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
