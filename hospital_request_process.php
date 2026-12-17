<?php
session_start();

require_once "../config/db.php";

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] !== "hospital"
) {
    header("Location: ../hospital/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../hospital/create_request.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$blood_group = $_POST["blood_group"] ?? "";
$units_required = (int)($_POST["units_required"] ?? 0);
$urgency = $_POST["urgency"] ?? "";
$contact_number = trim($_POST["contact_number"] ?? "");

$allowed_groups = [
    "A+", "A-", "B+", "B-",
    "O+", "O-", "AB+", "AB-"
];

$allowed_urgency = [
    "normal", "urgent", "emergency"
];

if (!in_array($blood_group, $allowed_groups, true)) {
    die("Invalid blood group.");
}

if ($units_required < 1 || $units_required > 10) {
    die("Invalid units required.");
}

if (!in_array($urgency, $allowed_urgency, true)) {
    die("Invalid urgency.");
}

if (!preg_match("/^[0-9]{10}$/", $contact_number)) {
    die("Enter a valid 10-digit contact number.");
}

// Get hospital details
$stmt = $conn->prepare(
    "SELECT hospital_name, district, city
     FROM hospitals
     WHERE user_id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$hospital = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$hospital) {
    die("Hospital profile not found.");
}

$hospital_name = $hospital["hospital_name"];
$district = $hospital["district"];
$city = $hospital["city"];

// Save blood request
$insert = $conn->prepare(
    "INSERT INTO blood_requests
    (user_id, blood_group, units_required, hospital_name,
     district, city, contact_number, urgency)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

$insert->bind_param(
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

if ($insert->execute()) {
    header("Location: ../hospital/my_requests.php?submitted=success");
    exit();
} else {
    die("Blood request submission failed. Please try again.");
}

$insert->close();
?>