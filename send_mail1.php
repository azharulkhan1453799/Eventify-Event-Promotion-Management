<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// ===== Email Function =====
function sendConfirmationEmail($toEmail, $toName, $formData) {
    $mail = new PHPMailer(true);
    try {
        // SMTP Settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'designer.visionmedia@gmail.com'; 
        $mail->Password   = 'rzmu dage kznl xiyv';  // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender & Receiver
        $mail->setFrom('designer.visionmedia@gmail.com', 'Secure Cities Reviews');
        $mail->addAddress($toEmail, $toName);

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Form Submission Confirmation - Secure Cities Reviews';
        $mail->Body = " 
        <div style='max-width:600px; margin:0 auto; font-family:Arial,sans-serif; background-color:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:20px; color:#1f2937;'>
            <h2 style='color:#dc2626; text-align:center; margin-bottom:10px;'>Thank you for connecting with us, {$toName}!</h2>
            <p style='font-size:15px; color:#374151; text-align:center;'>We have received your form submission successfully. Here are the details:</p>

            <table style='width:100%; border-collapse:collapse; margin-top:15px;'>
                <tr><td style='padding:8px; border-bottom:1px solid #e5e7eb;'><strong>Type:</strong></td><td style='padding:8px; border-bottom:1px solid #e5e7eb;'>{$formData['type']}</td></tr>
                <tr><td style='padding:8px; border-bottom:1px solid #e5e7eb;'><strong>Amount (Excl. GST):</strong></td><td style='padding:8px; border-bottom:1px solid #e5e7eb;'> {$formData['amount']}</td></tr>
                <tr><td style='padding:8px; border-bottom:1px solid #e5e7eb;'><strong>GST (5%):</strong></td><td style='padding:8px; border-bottom:1px solid #e5e7eb;'> {$formData['gst_amount']}</td></tr>
                <tr><td style='padding:8px; border-bottom:1px solid #e5e7eb;'><strong>Total (Incl. GST):</strong></td><td style='padding:8px; border-bottom:1px solid #e5e7eb;'> {$formData['total_with_gst']}</td></tr>
                <tr><td style='padding:8px; border-bottom:1px solid #e5e7eb;'><strong>Payment Mode:</strong></td><td style='padding:8px; border-bottom:1px solid #e5e7eb;'>{$formData['payment_mode']}</td></tr>
                <tr><td style='padding:8px;'><strong>Date:</strong></td><td style='padding:8px;'>{$formData['date']}</td></tr>
            </table>

            <p style='margin-top:20px; font-size:15px; color:#374151;'>
                <strong>Please proceed with your payment at the earliest to confirm your subscription/advertisement booking.</strong>
            </p>

            <p style='text-align:center; margin-top:20px;'>
                <a href='http://localhost/securecityadmin/payment_redirect1.php' 
                   style='display:inline-block; padding:12px 20px; background-color:#16a34a; color:#fff; text-decoration:none; border-radius:6px; font-size:15px; font-weight:bold;'>
                   Click Here to Make Payment
                </a>
            </p>

            <p style='margin-top:25px; font-size:14px; color:#4b5563;'>Our team will get in touch with you shortly for further updates.</p>
            <p style='margin-top:20px; font-size:14px; color:#111827;'>
                Warm Regards,<br><strong>Secure Cities Reviews</strong>
            </p>
        </div>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
