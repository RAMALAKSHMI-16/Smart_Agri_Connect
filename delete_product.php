<?php
include("db.php");

if(isset($_GET["id"])){

    $id = $_GET["id"];

    // Delete image first
    $result = $conn->query("SELECT product_photo FROM products WHERE id=$id");

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();

        if(file_exists($row["product_photo"])){
            unlink($row["product_photo"]);
        }

    }

    // Delete product
    $conn->query("DELETE FROM products WHERE id=$id");

}

header("Location: buy_products.html");
exit();
?>