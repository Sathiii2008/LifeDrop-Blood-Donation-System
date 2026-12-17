<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "donor"
) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Change Password | LifeDrop</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #fff0f3, #ffffff, #ffe4ea);
    margin: 0;
    padding: 30px 15px;
    color: #3b2430;
}

.container {
    max-width: 500px;
    margin: 50px auto;
    background: white;
    padding: 35px;
    border-radius: 22px;
    box-shadow: 0 12px 35px rgba(114,40,62,0.12);
    border: 1px solid #f5dce4;
}

.header {
    background: linear-gradient(135deg, #72283e, #bd4967);
    padding: 28px 20px;
    text-align: center;
    border-radius: 16px;
    margin-bottom: 30px;
    color: white;
}

.header h1 {
    margin: 0 0 12px;
    font-size: 27px;
}

.header p {
    margin: 0;
    color: #ffe8ee;
    font-size: 14px;
}

.message {
    padding: 14px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
    line-height: 1.5;
}

.success {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}

.error {
    background: #fff0f3;
    color: #9b294b;
    border: 1px solid #f2c4d2;
}

label {
    display: block;
    margin-top: 20px;
    font-weight: bold;
    color: #72283e;
    font-size: 14px;
}

input {
    width: 100%;
    padding: 14px;
    margin-top: 9px;
    border: 1px solid #e5bdca;
    border-radius: 10px;
    font-size: 15px;
    background: #fffafd;
    outline: none;
    transition: 0.3s;
}

input:focus {
    border-color: #bd4967;
    box-shadow: 0 0 0 3px rgba(189,73,103,0.12);
}

.password-note {
    font-size: 13px;
    color: #886575;
    margin-top: 8px;
}

button {
    width: 100%;
    padding: 15px;
    margin-top: 28px;
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(114,40,62,0.2);
}

.back-btn {
    display: block;
    text-align: center;
    margin-top: 22px;
    padding: 13px;
    color: #72283e;
    background: #fff0f3;
    border: 1px solid #e8bdca;
    text-decoration: none;
    border-radius: 10px;
    font-weight: bold;
    transition: 0.3s;
}

.back-btn:hover {
    background: #ffe4ea;
}

@media(max-width: 550px) {
    .container {
        margin: 20px auto;
        padding: 22px;
    }

    .header h1 {
        font-size: 23px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>🔐 Change Password</h1>
        <p>Keep your LifeDrop account secure</p>
    </div>

    <?php if (isset($_GET["success"])): ?>
    <div class="message success">
        ✅ Password changed successfully!
    </div>
    <?php endif; ?>

    <?php if (isset($_GET["error"]) && $_GET["error"] === "current"): ?>
    <div class="message error">
        ❌ Current password is incorrect!
    </div>
    <?php endif; ?>

    <?php if (isset($_GET["error"]) && $_GET["error"] === "invalid"): ?>
    <div class="message error">
        ⚠️ New password must contain at least 8 characters and both passwords must match!
    </div>
    <?php endif; ?>

    <?php if (isset($_GET["error"]) && $_GET["error"] === "failed"): ?>
    <div class="message error">
        ❌ Password update failed. Please try again!
    </div>
    <?php endif; ?>

    <form action="../backend/donor_change_password.php" method="POST">

        <label>Current Password</label>
        <input
            type="password"
            name="current_password"
            placeholder="Enter current password"
            autocomplete="current-password"
            required
        >

        <label>New Password</label>
        <input
            type="password"
            name="new_password"
            placeholder="Enter new password"
            minlength="8"
            autocomplete="new-password"
            required
        >

        <p class="password-note">
            New password must contain at least 8 characters.
        </p>

        <label>Confirm New Password</label>
        <input
            type="password"
            name="confirm_password"
            placeholder="Confirm your new password"
            minlength="8"
            autocomplete="new-password"
            required
        >

        <button type="submit">
            🔒 Update Password
        </button>

    </form>

    <a href="dashboard.php" class="back-btn">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>