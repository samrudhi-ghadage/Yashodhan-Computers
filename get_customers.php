<?php

include "connection.php";

header("Content-Type: application/json");

$sql = "SELECT customer_id, customer_name, mobile, email, city
        FROM customers
        ORDER BY customer_id ASC";

$result = mysqli_query($con, $sql);

$customers = [];

while ($row = mysqli_fetch_assoc($result)) {

    $customers[] = $row;

}

echo json_encode($customers);

?>