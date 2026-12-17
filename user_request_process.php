<?php
session_start();

require_once "../config/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "user") {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../user/create_request.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$blood_group = $_POST["blood_group"] ?? "";
$units_required = (int)($_POST["units_required"] ?? 0);
$hospital_name = trim($_POST["hospital_name"] ?? "");
$district = trim($_POST["district"] ?? "");
$city = trim($_POST["city"] ?? "");
$contact_number = trim($_POST["contact_number"] ?? "");
$urgency = $_POST["urgency"] ?? "";

$valid_groups = ["A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-"];
$valid_urgency = ["normal", "urgent", "emergency"];

if (
    !in_array($blood_group, $valid_groups) ||
    $units_required < 1 ||
    $units_required > 10 ||
    $hospital_name === "" ||
    $district === "" ||
    $city === "" ||
    !preg_match("/^[0-9]{10}$/", $contact_number) ||
    !in_array($urgency, $valid_urgency)
) {
    die("Invalid request details.");
}

$stmt = $conn->prepare(
    "INSERT INTO blood_requests
    (user_id, blood_group, units_required, hospital_name,
    district, city, contact_number, urgency)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "isisssss",
    $user_id,
    $blood_group,
    $units_required,
    $hospital_name,
    $district,
    $city,
    $contact_number,
    $urgency
);

if ($stmt->execute()) {
    header("Location: ../user/requests.php?request=success");
    exit();
} else {
    die("Request submission failed.");
}
?>