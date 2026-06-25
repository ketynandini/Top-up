<?php
include 'koneksi.php';

$transaction_id = $_POST['transaction_id'];
$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];
$price = $_POST['price'];

$sql = "INSERT INTO transaction_details (transaction_id, product_id, quantity, price) VALUES ('$transaction_id', '$product_id', '$quantity', '$price')";

if ($conn->query($sql) === TRUE) {
    echo "New transaction detail created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
