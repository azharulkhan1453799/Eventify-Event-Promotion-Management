<?php
session_start();

// Check if already logged in
if (isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Replace these with your real credentials or database check
    $valid_username = "admin";
    $valid_password = "1234";

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['admin'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-lg shadow-lg w-96">
    <!-- Logo -->
   <div class="flex justify-center mb-2">
            <img src="logo 2.png" alt="Logo" class="h-12">
        </div>

    <h2 class="text-2xl font-bold text-center mb-6">Admin Login</h2>
    <?php if (!empty($error)) { ?>
        <p class="text-red-600 text-center mb-4"><?php echo $error; ?></p>
    <?php } ?>
    <form method="POST">
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Username</label>
            <input type="text" name="username" required
                    class="w-full px-3 py-2 bg-blue-50 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-blue-500" />
        </div>
        <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Password</label>
            <input type="password" name="password" required
                    class="w-full px-3 py-2 bg-blue-50 border border-gray-300 rounded-sm text-sm focus:outline-none focus:ring-1 focus:ring-blue-500" />
        </div>
        <button type="submit" 
                    class="border border-black px-4 py-1 rounded-full text-sm hover:bg-gray-100 transition">
            Login
        </button>
    </form>
</div>


</body>
</html>
