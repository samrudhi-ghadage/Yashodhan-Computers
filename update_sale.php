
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

$sale_id = (int)($data["sale_id"] ?? 0);
$customer_id = (int)($data["customer_id"] ?? 0);
$product_id = (int)($data["product_id"] ?? 0);
$quantity = (int)($data["quantity"] ?? 0);

$selling_price = (float)($data["selling_price"] ?? 0);
$total_amount = (float)($data["total_amount"] ?? 0);

$payment_method = $data["payment_method"] ?? "";
$payment_status = $data["payment_status"] ?? "";
$invoice_number = $data["invoice_number"] ?? "";

if ($sale_id <= 0 || $customer_id <= 0 || $product_id <= 0) {
    echo json_encode([
        "success" => false,
        "error" => "Invalid sale, customer or product"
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

mysqli_begin_transaction($con);

try {

    // Lock and get old sale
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
    $oldSale = mysqli_fetch_assoc($result);

    if (!$oldSale) {
        throw new Exception("Sale not found");
    }

    $oldProductId = (int)$oldSale["product_id"];
    $oldQuantity = (int)$oldSale["quantity"];

    // Lock the old product and new product in consistent order
    $productIds = array_unique([$oldProductId, $product_id]);
    sort($productIds);

    $stocks = [];

    foreach ($productIds as $pid) {
        $stockSql = "SELECT quantity
                     FROM products
                     WHERE product_id = ?
                     FOR UPDATE";

        $stockStmt = mysqli_prepare($con, $stockSql);

        if (!$stockStmt) {
            throw new Exception(mysqli_error($con));
        }

        mysqli_stmt_bind_param($stockStmt, "i", $pid);
        mysqli_stmt_execute($stockStmt);

        $stockResult = mysqli_stmt_get_result($stockStmt);
        $product = mysqli_fetch_assoc($stockResult);

        if (!$product) {
            throw new Exception("Product not found: " . $pid);
        }

        $stocks[$pid] = (int)$product["quantity"];
        mysqli_stmt_close($stockStmt);
    }

    $currentStock = $stocks[$product_id];
    $newStock = null;
    $finalStock = null;

    if ($oldProductId === $product_id) {

        // Return old sale quantity, then subtract new quantity
        $availableStock = $currentStock + $oldQuantity;

        if ($quantity > $availableStock) {
            throw new Exception(
                "Insufficient stock. Available stock: " . $availableStock
            );
        }

        $newStock = $availableStock - $quantity;

        $updateStockSql = "UPDATE products
                           SET quantity = ?
                           WHERE product_id = ?";

        $updateStockStmt = mysqli_prepare($con, $updateStockSql);

        if (!$updateStockStmt) {
            throw new Exception(mysqli_error($con));
        }

        mysqli_stmt_bind_param(
            $updateStockStmt,
            "ii",
            $newStock,
            $product_id
        );

        if (!mysqli_stmt_execute($updateStockStmt)) {
            throw new Exception(mysqli_stmt_error($updateStockStmt));
        }

        mysqli_stmt_close($updateStockStmt);

    } else {

        // Restore the old product stock
        $restoreSql = "UPDATE products
                       SET quantity = quantity + ?
                       WHERE product_id = ?";

        $restoreStmt = mysqli_prepare($con, $restoreSql);

        if (!$restoreStmt) {
            throw new Exception(mysqli_error($con));
        }

        mysqli_stmt_bind_param(
            $restoreStmt,
            "ii",
            $oldQuantity,
            $oldProductId
        );

        if (!mysqli_stmt_execute($restoreStmt)) {
            throw new Exception(mysqli_stmt_error($restoreStmt));
        }

        mysqli_stmt_close($restoreStmt);

        // Check and reduce the new product stock
        $newProductStock = $stocks[$product_id];

        if ($quantity > $newProductStock) {
            throw new Exception(
                "Insufficient stock. Available stock: " . $newProductStock
            );
        }

        $finalStock = $newProductStock - $quantity;

        $reduceSql = "UPDATE products
                      SET quantity = ?
                      WHERE product_id = ?";

        $reduceStmt = mysqli_prepare($con, $reduceSql);

        if (!$reduceStmt) {
            throw new Exception(mysqli_error($con));
        }

        mysqli_stmt_bind_param(
            $reduceStmt,
            "ii",
            $finalStock,
            $product_id
        );

        if (!mysqli_stmt_execute($reduceStmt)) {
            throw new Exception(mysqli_stmt_error($reduceStmt));
        }

        mysqli_stmt_close($reduceStmt);
    }

    // Update sale details
    $updateSaleSql = "UPDATE sales
                      SET customer_id = ?,
                          product_id = ?,
                          quantity = ?,
                          selling_price = ?,
                          total_amount = ?,
                          payment_method = ?,
                          payment_status = ?,
                          invoice_number = ?
                      WHERE sale_id = ?";

    $updateSaleStmt = mysqli_prepare($con, $updateSaleSql);

    if (!$updateSaleStmt) {
        throw new Exception(mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $updateSaleStmt,
        "iiiddsssi",
        $customer_id,
        $product_id,
        $quantity,
        $selling_price,
        $total_amount,
        $payment_method,
        $payment_status,
        $invoice_number,
        $sale_id
    );

    if (!mysqli_stmt_execute($updateSaleStmt)) {
        throw new Exception(mysqli_stmt_error($updateSaleStmt));
    }

    mysqli_stmt_close($updateSaleStmt);

    // Commit all changes
    if (!mysqli_commit($con)) {
        throw new Exception(mysqli_error($con));
    }

    echo json_encode([
        "success" => true,
        "message" => "Sale updated and stock adjusted successfully",
        "old_stock" => $currentStock,
        "old_quantity" => $oldQuantity,
        "new_quantity" => $quantity,
        "new_stock" => $newStock ?? $finalStock
    ]);

} catch (Throwable $e) {

    mysqli_rollback($con);

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}

?>
