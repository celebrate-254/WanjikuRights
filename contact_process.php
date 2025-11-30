<?php
// Database connection settings
$servername = "localhost"; // Your MySQL server
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password (if any)
$dbname = "wanjiku_right"; // The database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Validate and sanitize inputs (optional but recommended)
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $message = mysqli_real_escape_string($conn, $message);

    // Prepare SQL statement to insert form data
    $sql = "INSERT INTO submissions (name, email, message) VALUES ('$name', '$email', '$message')";

    // Execute the query
    if ($conn->query($sql) === TRUE) {
        // If successful, redirect back to the form or show a success message
        echo "<p>Thank you for your message. We will get back to you soon!</p>";
        echo "<p><a href='index.php'>Go back to the contact page</a></p>";
    } else {
        // If there was an error, show the error message
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close the database connection
    $conn->close();
} else {
    // If not a POST request, show an error
    echo "Invalid request method.";
}
?>
