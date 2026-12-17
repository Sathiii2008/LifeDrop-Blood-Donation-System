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

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT
        u.full_name,
        u.email,
        u.mobile,
        d.district,
        d.city,
        d.availability,
        d.height,
        d.weight
    FROM users u
    INNER JOIN donors d ON u.id = d.user_id
    WHERE u.id = ?
    LIMIT 1
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$donor = $result->fetch_assoc();

$stmt->close();
$conn->close();

if (!$donor) {
    die("Donor profile not found.");
}

function showValue($value) {
    return htmlspecialchars((string)($value ?? ""));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Profile | LifeDrop</title>

<link rel="stylesheet" href="../css/style.css">

<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #fff0f3, #ffffff, #ffe4ea);
    color: #3b2430;
}

.edit-container {
    max-width: 700px;
    margin: 45px auto;
    padding: 20px;
}

.edit-card {
    background: white;
    padding: 35px;
    border-radius: 22px;
    box-shadow: 0 12px 35px rgba(114,40,62,0.12);
    border: 1px solid #f8dce4;
}

.edit-header {
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    text-align: center;
    padding: 28px;
    border-radius: 16px;
    margin-bottom: 30px;
}

.edit-header h1 {
    font-size: 28px;
    margin-bottom: 10px;
}

.edit-header p {
    color: #ffe8ee;
}

.form-group {
    margin-bottom: 22px;
}

label {
    display: block;
    margin-bottom: 9px;
    font-weight: bold;
    color: #72283e;
}

input, select {
    width: 100%;
    padding: 13px;
    border: 1px solid #e5bdca;
    border-radius: 10px;
    font-size: 15px;
    box-sizing: border-box;
    outline: none;
    background: #fffafd;
}

input:focus, select:focus {
    border-color: #bd4967;
    box-shadow: 0 0 0 3px rgba(189,73,103,0.12);
}

.form-note {
    font-size: 13px;
    color: #886575;
    margin-top: 7px;
}

.button-group {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.btn {
    flex: 1;
    padding: 14px;
    border: none;
    border-radius: 10px;
    text-decoration: none;
    text-align: center;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    box-sizing: border-box;
    transition: 0.3s;
}

.save-btn {
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
}

.cancel-btn {
    background: #fff0f3;
    color: #72283e;
    border: 1px solid #e8bdca;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(114,40,62,0.18);
}

@media(max-width: 550px) {
    .edit-container {
        margin: 20px auto;
        padding: 12px;
    }

    .edit-card {
        padding: 22px;
    }

    .edit-header h1 {
        font-size: 23px;
    }

    .button-group {
        flex-direction: column;
    }
}
</style>
</head>

<body>

<div class="edit-container">

    <div class="edit-card">

        <div class="edit-header">
            <h1> Edit Donor Profile</h1>
            <p>Update your information on LifeDrop</p>
        </div>

        <form action="../backend/donor_profile_update.php" method="POST">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name"
                       value="<?= showValue($donor["full_name"]) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email"
                       value="<?= showValue($donor["email"]) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Mobile Number</label>
                <input type="tel" name="mobile"
                       value="<?= showValue($donor["mobile"]) ?>"
                       pattern="[0-9]{10}"
                       maxlength="10"
                       required>
                <p class="form-note">Enter a valid 10-digit mobile number.</p>
            </div>

            <div class="form-group">
                <label>District</label>
                <input type="text" name="district"
                       value="<?= showValue($donor["district"]) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>City / Area</label>
                <input type="text" name="city"
                       value="<?= showValue($donor["city"]) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Height (cm)</label>
                <input type="number" name="height"
                       value="<?= showValue($donor["height"]) ?>"
                       min="0" max="250">
            </div>

            <div class="form-group">
                <label>Weight (kg)</label>
                <input type="number" name="weight"
                       value="<?= showValue($donor["weight"]) ?>"
                       min="0" max="300" step="0.01">
            </div>

            <div class="form-group">
                <label>Donor Availability</label>
                <select name="availability" required>
                    <option value="1"
                        <?= $donor["availability"] == 1 ? "selected" : "" ?>>
                        Available
                    </option>

                    <option value="0"
                        <?= $donor["availability"] == 0 ? "selected" : "" ?>>
                        Unavailable
                    </option>
                </select>
            </div>

            <div class="button-group">
                <button type="submit" class="btn save-btn">
                     Save Changes
                </button>

                <a href="profile.php" class="btn cancel-btn">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>