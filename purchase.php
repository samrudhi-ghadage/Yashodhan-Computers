<?php
include "connection.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Purchase</title>

<link rel="stylesheet" href="style.css">

<style>

.purchase-container {
    width: 100%;
    box-sizing: border-box;
}

.purchase-form {
    background: #ffffff;
    padding: 30px;
    margin-top: 20px;
    border-radius: 12px;
    box-sizing: border-box;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.purchase-form h2 {
    margin: 0 0 25px 0;
    font-size: 24px;
}

.purchase-form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 22px 25px;
}

.purchase-form-group {
    display: flex;
    flex-direction: column;
}

.purchase-form-group label {
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 14px;
}

.purchase-form-group input,
.purchase-form-group select {
    width: 100%;
    height: 45px;
    padding: 0 12px;
    border: 1px solid #d0d5dd;
    border-radius: 7px;
    outline: none;
    box-sizing: border-box;
    font-size: 14px;
    background: #ffffff;
}

.purchase-form-group input:focus,
.purchase-form-group select:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 2px rgba(79,70,229,0.1);
}

#totalAmount {
    background: #f5f5f5;
    font-weight: 600;
}

.purchase-button-area {
    margin-top: 25px;
}

.purchase-save-btn {
    padding: 12px 28px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
    background: #22c55e;
    color: white;
    transition: 0.2s;
    box-shadow: 0 3px 8px rgba(34, 197, 94, 0.25);
    white-space: nowrap;
}

.purchase-save-btn:hover {
    background: #16a34a;
    transform: translateY(-1px);
    box-shadow: 0 5px 12px rgba(34, 197, 94, 0.3);
}

.purchase-save-btn:active {
    transform: translateY(0);
}

.purchase-records {
    background: #ffffff;
    margin-top: 25px;
    padding: 20px;
    border-radius: 12px;
    box-sizing: border-box;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    overflow-x: auto;
}

.purchase-records h2 {
    margin: 0 0 20px 0;
    font-size: 22px;
}

.purchase-records table {
    width: 100%;
    min-width: 1100px;
    border-collapse: collapse;
}

.purchase-records th {
    padding: 13px 10px;
    text-align: center;
    white-space: nowrap;
}

.purchase-records td {
    padding: 12px 10px;
    text-align: center;
    white-space: nowrap;
}

.purchase-records .edit-btn,
.purchase-records .delete-btn {
    display: inline-block;
    margin: 2px;
    padding: 7px 12px;
    border-radius: 5px;
    cursor: pointer;
}

@media (max-width: 800px) {

    .purchase-form-grid {
        grid-template-columns: 1fr;
    }

    .purchase-form {
        padding: 20px;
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

<!-- MAIN -->

<div class="main">

    <div class="page-header">

        <div>
            <h1>Purchase</h1>

            <p>
                Manage your computer shop purchases
            </p>
        </div>

        <button
            class="add-btn"
            onclick="clearPurchaseForm()"
        >
            + New Purchase
        </button>

    </div>

    <!-- SEARCH -->

    <div class="search-box">

        <input
            type="text"
            id="searchPurchase"
            placeholder="Search Purchase..."
            onkeyup="searchPurchase()"
        >

    </div>

    <!-- PURCHASE FORM -->

    <div class="purchase-form">

        <h2>New Purchase</h2>

        <div class="purchase-form-grid">

            <!-- DATE -->

            <div class="purchase-form-group">

                <label>Purchase Date</label>

                <input
                    type="date"
                    id="purchaseDate"
                >

            </div>

            <!-- SUPPLIER -->

            <div class="purchase-form-group">

                <label>Supplier</label>

                <input
                    type="text"
                    id="supplier"
                    placeholder="Enter Supplier Name"
                    autocomplete="off"
                >

            </div>

            <!-- PRODUCT -->

            <div class="purchase-form-group">

                <label>Product</label>

                <input
                    type="text"
                    id="product"
                    placeholder="Enter Product Name"
                    autocomplete="off"
                >

            </div>

            <!-- QUANTITY -->

            <div class="purchase-form-group">

                <label>Quantity</label>

                <input
                    type="number"
                    id="quantity"
                    placeholder="Enter Quantity"
                    min="1"
                >

            </div>

            <!-- PURCHASE PRICE -->

            <div class="purchase-form-group">

                <label>Purchase Price</label>

                <input
                    type="number"
                    id="purchasePrice"
                    placeholder="Enter Purchase Price"
                    min="0"
                >

            </div>

            <!-- TOTAL -->

            <div class="purchase-form-group">

                <label>Total Amount</label>

                <input
                    type="number"
                    id="totalAmount"
                    placeholder="Total Amount"
                    readonly
                >

            </div>

            <!-- PAYMENT METHOD -->

            <div class="purchase-form-group">

                <label>Payment Method</label>

                <select id="paymentMethod">

                    <option value="">Select Payment Method</option>
                    <option value="Cash">Cash</option>
                    <option value="UPI">UPI</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Credit">Credit</option>

                </select>

            </div>

            <!-- PAYMENT STATUS -->

            <div class="purchase-form-group">

                <label>Payment Status</label>

                <select id="paymentStatus">

                    <option value="">Select Status</option>
                    <option value="Paid">Paid</option>
                    <option value="Pending">Pending</option>

                </select>

            </div>

            <!-- INVOICE -->

            <div class="purchase-form-group">

                <label>Invoice Number</label>

                <input
                    type="text"
                    id="invoiceNumber"
                    placeholder="Enter Invoice Number"
                >

            </div>

        </div>

        <!-- BUTTON -->

        <div class="purchase-button-area">

            <button
                class="save-btn purchase-save-btn"
                id="purchaseButton"
                onclick="savePurchase()"
            >
                Save Purchase
            </button>

        </div>

    </div>

    <!-- PURCHASE RECORDS -->

    <div class="purchase-records">

        <h2>Purchase Records</h2>

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Supplier</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Purchase Price</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Invoice</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody id="purchaseTableBody">
            </tbody>

        </table>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>

let editPurchaseId = null;

let supplierList = [];

let productList = [];


/* LOAD SUPPLIERS */

function loadSuppliers() {

    return fetch("get_suppliers.php")

        .then(response => response.json())

        .then(data => {

            supplierList = Array.isArray(data) ? data : [];

        })

        .catch(error => {

            console.error(error);

            alert("Supplier data load nahi hua");

            throw error;

        });

}


/* LOAD PRODUCTS */

function loadProducts() {

    return fetch("get_products.php")

        .then(response => response.json())

        .then(data => {

            productList = Array.isArray(data) ? data : [];

        })

        .catch(error => {

            console.error(error);

            alert("Product data load nahi hua");

            throw error;

        });

}


/* FIND SUPPLIER ID */

function findSupplierId(name) {

    let supplier = supplierList.find(item =>

        String(item.supplier_name).trim().toLowerCase() ===
        name.trim().toLowerCase()

    );

    return supplier ? supplier.supplier_id : null;

}


/* FIND PRODUCT ID */

function findProductId(name) {

    let product = productList.find(item =>

        String(item.product_name).trim().toLowerCase() ===
        name.trim().toLowerCase()

    );

    return product ? product.product_id : null;

}


/* GET SUPPLIER NAME */

function getSupplierName(id) {

    let supplier = supplierList.find(item =>

        String(item.supplier_id) === String(id)

    );

    return supplier ? supplier.supplier_name : id;

}


/* GET PRODUCT NAME */

function getProductName(id) {

    let product = productList.find(item =>

        String(item.product_id) === String(id)

    );

    return product ? product.product_name : id;

}


/* CALCULATE TOTAL */

function calculateTotal() {

    let quantity =
        Number(document.getElementById("quantity").value);

    let price =
        Number(document.getElementById("purchasePrice").value);

    let total = quantity * price;

    document.getElementById("totalAmount").value = total;

}


/* INPUT EVENTS */

document.getElementById("quantity")
    .addEventListener("input", calculateTotal);

document.getElementById("purchasePrice")
    .addEventListener("input", calculateTotal);


/* LOAD PURCHASES */

function loadPurchases() {

    fetch("get_purchases.php")

        .then(response => response.json())

        .then(data => {

            let table =
                document.getElementById("purchaseTableBody");

            table.innerHTML = "";

            data.forEach(purchase => {

                let row = table.insertRow();

                row.innerHTML = `

                    <td>${purchase.purchase_id}</td>

                    <td>${purchase.purchase_date}</td>

                    <td>
                        ${getSupplierName(purchase.supplier_id)}
                    </td>

                    <td>
                        ${getProductName(purchase.product_id)}
                    </td>

                    <td>${purchase.quantity}</td>

                    <td>
                        ₹${Number(purchase.purchase_price).toLocaleString("en-IN")}
                    </td>

                    <td>
                        ₹${Number(purchase.total_amount).toLocaleString("en-IN")}
                    </td>

                    <td>${purchase.payment_method ?? ""}</td>

                    <td>${purchase.payment_status ?? ""}</td>

                    <td>${purchase.invoice_number ?? ""}</td>

                    <td>

                        <button
                            class="edit-btn"
                            onclick="editPurchase(this)"
                        >
                            Edit
                        </button>

                        <button
                            class="delete-btn"
                            onclick="deletePurchase(this)"
                        >
                            Delete
                        </button>

                    </td>

                `;

                row.dataset.supplierId = purchase.supplier_id;

                row.dataset.productId = purchase.product_id;

            });

        })

        .catch(error => {

            console.error(error);

            alert("Purchase data load nahi hua");

        });

}


/* SAVE / UPDATE PURCHASE */

function savePurchase() {

    let date =
        document.getElementById("purchaseDate").value;

    let supplierName =
        document.getElementById("supplier").value.trim();

    let productName =
        document.getElementById("product").value.trim();

    let supplier = findSupplierId(supplierName);

    let product = findProductId(productName);

    let quantity =
        document.getElementById("quantity").value;

    let price =
        document.getElementById("purchasePrice").value;

    let total =
        document.getElementById("totalAmount").value;

    let paymentMethod =
        document.getElementById("paymentMethod").value;

    let paymentStatus =
        document.getElementById("paymentStatus").value;

    let invoice =
        document.getElementById("invoiceNumber").value.trim();


    /* VALIDATION */

    if (
        date === "" ||
        supplierName === "" ||
        productName === "" ||
        quantity === "" ||
        price === "" ||
        paymentMethod === "" ||
        paymentStatus === "" ||
        invoice === ""
    ) {

        alert("Please fill all fields");

        return;

    }


    if (supplier === null) {

        alert("Supplier not found. Please enter a supplier already saved in Suppliers.");

        return;

    }


    if (product === null) {

        alert("Product not found. Please enter a product already saved in Products.");

        return;

    }


    if (Number(quantity) < 1 || Number(price) <= 0) {

        alert("Please enter valid quantity and purchase price.");

        return;

    }


    let purchaseData = {

        supplier_id: supplier,

        product_id: product,

        quantity: quantity,

        purchase_price: price,

        total_amount: total,

        payment_method: paymentMethod,

        payment_status: paymentStatus,

        invoice_number: invoice

    };


    /* UPDATE PURCHASE */

    if (editPurchaseId !== null) {

        purchaseData.id = editPurchaseId;

        fetch("update_purchase.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify(purchaseData)

        })

        .then(response => response.json())

        .then(data => {

            if (data.success) {

                alert("Purchase Updated Successfully!");

                clearPurchaseForm();

                loadPurchases();

            } else {

                alert(data.error);

            }

        })

        .catch(error => {

            console.error(error);

            alert("Purchase update nahi hua");

        });

        return;

    }


    /* SAVE NEW PURCHASE */

    fetch("save_purchase.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify(purchaseData)

    })

    .then(response => response.json())

    .then(data => {

        if (data.success) {

            alert("Purchase Saved Successfully!");

            clearPurchaseForm();

            loadPurchases();

        } else {

            alert(data.error);

        }

    })

    .catch(error => {

        console.error(error);

        alert("Purchase save nahi hua");

    });

}


/* EDIT PURCHASE */

function editPurchase(button) {

    let row = button.parentElement.parentElement;

    editPurchaseId = row.cells[0].innerText;


    document.getElementById("purchaseDate").value =
        row.cells[1].innerText.substring(0, 10);


    document.getElementById("supplier").value =
        row.cells[2].innerText;


    document.getElementById("product").value =
        row.cells[3].innerText;


    document.getElementById("quantity").value =
        row.cells[4].innerText;


    document.getElementById("purchasePrice").value =
        row.cells[5].innerText.replace("₹", "").replace(/,/g, "");


    document.getElementById("totalAmount").value =
        row.cells[6].innerText.replace("₹", "").replace(/,/g, "");


    document.getElementById("paymentMethod").value =
        row.cells[7].innerText;


    document.getElementById("paymentStatus").value =
        row.cells[8].innerText;


    document.getElementById("invoiceNumber").value =
        row.cells[9].innerText;


    document.getElementById("purchaseButton").innerText =
        "Update Purchase";

}


/* DELETE PURCHASE */

function deletePurchase(button) {

    let answer = confirm(
        "Are you sure you want to delete this purchase?"
    );

    if (!answer) {
        return;
    }


    let row = button.parentElement.parentElement;

    let purchaseId = row.cells[0].innerText;


    fetch("delete_purchase.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({
            id: purchaseId
        })

    })

    .then(response => response.json())

    .then(data => {

        if (data.success) {

            alert("Purchase Deleted Successfully!");

            loadPurchases();

        } else {

            alert(data.error);

        }

    })

    .catch(error => {

        console.error(error);

        alert("Purchase delete nahi hua");

    });

}


/* SEARCH PURCHASE */

function searchPurchase() {

    let searchText =
        document.getElementById("searchPurchase").value.toLowerCase();

    let table =
        document.getElementById("purchaseTableBody");

    let rows = table.getElementsByTagName("tr");


    for (let i = 0; i < rows.length; i++) {

        let rowText =
            rows[i].innerText.toLowerCase();

        if (rowText.includes(searchText)) {

            rows[i].style.display = "";

        } else {

            rows[i].style.display = "none";

        }

    }

}


/* CLEAR FORM */

function clearPurchaseForm() {

    document.getElementById("purchaseDate").value = "";

    document.getElementById("supplier").value = "";

    document.getElementById("product").value = "";

    document.getElementById("quantity").value = "";

    document.getElementById("purchasePrice").value = "";

    document.getElementById("totalAmount").value = "";

    document.getElementById("paymentMethod").value = "";

    document.getElementById("paymentStatus").value = "";

    document.getElementById("invoiceNumber").value = "";

    editPurchaseId = null;

    document.getElementById("purchaseButton").innerText =
        "Save Purchase";

}


/* PAGE LOAD */

document.addEventListener("DOMContentLoaded", function() {

    Promise.all([
        loadSuppliers(),
        loadProducts()
    ])

    .then(() => {

        loadPurchases();

    })

    .catch(error => {

        console.error("Master data loading error:", error);

    });

});

</script>

</body>
</html>