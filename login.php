<?php
// Start session
session_start();

// Database connection parameters
$servername = "localhost";
$username = "root"; // Default username for localhost
$password = ""; // Default password for localhost
$dbname = "ecommerce";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get submitted data
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Validate input
    if (empty($user) || empty($pass)) {
        echo "<h3>Please fill in all fields.</h3>";
        exit();
    }

    // Prepare and execute SQL query to find the user
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // User exists, verify password
        $row = $result->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            // Password is correct
            $_SESSION['username'] = $user;
            echo "<h3>Login successful! Redirecting...</h3>";
            header("Refresh:2; url=homepage.html"); // Redirect to welcome page
            exit();
        } else {
            echo "<h3>Invalid password. Please try again.</h3>";
        }
    } else {
        echo "<h3>No user found with that username. Please register.</h3>";
    }

    $stmt->close();
} else {
    echo "<h3>Access login form first.</h3>";
}

$conn->close();
?>
