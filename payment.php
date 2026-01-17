<?php
// Database connection
$servername = "localhost"; // Change if necessary
$username = "root";        // Your MySQL username
$password = "";            // Your MySQL password
$dbname = "ecommerce";     // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_method = $_POST['payment_method'];
    $card_number = isset($_POST['card_number']) ? $_POST['card_number'] : null;
    $expiry_date = isset($_POST['expiry_date']) ? $_POST['expiry_date'] : null;
    $cvv = isset($_POST['cvv']) ? $_POST['cvv'] : null;

    // Prepare and bind the SQL statement
    $stmt = $conn->prepare("INSERT INTO PaymentDetails (payment_method, card_number, expiry_date, cvv) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $payment_method, $card_number, $expiry_date, $cvv);

    // Execute the statement
    if ($stmt->execute()) {
        // Redirect to the next page after success
        header("Location: succesful.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
