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

$sql = "DELETE FROM purchases
        WHERE purchase_id = ?";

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
    "i",
    $id
);

if (mysqli_stmt_execute($stmt)) {

    echo json_encode([
        "success" => true,
        "message" => "Purchase deleted successfully"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "error" => mysqli_stmt_error($stmt)
    ]);

}

?>