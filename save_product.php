<?php

include "connection.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode([
        "success" => false,
        "error" => "Data PHP tak nahi aaya"
    ]);
    exit;
}

$name = $data["name"];
$category = $data["category"];
$brand = $data["brand"];
$modelNumber = $data["modelNumber"];
$serialNumber = $data["serialNumber"];
$stock = $data["stock"];
$price = $data["price"];

$sql = "INSERT INTO products
(product_name, category, brand, model_number, serial_number, quantity, price)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "error" => mysqli_error($con)
    ]);
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    "sssssid",
    $name,
    $category,
    $brand,
    $modelNumber,
    $serialNumber,
    $stock,
    $price
);

if (mysqli_stmt_execute($stmt)) {

    echo json_encode([
        "success" => true,
        "message" => "Product saved successfully"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "error" => mysqli_stmt_error($stmt)
    ]);
}

?>