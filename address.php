<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecommerce";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = 1; // Replace with the actual logged-in user ID (from session)
    $full_name = $_POST['full_name'];
    $phone_number = $_POST['phone_number'];
    $pincode = $_POST['pincode'];
    $state = $_POST['state'];
    $city = $_POST['city'];
    $house_number = $_POST['house_number'];
    $road_area = $_POST['road_area'];

    // Validate the inputs
    if (
        empty($full_name) || empty($phone_number) || empty($pincode) || 
        empty($state) || empty($city) || empty($house_number) || 
        empty($road_area)
    ) {
        die("Error: All fields are required.");
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO delivery_addresses (user_id, full_name, phone_number, pincode, state, city, house_number, road_area) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssss", $user_id, $full_name, $phone_number, $pincode, $state, $city, $house_number, $road_area);

    // Execute the query
    if ($stmt->execute()) {
        // Redirect to the next page (e.g., order summary)
        header("Location: order summary.html");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
