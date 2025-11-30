<?php
// Start the session
session_start();

// Include the database connection
include 'includes/db_connection.php';

// Get the form data
$email = $_POST['email'];
$password = $_POST['password'];

// Check if the user exists in the database
$query = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // Verify the password
    if (password_verify($password, $user['password'])) {
        // Start a session and store user info
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // Redirect the user to the homepage (or any other page you want)
        header("Location: index.php"); // You can change this to the desired page URL
        exit(); // Make sure to call exit after header to stop script execution
    } else {
        echo "Invalid password.";
    }
} else {
    echo "No user found with that email.";
}

$stmt->close();
$conn->close();
?>
