<?php
include "connection.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers</title>
    <link rel="stylesheet" href="style.css">
</head>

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
        <a href="#">📊 Reports</a>
        <a href="logout.php">🚪 Logout</a>

    </div>


    <!-- Main Content -->
    <div class="main">

        <div class="page-header">

            <div>

                <h1>Customers</h1>

                <p>Manage your computer shop customers</p>

            </div>

            <button class="add-btn">+ Add Customer</button>

        </div>


        <!-- Customer Form -->
        <div class="section-box product-form">

            <h2>Add New Customer</h2>

            <div class="form-grid">

                <div class="form-group">

                    <label for="customerName">
                        Customer Name
                    </label>

                    <input
                        type="text"
                        id="customerName"
                        placeholder="Enter Customer Name"
                    >

                </div>


                <div class="form-group">

                    <label for="mobile">
                        Mobile Number
                    </label>

                    <input
                        type="text"
                        id="mobile"
                        placeholder="Enter mobile number"
                    >

                </div>


                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="text"
                        id="email"
                        placeholder="Enter email"
                    >

                </div>


                <div class="form-group">

                    <label for="city">
                        City
                    </label>

                    <input
                        type="text"
                        id="city"
                        placeholder="Enter city"
                    >

                </div>

            </div>


            <button
                class="save-btn"
                onclick="saveCustomer()"
            >
                Save Customer
            </button>

        </div>


        <!-- Search Customer -->
        <div class="search-box">

            <input
                type="text"
                id="searchCustomer"
                placeholder="Search customer..."
            >

            <button onclick="searchCustomer()">
                Search
            </button>

        </div>


        <!-- Customer Table -->
        <div class="section-box">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Mobile Number</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>

                    <tr>

                        <td>1</td>
                        <td>Aadesh Kharade</td>
                        <td>7620776543</td>
                        <td>Aadeshk533@gmail.com</td>
                        <td>Pune</td>

                        <td>

                            <button
                                class="edit-btn"
                                onclick="editCustomer(this)"
                            >
                                Edit
                            </button>

                            <button
                                class="delete-btn"
                                onclick="deleteCustomer(this)"
                            >
                                Delete
                            </button>

                        </td>

                    </tr>


                    <tr>

                        <td>2</td>
                        <td>Sangram Jadhav</td>
                        <td>7856436589</td>
                        <td>sangramj321@gmail.com</td>
                        <td>Mumbai</td>

                        <td>

                            <button
                                class="edit-btn"
                                onclick="editCustomer(this)"
                            >
                                Edit
                            </button>

                            <button
                                class="delete-btn"
                                onclick="deleteCustomer(this)"
                            >
                                Delete
                            </button>

                        </td>

                    </tr>


                    <tr>

                        <td>3</td>
                        <td>Suhas Jagtap</td>
                        <td>7620998192</td>
                        <td>suhas677@gmail.com</td>
                        <td>Baner</td>

                        <td>

                            <button
                                class="edit-btn"
                                onclick="editCustomer(this)"
                            >
                                Edit
                            </button>

                            <button
                                class="delete-btn"
                                onclick="deleteCustomer(this)"
                            >
                                Delete
                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

<script>

let editCustomerId = null;


/* =========================
   LOAD CUSTOMERS
========================= */

function loadCustomers() {

    fetch("get_customers.php")

    .then(function(response) {

        if (!response.ok) {
            throw new Error("PHP file response error");
        }

        return response.json();

    })

    .then(function(data) {

        console.log("Customers:", data);

        let tbody =
            document.querySelector("table tbody");

        tbody.innerHTML = "";

        data.forEach(function(customer) {

            let row =
                document.createElement("tr");

            row.innerHTML = `

                <td>${customer.customer_id}</td>

                <td>${customer.customer_name}</td>

                <td>${customer.mobile}</td>

                <td>${customer.email}</td>

                <td>${customer.city}</td>

                <td>

                    <button
                        class="edit-btn"
                        onclick="editCustomer(this)"
                    >
                        Edit
                    </button>

                    <button
                        class="delete-btn"
                        onclick="deleteCustomer(this)"
                    >
                        Delete
                    </button>

                </td>

            `;

            tbody.appendChild(row);

        });

    })

    .catch(function(error) {

        console.log("Load Customers Error:", error);

        alert("Customers load nahi hue");

    });

}


/* =========================
   SAVE / UPDATE CUSTOMER
========================= */

function saveCustomer() {

    let name =
        document.getElementById("customerName").value.trim();

    let mobile =
        document.getElementById("mobile").value.trim();

    let email =
        document.getElementById("email").value.trim();

    let city =
        document.getElementById("city").value.trim();


    /* VALIDATION */

    if (
        name === "" ||
        mobile === "" ||
        email === "" ||
        city === ""
    ) {

        alert("Please fill all fields");

        return;

    }


    /* UPDATE */

    if (editCustomerId !== null) {

        updateCustomer();

        return;

    }


    /* ADD NEW CUSTOMER */

    fetch("save_customer.php", {

        method: "POST",

        headers: {

            "Content-Type":
                "application/json"

        },

        body: JSON.stringify({

            name: name,

            mobile: mobile,

            email: email,

            city: city

        })

    })

    .then(function(response) {

        return response.json();

    })

    .then(function(data) {

        console.log(
            "Save response:",
            data
        );


        if (data.success) {

            alert(
                "Customer Added Successfully!"
            );

            clearCustomerForm();

            loadCustomers();

        }

        else {

            alert(
                "Error: " +
                data.error
            );

        }

    })

    .catch(function(error) {

        console.log(
            "Save Customer Error:",
            error
        );

        alert(
            "Customer save nahi hua"
        );

    });

}


/* =========================
   EDIT CUSTOMER
========================= */

function editCustomer(button) {

    let row =
        button.parentElement.parentElement;


    editCustomerId =
        Number(row.cells[0].innerText);


    console.log(
        "Editing Customer ID:",
        editCustomerId
    );


    document.getElementById("customerName").value =
        row.cells[1].innerText;


    document.getElementById("mobile").value =
        row.cells[2].innerText;


    document.getElementById("email").value =
        row.cells[3].innerText;


    document.getElementById("city").value =
        row.cells[4].innerText;


    document.querySelector(".save-btn").innerText =
        "Update Customer";

}


/* =========================
   UPDATE CUSTOMER
========================= */

function updateCustomer() {

    let name =
        document.getElementById("customerName").value.trim();

    let mobile =
        document.getElementById("mobile").value.trim();

    let email =
        document.getElementById("email").value.trim();

    let city =
        document.getElementById("city").value.trim();


    if (editCustomerId === null) {

        alert("Please select customer first");

        return;

    }


    if (
        name === "" ||
        mobile === "" ||
        email === "" ||
        city === ""
    ) {

        alert("Please fill all fields");

        return;

    }


    fetch("update_customer.php", {

        method: "POST",

        headers: {

            "Content-Type":
                "application/json"

        },

        body: JSON.stringify({

            id: editCustomerId,

            name: name,

            mobile: mobile,

            email: email,

            city: city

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
                "Customer Updated Successfully!"
            );


            editCustomerId = null;

            clearCustomerForm();

            loadCustomers();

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
            "Update Customer Error:",
            error
        );

        alert(
            "Customer update nahi hua"
        );

    });

}


/* =========================
   DELETE CUSTOMER
========================= */

function deleteCustomer(button) {

    let confirmDelete =
        confirm(
            "Are you sure you want to delete this customer?"
        );


    if (!confirmDelete) {

        return;

    }


    let row =
        button.parentElement.parentElement;


    let id =
        Number(row.cells[0].innerText);


    console.log(
        "Deleting Customer ID:",
        id
    );


    fetch("delete_customer.php", {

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
                "Customer Deleted Successfully!"
            );

            loadCustomers();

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
            "Delete Customer Error:",
            error
        );

        alert(
            "Customer delete nahi hua"
        );

    });

}


/* =========================
   CLEAR FORM
========================= */

function clearCustomerForm() {

    document.getElementById("customerName").value = "";

    document.getElementById("mobile").value = "";

    document.getElementById("email").value = "";

    document.getElementById("city").value = "";


    editCustomerId = null;


    document.querySelector(".save-btn").innerText =
        "Save Customer";

}


/* =========================
   SEARCH CUSTOMER
========================= */

function searchCustomer() {

    let searchText =
        document
            .getElementById("searchCustomer")
            .value
            .toLowerCase();


    let rows =
        document.querySelectorAll(
            "table tbody tr"
        );


    rows.forEach(function(row) {

        let rowText =
            row.innerText.toLowerCase();


        if (
            rowText.includes(searchText)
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

        loadCustomers();

    }
);

</script>

</body>

</html>