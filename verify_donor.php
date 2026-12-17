<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: donors.php");
    exit();
}

$donor_id = filter_input(INPUT_POST, "donor_id", FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";

if (!$donor_id || !in_array($status, ["verified", "rejected"], true)) {
    header("Location: donors.php?error=invalid");
    exit();
}

$stmt = $conn->prepare(
    "UPDATE donors SET verification_status = ? WHERE id = ?"
);

$stmt->bind_param("si", $status, $donor_id);

if ($stmt->execute() && $stmt->affected_rows >= 0) {
    header("Location: donors.php?success=updated");
    exit();
}

header("Location: donors.php?error=update");
exit();
?>