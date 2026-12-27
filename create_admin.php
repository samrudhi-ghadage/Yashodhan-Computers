
<?php
$conn = new mysqli("localhost", "root", "", "computer_shop");

if ($conn->connect_error) {
    die("Database connection failed.");
}

$username = "admin";
$plainPassword = "Yashodan@123";
$hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "UPDATE users SET password = ? WHERE username = ?"
);
$stmt->bind_param("ss", $hashedPassword, $username);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Password updated successfully!<br>";
} else {
    echo "Password update nahi hua.<br>";
}

$stmt->close();

// Check saved hash from database
$stmt = $conn->prepare(
    "SELECT password FROM users WHERE username = ?"
);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($plainPassword, $user["password"])) {
    echo "Password verification: SUCCESS";
} else {
    echo "Password verification: FAILED";
}

$stmt->close();
$conn->close();
?>
