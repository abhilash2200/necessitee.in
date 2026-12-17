<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start(); 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    date_default_timezone_set("Asia/Kolkata");

    // Sanitize and validate fields
    $name_raw     = trim($_POST['name'] ?? '');
    $email_raw    = trim($_POST['email'] ?? '');
    $phone_raw    = trim($_POST['phone'] ?? '');
    $service_raw   = trim($_POST['service'] ?? '');
    $message_raw = trim($_POST['message'] ?? '');

    // Remove unwanted characters from name (letters, spaces, dots, hyphens only)
    $name = preg_replace('/[^a-zA-Z\s\.\-]/', '', $name_raw);

    // Validate email
    $email = filter_var($email_raw, FILTER_SANITIZE_EMAIL);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email address.");
    }

    // Remove all non-digits and limit to 10 digits
    $phone = preg_replace('/\D/', '', $phone_raw);
    if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
        die("Invalid phone number. Enter valid 10-digit Indian number.");
    }

    // Sanitize course and location
    $service = htmlspecialchars($service_raw, ENT_QUOTES, 'UTF-8');
    $message = htmlspecialchars($message_raw, ENT_QUOTES, 'UTF-8');

    if (empty($name) || empty($email) || empty($phone) || empty($service) || empty($message)) {
        die("Please fill all the required fields.");
    }

    // Block name if contains URLs
    if (preg_match('/https?:\/\//i', $name_raw) || preg_match('/www\./i', $name_raw)) {
        die("Invalid name. Links not allowed.");
    }

    // Block spam words in name
    $blocked_keywords = ['bitcoin', 'btc', 'adult', 'xxx', 'porn', 'sex', 'advertise'];
    foreach ($blocked_keywords as $word) {
        if (stripos($name_raw, $word) !== false) {
            die("Invalid name. Spam content detected.");
        }
    }

    // Prevent duplicate submission
    $formHash = md5($name . $email . $phone . $service . $message);
    if (isset($_SESSION['last_submission']) && $_SESSION['last_submission'] === $formHash) {
        die("Duplicate submission detected.");
    }
    $_SESSION['last_submission'] = $formHash;

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'Necessiteeofficial@gmail.com';
        $mail->Password   = 'xiky klil uvio sdqq';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('Necessiteeofficial@gmail.com', 'necessitee Website');
        $mail->addAddress('Info@necessitee.in');
        // $mail->addAddress('abhaspandia.digitalwolf@gmail.com');
        $mail->addAddress('rukshar.digitalwolf@gmail.com');

        $mail->MessageID = "<" . md5(uniqid(time())) . "@necessitee.in>";

        $mail->isHTML(true);
        $mail->Subject = 'New Enquiry from Website - ' . date("d-M-Y h:i A");
        $mail->Body = "
            <h2 style='margin-bottom:10px;'>Website Enquiry</h2>
            <table cellpadding='8' cellspacing='0' style='border-collapse: collapse; font-family: Arial, sans-serif;'>
                <tr><td><strong>Name:</strong></td><td>" . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</td></tr>
                <tr><td><strong>Email:</strong></td><td>" . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</td></tr>
                <tr><td><strong>Phone:</strong></td><td>" . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "</td></tr>
                <tr><td><strong>Service:</strong></td><td>" . $service . "</td></tr>
                <tr><td><strong>Message:</strong></td><td>" . $message . "</td></tr>
            </table>
        ";

        $mail->send();
        header("Location: thankyou.html");
        exit;

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

} else {
    die("Invalid request method.");
}
?>
