<?php
session_start();
require_once "../config/db.php";

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "donor"
) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../donor/change_password.php");
    exit;
}

$user_id = (int) $_SESSION["user_id"];

$current_password = $_POST["current_password"] ?? "";
$new_password = $_POST["new_password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";

if (
    strlen($new_password) < 8 ||
    $new_password !== $confirm_password
) {
    header("Location: ../donor/change_password.php?error=invalid");
    exit;
}

// Get current password
$stmt = $conn->prepare(
    "SELECT password FROM users WHERE id = ? AND role = 'donor'"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

if (!$user || !password_verify($current_password, $user["password"])) {
    header("Location: ../donor/change_password.php?error=current");
    exit;
}

// Hash new password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update password
$update = $conn->prepare(
    "UPDATE users SET password = ? WHERE id = ? AND role = 'donor'"
);

$update->bind_param("si", $hashed_password, $user_id);

if ($update->execute()) {
    header("Location: ../donor/change_password.php?success=1");
} else {
    header("Location: ../donor/change_password.php?error=failed");
}

$update->close();
$conn->close();
exit;
?>