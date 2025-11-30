<?php
session_start();

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // Redirect to the homepage if the user is already logged in
    header("Location: index.php"); // Or the appropriate page
    exit();
}
?>

<!-- Login form HTML here -->
