<?php
include "connection.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales - Yashodhan Computers</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .sales-records-box {
            width: 100%;
            box-sizing: border-box;
        }

        .section-header {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 30px;
            margin-bottom: 20px;
            width: 100%;
            box-sizing: border-box;
        }

        .section-header h2 {
            margin: 0;
        }

        .sales-search {
            width: 250px;
            height: 40px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
            background: #ffffff;
            color: #334155;
            box-sizing: border-box;
        }

        .sales-search:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.10);
        }

        .sales-search::placeholder {
            color: #94a3b8;
        }

        .sales-records-box .table-container {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            box-sizing: border-box;
        }

        .sales-records-box table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
        }

        .sale-button-container {
            width: 100%;
            display: block;
            text-align: left;
            margin-top: 20px;
        }

        .sale-button-container .save-btn {
            display: inline-block;
            margin: 0;
        }

        @media (max-width: 700px) {
            .section-header {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }

            .sales-search {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->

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

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <div class="page-header">
            <h1>Sales</h1>
            <p>Manage your sales records</p>
        </div>

        <!-- NEW SALE -->

        <div class="section-box">

            <h2>New Sale</h2>

            <div class="form-grid">

                <!-- SALE DATE -->

                <div class="form-group">
                    <label>Sale Date</label>
                    <input type="date" id="saleDate">
                </div>

                <!-- CUSTOMER -->

                <div class="form-group">
                    <label>Customer</label>
                    <input
                        type="text"
                        id="customer"
                        placeholder="Enter customer name"
                        autocomplete="off">
                </div>

                <!-- PRODUCT -->

                <div class="form-group">
                    <label>Product</label>
                    <input
                        type="text"
                        id="product"
                        placeholder="Enter product name"
                        autocomplete="off">
                </div>

                <!-- QUANTITY -->

                <div class="form-group">
                    <label>Quantity</label>
                    <input
                        type="number"
                        id="quantity"
                        min="1"
                        value="1"
                        oninput="calculateTotal()">
                </div>

                <!-- SELLING PRICE -->

                <div class="form-group">
                    <label>Selling Price</label>
                    <input
                        type="number"
                        id="sellingPrice"
                        placeholder="Enter selling price"
                        oninput="calculateTotal()">
                </div>

                <!-- TOTAL -->

                <div class="form-group">
                    <label>Total Amount</label>
                    <input
                        type="number"
                        id="totalAmount"
                        readonly>
                </div>

                <!-- PAYMENT METHOD -->

                <div class="form-group">
                    <label>Payment Method</label>

                    <select id="paymentMethod">
                        <option value="">Select Payment Method</option>
                        <option value="Cash">Cash</option>
                        <option value="UPI">UPI</option>
                        <option value="Card">Card</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                    </select>
                </div>

                <!-- PAYMENT STATUS -->

                <div class="form-group">
                    <label>Payment Status</label>

                    <select id="paymentStatus">
                        <option value="">Select Status</option>
                        <option value="Paid">Paid</option>
                        <option value="Pending">Pending</option>
                        <option value="Partial">Partial</option>
                    </select>
                </div>

                <!-- INVOICE -->

                <div class="form-group">
                    <label>Invoice Number</label>
                    <input
                        type="text"
                        id="invoiceNumber"
                        placeholder="Enter invoice number">
                </div>

            </div>

            <!-- SAVE BUTTON -->

            <div class="sale-button-container">
                <button class="save-btn" onclick="saveSale()">
                    Save Sale
                </button>
            </div>

        </div>

        <!-- SALES RECORDS -->

        <div class="section-box sales-records-box">

            <div class="section-header">

                <h2>Sales Records</h2>

                <input
                    type="text"
                    id="saleSearch"
                    class="sales-search"
                    placeholder="Search sales..."
                    onkeyup="searchSale()">

            </div>

            <!-- TABLE -->

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Selling Price</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Invoice</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="salesTableBody">

                        <!-- SAMPLE RECORD -->

                        <tr>
                            <td>1</td>
                            <td>2026-09-20</td>
                            <td>Sangram Jadhav</td>
                            <td>HP Laptop</td>
                            <td>2</td>
                            <td>₹55,000</td>
                            <td>₹1,10,000</td>
                            <td>UPI</td>
                            <td>Paid</td>
                            <td>SALE001</td>

                            <td>
                                <button
                                    class="edit-btn"
                                    onclick="editSale(this)">
                                    Edit
                                </button>

                                <button
                                    class="delete-btn"
                                    onclick="deleteSale(this)">
                                    Delete
                                </button>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- JAVASCRIPT -->

    <script>

    window.editingSaleId = null;

    let customersData = [];
    let productsData = [];
    let masterDataLoaded = false;


    // FIND CUSTOMER ID

    function findCustomerId(name) {

        const enteredName = name.trim().toLowerCase();

        const customer = customersData.find(c =>
            String(c.customer_name).trim().toLowerCase() === enteredName
        );

        return customer ? customer.customer_id : null;
    }


    // FIND PRODUCT ID

    function findProductId(name) {

        const enteredName = name.trim().toLowerCase();

        const product = productsData.find(p =>
            String(p.product_name).trim().toLowerCase() === enteredName
        );

        return product ? product.product_id : null;
    }


    // CALCULATE TOTAL

    function calculateTotal() {

        let quantity = Number(
            document.getElementById("quantity").value
        );

        let sellingPrice = Number(
            document.getElementById("sellingPrice").value
        );

        document.getElementById("totalAmount").value =
            quantity * sellingPrice;
    }


    // SAVE / UPDATE SALE

    function saveSale() {

        if (!masterDataLoaded) {
            alert("Please wait. Customer and product data is loading.");
            return;
        }

        const customerName =
            document.getElementById("customer").value.trim();

        const productName =
            document.getElementById("product").value.trim();

        const customerId = findCustomerId(customerName);
        const productId = findProductId(productName);


        if (customerName === "") {
            alert("Please enter customer name.");
            return;
        }

        if (productName === "") {
            alert("Please enter product name.");
            return;
        }

        if (customerId === null) {
            alert("Customer not found. Please enter a customer name already saved in Customers.");
            return;
        }

        if (productId === null) {
            alert("Product not found. Please enter a product name already saved in Products.");
            return;
        }


        const quantity = Number(
            document.getElementById("quantity").value
        );

        const sellingPrice = Number(
            document.getElementById("sellingPrice").value
        );


        if (!Number.isFinite(quantity) || quantity < 1) {
            alert("Please enter a valid quantity.");
            return;
        }

        if (!Number.isFinite(sellingPrice) || sellingPrice <= 0) {
            alert("Please enter a valid selling price.");
            return;
        }


        let saleData = {

            customer_id: customerId,
            product_id: productId,
            quantity: quantity,
            selling_price: sellingPrice,

            total_amount: Number(
                document.getElementById("totalAmount").value
            ),

            payment_method:
                document.getElementById("paymentMethod").value,

            payment_status:
                document.getElementById("paymentStatus").value,

            invoice_number:
                document.getElementById("invoiceNumber").value.trim()

        };


        let url = "save_sale.php";


        // EDIT MODE

        if (window.editingSaleId !== null) {

            saleData.sale_id =
                Number(window.editingSaleId);

            url = "update_sale.php";
        }


        fetch(url, {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify(saleData)

        })

        .then(response => response.json())

        .then(data => {

            if (data.success) {

                if (window.editingSaleId !== null) {
                    alert("Sale updated successfully!");
                } else {
                    alert("Sale saved successfully!");
                }

                window.editingSaleId = null;

                loadSales();

            } else {

                alert("Error: " + data.error);

            }

        })

        .catch(error => {

            console.error(error);

            alert("Something went wrong.");

        });

    }


    // LOAD SALES

    function loadSales() {

        fetch("get_sales.php")

        .then(response => response.json())

        .then(data => {

            let tableBody =
                document.getElementById("salesTableBody");

            tableBody.innerHTML = "";


            data.forEach(function(sale) {

                let row =
                    document.createElement("tr");


                row.innerHTML = `

                    <td>${sale.sale_id}</td>

                    <td>${sale.sale_date}</td>

                    <td>${sale.customer_name}</td>

                    <td>${sale.product_name}</td>

                    <td>${sale.quantity}</td>

                    <td>${sale.selling_price}</td>

                    <td>${sale.total_amount}</td>

                    <td>${sale.payment_method}</td>

                    <td>${sale.payment_status}</td>

                    <td>${sale.invoice_number}</td>

                    <td>

                        <button
                            class="edit-btn"
                            onclick="editSale(this)">
                            Edit
                        </button>

                        <button
                            class="delete-btn"
                            onclick="deleteSale(this)">
                            Delete
                        </button>

                    </td>

                `;


                tableBody.appendChild(row);

            });

        })

        .catch(error => {

            console.error(
                "Sales loading error:",
                error
            );

        });

    }


    // SEARCH SALES

    function searchSale() {

        let input =
            document.getElementById("saleSearch")
            .value
            .toLowerCase();


        let rows =
            document.querySelectorAll(
                "#salesTableBody tr"
            );


        rows.forEach(function(row) {

            let text =
                row.innerText.toLowerCase();


            if (text.includes(input)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }

        });

    }


    // EDIT SALE

    function editSale(button) {

        let row =
            button.closest("tr");


        let saleId =
            row.cells[0].innerText;

        let customerName =
            row.cells[2].innerText;

        let productName =
            row.cells[3].innerText;

        let quantity =
            row.cells[4].innerText;

        let sellingPrice =
            row.cells[5].innerText;

        let totalAmount =
            row.cells[6].innerText;

        let paymentMethod =
            row.cells[7].innerText;

        let paymentStatus =
            row.cells[8].innerText;

        let invoiceNumber =
            row.cells[9].innerText;


        // CUSTOMER AND PRODUCT TEXT INPUTS

        document.getElementById("customer").value =
            customerName;

        document.getElementById("product").value =
            productName;


        // FORM VALUES

        document.getElementById("quantity").value =
            quantity;

        document.getElementById("sellingPrice").value =
            sellingPrice;

        document.getElementById("totalAmount").value =
            totalAmount;

        document.getElementById("paymentMethod").value =
            paymentMethod;

        document.getElementById("paymentStatus").value =
            paymentStatus;

        document.getElementById("invoiceNumber").value =
            invoiceNumber;


        // EDIT MODE ON

        window.editingSaleId =
            Number(saleId);


        alert(
            "Sale loaded for editing. Change details and click Save Sale."
        );

    }


    // DELETE SALE

    function deleteSale(button) {

        let row = button.closest("tr");

        let saleId = row.cells[0].innerText;


        if (!confirm("Are you sure you want to delete this sale?")) {
            return;
        }


        fetch("delete_sale.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                sale_id: Number(saleId)
            })

        })

        .then(response => response.json())

        .then(data => {

            if (data.success) {

                alert("Sale deleted and stock restored successfully!");

                loadSales();

            } else {

                alert("Error: " + data.error);

            }

        })

        .catch(error => {

            console.error(error);

            alert("Something went wrong.");

        });

    }


    // LOAD CUSTOMERS & PRODUCTS

    document.addEventListener("DOMContentLoaded", function() {

        const customersPromise = fetch("get_customers.php")

            .then(response => {

                if (!response.ok) {
                    throw new Error("Customers could not be loaded");
                }

                return response.json();

            })

            .then(data => {

                customersData = Array.isArray(data) ? data : [];

            });


        const productsPromise = fetch("get_products.php")

            .then(response => {

                if (!response.ok) {
                    throw new Error("Products could not be loaded");
                }

                return response.json();

            })

            .then(data => {

                productsData = Array.isArray(data) ? data : [];

            });


        Promise.all([customersPromise, productsPromise])

            .then(() => {

                masterDataLoaded = true;

            })

            .catch(error => {

                console.error("Customer/Product loading error:", error);

                alert("Customer or product data could not be loaded. Please refresh the page.");

            });


        loadSales();

    });

    </script>

</body>
</html>