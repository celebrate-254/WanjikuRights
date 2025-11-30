<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page if the user is not logged in
    header("Location: login.php");
    exit();
}

// User is logged in, show the profile content
echo "Welcome, " . $_SESSION['username'] . "!";
?>
