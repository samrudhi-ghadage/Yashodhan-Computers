<?php
include "connection.php";

// Total Products
$totalProducts = 0;
$result = $con->query("SELECT COUNT(*) AS total FROM products");
if ($result) {
    $totalProducts = $result->fetch_assoc()['total'];
}

// Total Stock
$totalStock = 0;
$result = $con->query("SELECT COALESCE(SUM(quantity), 0) AS total FROM products");
if ($result) {
    $totalStock = $result->fetch_assoc()['total'];
}

// Total Customers
$totalCustomers = 0;
$result = $con->query("SELECT COUNT(*) AS total FROM customers");
if ($result) {
    $totalCustomers = $result->fetch_assoc()['total'];
}

// Low Stock
$lowStock = 0;
$result = $con->query("SELECT COUNT(*) AS total FROM products WHERE quantity <= 5");
if ($result) {
    $lowStock = $result->fetch_assoc()['total'];
}

// Recent Sales
$recentSales = $con->query(
    "SELECT * FROM sales ORDER BY sale_id DESC LIMIT 5"
);

// Low Stock Products
$lowStockList = $con->query(
    "SELECT product_id, product_name, quantity
     FROM products
     WHERE quantity <= 5
     ORDER BY quantity ASC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - Yashodhan Computers</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f6fb;
    color: #26334d;
}

/* SIDEBAR NAVBAR */
.sidebar {
    width: 264px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    padding: 24px 16px;
    background: #1e2a3b;
    color: white;
    overflow-y: auto;
    box-shadow: 4px 0 18px rgba(0,0,0,0.08);
}

.sidebar h2 {
    text-align: left;
    font-size: 21px;
    line-height: 1.4;
    margin: 6px 0 30px;
    color: white;
}

.sidebar h2 span {
    color: #79ddff;
}

.menu-title {
    font-size: 11px;
    letter-spacing: 2px;
    color: #a9bddf;
    padding: 0 12px;
    margin-bottom: 12px;
}

.sidebar a {
    display: block;
    color: #f1f5f9;
    text-decoration: none;
    padding: 14px 16px;
    margin-bottom: 7px;
    border-radius: 9px;
    font-size: 15px;
    transition: 0.25s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #344459;
    color: white;
}

/* MAIN AREA */
.main {
    margin-left: 264px;
    padding: 30px;
    min-height: 100vh;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.main h1 {
    font-size: 31px;
    color: #192c50;
    margin-bottom: 8px;
}

.subtitle {
    color: #7b879b;
    font-size: 15px;
}

.shop-label {
    padding: 12px 18px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 20px #203c6710;
    font-weight: 600;
    color: #3b5480;
}

/* WELCOME BANNER */
.welcome {
    padding: 27px 28px;
    margin-bottom: 27px;
    border-radius: 18px;
    background: linear-gradient(110deg, #355bdd, #785be5);
    color: white;
    box-shadow: 0 12px 28px #536be32e;
}

.welcome h2 {
    font-size: 24px;
    margin-bottom: 10px;
}

.welcome p {
    color: #edf0ff;
    line-height: 1.7;
    font-size: 14px;
}

/* DASHBOARD CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 19px;
    margin-bottom: 28px;
}

.card {
    position: relative;
    overflow: hidden;
    background: white;
    padding: 23px 20px;
    border-radius: 15px;
    border: 1px solid #e9eef8;
    box-shadow: 0 6px 22px #263f6a0c;
    transition: 0.25s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 30px #263f6a1b;
}

.card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: #4361ee;
}

.card:nth-child(2)::before {
    background: #10b981;
}

.card:nth-child(3)::before {
    background: #f59e0b;
}

.card:nth-child(4)::before {
    background: #ec4899;
}

.card-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    border-radius: 13px;
    font-size: 24px;
    margin-bottom: 17px;
}

.icon-blue { background: #e8efff; }
.icon-green { background: #e1f8ee; }
.icon-orange { background: #fff0dc; }
.icon-pink { background: #fbe8f3; }

.card h3 {
    color: #77849a;
    font-size: 14px;
    margin-bottom: 12px;
}

.card p {
    font-size: 32px;
    font-weight: 800;
    color: #1c3158;
}

/* TABLE SECTIONS */
.section {
    background: white;
    padding: 24px;
    margin-bottom: 25px;
    border: 1px solid #e9eef8;
    border-radius: 16px;
    box-shadow: 0 7px 25px #263f6a0c;
    overflow-x: auto;
}

.section h2 {
    font-size: 20px;
    color: #1b2e50;
    margin-bottom: 18px;
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin-top: 12px;
    min-width: 650px;
}

th {
    background: #edf2ff;
    color: #43577e;
    padding: 15px 13px;
    text-align: left;
    font-size: 13px;
    border-bottom: 1px solid #dce5f6;
}

td {
    padding: 16px 13px;
    border-bottom: 1px solid #edf1f7;
    color: #43516a;
    font-size: 14px;
}

tr:hover td {
    background: #f6f8ff;
}

.stock-badge {
    display: inline-block;
    background: #fff0dc;
    color: #b66b08;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.empty {
    color: #8491a7;
    padding: 14px 0;
}

.footer {
    text-align: center;
    color: #8995aa;
    font-size: 12px;
    padding: 12px 0;
}

/* RESPONSIVE */
@media (max-width: 1150px) {
    .cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 700px) {
    .sidebar {
        width: 175px;
        padding: 18px 9px;
    }

    .sidebar h2 {
        font-size: 15px;
    }

    .sidebar a {
        font-size: 13px;
        padding: 12px 8px;
    }

    .main {
        margin-left: 175px;
        padding: 15px;
    }

    .main h1 {
        font-size: 25px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .welcome {
        padding: 20px;
    }

    .section {
        padding: 16px;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h2>💻 Yashodhan<br><span>Computers</span></h2>

    <div class="menu-title">MAIN MENU</div>

    <a href="index.php" class="active">🏠 Dashboard</a>
    <a href="products.php">💻 Products</a>
    <a href="customers.php">👥 Customers</a>
    <a href="suppliers.php">🏭 Suppliers</a>
    <a href="purchase.php">🛒 Purchase</a>
    <a href="sales.php">💰 Sales</a>
    <a href="billing.php">🧾 Billing</a>
    <a href="stock.php">📦 Stock</a>
    <a href="reports.php">📊 Reports</a>
    <a href="logout.php">🚪 Logout</a>

</div>

<!-- DASHBOARD CONTENT -->
<div class="main">

    <div class="topbar">
        <div>
            <h1>Dashboard Overview</h1>
            <p class="subtitle">
                Welcome to Yashodhan Computers Management System.
            </p>
        </div>

        <div class="shop-label">💻 Yashodhan Computers</div>
    </div>

    <div class="welcome">
        <h2>Hello, Welcome Back! 👋</h2>
        <p>Manage your products, customers, sales and stock from one place.</p>
    </div>

    <!-- CARDS -->
    <div class="cards">

        <div class="card">
            <div class="card-icon icon-blue">💻</div>
            <h3>Total Products</h3>
            <p><?php echo (int)$totalProducts; ?></p>
        </div>

        <div class="card">
            <div class="card-icon icon-green">📦</div>
            <h3>Stock Quantity</h3>
            <p><?php echo (int)$totalStock; ?></p>
        </div>

        <div class="card">
            <div class="card-icon icon-orange">👥</div>
            <h3>Total Customers</h3>
            <p><?php echo (int)$totalCustomers; ?></p>
        </div>

        <div class="card">
            <div class="card-icon icon-pink">⚠️</div>
            <h3>Low Stock Products</h3>
            <p><?php echo (int)$lowStock; ?></p>
        </div>

    </div>

    <!-- RECENT SALES -->
    <div class="section">
        <h2>💰 Recent Sales</h2>

        <?php if ($recentSales && $recentSales->num_rows > 0) { ?>

            <table>
                <thead>
                    <tr>
                        <?php
                        foreach ($recentSales->fetch_fields() as $field) {
                            echo "<th>" .
                                htmlspecialchars($field->name) .
                                "</th>";
                        }
                        ?>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $recentSales->data_seek(0);

                    while ($sale = $recentSales->fetch_assoc()) {
                        echo "<tr>";

                        foreach ($sale as $value) {
                            echo "<td>" .
                                htmlspecialchars((string)($value ?? "")) .
                                "</td>";
                        }

                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>

        <?php } else { ?>

            <p class="empty">No sales records found.</p>

        <?php } ?>
    </div>

    <!-- LOW STOCK -->
    <div class="section">
        <h2>⚠️ Low Stock Products</h2>

        <?php if ($lowStockList && $lowStockList->num_rows > 0) { ?>

            <table>
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($product = $lowStockList->fetch_assoc()) { ?>
                        <tr>
                            <td>
                                <?php echo (int)$product['product_id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($product['product_name']); ?>
                            </td>

                            <td>
                                <span class="stock-badge">
                                    <?php echo (int)$product['quantity']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        <?php } else { ?>

            <p class="empty">All products have sufficient stock. ✅</p>

        <?php } ?>
    </div>

    <div class="footer">
        © <?php echo date("Y"); ?>
        Yashodhan Computers | Management System
    </div>

</div>

</body>
</html>