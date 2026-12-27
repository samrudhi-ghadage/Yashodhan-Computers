<?php
include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppliers</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
/* GENERAL */
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f3f6fc;
    color: #26334d;
}

/* SIDEBAR NAVBAR */
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    padding: 25px 16px;
    background: #1e2a3b;
    color: white;
    overflow-y: auto;
    box-shadow: 4px 0 18px rgba(0,0,0,.08);
}

.sidebar h2 {
    font-size: 21px;
    line-height: 1.5;
    margin: 5px 0 35px;
    color: white;
}

.sidebar .computer-icon {
    color: #79ddff;
}

.sidebar a {
    display: block;
    color: #e8edf7;
    text-decoration: none;
    padding: 14px 15px;
    margin-bottom: 7px;
    border-radius: 9px;
    font-size: 15px;
    transition: .25s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #344459;
    color: white;
}

/* MAIN CONTENT */
.main {
    margin-left: 260px;
    padding: 30px;
    min-height: 100vh;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 28px;
}

.page-header h1 {
    color: #1c3154;
    font-size: 30px;
    margin: 0 0 8px;
}

.page-header p {
    color: #7a879b;
    font-size: 14px;
}

/* ADD SUPPLIER BUTTON */
.add-btn,
.save-btn {
    background: #2864ed;
    color: white;
    border: none;
    padding: 13px 20px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: .25s;
}

.add-btn:hover,
.save-btn:hover {
    background: #194fc9;
    transform: translateY(-2px);
}

/* FORM AND TABLE CARDS */
.search-box,
.section-box {
    background: white;
    padding: 25px;
    margin-bottom: 25px;
    border-radius: 15px;
    border: 1px solid #e5ebf5;
    box-shadow: 0 5px 22px rgba(30,50,80,.06);
}

.product-form h2 {
    color: #1c3154;
    font-size: 21px;
    margin: 0 0 24px;
}

/* FORM GRID */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.form-group label {
    display: block;
    margin-bottom: 9px;
    color: #394d6b;
    font-weight: 600;
    font-size: 14px;
}

.form-group input {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #ccd6e5;
    border-radius: 8px;
    font-size: 14px;
    background: #fff;
    outline: none;
    transition: .2s;
}

.form-group input:focus {
    border-color: #3973f4;
    box-shadow: 0 0 0 3px rgba(57,115,244,.12);
}

.save-btn {
    margin-top: 24px;
    min-width: 150px;
}

/* SEARCH INPUT */
#searchSupplier {
    width: 100%;
    max-width: 420px;
    padding: 13px 16px;
    border: 1px solid #ccd6e5;
    border-radius: 9px;
    outline: none;
    font-size: 14px;
}

#searchSupplier:focus {
    border-color: #3973f4;
    box-shadow: 0 0 0 3px rgba(57,115,244,.10);
}

/* TABLE */
.section-box {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 760px;
    border-collapse: collapse;
}

thead th {
    background: #edf2fa;
    color: #435675;
    padding: 15px 13px;
    text-align: left;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
}

tbody td {
    padding: 15px 13px;
    border-bottom: 1px solid #edf0f5;
    color: #46556c;
    font-size: 14px;
}

tbody tr:hover td {
    background: #f6f8ff;
}

/* EDIT AND DELETE BUTTONS */
.edit-btn,
.delete-btn {
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    margin: 2px;
}

.edit-btn {
    background: #e3edff;
    color: #2459c5;
}

.edit-btn:hover {
    background: #cbdcff;
}

.delete-btn {
    background: #ffe6e6;
    color: #c62828;
}

.delete-btn:hover {
    background: #ffd1d1;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .sidebar {
        width: 210px;
    }

    .main {
        margin-left: 210px;
        padding: 20px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .sidebar {
        width: 155px;
        padding: 15px 8px;
    }

    .sidebar h2 {
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .sidebar a {
        font-size: 12px;
        padding: 12px 8px;
    }

    .main {
        margin-left: 155px;
        padding: 13px;
    }

    .page-header h1 {
        font-size: 24px;
    }

    .search-box,
    .section-box {
        padding: 15px;
    }
}
/* SUPPLIER TABLE DESIGN */
.section-box {
    background: #ffffff;
    padding: 25px;
    margin-top: 25px;
    border-radius: 15px;
    border: 1px solid #e3eaf5;
    box-shadow: 0 5px 20px rgba(30, 50, 80, 0.06);
    overflow-x: auto;
}

.section-box table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
    background: #ffffff;
}

.section-box thead th {
    background: #edf3ff;
    color: #243b60;
    text-align: left;
    padding: 17px 15px;
    font-size: 14px;
    font-weight: 700;
    border-bottom: 2px solid #dce6f5;
    white-space: nowrap;
}

.section-box tbody td {
    padding: 16px 15px;
    color: #46546b;
    font-size: 14px;
    border-bottom: 1px solid #edf0f5;
    vertical-align: middle;
}

.section-box tbody tr:nth-child(even) {
    background: #f9fbff;
}

.section-box tbody tr:hover {
    background: #eff5ff;
    transition: 0.2s;
}

/* ACTION BUTTONS */
.section-box .edit-btn,
.section-box .delete-btn {
    border: none;
    padding: 9px 13px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    margin: 2px;
    white-space: nowrap;
}

.section-box .edit-btn {
    background: #e4edff;
    color: #2459c5;
}

.section-box .edit-btn:hover {
    background: #cbdcff;
}

.section-box .delete-btn {
    background: #ffe7e7;
    color: #c62828;
}

.section-box .delete-btn:hover {
    background: #ffd1d1;
}
</style>
<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <h2><span class="computer-icon">💻</span> Yashodhan Computers</h2>
        

        <a href="index.php">🏠 Dashboard</a>
        <a href="products.php">💻 Products</a>
        <a href="customers.php">👥 Customers</a>
        <a href="suppliers.php">🏭 Suppliers</a>
        <a href="purchase.php">🛒 Purchase</a>
        <a href="sales.php">💰 Sales</a>
        <a href="stock.php">📦 Stock</a>
        <a href="billing.php">🧾 Billing</a>
    <a href="reports.php" class="active">📊 Reports</a>
        <a href="logout.php">🚪 Logout</a>

    </div>


    <!-- Main content -->
    <div class="main">

        <!-- Page Header -->
        <div class="page-header">

            <div>
                <h1>Suppliers</h1>
                <p>Manage your computer shop suppliers</p>
            </div>

            <button class="add-btn">+ Add Supplier</button>

        </div>


        <!-- Supplier Form -->
        <div class="search-box product-form">

            <h2>Add New Supplier</h2>

            <div class="form-grid">

                <div class="form-group">
                    <label for="supplierName">Supplier Name</label>
                    <input type="text" id="supplierName" placeholder="Enter Supplier Name">
                </div>

                <div class="form-group">
                    <label for="supplierMobile">Mobile Number</label>
                    <input type="text" id="supplierMobile" placeholder="Enter Mobile Number">
                </div>

                <div class="form-group">
                    <label for="supplierEmail">Email</label>
                    <input type="text" id="supplierEmail" placeholder="Enter Email">
                </div>

                <div class="form-group">
                    <label for="companyName">Company Name</label>
                    <input type="text" id="companyName" placeholder="Enter Company Name">
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" placeholder="Enter Address">
                </div>

            </div>

            <!-- Save -->
            <button class="save-btn" onclick="saveSupplier()">Save Supplier</button>

        </div>


        <!-- Search Supplier -->
        <div class="search-box">

            <input
                type="text"
                id="searchSupplier"
                placeholder="Search Supplier..."
                onkeyup="searchSupplier()"
            >

        </div>


        <!-- Supplier Table -->
        <div class="section-box">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Supplier Name</th>
                        <th>Supplier Number</th>
                        <th>Email</th>
                        <th>Company Name</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>

                </thead>


                <tbody>

                    <tr>
                        <td>1</td>
                        <td>Tech World</td>
                        <td>9876543210</td>
                        <td>techworld@gmail.com</td>
                        <td>Dell</td>
                        <td>Pune</td>

                        <td>
                            <button class="edit-btn" onclick="editSupplier(this)">Edit</button>
                            <button class="delete-btn" onclick="deleteSupplier(this)">Delete</button>
                        </td>
                    </tr>


                    <tr>
                        <td>2</td>
                        <td>Computer Hub</td>
                        <td>9123456780</td>
                        <td>computerhub@gmail.com</td>
                        <td>HP</td>
                        <td>Mumbai</td>

                        <td>
                            <button class="edit-btn" onclick="editSupplier(this)">Edit</button>
                            <button class="delete-btn" onclick="deleteSupplier(this)">Delete</button>
                        </td>
                    </tr>


                    <tr>
                        <td>3</td>
                        <td>Digital Solutions</td>
                        <td>9988776655</td>
                        <td>digitalsolutions@gmail.com</td>
                        <td>Lenovo</td>
                        <td>Nashik</td>

                        <td>
                            <button class="edit-btn" onclick="editSupplier(this)">Edit</button>
                            <button class="delete-btn" onclick="deleteSupplier(this)">Delete</button>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>


    <!-- JavaScript -->
   <script>

let editSupplierId = null;


// ===============================
// LOAD SUPPLIERS FROM DATABASE
// ===============================
function loadSuppliers() {

    fetch("get_suppliers.php")
    .then(response => response.json())
    .then(data => {

        let table = document.querySelector("tbody");

        table.innerHTML = "";

        data.forEach(supplier => {

            let row = table.insertRow();

            row.innerHTML = `
                <td>${supplier.supplier_id}</td>
                <td>${supplier.supplier_name}</td>
                <td>${supplier.mobile}</td>
                <td>${supplier.email}</td>
                <td>${supplier.company_name}</td>
                <td>${supplier.address}</td>

                <td>
                    <button class="edit-btn" onclick="editSupplier(this)">
                        Edit
                    </button>

                    <button class="delete-btn" onclick="deleteSupplier(this)">
                        Delete
                    </button>
                </td>
            `;

        });

    })
    .catch(error => {

        console.error(error);

        alert("Supplier data load nahi hua");

    });

}


// ===============================
// SAVE / UPDATE SUPPLIER
// ===============================
function saveSupplier() {

    let name = document.getElementById("supplierName").value;
    let mobile = document.getElementById("supplierMobile").value;
    let email = document.getElementById("supplierEmail").value;
    let company = document.getElementById("companyName").value;
    let address = document.getElementById("address").value;


    // Validation
    if (
        name === "" ||
        mobile === "" ||
        email === "" ||
        company === "" ||
        address === ""
    ) {

        alert("Please fill all fields");
        return;

    }


    // ===============================
    // UPDATE MODE
    // ===============================
    if (editSupplierId !== null) {

        fetch("update_supplier.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({

                id: editSupplierId,
                name: name,
                mobile: mobile,
                email: email,
                company: company,
                address: address

            })

        })

        .then(response => response.json())

        .then(data => {

            if (data.success) {

                alert("Supplier Updated Successfully!");

                editSupplierId = null;

                clearSupplierForm();

                loadSuppliers();

            } else {

                alert(data.error);

            }

        })

        .catch(error => {

            console.error(error);

            alert("Supplier update nahi hua");

        });

    }


    // ===============================
    // ADD MODE
    // ===============================
    else {

        fetch("save_supplier.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({

                name: name,
                mobile: mobile,
                email: email,
                company: company,
                address: address

            })

        })

        .then(response => response.json())

        .then(data => {

            if (data.success) {

                alert("Supplier Saved Successfully!");

                clearSupplierForm();

                loadSuppliers();

            } else {

                alert(data.error);

            }

        })

        .catch(error => {

            console.error(error);

            alert("Supplier save nahi hua");

        });

    }

}


// ===============================
// EDIT SUPPLIER
// ===============================
function editSupplier(button) {

    let row = button.parentElement.parentElement;


    // Supplier ID
    editSupplierId = row.cells[0].innerText;


    // Fill form
    document.getElementById("supplierName").value =
        row.cells[1].innerText;

    document.getElementById("supplierMobile").value =
        row.cells[2].innerText;

    document.getElementById("supplierEmail").value =
        row.cells[3].innerText;

    document.getElementById("companyName").value =
        row.cells[4].innerText;

    document.getElementById("address").value =
        row.cells[5].innerText;


    // Change button text
    document.querySelector(".save-btn").innerText =
        "Update Supplier";

}


// ===============================
// DELETE SUPPLIER
// ===============================
function deleteSupplier(button) {

    let answer =
        confirm("Are you sure you want to delete this supplier?");


    if (!answer) {
        return;
    }


    let row = button.parentElement.parentElement;

    let supplierId = row.cells[0].innerText;


    fetch("delete_supplier.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({

            id: supplierId

        })

    })

    .then(response => response.json())

    .then(data => {

        if (data.success) {

            alert("Supplier Deleted Successfully!");

            loadSuppliers();

        } else {

            alert(data.error);

        }

    })

    .catch(error => {

        console.error(error);

        alert("Supplier delete nahi hua");

    });

}


// ===============================
// CLEAR FORM
// ===============================
function clearSupplierForm() {

    document.getElementById("supplierName").value = "";
    document.getElementById("supplierMobile").value = "";
    document.getElementById("supplierEmail").value = "";
    document.getElementById("companyName").value = "";
    document.getElementById("address").value = "";

    editSupplierId = null;


    document.querySelector(".save-btn").innerText =
        "Save Supplier";

}


// ===============================
// SEARCH SUPPLIER
// ===============================
function searchSupplier() {

    let searchText =
        document.getElementById("searchSupplier").value.toLowerCase();


    let table = document.querySelector("tbody");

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


// ===============================
// LOAD DATA WHEN PAGE OPENS
// ===============================
document.addEventListener("DOMContentLoaded", function() {

    loadSuppliers();

});

</script>


</body>
</html>