<?php
session_start();

require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../hospital/register.php");
    exit();
}

$hospital_name = trim($_POST["hospital_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$mobile = trim($_POST["mobile"] ?? "");
$district = trim($_POST["district"] ?? "");
$city = trim($_POST["city"] ?? "");
$address = trim($_POST["address"] ?? "");
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";

$allowed_districts = [
    "Chennai",
    "Coimbatore",
    "Madurai",
    "Thanjavur",
    "Tiruchirappalli"
];

if (
    $hospital_name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[0-9]{10}$/", $mobile) ||
    !in_array($district, $allowed_districts, true) ||
    $city === "" ||
    $address === ""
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

$result = $check->get_result();

if ($result->num_rows > 0) {
    die("Email or mobile number already registered.");
}

$check->close();

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$conn->begin_transaction();

try {

    $role = "hospital";

    $user_stmt = $conn->prepare(
        "INSERT INTO users (full_name, email, mobile, password, role)
         VALUES (?, ?, ?, ?, ?)"
    );

    $user_stmt->bind_param(
        "sssss",
        $hospital_name,
        $email,
        $mobile,
        $hashed_password,
        $role
    );

    $user_stmt->execute();

    $user_id = $conn->insert_id;

    $hospital_stmt = $conn->prepare(
        "INSERT INTO hospitals
         (user_id, hospital_name, district, city, address)
         VALUES (?, ?, ?, ?, ?)"
    );

    $hospital_stmt->bind_param(
        "issss",
        $user_id,
        $hospital_name,
        $district,
        $city,
        $address
    );

    $hospital_stmt->execute();

    $conn->commit();

    header("Location: ../login.php?registered=success");
    exit();

} catch (Exception $e) {

    $conn->rollback();

    die("Registration failed. Please try again.");
}
?>