<?php

include "connection.php";

header("Content-Type: application/json");

$sql = "SELECT product_id, product_name, category, brand,
               model_number, serial_number, quantity, price
        FROM products
        ORDER BY product_id ASC";

$result = mysqli_query($con, $sql);

$products = [];

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

echo json_encode($products);

?>