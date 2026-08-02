<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = $_POST["product_name"];
    $quantity = $_POST["quantity"];
    $price = $_POST["price"];
    $contact = $_POST["contact"];
    $place = $_POST["place"];

    // Upload image
    $targetDir = "uploads/";

    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {

        $stmt = $conn->prepare("INSERT INTO products(product_name, product_photo, quantity, price, contact, place) VALUES (?, ?, ?, ?, ?, ?)");

        $stmt->bind_param(
            "ssidss",
            $product_name,
            $targetFile,
            $quantity,
            $price,
            $contact,
            $place
        );

        if ($stmt->execute()) {
            echo "Product Added Successfully";
        } else {
            echo "Database Error";
        }

        $stmt->close();

    } else {

        echo "Image Upload Failed";

    }
}

$conn->close();
?>