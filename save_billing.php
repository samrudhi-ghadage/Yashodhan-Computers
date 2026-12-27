
<?php
header("Content-Type: application/json");
require_once "connection.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        throw new Exception("Invalid request.");
    }

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        throw new Exception("Invalid data received.");
    }

    $invoice = trim($data["invoiceNumber"] ?? "");
    $date = trim($data["invoiceDate"] ?? "");
    $customer = trim($data["customer"] ?? "");
    $mobile = trim($data["customerMobile"] ?? "");
    $productId = (int)($data["productId"] ?? 0);
    $model = trim($data["modelNumber"] ?? "");
    $serial = trim($data["serialNumber"] ?? "");
    $quantity = (int)($data["quantity"] ?? 0);
    $price = (float)($data["sellingPrice"] ?? 0);
    $discount = (float)($data["discount"] ?? 0);
    $gst = (float)($data["gst"] ?? 18);
    $paymentMethod = trim($data["paymentMethod"] ?? "");
    $paymentStatus = trim($data["paymentStatus"] ?? "");

    if (
        $invoice === "" || $customer === "" ||
        $productId <= 0 || $quantity <= 0 ||
        $price <= 0 || $discount < 0 || $gst < 0
    ) {
        throw new Exception("Please enter valid billing details.");
    }

    $total = round($quantity * $price, 2);

    if ($discount > $total) {
        throw new Exception("Discount cannot exceed total amount.");
    }

    $afterDiscount = $total - $discount;
    $finalAmount = round($afterDiscount * (1 + $gst / 100), 2);

    $invoiceDate = $date !== ""
        ? $date . " 00:00:00"
        : date("Y-m-d H:i:s");

    mysqli_begin_transaction($con);

    // Check available stock
    $stmt = mysqli_prepare(
        $con,
        "SELECT quantity FROM products
         WHERE product_id = ? FOR UPDATE"
    );
    mysqli_stmt_bind_param($stmt, "i", $productId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$product) {
        throw new Exception("Product not found.");
    }

    if ((int)$product["quantity"] < $quantity) {
        throw new Exception("Insufficient stock available.");
    }

    // Save invoice
    $stmt = mysqli_prepare(
        $con,
        "INSERT INTO billing
        (invoice_number, invoice_date, customer_name,
         customer_mobile, product_id, model_number,
         serial_number, quantity, selling_price,
         total_amount, discount, gst, final_amount,
         payment_method, payment_status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
       "ssssissidddddss",
        $invoice,
        $invoiceDate,
        $customer,
        $mobile,
        $productId,
        $model,
        $serial,
        $quantity,
        $price,
        $total,
        $discount,
        $gst,
        $finalAmount,
        $paymentMethod,
        $paymentStatus
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Reduce stock
    $stmt = mysqli_prepare(
        $con,
        "UPDATE products
         SET quantity = quantity - ?
         WHERE product_id = ?"
    );
    mysqli_stmt_bind_param($stmt, "ii", $quantity, $productId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_commit($con);

    echo json_encode([
        "success" => true,
        "message" => "Invoice saved successfully.",
        "invoiceNumber" => $invoice,
        "finalAmount" => $finalAmount
    ]);

} catch (Throwable $e) {
    if (isset($con) && $con instanceof mysqli) {
        try {
            mysqli_rollback($con);
        } catch (Throwable $ignored) {
        }
    }

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
?>
