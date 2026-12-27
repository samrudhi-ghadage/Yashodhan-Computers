<?php

include "connection.php";

header("Content-Type: application/json");

$sql = "SELECT purchase_id,
               supplier_id,
               product_id,
               quantity,
               purchase_price,
               total_amount,
               payment_method,
               payment_status,
               invoice_number,
               purchase_date
        FROM purchases
        ORDER BY purchase_id ASC";

$result = mysqli_query($con, $sql);

$purchases = [];

while ($row = mysqli_fetch_assoc($result)) {

    $purchases[] = $row;

}

echo json_encode($purchases);

?>