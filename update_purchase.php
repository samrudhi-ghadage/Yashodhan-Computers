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

$id = (int)$data["id"];
$new_supplier_id = (int)$data["supplier_id"];
$new_product_id = (int)$data["product_id"];
$new_quantity = (int)$data["quantity"];

$purchase_price = (float)$data["purchase_price"];
$total_amount = (float)$data["total_amount"];

$payment_method = $data["payment_method"];
$payment_status = $data["payment_status"];
$invoice_number = $data["invoice_number"];


/* =========================
   VALIDATION
========================= */

if ($id <= 0 || $new_product_id <= 0 || $new_quantity <= 0) {

    echo json_encode([
        "success" => false,
        "error" => "Invalid purchase data"
    ]);

    exit;
}


/* =========================
   START TRANSACTION
========================= */

mysqli_begin_transaction($con);

try {

    /* =========================
       GET OLD PURCHASE
    ========================= */

    $oldSql = "SELECT product_id, quantity
               FROM purchases
               WHERE purchase_id = ?
               FOR UPDATE";

    $oldStmt = mysqli_prepare($con, $oldSql);

    if (!$oldStmt) {
        throw new Exception(mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $oldStmt,
        "i",
        $id
    );

    mysqli_stmt_execute($oldStmt);

    $oldResult = mysqli_stmt_get_result($oldStmt);

    if (mysqli_num_rows($oldResult) == 0) {
        throw new Exception("Purchase not found");
    }

    $oldPurchase = mysqli_fetch_assoc($oldResult);

    $old_product_id = (int)$oldPurchase["product_id"];
    $old_quantity = (int)$oldPurchase["quantity"];


    /* =========================
       UPDATE PURCHASE
    ========================= */

    $sql = "UPDATE purchases
            SET supplier_id = ?,
                product_id = ?,
                quantity = ?,
                purchase_price = ?,
                total_amount = ?,
                payment_method = ?,
                payment_status = ?,
                invoice_number = ?
            WHERE purchase_id = ?";

    $stmt = mysqli_prepare($con, $sql);

    if (!$stmt) {
        throw new Exception(mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "iiiddsssi",
        $new_supplier_id,
        $new_product_id,
        $new_quantity,
        $purchase_price,
        $total_amount,
        $payment_method,
        $payment_status,
        $invoice_number,
        $id
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception(mysqli_stmt_error($stmt));
    }


    /* =========================
       STOCK ADJUSTMENT
    ========================= */

    if ($old_product_id == $new_product_id) {

        /*
           Same product:
           Old quantity = 2
           New quantity = 3

           Difference = +1
        */

        $difference = $new_quantity - $old_quantity;

        $stockSql = "UPDATE products
                     SET quantity = quantity + ?
                     WHERE product_id = ?";

        $stockStmt = mysqli_prepare(
            $con,
            $stockSql
        );

        if (!$stockStmt) {
            throw new Exception(mysqli_error($con));
        }

        mysqli_stmt_bind_param(
            $stockStmt,
            "ii",
            $difference,
            $new_product_id
        );

        if (!mysqli_stmt_execute($stockStmt)) {
            throw new Exception(
                mysqli_stmt_error($stockStmt)
            );
        }

    } else {

        /*
           Product changed:

           Old product stock
           - old purchase quantity

           New product stock
           + new purchase quantity
        */


        $oldStockSql = "UPDATE products
                        SET quantity = quantity - ?
                        WHERE product_id = ?";

        $oldStockStmt = mysqli_prepare(
            $con,
            $oldStockSql
        );

        if (!$oldStockStmt) {
            throw new Exception(mysqli_error($con));
        }

        mysqli_stmt_bind_param(
            $oldStockStmt,
            "ii",
            $old_quantity,
            $old_product_id
        );

        if (!mysqli_stmt_execute($oldStockStmt)) {
            throw new Exception(
                mysqli_stmt_error($oldStockStmt)
            );
        }


        $newStockSql = "UPDATE products
                        SET quantity = quantity + ?
                        WHERE product_id = ?";

        $newStockStmt = mysqli_prepare(
            $con,
            $newStockSql
        );

        if (!$newStockStmt) {
            throw new Exception(mysqli_error($con));
        }

        mysqli_stmt_bind_param(
            $newStockStmt,
            "ii",
            $new_quantity,
            $new_product_id
        );

        if (!mysqli_stmt_execute($newStockStmt)) {
            throw new Exception(
                mysqli_stmt_error($newStockStmt)
            );
        }
    }


    /* =========================
       COMMIT
    ========================= */

    mysqli_commit($con);

    echo json_encode([
        "success" => true,
        "message" => "Purchase updated and stock adjusted successfully"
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