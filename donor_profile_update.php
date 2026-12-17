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
    header("Location: ../donor/profile.php");
    exit;
}

$user_id = (int) $_SESSION["user_id"];

$full_name = trim($_POST["full_name"] ?? "");
$email = filter_var(trim($_POST["email"] ?? ""), FILTER_VALIDATE_EMAIL);
$mobile = trim($_POST["mobile"] ?? "");
$district = trim($_POST["district"] ?? "");
$city = trim($_POST["city"] ?? "");
$height = filter_var($_POST["height"] ?? "", FILTER_VALIDATE_FLOAT);
$weight = filter_var($_POST["weight"] ?? "", FILTER_VALIDATE_FLOAT);
$availability = $_POST["availability"] ?? "";

if (
    !$full_name || !$email ||
    !preg_match("/^[0-9]{10}$/", $mobile) ||
    !$district || !$city ||
    $height === false || $height <= 0 || $height > 250 ||
    $weight === false || $weight <= 0 || $weight > 300 ||
    !in_array($availability, ["0", "1"], true)
) {
    die("Invalid profile details. Please go back and check.");
}

try {
    $check = $conn->prepare("
        SELECT id FROM users
        WHERE (email = ? OR mobile = ?) AND id != ?
    ");
    $check->bind_param("ssi", $email, $mobile, $user_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        throw new Exception("Email or mobile number is already used.");
    }
    $check->close();

    $conn->begin_transaction();

    $user_stmt = $conn->prepare("
        UPDATE users
        SET full_name = ?, email = ?, mobile = ?
        WHERE id = ?
    ");
    $user_stmt->bind_param("sssi", $full_name, $email, $mobile, $user_id);
    $user_stmt->execute();
    $user_stmt->close();

    $donor_stmt = $conn->prepare("
        UPDATE donors
        SET district = ?, city = ?, height = ?, weight = ?, availability = ?
        WHERE user_id = ?
    ");
    $donor_stmt->bind_param(
        "ssddii",
        $district,
        $city,
        $height,
        $weight,
        $availability,
        $user_id
    );
    $donor_stmt->execute();
    $donor_stmt->close();

    $conn->commit();

    $_SESSION["full_name"] = $full_name;
    $_SESSION["email"] = $email;

    header("Location: ../donor/profile.php?updated=success");
    exit;

} catch (Throwable $e) {
    if ($conn->errno === 0) {
        // No active database error to report.
    }
    if ($conn->connect_errno === 0) {
        $conn->rollback();
    }

    echo "Profile update failed: " .
         htmlspecialchars($e->getMessage());
}

$conn->close();
?>