
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing - Yashodhan Computers</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .section-box {
            background: white;
            padding: 25px;
            margin-top: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }
        .section-box p { margin: 12px 0; font-size: 16px; }
        .section-box h2 { margin-bottom: 20px; }
        .section-box .save-btn { margin-top: 20px; margin-right: 10px; }
        .save-btn:disabled { opacity: 0.6; cursor: not-allowed; }

        .invoice-head {
            text-align: center;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }
        .invoice-head h3 { margin: 0; font-size: 22px; }
        .invoice-head small { color: #64748b; }

        .preview-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 30px;
        }
        .preview-grid p {
            border-bottom: 1px dashed #e2e8f0;
            padding-bottom: 6px;
        }
        .grand-total {
            font-size: 20px;
            font-weight: 700;
            text-align: right;
            margin-top: 15px;
        }

        .stock-hint { font-size: 13px; color: #64748b; margin-top: 4px; }
        .stock-hint.low { color: #dc2626; font-weight: 600; }

        .btn-secondary {
            background: #64748b;
        }

        @media (max-width: 700px) {
            .preview-grid { grid-template-columns: 1fr; }
        }

        @media print {
            body * { visibility: hidden; }
            .section-box, .section-box * { visibility: visible; }
            .section-box {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-shadow: none;
            }
            .section-box button { display: none; }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2><span class="computer-icon">💻</span> Yashodhan Computers</h2>
    <a href="index.php">🏠 Dashboard</a>
    <a href="products.php">📦 Products</a>
    <a href="customers.php">👥 Customers</a>
    <a href="suppliers.php">🏭 Suppliers</a>
    <a href="purchase.php">🛒 Purchase</a>
    <a href="sales.php">💰 Sales</a>
    <a href="billing.php">🧾 Billing</a>
    <a href="stock.php">📦 Stock</a>
    <a href="reports.php">📊 Reports</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

    <div class="page-header">
        <div>
            <h1>Billing</h1>
            <p>Create Customer Invoice</p>
        </div>
    </div>

    <div class="product-form">
        <h2>Create Invoice</h2>

        <div class="form-grid">

            <!-- INVOICE NUMBER -->
            <div class="form-group">
                <label>Invoice No</label>
                <input type="text" id="invoiceNumber" placeholder="Enter Invoice No">
            </div>

            <!-- DATE -->
            <div class="form-group">
                <label>Date</label>
                <input type="date" id="invoiceDate">
            </div>

            <!-- CUSTOMER NAME -->
            <div class="form-group">
                <label>Customer Name</label>
                <input type="text" id="customer" placeholder="Enter customer name" required>
            </div>

            <!-- CUSTOMER MOBILE -->
            <div class="form-group">
                <label>Customer Mobile</label>
                <input type="tel" id="customerMobile" placeholder="10 digit mobile number" maxlength="10">
            </div>

            <!-- PRODUCT -->
            <div class="form-group">
                <label>Product</label>
                <select id="product" required>
                    <option value="">Loading products...</option>
                </select>
                <div class="stock-hint" id="stockHint"></div>
            </div>

            <!-- MODEL NUMBER -->
            <div class="form-group">
                <label>Model Number</label>
                <input type="text" id="modelNumber" placeholder="Enter Model Number">
            </div>

            <!-- SERIAL NUMBER -->
            <div class="form-group">
                <label>Serial Number</label>
                <input type="text" id="serialNumber" placeholder="Enter Serial Number">
            </div>

            <!-- QUANTITY -->
            <div class="form-group">
                <label>Quantity</label>
                <input type="number" id="quantity" min="1" value="1" required>
            </div>

            <!-- SELLING PRICE -->
            <div class="form-group">
                <label>Selling Price</label>
                <input type="number" id="sellingPrice" min="0.01" step="0.01" readonly>
            </div>

            <!-- TOTAL AMOUNT -->
            <div class="form-group">
                <label>Total Amount</label>
                <input type="number" id="totalAmount" readonly>
            </div>

            <!-- DISCOUNT -->
            <div class="form-group">
                <label>Discount (₹)</label>
                <input type="number" id="discount" min="0" value="0" step="0.01">
            </div>

            <!-- FINAL AMOUNT -->
            <div class="form-group">
                <label>Final Amount</label>
                <input type="number" id="finalAmount" readonly>
            </div>

            <!-- PAYMENT METHOD -->
            <div class="form-group">
                <label>Payment Method</label>
                <select id="paymentMethod">
                    <option value="">Select Payment</option>
                    <option>Cash</option>
                    <option>UPI</option>
                    <option>Card</option>
                    <option>Bank Transfer</option>
                </select>
            </div>

            <!-- PAYMENT STATUS -->
            <div class="form-group">
                <label>Payment Status</label>
                <select id="paymentStatus">
                    <option value="">Select Status</option>
                    <option>Paid</option>
                    <option>Pending</option>
                    <option>Partial</option>
                </select>
            </div>

        </div>

        <button type="button" class="save-btn" id="generateBtn" onclick="generateInvoice()">
            Generate Invoice
        </button>

        <button type="button" class="save-btn btn-secondary" onclick="newInvoice()">
            New Invoice
        </button>
    </div>

    <!-- INVOICE PREVIEW -->
    <div class="section-box" id="invoicePreview">

        <div class="invoice-head">
            <h3>💻 Yashodhan Computers</h3>
            <small>Customer Billing Receipt</small>
        </div>

        <div class="preview-grid">

            <p><strong>Date:</strong> <span id="showDate">-</span></p>
            <p><strong>Invoice No:</strong> <span id="showInvoiceNumber">-</span></p>

            <p><strong>Customer:</strong> <span id="showCustomer">-</span></p>
            <p><strong>Mobile:</strong> <span id="showMobile">-</span></p>

            <p><strong>Product:</strong> <span id="showProduct">-</span></p>
            <p><strong>Model Number:</strong> <span id="showModelNumber">-</span></p>

            <p><strong>Serial Number:</strong> <span id="showSerialNumber">-</span></p>
            <p><strong>Quantity:</strong> <span id="showQuantity">-</span></p>

            <p><strong>Selling Price:</strong> ₹<span id="showPrice">0.00</span></p>
            <p><strong>Total:</strong> ₹<span id="showTotal">0.00</span></p>

            <p><strong>Discount:</strong> ₹<span id="showDiscount">0.00</span></p>
            <p><strong>Payment Method:</strong> <span id="showPayment">-</span></p>

            <p><strong>Payment Status:</strong> <span id="showStatus">-</span></p>

        </div>

        <div class="grand-total">
            Final Amount: ₹<span id="showFinalAmount">0.00</span>
        </div>

        <button type="button" class="save-btn" id="printBtn" onclick="window.print()" disabled>
            Print Invoice
        </button>

        <small id="printHint" style="color:#64748b;">
            Print option invoice save hone ke baad chalu hoga.
        </small>

    </div>

</div>

<script>
let products = [];
let invoiceSaved = false;

const $ = id => document.getElementById(id);

// TODAY DATE
function todayLocal() {
    const t = new Date();

    return new Date(t.getTime() - t.getTimezoneOffset() * 60000)
        .toISOString().split("T")[0];
}

// SELECTED PRODUCT
function getSelectedProduct() {
    return products.find(p => String(p.product_id) === $("product").value);
}

document.addEventListener("DOMContentLoaded", function () {

    $("invoiceDate").value = todayLocal();

    // LOAD PRODUCTS
    fetch("get_products.php")
        .then(r => {
            if (!r.ok) throw new Error("Products could not load");
            return r.json();
        })
        .then(data => {
            products = data;

            const select = $("product");
            select.innerHTML = '<option value="">Select Product</option>';

            data.forEach(item => {
                const option = document.createElement("option");
                option.value = item.product_id;
                option.textContent = item.product_name;
                select.appendChild(option);
            });

            updatePreview();
        })
        .catch(err => {
            console.error(err);
            $("product").innerHTML = '<option value="">Products could not be loaded</option>';
            alert("Products load nahi hue. get_products.php check karo.");
        });

    // PRODUCT CHANGE
    $("product").addEventListener("change", function () {

        const item = getSelectedProduct();

        if (item) {
            $("modelNumber").value = item.model_number || "";
            $("serialNumber").value = item.serial_number || "";
            $("sellingPrice").value = Number(item.price) || 0;
        } else {
            $("modelNumber").value = "";
            $("serialNumber").value = "";
            $("sellingPrice").value = "";
        }

        refresh();
    });

    // LIVE PREVIEW
    [
        "invoiceNumber",
        "invoiceDate",
        "customer",
        "customerMobile",
        "modelNumber",
        "serialNumber",
        "quantity",
        "discount",
        "paymentMethod",
        "paymentStatus"
    ].forEach(id => {
        $(id).addEventListener("input", refresh);
        $(id).addEventListener("change", refresh);
    });

    // MOBILE: ONLY DIGITS
    $("customerMobile").addEventListener("input", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 10);
    });

    refresh();
});

// REFRESH
function refresh() {
    calculateAmount();
    updateStockHint();
    updatePreview();
}

// STOCK HINT
function updateStockHint() {

    const hint = $("stockHint");
    const item = getSelectedProduct();

    hint.className = "stock-hint";
    hint.textContent = "";

    if (item && item.stock !== undefined && item.stock !== null) {

        const stock = Number(item.stock);
        const qty = Number($("quantity").value) || 0;

        hint.textContent = "Available stock: " + stock;

        if (qty > stock) {
            hint.classList.add("low");
            hint.textContent += " (quantity zyada hai!)";
        }
    }
}

// CALCULATE TOTAL
function calculateAmount() {

    const quantity = Number($("quantity").value) || 0;
    const price = Number($("sellingPrice").value) || 0;
    const discount = Number($("discount").value) || 0;

    const total = quantity * price;
    const finalAmt = Math.max(0, total - discount);

    $("totalAmount").value = total.toFixed(2);
    $("finalAmount").value = finalAmt.toFixed(2);
}

// UPDATE INVOICE PREVIEW
function updatePreview() {

    const sel = $("product");

    const productName = sel.value
        ? sel.options[sel.selectedIndex].text
        : "-";

    $("showInvoiceNumber").textContent =
        $("invoiceNumber").value.trim() || "-";

    $("showDate").textContent = $("invoiceDate").value || "-";
    $("showCustomer").textContent = $("customer").value || "-";
    $("showMobile").textContent = $("customerMobile").value || "-";
    $("showProduct").textContent = productName;

    $("showModelNumber").textContent = $("modelNumber").value || "-";
    $("showSerialNumber").textContent = $("serialNumber").value || "-";

    $("showQuantity").textContent = $("quantity").value || "-";

    $("showPrice").textContent =
        (Number($("sellingPrice").value) || 0).toFixed(2);

    $("showTotal").textContent =
        (Number($("totalAmount").value) || 0).toFixed(2);

    $("showDiscount").textContent =
        (Number($("discount").value) || 0).toFixed(2);

    $("showFinalAmount").textContent =
        (Number($("finalAmount").value) || 0).toFixed(2);

    $("showPayment").textContent = $("paymentMethod").value || "-";
    $("showStatus").textContent = $("paymentStatus").value || "-";
}

// VALIDATION
function validateForm() {

    const invoiceNumber = $("invoiceNumber").value.trim();
    const quantity = Number($("quantity").value);
    const price = Number($("sellingPrice").value);
    const discount = Number($("discount").value) || 0;
    const mobile = $("customerMobile").value.trim();
    const item = getSelectedProduct();

    if (!invoiceNumber)
        return "Invoice Number enter kara.";

    if (!$("invoiceDate").value)
        return "Date chuno.";

    if (!$("customer").value.trim())
        return "Customer name likho.";

    if (mobile && !/^[6-9]\d{9}$/.test(mobile))
        return "Mobile number 10 digit ka sahi number hona chahiye.";

    if (!item)
        return "Product select karo.";

    if (!(quantity > 0))
        return "Quantity kam se kam 1 honi chahiye.";

    if (!(price > 0))
        return "Selling price sahi nahi hai.";

    if (discount < 0 || discount > quantity * price)
        return "Discount sahi nahi hai.";

    if (item.stock !== undefined &&
        item.stock !== null &&
        quantity > Number(item.stock))
        return "Stock kam hai. Available stock: " + item.stock;

    if (!$("paymentMethod").value)
        return "Payment method chuno.";

    if (!$("paymentStatus").value)
        return "Payment status chuno.";

    return "";
}

// GENERATE AND SAVE INVOICE
async function generateInvoice() {

    if (invoiceSaved) {
        alert("Ye invoice save ho chuka hai. Naya bill banane ke liye 'New Invoice' dabao.");
        return;
    }

    refresh();

    const error = validateForm();

    if (error) {
        alert(error);
        return;
    }

    const item = getSelectedProduct();
    const btn = $("generateBtn");

    btn.disabled = true;

    const billingData = {

        invoiceNumber: $("invoiceNumber").value.trim(),

        invoiceDate: $("invoiceDate").value,
        customer: $("customer").value.trim(),
        customerMobile: $("customerMobile").value.trim(),

        productId: Number(item.product_id),
        modelNumber: $("modelNumber").value.trim(),
        serialNumber: $("serialNumber").value.trim(),

        quantity: Number($("quantity").value),
        sellingPrice: Number($("sellingPrice").value),
        discount: Number($("discount").value) || 0,

        gst: 0,
        gstin: "",

        paymentMethod: $("paymentMethod").value,
        paymentStatus: $("paymentStatus").value
    };

    try {

        const response = await fetch("save_billing.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(billingData)
        });

        let result;

        try {
            result = await response.json();
        } catch (e) {
            throw new Error("Server ne valid JSON nahi diya");
        }

        if (!response.ok || !result.success) {

            alert(result.message || "Invoice could not be saved.");
            btn.disabled = false;
            return;
        }

        if (result.finalAmount !== undefined) {
            $("showFinalAmount").textContent =
                Number(result.finalAmount).toFixed(2);
        }

        invoiceSaved = true;

        $("printBtn").disabled = false;
        $("printHint").textContent = "";

        alert("Invoice successfully saved!");

        // STOCK REFRESH
        const refreshed = await fetch("get_products.php");

        if (refreshed.ok) {
            products = await refreshed.json();
        }

    } catch (err) {

        console.error("Billing error:", err);

        alert("Error saving invoice. Check save_billing.php and database.");

        btn.disabled = false;
    }
}

// NEW INVOICE
function newInvoice() {

    invoiceSaved = false;

    $("generateBtn").disabled = false;
    $("printBtn").disabled = true;

    $("printHint").textContent =
        "Print option invoice save hone ke baad chalu hoga.";

    [
        "invoiceNumber",
        "customer",
        "customerMobile",
        "modelNumber",
        "serialNumber",
        "sellingPrice"
    ].forEach(id => $(id).value = "");

    $("product").value = "";
    $("quantity").value = 1;
    $("discount").value = 0;

    $("paymentMethod").value = "";
    $("paymentStatus").value = "";

    $("invoiceDate").value = todayLocal();

    // UPDATED STOCK PRODUCT LIST
    const select = $("product");

    select.innerHTML = '<option value="">Select Product</option>';

    products.forEach(item => {
        const option = document.createElement("option");
        option.value = item.product_id;
        option.textContent = item.product_name;
        select.appendChild(option);
    });

    refresh();
}
</script>

</body>
</html>
