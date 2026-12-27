
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "computer_shop");

if ($conn->connect_error) {
    die("Database connection failed.");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

if ($username === "" || $password === "") {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT username, password FROM users WHERE username = ?"
);

$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();
$conn->close();

// Username check
if (!$user) {
    header("Location: login.php?error=user_not_found");
    exit;
}

// Password check
if (!password_verify($password, $user["password"])) {
    header("Location: login.php?error=wrong_password");
    exit;
}

// Successful login
session_regenerate_id(true);

$_SESSION["username"] = $user["username"];

header("Location: index.php");
exit;
?>
