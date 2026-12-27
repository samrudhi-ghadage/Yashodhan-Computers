<?php
include "connection.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Products - Yashodhan Computers</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>


<!-- =========================
     SIDEBAR
========================= -->

<div class="sidebar">

    <h2>💻 Yashodan Computers</h2>

    <a href="index.php">🏠 Dashboard</a>
    <a href="products.php">💻 Products</a>
    <a href="customers.php">👥 Customers</a>
    <a href="suppliers.php">🏭 Suppliers</a>
    <a href="purchase.php">🛒 Purchase</a>
    <a href="sales.php">💰 Sales</a>
    <a href="billing.php">🧾 Billing</a>
    <a href="stock.php">📦 Stock</a>
    <a href="reports.php" class="active">📊 Reports</a>
    <a href="logout.php">🚪 Logout</a>

</div>


<!-- =========================
     MAIN CONTENT
========================= -->

<div class="main">

    <div class="page-header">

        <div>

            <h1>Products</h1>

            <p>Manage your computer shop products</p>

        </div>

    </div>


    <!-- SEARCH -->

    <div class="search-box">

        <input
            type="text"
            id="searchProduct"
            placeholder="Search product..."
            onkeyup="searchProduct()"
        >

    </div>


    <!-- ADD PRODUCT FORM -->

    <div class="product-form">

        <h2>Add Product</h2>

        <div class="form-grid">

            <div class="form-group">

                <label>Product Name</label>

                <input
                    type="text"
                    id="productName"
                    placeholder="Enter product name"
                >

            </div>


            <div class="form-group">

                <label>Category</label>

                <select id="category">

                    <option>Select Category</option>

                    <option>Laptop</option>
                    <option>Desktop</option>
                    <option>Monitor</option>
                    <option>Keyboard</option>
                    <option>Mouse</option>
                    <option>Printer</option>
                    <option>Accessories</option>

                </select>

            </div>


            <div class="form-group">

                <label>Brand</label>

                <input
                    type="text"
                    id="brand"
                    placeholder="Enter brand"
                >

            </div>


            <div class="form-group">

                <label>Model Number</label>

                <input
                    type="text"
                    id="modelNumber"
                    placeholder="Enter model number"
                >

            </div>


            <div class="form-group">

                <label>Serial Number</label>

                <input
                    type="text"
                    id="serialNumber"
                    placeholder="Enter serial number"
                >

            </div>


            <div class="form-group">

                <label>Stock Quantity</label>

                <input
                    type="number"
                    id="stock"
                    placeholder="Enter stock quantity"
                    min="0"
                >

            </div>


            <div class="form-group">

                <label>Price</label>

                <input
                    type="number"
                    id="price"
                    placeholder="Enter price"
                    min="0"
                >

            </div>

        </div>


        <button
            class="save-btn"
            id="saveButton"
            onclick="saveProduct()"
        >
            Save Product
        </button>

    </div>


    <!-- PRODUCT TABLE -->

    <div class="section-box">

        <h2>Product List</h2>

        <table>

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>Model Number</th>
                    <th>Serial Number</th>
                    <th>Stock</th>
                    <th>Price</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody id="productTableBody"></tbody>

        </table>

    </div>

</div>

<script>

let editProductId = null;


/* =========================
   LOAD PRODUCTS
========================= */

function loadProducts() {

    fetch("get_products.php")

    .then(function(response) {

        if (!response.ok) {
            throw new Error("PHP file response error");
        }

        return response.json();

    })

    .then(function(data) {

        console.log("Products:", data);

        let tbody =
            document.getElementById("productTableBody");

        tbody.innerHTML = "";

        data.forEach(function(product) {

            let row =
                document.createElement("tr");

            row.innerHTML = `

                <td>${product.product_id}</td>

                <td>${product.product_name}</td>

                <td>${product.category}</td>

                <td>${product.brand}</td>

                <td>${product.model_number}</td>

                <td>${product.serial_number}</td>

                <td>${product.quantity}</td>

                <td>
                    ₹${Number(product.price)
                        .toLocaleString("en-IN")}
                </td>

                <td>

                    <button
                        class="edit-btn"
                        onclick="editProduct(this)"
                    >
                        Edit
                    </button>

                    <button
                        class="delete-btn"
                        onclick="deleteProduct(this)"
                    >
                        Delete
                    </button>

                </td>

            `;

            tbody.appendChild(row);

        });

    })

    .catch(function(error) {

        console.log("Load Products Error:", error);

        alert("Products load nahi hue");

    });

}


/* =========================
   SAVE / ADD PRODUCT
========================= */

function saveProduct() {

    if (editProductId !== null) {

        updateProduct();

        return;
    }

    let name =
        document.getElementById("productName").value.trim();

    let category =
        document.getElementById("category").value;

    let brand =
        document.getElementById("brand").value.trim();

    let modelNumber =
        document.getElementById("modelNumber").value.trim();

    let serialNumber =
        document.getElementById("serialNumber").value.trim();

    let stock =
        document.getElementById("stock").value;

    let price =
        document.getElementById("price").value;


    if (
        name === "" ||
        category === "Select Category" ||
        brand === "" ||
        modelNumber === "" ||
        serialNumber === "" ||
        stock === "" ||
        price === ""
    ) {

        alert("Please fill all fields");

        return;
    }


    fetch("save_product.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({

            name: name,

            category: category,

            brand: brand,

            modelNumber: modelNumber,

            serialNumber: serialNumber,

            stock: Number(stock),

            price: Number(price)

        })

    })

    .then(function(response) {

        return response.json();

    })

    .then(function(data) {

        if (data.success) {

            alert("Product Added Successfully!");

            clearForm();

            loadProducts();

        }

        else {

            alert(
                "Error: " +
                data.error
            );

        }

    })

    .catch(function(error) {

        console.log("Save Error:", error);

        alert(
            "Server error: " +
            error
        );

    });

}


/* =========================
   EDIT PRODUCT
========================= */

function editProduct(button) {

    let row =
        button.parentElement.parentElement;

    editProductId =
        Number(row.cells[0].innerText);

    console.log(
        "Editing Product ID:",
        editProductId
    );


    document.getElementById("productName").value =
        row.cells[1].innerText;

    document.getElementById("category").value =
        row.cells[2].innerText;

    document.getElementById("brand").value =
        row.cells[3].innerText;

    document.getElementById("modelNumber").value =
        row.cells[4].innerText;

    document.getElementById("serialNumber").value =
        row.cells[5].innerText;

    document.getElementById("stock").value =
        row.cells[6].innerText;

    document.getElementById("price").value =
        row.cells[7]
            .innerText
            .replace("₹", "")
            .replace(/,/g, "");


    document.querySelector(".save-btn").innerText =
        "Update Product";

}


/* =========================
   UPDATE PRODUCT
========================= */

function updateProduct() {

    let name =
        document.getElementById("productName").value.trim();

    let category =
        document.getElementById("category").value;

    let brand =
        document.getElementById("brand").value.trim();

    let modelNumber =
        document.getElementById("modelNumber").value.trim();

    let serialNumber =
        document.getElementById("serialNumber").value.trim();

    let stock =
        document.getElementById("stock").value;

    let price =
        document.getElementById("price").value;


    if (editProductId === null) {

        alert("Please select product first");

        return;
    }


    if (
        name === "" ||
        category === "Select Category" ||
        brand === "" ||
        modelNumber === "" ||
        serialNumber === "" ||
        stock === "" ||
        price === ""
    ) {

        alert("Please fill all fields");

        return;
    }


    console.log(
        "Updating Product ID:",
        editProductId
    );


    fetch("update_product.php", {

        method: "POST",

        headers: {

            "Content-Type":
                "application/json"

        },

        body: JSON.stringify({

            id: editProductId,

            name: name,

            category: category,

            brand: brand,

            modelNumber: modelNumber,

            serialNumber: serialNumber,

            stock: Number(stock),

            price: Number(price)

        })

    })

    .then(function(response) {

        return response.json();

    })

    .then(function(data) {

        console.log(
            "Update response:",
            data
        );


        if (data.success) {

            alert(
                "Product updated successfully!"
            );

            editProductId = null;

            clearForm();

            loadProducts();

        }

        else {

            alert(
                "Update Error: " +
                data.error
            );

        }

    })

    .catch(function(error) {

        console.log(
            "Update Error:",
            error
        );

        alert(
            "Product update nahi hua"
        );

    });

}


/* =========================
   CLEAR FORM
========================= */

function clearForm() {

    document.getElementById("productName").value = "";

    document.getElementById("category").value =
        "Select Category";

    document.getElementById("brand").value = "";

    document.getElementById("modelNumber").value = "";

    document.getElementById("serialNumber").value = "";

    document.getElementById("stock").value = "";

    document.getElementById("price").value = "";

    editProductId = null;


    document.querySelector(".save-btn").innerText =
        "Save Product";

}


/* =========================
   DELETE PRODUCT
========================= */

function deleteProduct(button) {

    let confirmDelete =
        confirm(
            "Are you sure you want to delete this product?"
        );


    if (!confirmDelete) {

        return;

    }


    let row =
        button.parentElement.parentElement;


    let id =
        Number(row.cells[0].innerText);


    console.log(
        "Deleting Product ID:",
        id
    );


    fetch("delete_product.php", {

        method: "POST",

        headers: {

            "Content-Type":
                "application/json"

        },

        body: JSON.stringify({

            id: id

        })

    })


    .then(function(response) {

        return response.json();

    })


    .then(function(data) {

        console.log(
            "Delete response:",
            data
        );


        if (data.success) {

            alert(
                "Product Deleted Successfully!"
            );


            loadProducts();

        }

        else {

            alert(
                "Delete Error: " +
                data.error
            );

        }

    })


    .catch(function(error) {

        console.log(
            "Delete Error:",
            error
        );


        alert(
            "Product delete nahi hua"
        );

    });

}


/* =========================
   SEARCH PRODUCT
========================= */

function searchProduct() {

    let searchText =
        document
        .getElementById("searchProduct")
        .value
        .toLowerCase();


    let rows =
        document.querySelectorAll(
            "#productTableBody tr"
        );


    rows.forEach(function(row) {

        let productName =
            row.cells[1]
            .innerText
            .toLowerCase();


        if (
            productName.includes(searchText)
        ) {

            row.style.display = "";

        }

        else {

            row.style.display = "none";

        }

    });

}


/* =========================
   PAGE LOAD
========================= */

window.addEventListener(
    "DOMContentLoaded",
    function() {

        loadProducts();

    }
);

</script>

</body>

</html>