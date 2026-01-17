<?php
// Connection parameters (update with your own credentials)
$host = 'localhost';
$dbname = 'ecommerce';
$username = 'root'; // Use your MySQL username
$password = ''; // Use your MySQL password

try {
    // Create a PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if form data is received via POST
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Retrieve form data
        $product_name = $_POST['product_name'];
        $platform = $_POST['platform'];
        $price = $_POST['price'];
        $delivery_time = $_POST['delivery_time'];
        $ratings = $_POST['ratings'];
        $reviews = $_POST['reviews'];
        $image_url = $_POST['image_url'];

        // Prepare an insert SQL statement
        $stmt = $pdo->prepare("INSERT INTO products (product_name, platform, price, delivery_time, ratings, reviews, image_url) 
                               VALUES (:product_name, :platform, :price, :delivery_time, :ratings, :reviews, :image_url)");

        // Bind parameters
        $stmt->bindParam(':product_name', $product_name);
        $stmt->bindParam(':platform', $platform);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':delivery_time', $delivery_time);
        $stmt->bindParam(':ratings', $ratings);
        $stmt->bindParam(':reviews', $reviews);
        $stmt->bindParam(':image_url', $image_url);

        // Execute the query
        if ($stmt->execute()) {
            echo "Product added successfully!";
        } else {
            echo "Error adding product!";
        }
    }
} catch (PDOException $e) {
    // Catch any errors and display them
    echo "Error: " . $e->getMessage();
}
?>
