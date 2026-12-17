<?php
session_start();

require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../donor/donor_register.php");
    exit;
}

function clean($value) {
    return trim($value ?? "");
}

// ACCOUNT DETAILS
$full_name = clean($_POST["full_name"] ?? "");
$email = filter_var(clean($_POST["email"] ?? ""), FILTER_VALIDATE_EMAIL);
$mobile = clean($_POST["mobile"] ?? "");
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";

// DONOR DETAILS
$dob = clean($_POST["dob"] ?? "");
$gender = clean($_POST["gender"] ?? "");
$district = clean($_POST["district"] ?? "");
$city = clean($_POST["city"] ?? "");
$blood_group = clean($_POST["blood_group"] ?? "");
$availability = clean($_POST["availability"] ?? "");

// ADDITIONAL DETAILS
$height = clean($_POST["height"] ?? "");
$weight = clean($_POST["weight"] ?? "");
$health = clean($_POST["health"] ?? "");
$first_donor = clean($_POST["first_donor"] ?? "");

// ALLOWED VALUES
$allowed_districts = [
    "Ariyalur", "Chengalpattu", "Chennai", "Coimbatore",
    "Cuddalore", "Dharmapuri", "Dindigul", "Erode",
    "Kallakurichi", "Kancheepuram", "Kanniyakumari",
    "Karur", "Krishnagiri", "Madurai", "Mayiladuthurai",
    "Nagapattinam", "Namakkal", "Nilgiris", "Perambalur",
    "Pudukkottai", "Ramanathapuram", "Ranipet", "Salem",
    "Sivaganga", "Tenkasi", "Thanjavur", "Theni",
    "Thoothukudi", "Tiruchirappalli", "Tirunelveli",
    "Tirupathur", "Tiruppur", "Tiruvallur",
    "Tiruvannamalai", "Tiruvarur", "Vellore",
    "Viluppuram", "Virudhunagar"
];

$allowed_blood_groups = [
    "A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-", "Unknown"
];

$allowed_gender = [
    "Male", "Female", "Other", "Prefer not to say"
];

$allowed_availability = ["available", "unavailable"];

$allowed_health = ["good", "medical_review"];

$allowed_first_donor = ["yes", "no"];

// VALIDATION
if (
    !$full_name ||
    !$email ||
    !preg_match("/^[0-9]{10}$/", $mobile) ||
    strlen($password) < 8 ||
    $password !== $confirm_password ||
    !$dob ||
    !in_array($district, $allowed_districts, true) ||
    !in_array($blood_group, $allowed_blood_groups, true) ||
    !in_array($gender, $allowed_gender, true) ||
    !in_array($availability, $allowed_availability, true) ||
    !in_array($health, $allowed_health, true) ||
    !in_array($first_donor, $allowed_first_donor, true) ||
    !$city ||
    !is_numeric($height) || $height <= 0 || $height > 250 ||
    !is_numeric($weight) || $weight <= 0 || $weight > 300 ||
    empty($_POST["consent"])
) {
    die("Invalid registration details. Please check the form.");
}

// AGE VALIDATION
$birth_date = new DateTime($dob);
$today = new DateTime();
$age = $today->diff($birth_date)->y;

if ($birth_date > $today || $age < 18) {
    die("Donor registration is available only for adults aged 18 and above.");
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$conn->begin_transaction();

try {

    // CHECK EXISTING ACCOUNT
    $check = $conn->prepare(
        "SELECT id FROM users WHERE email = ? OR mobile = ?"
    );

    $check->bind_param("ss", $email, $mobile);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        throw new Exception("Email or mobile number is already registered.");
    }

    $check->close();

    // CREATE DONOR USER ACCOUNT
    $role = "donor";

    $user_stmt = $conn->prepare(
        "INSERT INTO users
        (full_name, email, mobile, password, role)
        VALUES (?, ?, ?, ?, ?)"
    );

    $user_stmt->bind_param(
        "sssss",
        $full_name,
        $email,
        $mobile,
        $hashed_password,
        $role
    );

    $user_stmt->execute();

    $user_id = $conn->insert_id;

    $user_stmt->close();

    // AVAILABILITY
    $availability_value = ($availability === "available") ? 1 : 0;

    // VERIFICATION STATUS
    $verification_status = "pending";

    // SAVE DONOR DETAILS
    $donor_stmt = $conn->prepare(
        "INSERT INTO donors
        (
            user_id,
            date_of_birth,
            gender,
            blood_group,
            district,
            city,
            availability,
            height,
            weight,
            health_status,
            first_donor,
            verification_status
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $donor_stmt->bind_param(
        "isssssiddsss",
        $user_id,
        $dob,
        $gender,
        $blood_group,
        $district,
        $city,
        $availability_value,
        $height,
        $weight,
        $health,
        $first_donor,
        $verification_status
    );

    $donor_stmt->execute();
    $donor_stmt->close();

    $conn->commit();

    header("Location: ../login.php?registered=success");
    exit;

} catch (Exception $e) {

    $conn->rollback();

    echo "Registration failed: " .
         htmlspecialchars($e->getMessage());
}

$conn->close();
?>