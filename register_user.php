<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "juma", "Jumaa@123", "football_predictions");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_SESSION['email'] ?? '';
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    
    if (!$email) {
        die("Error: Email not found. Please restart the process.");
    }
    
    // Generate a 16-digit unique user ID
    $user_id = bin2hex(random_bytes(8));
    
    // Insert user into database
    $stmt = $conn->prepare("INSERT INTO users (user_id, email, username, password, is_verified) VALUES (?, ?, ?, ?, 1)");
    $stmt->bind_param("ssss", $user_id, $email, $username, $password);
    
    if ($stmt->execute()) {
        echo "Registration successful! You can now log in.";
        header("Location: login.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
}
?>
