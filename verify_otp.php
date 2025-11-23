<?php
session_start();

// Set timezone to match DB
date_default_timezone_set('UTC');

// Database connection
$conn = new mysqli("localhost", "juma", "Jumaa@123", "football_predictions");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_SESSION['email'] ?? '';
    $entered_otp = trim($conn->real_escape_string($_POST['otp']));

    if (!$email) {
        die("Error: No email found. Please restart the process.");
    }

    // Retrieve the most recent OTP
    $stmt = $conn->prepare("SELECT otp, expires_at FROM otp_codes WHERE email = ? ORDER BY expires_at DESC LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 0) {
        echo "Invalid OTP or email.";
        exit();
    }

    $stmt->bind_result($otp, $expires_at);
    $stmt->fetch();
    $stmt->close();

    // Debugging output
    var_dump($otp, $expires_at, strtotime($expires_at), time(), date("Y-m-d H:i:s"));

    // Validate OTP
    if ((string)$entered_otp === (string)$otp && strtotime($expires_at) > time()) {
        // Mark user as verified
        $update_stmt = $conn->prepare("UPDATE users SET is_verified = 1 WHERE email = ?");
        $update_stmt->bind_param("s", $email);
        $update_stmt->execute();
        $update_stmt->close();

        // Redirect to registration page
        header("Location: complete_registration.html");
        exit();
    } else {
        echo "Invalid or expired OTP.";
    }
}
?>
