
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Yashodhan Computers | Admin Login</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    min-height: 100vh;
    background: #eaf3ff;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 25px;
}

.container {
    width: 100%;
    max-width: 1250px;
    min-height: 650px;
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    background: white;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 30, 80, 0.2);
}

/* LEFT SIDE */

.left-panel {
    padding: 45px;
    color: white;
    background:
        radial-gradient(circle at 80% 60%,
        rgba(0, 145, 255, 0.35), transparent 40%),
        linear-gradient(145deg, #031126, #073c83 70%, #007bdf);
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.brand {
    font-size: 28px;
    font-weight: bold;
}

.brand span {
    color: #19caff;
}

.tagline {
    color: #c5dcf7;
    font-size: 13px;
    margin-top: 9px;
    letter-spacing: 1px;
}

.left-panel h1 {
    font-size: 43px;
    line-height: 1.2;
    margin-top: 48px;
}

.left-panel h1 span {
    color: #19caff;
}

.description {
    color: #d5e8ff;
    font-size: 15px;
    line-height: 1.8;
    margin-top: 17px;
    max-width: 420px;
}

/* LAPTOP IMAGE */

.product-image {
    width: 100%;
    margin-top: 25px;
}

.product-image img {
    display: block;
    width: 100%;
    height: 240px;
    object-fit: cover;
    border-radius: 13px;
    border: 1px solid rgba(90, 195, 255, 0.35);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
}

.features {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 24px;
}

.feature {
    flex: 1;
    min-width: 90px;
    text-align: center;
    padding: 13px 8px;
    border: 1px solid rgba(80, 190, 255, 0.35);
    background: rgba(2, 20, 48, 0.55);
    border-radius: 10px;
    color: #d9f2ff;
    font-size: 13px;
}

/* RIGHT SIDE */

.right-panel {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 45px;
    background: linear-gradient(145deg, #ffffff, #f3f8ff);
}

.login-card {
    width: 100%;
    max-width: 410px;
}

.login-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: #e3f1ff;
    border: 1px solid #c4e0ff;
    color: #075ee5;
    font-size: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 22px;
}

.login-card h2 {
    text-align: center;
    font-size: 32px;
    color: #092754;
}

.subtitle {
    text-align: center;
    color: #7185a4;
    font-size: 14px;
    margin-top: 12px;
    margin-bottom: 35px;
}

.form-group {
    margin-bottom: 22px;
}

label {
    display: block;
    color: #19395f;
    font-weight: bold;
    font-size: 14px;
    margin-bottom: 9px;
}

input {
    width: 100%;
    padding: 16px;
    border: 1px solid #c9ddf5;
    border-radius: 10px;
    background: #fff;
    color: #183456;
    font-size: 15px;
    outline: none;
    transition: 0.3s;
}

input::placeholder {
    color: #94a8c2;
}

input:focus {
    border-color: #1674f5;
    box-shadow: 0 0 0 4px rgba(22, 116, 245, 0.1);
}

.login-button {
    width: 100%;
    padding: 16px;
    background: linear-gradient(90deg, #2877f4, #0759e8);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.login-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 9px 25px rgba(7, 89, 232, 0.25);
}

.security {
    text-align: center;
    color: #7288a5;
    font-size: 12px;
    line-height: 1.8;
    margin-top: 28px;
}

/* MOBILE RESPONSIVE */

@media (max-width: 850px) {
    body {
        padding: 12px;
    }

    .container {
        grid-template-columns: 1fr;
    }

    .left-panel {
        padding: 30px 24px;
    }

    .left-panel h1 {
        font-size: 34px;
        margin-top: 30px;
    }

    .product-image img {
        height: 210px;
    }

    .right-panel {
        padding: 35px 24px;
    }
}
</style>
</head>

<body>

<div class="container">

    <section class="left-panel">

        <div class="brand">
            Yashodhan <span>Computers</span>
        </div>

        <div class="tagline">
            YOUR TRUSTED COMPUTER SHOP
        </div>

        <h1>
            Smart Devices<br>
            <span>Better Tomorrow</span>
        </h1>

        <p class="description">
            Manage your computer shop in one place.
            Track products, customers, purchases, sales,
            billing and reports with ease.
        </p>

        <div class="product-image">
            <img src="images/laptop.jpg" alt="Laptop computer">
        </div>

        <div class="features">
            <div class="feature">💻<br>Products</div>
            <div class="feature">📦<br>Stock</div>
            <div class="feature">🧾<br>Billing</div>
            <div class="feature">📊<br>Reports</div>
        </div>

    </section>

    <section class="right-panel">

        <div class="login-card">

            <div class="login-icon">🔒</div>

            <h2>Admin Login</h2>

            <p class="subtitle">
                Please login to access your account
            </p>

            <?php if (isset($_GET['error'])) { ?>
                <p style="color: #e53935; text-align: center; margin-bottom: 15px; font-weight: bold;">
                    <?php
                    if ($_GET['error'] == 'wrong_password') {
                        echo "Wrong Password! Please try again.";
                    } elseif ($_GET['error'] == 'user_not_found') {
                        echo "Username not found!";
                    }
                    ?>
                </p>
            <?php } ?>

            <form action="login_process.php" method="POST" autocomplete="off">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username"
                        autocomplete="off"
                        readonly
                        onfocus="this.removeAttribute('readonly');"
                        required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="new-password"
                        readonly
                        onfocus="this.removeAttribute('readonly');"
                        required>
                </div>

                <button type="submit" class="login-button">
                    → Login to Dashboard
                </button>

            </form>

            <div class="security">
                🔐 Secure Admin Access<br>
                Only authorized users are allowed.
            </div>

        </div>

    </section>

</div>

</body>
</html>
