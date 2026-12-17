<?php
session_start();

require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../register.php");
    exit();
}

$full_name = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$mobile = trim($_POST["mobile"] ?? "");
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";

if (
    $full_name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[0-9]{10}$/", $mobile)
) {
    die("Invalid registration details.");
}

if (strlen($password) < 8) {
    die("Password must contain at least 8 characters.");
}

if ($password !== $confirm_password) {
    die("Passwords do not match.");
}

$check = $conn->prepare(
    "SELECT id FROM users WHERE email = ? OR mobile = ?"
);

$check->bind_param("ss", $email, $mobile);
$check->execute();

if ($check->get_result()->num_rows > 0) {
    die("Email or mobile number already registered.");
}

$check->close();

$hashed_password = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$role = "user";

$stmt = $conn->prepare(
    "INSERT INTO users
    (full_name, email, mobile, password, role)
    VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "sssss",
    $full_name,
    $email,
    $mobile,
    $hashed_password,
    $role
);

if ($stmt->execute()) {
    header("Location: ../login.php?registered=success");
    exit();
} else {
    die("Registration failed. Please try again.");
}
?>