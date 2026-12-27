<?php

include "connection.php";

header("Content-Type: application/json");

$sql = "SELECT supplier_id, supplier_name, mobile, email, company_name, address
        FROM suppliers
        ORDER BY supplier_id ASC";

$result = mysqli_query($con, $sql);

$suppliers = [];

while ($row = mysqli_fetch_assoc($result)) {

    $suppliers[] = $row;

}

echo json_encode($suppliers);

?>