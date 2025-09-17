<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== DB CONNECTION =====
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "secureci_securecities";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

// ===== FORM SUBMISSION =====
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitize & validate input
    $type         = trim($_POST['type'] ?? '');
    $term         = trim($_POST['term'] ?? '');
    $amount       = floatval($_POST['amount'] ?? 0);
    $gst_amount   = round($amount * 0.05, 2);
    $total_with_gst = $amount + $gst_amount;
    $name         = trim($_POST['name'] ?? '');
    $designation  = trim($_POST['designation'] ?? '');
    $company      = trim($_POST['company'] ?? '');
    $office_no    = trim($_POST['office_no'] ?? '');
    $mobile       = trim($_POST['mobile'] ?? '');
    $email        = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $website      = trim($_POST['website'] ?? '');
    $payment_mode = trim($_POST['payment_mode'] ?? '');
    $date         = trim($_POST['date'] ?? '');
    $confirmation = trim($_POST['confirmation'] ?? '');
    $user_gstin   = trim($_POST['user_gstin'] ?? '');

    // ===== Required field validation =====
    if (!$type || !$term || !$amount || !$name || !$mobile || !$payment_mode || !$date || !$confirmation) {
        echo "<h3 style='color:red;'>⚠️ Please fill all required fields correctly!</h3>";
        exit();
    }

    // ===== SQL INSERT with prepared statement =====
    $stmt = $conn->prepare("INSERT INTO payments
        (type, term, amount, gst_amount, name, designation, company, office_no, mobile, email, website, payment_mode, date, confirmation, user_gstin) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "ssddsssssssssss",
        $type, $term, $amount, $gst_amount,
        $name, $designation, $company, $office_no,
        $mobile, $email, $website, $payment_mode,
        $date, $confirmation, $user_gstin
    );

    if ($stmt->execute()) {
        // Save session data
        $_SESSION['name']   = $name;
        $_SESSION['amount'] = $total_with_gst;

        // ===== EMAIL SEND =====
        require 'send_email.php';
        $emailData = [
            'type'           => $type,
            'term'           => $term,
            'amount'         => $amount,
            'gst_amount'     => $gst_amount,
            'total_with_gst' => $total_with_gst,
            'payment_mode'   => $payment_mode,
            'date'           => $date
        ];
        if ($email) { // email valid hua tabhi bhejna
            sendConfirmationEmail($email, $name, $emailData);
        }

        // Redirect success page
        header("Location: contactthanks02.php");
        exit();
    } else {
        echo "Execute Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid request!";
}

$conn->close();
?>
