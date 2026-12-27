<?php

include "connection.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data["sale_id"])) {
    echo json_encode([
        "success" => false,
        "error" => "Sale ID is required"
    ]);
    exit;
}

$sale_id = (int)$data["sale_id"];

mysqli_begin_transaction($con);

try {

    // 1. Get sale details
    $sql = "SELECT product_id, quantity
            FROM sales
            WHERE sale_id = ?
            FOR UPDATE";

    $stmt = mysqli_prepare($con, $sql);

    if (!$stmt) {
        throw new Exception(mysqli_error($con));
    }

    mysqli_stmt_bind_param($stmt, "i", $sale_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 0) {
        throw new Exception("Sale not found");
    }

    $sale = mysqli_fetch_assoc($result);

    $product_id = (int)$sale["product_id"];
    $quantity = (int)$sale["quantity"];


    // 2. Restore stock
    $stockSql = "UPDATE products
                 SET quantity = quantity + ?
                 WHERE product_id = ?";

    $stockStmt = mysqli_prepare($con, $stockSql);

    if (!$stockStmt) {
        throw new Exception(mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $stockStmt,
        "ii",
        $quantity,
        $product_id
    );

    if (!mysqli_stmt_execute($stockStmt)) {
        throw new Exception(
            mysqli_stmt_error($stockStmt)
        );
    }


    // 3. Delete sale
    $deleteSql = "DELETE FROM sales
                  WHERE sale_id = ?";

    $deleteStmt = mysqli_prepare($con, $deleteSql);

    if (!$deleteStmt) {
        throw new Exception(mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $deleteStmt,
        "i",
        $sale_id
    );

    if (!mysqli_stmt_execute($deleteStmt)) {
        throw new Exception(
            mysqli_stmt_error($deleteStmt)
        );
    }


    // 4. Save everything
    mysqli_commit($con);

    echo json_encode([
        "success" => true,
        "message" => "Sale deleted and stock restored successfully"
    ]);

} catch (Exception $e) {

    mysqli_rollback($con);

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}

?>