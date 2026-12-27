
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

$customer_id = (int)($data["customer_id"] ?? 0);
$product_id = (int)($data["product_id"] ?? 0);
$quantity = (int)($data["quantity"] ?? 0);

$selling_price = (float)($data["selling_price"] ?? 0);
$total_amount = (float)($data["total_amount"] ?? 0);

$payment_method = $data["payment_method"] ?? "";
$payment_status = $data["payment_status"] ?? "";
$invoice_number = $data["invoice_number"] ?? "";

if ($customer_id <= 0 || $product_id <= 0) {
    echo json_encode([
        "success" => false,
        "error" => "Customer and Product are required"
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

    // Check and lock current product stock
    $stockSql = "SELECT quantity
                 FROM products
                 WHERE product_id = ?
                 FOR UPDATE";

    $stockStmt = mysqli_prepare($con, $stockSql);

    if (!$stockStmt) {
        throw new Exception(mysqli_error($con));
    }

    mysqli_stmt_bind_param($stockStmt, "i", $product_id);

    if (!mysqli_stmt_execute($stockStmt)) {
        throw new Exception(mysqli_stmt_error($stockStmt));
    }

    $stockResult = mysqli_stmt_get_result($stockStmt);
    $product = mysqli_fetch_assoc($stockResult);

    mysqli_stmt_close($stockStmt);

    if (!$product) {
        throw new Exception("Product not found");
    }

    $currentStock = (int)$product["quantity"];

    // Check available stock
    if ($quantity > $currentStock) {
        throw new Exception(
            "Insufficient stock. Available stock: " . $currentStock
        );
    }

    // Save sale
    $sql = "INSERT INTO sales
            (customer_id, product_id, quantity, selling_price,
             total_amount, payment_method, payment_status, invoice_number)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($con, $sql);

    if (!$stmt) {
        throw new Exception(mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "iiiddsss",
        $customer_id,
        $product_id,
        $quantity,
        $selling_price,
        $total_amount,
        $payment_method,
        $payment_status,
        $invoice_number
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception(mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);

    // Reduce product stock
    $newStock = $currentStock - $quantity;

    $updateSql = "UPDATE products
                  SET quantity = ?
                  WHERE product_id = ?";

    $updateStmt = mysqli_prepare($con, $updateSql);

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
        throw new Exception(mysqli_stmt_error($updateStmt));
    }

    mysqli_stmt_close($updateStmt);

    // Commit sale and stock changes
    if (!mysqli_commit($con)) {
        throw new Exception(mysqli_error($con));
    }

    echo json_encode([
        "success" => true,
        "message" => "Sale saved and stock updated successfully",
        "old_stock" => $currentStock,
        "sold_quantity" => $quantity,
        "new_stock" => $newStock
    ]);

} catch (Throwable $e) {

    mysqli_rollback($con);

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}

?>
