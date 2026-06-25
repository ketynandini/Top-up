<?php
include 'koneksi.php';

$product_name = $_POST['product_name'];
$product_name = $_POST['product_name'];
$game_name = $_POST['game_name'];
$price = $_POST['price'];

$sql = "INSERT INTO products (product_name, game_name, price) VALUES ('$product_name', '$game_name', '$price')";

if ($conn->query($sql) === TRUE) {
    echo "New product created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
