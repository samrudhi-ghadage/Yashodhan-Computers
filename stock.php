
<?php
include "connection.php";

// Total Products
$productResult = mysqli_query(
    $con,
    "SELECT COUNT(*) AS total FROM products"
);
$totalProducts = mysqli_fetch_assoc($productResult)['total'];

// Total Stock
$stockResult = mysqli_query(
    $con,
    "SELECT COALESCE(SUM(quantity), 0) AS total FROM products"
);
$totalStock = mysqli_fetch_assoc($stockResult)['total'];

// Low Stock: quantity from 1 to 4
$lowResult = mysqli_query(
    $con,
    "SELECT COUNT(*) AS total FROM products WHERE quantity BETWEEN 1 AND 4"
);
$lowStock = mysqli_fetch_assoc($lowResult)['total'];

// Out of Stock
$outResult = mysqli_query(
    $con,
    "SELECT COUNT(*) AS total FROM products WHERE quantity <= 0"
);
$outStock = mysqli_fetch_assoc($outResult)['total'];

// Product List
$productsResult = mysqli_query(
    $con,
    "SELECT product_id, product_name, category, quantity
     FROM products
     ORDER BY product_id ASC"
);

if (!$productsResult) {
    die("Product query error: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock - Yashodhan Computers</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .stock-status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-available {
            color: #15803d;
            background: #dcfce7;
        }

        .status-low {
            color: #a16207;
            background: #fef3c7;
        }

        .status-out {
            color: #b91c1c;
            background: #fee2e2;
        }

        .stock-search {
            margin: 20px 0;
        }

        .stock-search input {
            width: 100%;
            max-width: 400px;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            box-sizing: border-box;
        }

        .stock-table-wrapper {
            overflow-x: auto;
        }

        .stock-table-wrapper table {
            width: 100%;
            border-collapse: collapse;
        }

        .stock-table-wrapper th,
        .stock-table-wrapper td {
            padding: 14px 12px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .stock-table-wrapper th {
            background: #f1f5f9;
        }

        .no-stock-data {
            padding: 20px;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>💻 Yashodhan Computers</h2>

        <a href="index.php">🏠 Dashboard</a>
        <a href="products.php">💻 Products</a>
        <a href="customers.php">👥 Customers</a>
        <a href="suppliers.php">🏭 Suppliers</a>
        <a href="purchase.php">🛒 Purchase</a>
        <a href="sales.php">💰 Sales</a>
        <a href="stock.php" class="active">📦 Stock</a>
        <a href="billing.php">🧾 Billing</a>
        <a href="reports.php">📊 Reports</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main">

        <div class="page-header">
            <div>
                <h1>Stock Management</h1>
                <p>Manage and monitor product stock</p>
            </div>
        </div>

        <!-- Stock Summary Cards -->
        <div class="cards">

            <div class="card">
                <h3>Total Products</h3>
                <p><?php echo number_format((int)$totalProducts); ?></p>
            </div>

            <div class="card">
                <h3>Total Stock</h3>
                <p><?php echo number_format((int)$totalStock); ?></p>
            </div>

            <div class="card">
                <h3>Low Stock</h3>
                <p><?php echo number_format((int)$lowStock); ?></p>
            </div>

            <div class="card">
                <h3>Out of Stock</h3>
                <p><?php echo number_format((int)$outStock); ?></p>
            </div>

        </div>

        <!-- Search -->
        <div class="stock-search">
            <input
                type="text"
                id="searchStock"
                placeholder="Search product..."
                onkeyup="searchStock()"
            >
        </div>

        <!-- Product Stock Table -->
        <div class="section-box">
            <h2>Product Stock</h2>

            <div class="stock-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Current Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($productsResult) > 0) { ?>

                            <?php while ($row = mysqli_fetch_assoc($productsResult)) { 
                                $quantity = (int)$row['quantity'];

                                if ($quantity <= 0) {
                                    $status = "Out of Stock";
                                    $statusClass = "status-out";
                                } elseif ($quantity <= 4) {
                                    $status = "Low Stock";
                                    $statusClass = "status-low";
                                } else {
                                    $status = "Available";
                                    $statusClass = "status-available";
                                }
                            ?>
                                <tr>
                                    <td>
                                        <?php echo (int)$row['product_id']; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['product_name']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['category']); ?>
                                    </td>

                                    <td>
                                        <?php echo $quantity; ?>
                                    </td>

                                    <td>
                                        <span class="stock-status <?php echo $statusClass; ?>">
                                            <?php echo $status; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php } ?>

                        <?php } else { ?>
                            <tr>
                                <td colspan="5" class="no-stock-data">
                                    No products found.
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Search Function -->
    <script>
        function searchStock() {
            const searchText = document
                .getElementById("searchStock")
                .value
                .toLowerCase();

            const rows = document.querySelectorAll(
                ".stock-table-wrapper tbody tr"
            );

            rows.forEach(function(row) {
                const productName = row.cells[1].innerText.toLowerCase();
                const category = row.cells[2].innerText.toLowerCase();

                row.style.display =
                    productName.includes(searchText) ||
                    category.includes(searchText)
                    ? ""
                    : "none";
            });
        }
    </script>

</body>
</html>
