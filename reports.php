
<?php
include "connection.php";

// Product count
$productResult = mysqli_query(
    $con,
    "SELECT COUNT(*) AS total FROM products"
);
$totalProducts = mysqli_fetch_assoc($productResult)['total'];

// Available stock
$stockResult = mysqli_query(
    $con,
    "SELECT COALESCE(SUM(quantity), 0) AS total FROM products"
);
$totalStock = mysqli_fetch_assoc($stockResult)['total'];

// Total invoices and billed amount
$billingResult = mysqli_query(
    $con,
    "SELECT COUNT(*) AS invoices,
            COALESCE(SUM(final_amount), 0) AS amount
     FROM billing"
);
$billingData = mysqli_fetch_assoc($billingResult);

// Latest 10 invoices
$recentResult = mysqli_query(
    $con,
    "SELECT invoice_number, invoice_date, customer_name,
            final_amount, payment_status
     FROM billing
     ORDER BY billing_id DESC
     LIMIT 10"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reports - Yashodhan Computers</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .report-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 22px;
            margin: 28px 0;
        }

        .report-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 14px;
            border: 1px solid #e5eaf2;
            border-left: 5px solid #3867d6;
            box-shadow: 0 5px 18px rgba(30, 41, 59, 0.07);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .report-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 24px rgba(30, 41, 59, 0.12);
        }

        .report-card:nth-child(2) {
            border-left-color: #20bf6b;
        }

        .report-card:nth-child(3) {
            border-left-color: #f7b731;
        }

        .report-card:nth-child(4) {
            border-left-color: #8854d0;
        }

        .report-card h3 {
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
            margin: 0 0 14px;
        }

        .report-card p {
            color: #1e293b;
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .report-section {
            background: #ffffff;
            padding: 26px;
            margin-top: 25px;
            border: 1px solid #e5eaf2;
            border-radius: 14px;
            box-shadow: 0 5px 18px rgba(30, 41, 59, 0.06);
            overflow-x: auto;
        }

        .report-section h2 {
            color: #1e293b;
            font-size: 21px;
            margin: 0 0 20px;
        }

        .report-section table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-section th {
            background: #edf3ff;
            color: #243b64;
            padding: 15px 13px;
            text-align: left;
            font-size: 13px;
            border-bottom: 2px solid #dbe5f5;
        }

        .report-section td {
            color: #334155;
            padding: 15px 13px;
            border-bottom: 1px solid #edf0f5;
            font-size: 14px;
        }

        .report-section tbody tr:hover {
            background: #f7faff;
        }

        .report-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 22px;
        }

        .report-actions button {
            padding: 12px 22px;
            background: #3867d6;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(56, 103, 214, 0.2);
        }

        .report-actions button:hover {
            background: #244fb5;
        }

        @media (max-width: 600px) {
            .report-section {
                padding: 15px;
            }

            .report-card p {
                font-size: 23px;
            }
        }

        @media print {
            .sidebar,
            .report-actions {
                display: none !important;
            }

            .main {
                margin: 0 !important;
                padding: 0 !important;
            }

            body {
                background: white !important;
            }

            .report-card,
            .report-section {
                box-shadow: none !important;
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>
        <span class="computer-icon">💻</span>
        Yashodhan Computers
    </h2>

    <a href="index.php">🏠 Dashboard</a>
    <a href="products.php">💻 Products</a>
    <a href="customers.php">👥 Customers</a>
    <a href="suppliers.php">🏭 Suppliers</a>
    <a href="purchase.php">🛒 Purchase</a>
    <a href="sales.php">💰 Sales</a>
    <a href="stock.php">📦 Stock</a>
    <a href="billing.php">🧾 Billing</a>
    <a href="reports.php">📊 Reports</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

    <div class="page-header">
        <div>
            <h1>Reports & Analytics</h1>
            <p>Yashodhan Computers — Business Summary</p>
        </div>
    </div>

    <!-- Report Summary Cards -->
    <div class="report-cards">

        <div class="report-card">
            <h3>📦 Total Products</h3>
            <p>
                <?php echo number_format((int)$totalProducts); ?>
            </p>
        </div>

        <div class="report-card">
            <h3>🗃️ Available Stock</h3>
            <p>
                <?php echo number_format((int)$totalStock); ?>
            </p>
        </div>

        <div class="report-card">
            <h3>🧾 Total Invoices</h3>
            <p>
                <?php echo number_format((int)$billingData['invoices']); ?>
            </p>
        </div>

        <div class="report-card">
            <h3>💰 Total Billed Amount</h3>
            <p>
                ₹<?php echo number_format((float)$billingData['amount'], 2); ?>
            </p>
        </div>

    </div>

    <!-- Recent Invoice Report -->
    <div class="report-section">

        <h2>🧾 Recent Invoice Report</h2>

        <table>
            <thead>
                <tr>
                    <th>Invoice No.</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Final Amount</th>
                    <th>Payment Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($recentResult && mysqli_num_rows($recentResult) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($recentResult)) { ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($row['invoice_number'] ?? ''); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['invoice_date'] ?? ''); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['customer_name'] ?? ''); ?>
                            </td>

                            <td>
                                ₹<?php echo number_format((float)$row['final_amount'], 2); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['payment_status'] ?? ''); ?>
                            </td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>
                    <tr>
                        <td colspan="5">No invoices found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Print Report Button -->
        <div class="report-actions">
            <button type="button" onclick="window.print()">
                🖨️ Print Report
            </button>
        </div>

    </div>

</div>

</body>
</html>
