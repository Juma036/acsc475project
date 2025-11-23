<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Database connection
$conn = new mysqli("localhost", "juma", "Jumaa@123", "football_predictions");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);

       // Check if email is already registered
       $check_email = $conn->prepare("SELECT email FROM users WHERE email = ?");
       $check_email->bind_param("s", $email);
       $check_email->execute();
       $check_email->store_result();
   
       if ($check_email->num_rows > 0) {
           // Email is already registered
           echo "<script>
                   alert('The email you entered is already registered. Please login.');
                   window.location.href = 'login.html';
                 </script>";
           exit();
       }
    
    // Generate 6-digit OTP
    $otp = rand(100000, 999999);
    
    // Store OTP in the database
    $expires_at = date("Y-m-d H:i:s", strtotime("+10 minutes")); // OTP valid for 10 mins
    $stmt = $conn->prepare("INSERT INTO otp_codes (email, otp, expires_at) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE otp=?, expires_at=?");
    $stmt->bind_param("sissi", $email, $otp, $expires_at, $otp, $expires_at);

    if ($stmt->execute()) {
        echo "OTP sent successfully!";
    } else {
        echo "Error inserting OTP: " . $stmt->error;
    }
    
    // Send OTP via email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'jumaspredict@gmail.com'; 
        $mail->Password = 'ukcigoflfdxyolfw';  
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        $mail->setFrom('newtonwamukota@gmail.com', 'Jumaspredict.com');
        $mail->addAddress($email);
        $mail->AddEmbeddedImage('logo1.jpg', 'logoImage');
        $mail->Subject = 'Welcome to jumaspredict.com';
        $mail->Body = "Your OTP code is: $otp. This code is valid for 10 minutes.";
        
        $mail->send();
        $_SESSION['email'] = $email;
        header("Location: otp_verification.html");
        exit();
    } catch (Exception $e) {
        echo "Email could not be sent. Error: {$mail->ErrorInfo}";
    }
}
?>
