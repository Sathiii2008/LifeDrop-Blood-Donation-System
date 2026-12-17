
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "user") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/db.php";

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT full_name, email, mobile, created_at
     FROM users
     WHERE id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("User profile not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile | LifeDrop</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #fff7f8, #fff0f3);
    color: #292329;
    min-height: 100vh;
    padding: 35px 15px;
}

/* Header */

.header {
    text-align: center;
    margin-bottom: 30px;
}

.logo {
    font-size: 28px;
    font-weight: 800;
    color: #72283e;
    margin-bottom: 10px;
}

.logo span {
    color: #bd4967;
}

.header p {
    color: #80616c;
    font-size: 14px;
}

/* Profile Container */

.container {
    max-width: 650px;
    margin: auto;
    background: white;
    padding: 40px;
    border-radius: 20px;
    border: 1px solid #f4dce3;
    box-shadow: 0 10px 35px rgba(114,40,62,0.12);
    position: relative;
    overflow: hidden;
}

.container::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 6px;
    background: linear-gradient(90deg, #72283e, #bd4967, #f18aa5);
}

h1 {
    color: #72283e;
    text-align: center;
    font-size: 28px;
    margin-bottom: 12px;
}

.subtitle {
    text-align: center;
    color: #80616c;
    font-size: 14px;
    margin-bottom: 30px;
    line-height: 1.7;
}

/* Profile Details */

.profile-item {
    padding: 20px;
    margin-top: 16px;
    background: linear-gradient(135deg, #fff7f9, #fff0f3);
    border-radius: 12px;
    border: 1px solid #f2dce4;
    transition: 0.3s;
}

.profile-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(114,40,62,0.08);
}

.profile-item strong {
    display: block;
    color: #72283e;
    font-size: 13px;
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.profile-item span {
    color: #44343a;
    font-size: 16px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

/* Back Button */

.back {
    display: block;
    margin-top: 30px;
    text-align: center;
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    padding: 14px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.back:hover {
    background: #72283e;
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(114,40,62,0.2);
}

/* Footer */

footer {
    text-align: center;
    margin-top: 30px;
    color: #987783;
    font-size: 13px;
}

/* Mobile */

@media(max-width: 600px) {
    body {
        padding: 20px 12px;
    }

    .container {
        padding: 30px 20px;
    }

    h1 {
        font-size: 24px;
    }

    .logo {
        font-size: 24px;
    }

    .profile-item {
        padding: 17px;
    }
}
</style>
</head>

<body>

<div class="header">
    <div class="logo">❤️ Life<span>Drop</span></div>
    <p>Blood Donation Management System</p>
</div>

<div class="container">

    <h1>👤 My Profile</h1>

    <p class="subtitle">
        Your LifeDrop account information.
    </p>

    <div class="profile-item">
        <strong>Full Name</strong>
        <span>
            <?php echo htmlspecialchars($user["full_name"]); ?>
        </span>
    </div>

    <div class="profile-item">
        <strong>Email Address</strong>
        <span>
            <?php echo htmlspecialchars($user["email"]); ?>
        </span>
    </div>

    <div class="profile-item">
        <strong>Mobile Number</strong>
        <span>
            <?php echo htmlspecialchars($user["mobile"]); ?>
        </span>
    </div>

    <div class="profile-item">
        <strong>Account Created</strong>
        <span>
            <?php echo htmlspecialchars($user["created_at"]); ?>
        </span>
    </div>

    <a href="dashboard.php" class="back">
        ← Back to Dashboard
    </a>

</div>

<footer>
    © 2026 LifeDrop Blood Donation System. All Rights Reserved.
</footer>

</body>
</html>
