
<?php
session_start();

require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
    $_SESSION["login_error"] = "Please enter valid login details.";
    header("Location: ../login.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, full_name, email, password, role
     FROM users
     WHERE email = ?
     LIMIT 1"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $_SESSION["login_error"] = "Invalid email or password.";
    header("Location: ../login.php");
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user["password"])) {
    $_SESSION["login_error"] = "Invalid email or password.";
    header("Location: ../login.php");
    exit;
}

// Create a fresh session ID after login.
session_regenerate_id(true);

$_SESSION["user_id"] = $user["id"];
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["email"] = $user["email"];
$_SESSION["role"] = $user["role"];

$stmt->close();
$conn->close();

// Redirect according to account role.
switch ($user["role"]) {
    case "admin":
        header("Location: ../admin/dashboard.php");
        break;

    case "hospital":
        header("Location: ../hospital/dashboard.php");
        break;

    case "donor":
        header("Location: ../donor/dashboard.php");
        break;

    default:
        header("Location: ../user/dashboard.php");
        break;
}

exit;
?>
