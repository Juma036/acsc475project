<?php
session_start();

// Db connection
$conn = new mysqli("localhost", "juma", "Jumaa@123", "football_predictions");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Checks if the form is submitted from login.html
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identifier = trim($_POST['identifier']);
    $password = $_POST['password'];

    // Check if user exists in a database on the table users
    $sql = "SELECT * FROM users WHERE email = ? OR user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();

    // Validate user 
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Ensure the email is verified
        if ($user['is_verified'] == 0) {
            echo "⚠️ Error: You must verify your email first.";
            exit();
        }

        // Check if password is correct
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];

            // Redirect to profile
            header("Location: profile.php");
            exit();
        } else {
            echo "❌ Invalid email/user ID or password!";
        }
    } else {
        echo "❌ Invalid email/user ID or password!";
    }

    $stmt->close();
}

$conn->close();
?>
