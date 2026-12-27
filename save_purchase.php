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

$supplier_id = (int)$data["supplier_id"];
$product_id = (int)$data["product_id"];
$quantity = (int)$data["quantity"];
$purchase_price = (float)$data["purchase_price"];
$total_amount = (float)$data["total_amount"];

$payment_method = $data["payment_method"];
$payment_status = $data["payment_status"];
$invoice_number = $data["invoice_number"];


/* =========================
   VALIDATION
========================= */

if ($supplier_id <= 0 || $product_id <= 0) {
    echo json_encode([
        "success" => false,
        "error" => "Supplier and Product are required"
    ]);
    exit;
}

if ($quantity <= 0) {
    echo json_encode([
        "success" => false,
        "error" => "Quantity must be greater than 0"
    ]);
    exit;
}


/* =========================
   START TRANSACTION
========================= */

mysqli_begin_transaction($con);

try {

    /* =========================
       CHECK CURRENT STOCK
    ========================= */

    $stockSql = "SELECT quantity
                 FROM products
                 WHERE product_id = ?
                 FOR UPDATE";

    $stockStmt = mysqli_prepare($con, $stockSql);

    if (!$stockStmt) {
        throw new Exception(mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $stockStmt,
        "i",
        $product_id
    );

    mysqli_stmt_execute($stockStmt);

    $stockResult = mysqli_stmt_get_result($stockStmt);

    if (mysqli_num_rows($stockResult) == 0) {
        throw new Exception("Product not found");
    }

    $product = mysqli_fetch_assoc($stockResult);

    $oldStock = (int)$product["quantity"];


    /* =========================
       SAVE PURCHASE
    ========================= */

    $sql = "INSERT INTO purchases
            (
                supplier_id,
                product_id,
                quantity,
                purchase_price,
                total_amount,
                payment_method,
                payment_status,
                invoice_number
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($con, $sql);

    if (!$stmt) {
        throw new Exception(mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "iiiddsss",
        $supplier_id,
        $product_id,
        $quantity,
        $purchase_price,
        $total_amount,
        $payment_method,
        $payment_status,
        $invoice_number
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception(mysqli_stmt_error($stmt));
    }


    /* =========================
       INCREASE STOCK
    ========================= */

    $newStock = $oldStock + $quantity;

    $updateSql = "UPDATE products
                  SET quantity = ?
                  WHERE product_id = ?";

    $updateStmt = mysqli_prepare(
        $con,
        $updateSql
    );

    if (!$updateStmt) {
        throw new Exception(mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $updateStmt,
        "ii",
        $newStock,
        $product_id
    );

    if (!mysqli_stmt_execute($updateStmt)) {
        throw new Exception(
            mysqli_stmt_error($updateStmt)
        );
    }


    /* =========================
       SAVE EVERYTHING
    ========================= */

    mysqli_commit($con);

    echo json_encode([
        "success" => true,
        "message" => "Purchase saved and stock updated successfully",
        "old_stock" => $oldStock,
        "purchased_quantity" => $quantity,
        "new_stock" => $newStock
    ]);

}


/* =========================
   ERROR
========================= */

catch (Exception $e) {

    mysqli_rollback($con);

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}

?>