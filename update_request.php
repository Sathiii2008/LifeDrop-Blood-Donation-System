<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: requests.php");
    exit();
}

$request_id = filter_input(INPUT_POST, "request_id", FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';

if (!$request_id || !in_array($status, ['approved', 'rejected'], true)) {
    header("Location: requests.php?error=invalid");
    exit();
}

$stmt = $conn->prepare(
    "UPDATE blood_requests SET status = ? WHERE id = ? AND status = 'pending'"
);

$stmt->bind_param("si", $status, $request_id);

if ($stmt->execute()) {
    header("Location: requests.php?success=updated");
    exit();
}

header("Location: requests.php?error=update");
exit();
?>