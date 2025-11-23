<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

// User info from session
$user_id = $_SESSION["user_id"];
$username = $_SESSION["username"];
$email = $_SESSION["email"];
$profile_image = $_SESSION["profile_image"] ?? "default-profile.png"; // default image
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Profile</title>
<link rel="icon" type="image/png" href="logo1.jpg">
<link rel="stylesheet" href="styles.css">
<style>
/* Reset & basic styles */
body { font-family: Arial, sans-serif; margin:0; padding:0; }

/* Navbar styles */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #043b2f;
    padding: 10px 20px;
    color: white;
    position: relative;
    flex-wrap: wrap;
}
.navbar .logo { font-size: 24px; font-weight: bold; }
.navbar .nav-links {
    display: flex;
    align-items: center;
    gap: 20px;
}
.navbar .nav-links a {
    text-decoration: none;
    color: white;
    font-weight: bold;
}
.navbar .nav-links a:hover { color: #036642; }

/* Profile section */
.navbar .profile {
    display: flex;
    align-items: center;
    cursor: pointer;
    position: relative;
}
.navbar .profile img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-right: 10px;
}
.navbar .dropdown {
    display: none;
    position: absolute;
    right: 0;
    top: 60px;
    background: white;
    color: black;
    border: 1px solid #ccc;
    border-radius: 8px;
    width: 250px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    padding: 15px;
    z-index: 10;
}
.navbar .dropdown p { margin: 5px 0; font-size: 14px; }
.navbar .dropdown a {
    display: block;
    padding: 8px 0;
    text-decoration: none;
    color: #043b2f;
    font-weight: bold;
}
.navbar .dropdown a:hover { color: #036642; }

/* Hamburger menu */
.hamburger {
    display: none;
    flex-direction: column;
    cursor: pointer;
    gap: 5px;
}
.hamburger div {
    width: 25px;
    height: 3px;
    background-color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .navbar .nav-links {
        display: none;
        flex-direction: column;
        width: 100%;
        background-color: #043b2f;
        margin-top: 10px;
        padding: 10px 0;
    }
    .navbar .nav-links a { padding: 10px 20px; }
    .hamburger { display: flex; }
}
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">Jumaspredict</div>

    <!-- Hamburger menu -->
    <div class="hamburger" onclick="toggleMenu()">
        <div></div>
        <div></div>
        <div></div>
    </div>

    <div class="nav-links" id="navLinks">
        <a href="profile.php">Home</a>
        <a href="news.php">News</a>
        <a href="premium.php">Premium</a>
        <a href="contact.php">Contact Us</a>
    </div>

    <div class="profile" onclick="toggleDropdown()">
        <span><?php echo htmlspecialchars($username); ?></span>
        <div class="dropdown" id="profileDropdown">
            <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>User ID:</strong> <?php echo htmlspecialchars($user_id); ?></p>
            <hr>
            <a href="profile.php">Homepage</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</div>

<script>
// Toggle profile dropdown
function toggleDropdown() {
    const dropdown = document.getElementById('profileDropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

// Close profile dropdown if clicked outside
window.onclick = function(event) {
    if (!event.target.closest('.profile')) {
        document.getElementById('profileDropdown').style.display = 'none';
    }
}

// Toggle hamburger menu
function toggleMenu() {
    const nav = document.getElementById('navLinks');
    nav.style.display = nav.style.display === 'flex' ? 'none' : 'flex';
}
</script>

</body>
</html>
