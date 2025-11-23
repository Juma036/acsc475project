<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Database Connection
$conn = new mysqli("localhost", "juma", "Jumaa@123", "football_predictions");

// Check Connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // 🔍 Check if email exists in the users table
    $checkEmailQuery = "SELECT email FROM users WHERE email = ?";
    $stmt = $conn->prepare($checkEmailQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 0) {
        die("Error: Email is not registered.");
    }

    // 🗑 Delete old OTPs for the user
    $deleteOTPQuery = "DELETE FROM otp_codes WHERE email = ?";
    $stmt = $conn->prepare($deleteOTPQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    // 🔢 Generate OTP
    $otp = rand(100000, 999999);
    $expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes')); // OTP expires in 10 minutes

    // 🕒 Insert OTP into database (Now includes `expires_at`)
    $insertQuery = "INSERT INTO otp_codes (email, otp, expires_at, created_at) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($insertQuery);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("sss", $email, $otp, $expires_at);

    if (!$stmt->execute()) {
        die("Insert Query Failed: " . $stmt->error);
    }

    // 📧 Send OTP via Email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'jumaspredict@gmail.com'; 
        $mail->Password = 'ukcigoflfdxyolfw';  
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('jumaspredict@gmail.com', 'Jumaspredict');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code';
        $mail->Body = "<h2>Verify Your Email</h2>
                       <p>Your OTP code is: <strong>$otp</strong></p>
                       <p>This code is valid for 10 minutes.</p>";

                       if ($mail->send()) {
                        echo "OTP sent successfully. Please check your email.";
                        header("Location: verify_reset_otp.php?email=" . urlencode($email));
                        exit();
                    } else {
                        echo "Failed to send OTP.";
                    }
       
    } catch (Exception $e) {
        die("Error: Could not send OTP. Mailer Error: " . $mail->ErrorInfo);
    }
}
?>
