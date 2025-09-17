<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== Database Connection =====
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "secureci_securecities";

$conn = new mysqli($servername, $username, $password, $database);

// Connection check
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ===== Handle Form Submission =====
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitize Inputs
    $companyName = trim($_POST['Name'] ?? '');
    $personName  = trim($_POST['personName'] ?? '');
    $address     = trim($_POST['address'] ?? '');
    $email       = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $contactNo   = trim($_POST['ComContact'] ?? '');
    $website     = trim($_POST['website'] ?? '');
    $sizePrice   = trim($_POST['size_price'] ?? '0'); // ✅ Renamed to safe field name
    $message     = trim($_POST['adertisement'] ?? '');
    $gstNo       = trim($_POST['gstNo'] ?? '');

    // Convert to numeric value safely
    $amount = is_numeric($sizePrice) ? (float)$sizePrice : 0;

    // ===== Required Fields Validation =====
    if (!$companyName || !$personName || !$address || !$email || !$contactNo || !$website || !$sizePrice || !$message || !$gstNo) {
        echo "<h3 style='color:red;'>⚠️ Please fill all required fields correctly!</h3>";
        exit();
    }

    // ===== Prepare Insert Query =====
    $sql = "INSERT INTO advertisements 
            (company_name, person_name, address, email, contact_no, website, size_price, message, gst_no) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sssssssss", $companyName, $personName, $address, $email, $contactNo, $website, $sizePrice, $message, $gstNo);

       if ($stmt->execute()) {
    // Save session variables
    $_SESSION['company'] = $companyName;
    $_SESSION['email']   = $email;

    // ✅ Extract numeric price from selected option
    if (preg_match('/Rs\.?(\d+)/', $sizePrice, $matches)) {
        $amount = (float)$matches[1];
    } else {
        $amount = 0;
    }

    // === Calculate GST (5%) ===
    $gstRate = 0.05;
    $gstAmount = $amount * $gstRate;
    $totalWithGST = $amount + $gstAmount;

    // Prepare form data for email / display
    $formData = [
        'type'           => 'Advertisement',
        'amount'         => number_format($amount, 2),
        'gst_amount'     => number_format($gstAmount, 2),
        'total_with_gst' => number_format($totalWithGST, 2),
        'payment_mode'   => 'Online / Bank',
        'date'           => date("Y-m-d H:i:s"),
    ];

    // ===== Send Email =====
    require 'send_mail1.php';
    sendConfirmationEmail($email, $personName, $formData);

    // Redirect to thank you page
    header("Location: thankyou.php");
    exit();
}
 else {
            echo "Execute Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Statement Error: " . $conn->error;
    }

} else {
    echo "Invalid request!";
}

// Close connection
$conn->close();
?>
