<?php

include "connection.php";

header("Content-Type: application/json");

$sql = "SELECT 
            s.sale_id,
            c.customer_name,
            p.product_name,
            s.quantity,
            s.selling_price,
            s.total_amount,
            s.payment_method,
            s.payment_status,
            s.invoice_number,
            s.sale_date
        FROM sales s
        LEFT JOIN customers c
            ON s.customer_id = c.customer_id
        LEFT JOIN products p
            ON s.product_id = p.product_id
        ORDER BY s.sale_id DESC";

$result = mysqli_query($con, $sql);

$sales = [];

while ($row = mysqli_fetch_assoc($result)) {
    $sales[] = $row;
}

echo json_encode($sales);

?>