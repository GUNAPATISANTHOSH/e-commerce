<?php
// Database connection
$servername = "localhost"; // Change if necessary
$username = "root";        // Your MySQL username
$password = "";            // Your MySQL password
$dbname = "ecommerce";      // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully.<br>";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Generate unique Order ID
    $order_id = uniqid('ORD-'); // Example: ORD-64a1bc9ef

    // Sample data (Replace with actual form inputs)
    $total_amount = 95.20; // This should be calculated dynamically
    $delivery_date = date('Y-m-d', strtotime('+3 days')); // 3 days from today

    // Logging values
    echo "Order ID: $order_id, Total Amount: $total_amount, Delivery Date: $delivery_date<br>";

    // Prepare and bind the SQL statement
    $stmt = $conn->prepare("INSERT INTO Orders (order_id, total_amount, delivery_date) VALUES (?, ?, ?)");
    $stmt->bind_param("sds", $order_id, $total_amount, $delivery_date);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Payment details saved successfully!";
        header("Location: confirmation.php?order_id=$order_id&total=$total_amount&delivery_date=$delivery_date");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
