<?php

include "connection.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$id = $data["id"];

$sql = "DELETE FROM products WHERE product_id = ?";

$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    echo json_encode([
        "success" => true,
        "message" => "Product deleted successfully"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "error" => mysqli_stmt_error($stmt)
    ]);

}

?>