<?php

include "connection.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode([
        "success" => false,
        "error" => "Data nahi aaya"
    ]);
    exit;
}

$id = $data["id"];
$name = $data["name"];
$category = $data["category"];
$brand = $data["brand"];
$modelNumber = $data["modelNumber"];
$serialNumber = $data["serialNumber"];
$stock = $data["stock"];
$price = $data["price"];

$sql = "UPDATE products
        SET product_name = ?,
            category = ?,
            brand = ?,
            model_number = ?,
            serial_number = ?,
            quantity = ?,
            price = ?
        WHERE product_id = ?";

$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssssssdi",
    $name,
    $category,
    $brand,
    $modelNumber,
    $serialNumber,
    $stock,
    $price,
    $id
);

if (mysqli_stmt_execute($stmt)) {

    echo json_encode([
        "success" => true,
        "message" => "Product updated successfully"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "error" => mysqli_stmt_error($stmt)
    ]);
}

?>