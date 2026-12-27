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
$mobile = $data["mobile"];
$email = $data["email"];
$company = $data["company"];
$address = $data["address"];

$sql = "INSERT INTO suppliers
        (supplier_name, mobile, email, company_name, address)
        VALUES (?, ?, ?, ?, ?)";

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
    "sssss",
    $name,
    $mobile,
    $email,
    $company,
    $address
);

if (mysqli_stmt_execute($stmt)) {

    echo json_encode([
        "success" => true,
        "message" => "Supplier saved successfully"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "error" => mysqli_stmt_error($stmt)
    ]);

}

?>