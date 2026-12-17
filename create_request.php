
<?php
session_start();

require_once "../config/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "user") {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Blood Request | LifeDrop</title>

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
    font-size: 15px;
}

/* Form Container */

.container {
    max-width: 600px;
    margin: auto;
    background: #ffffff;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 10px 35px rgba(114,40,62,0.12);
    border: 1px solid #f4dce3;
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

h2 {
    text-align: center;
    color: #72283e;
    font-size: 27px;
    margin-bottom: 12px;
}

.subtitle {
    text-align: center;
    color: #8a6b76;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 30px;
}

/* Form */

label {
    display: block;
    margin-top: 20px;
    margin-bottom: 8px;
    font-weight: bold;
    color: #72283e;
    font-size: 14px;
}

input, select {
    width: 100%;
    padding: 14px;
    background: #fffafb;
    border: 1px solid #e8cbd5;
    border-radius: 9px;
    font-size: 15px;
    color: #44343a;
    outline: none;
    transition: 0.3s;
}

input:focus, select:focus {
    border-color: #bd4967;
    box-shadow: 0 0 0 3px rgba(189,73,103,0.12);
    background: #ffffff;
}

/* Button */

button {
    width: 100%;
    padding: 15px;
    margin-top: 30px;
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
    transition: 0.3s;
}

button:hover {
    background: #72283e;
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(114,40,62,0.2);
}

/* Back Link */

.back {
    display: block;
    text-align: center;
    margin-top: 22px;
    color: #bd4967;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;
}

.back:hover {
    color: #72283e;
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
        padding: 30px 22px;
    }

    h2 {
        font-size: 23px;
    }

    .logo {
        font-size: 24px;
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

<h2>🩸 Create Blood Request</h2>

<p class="subtitle">
    Fill in the details below to submit your blood request.
    Every request matters.
</p>

<form action="../backend/user_request_process.php" method="POST">

<label>Blood Group</label>
<select name="blood_group" required>
    <option value="">Select Blood Group</option>
    <option>A+</option>
    <option>A-</option>
    <option>B+</option>
    <option>B-</option>
    <option>O+</option>
    <option>O-</option>
    <option>AB+</option>
    <option>AB-</option>
</select>

<label>Units Required</label>
<input type="number" name="units_required" min="1" max="10" required>

<label>Hospital Name</label>
<input type="text" name="hospital_name" required>

<label>District</label>
<input type="text" name="district" required>

<label>City</label>
<input type="text" name="city" required>

<label>Contact Number</label>
<input type="tel" name="contact_number" pattern="[0-9]{10}" maxlength="10" required>

<label>Urgency</label>
<select name="urgency" required>
    <option value="normal">Normal</option>
    <option value="urgent">Urgent</option>
    <option value="emergency">Emergency</option>
</select>

<button type="submit">Submit Blood Request →</button>

</form>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

</div>

<footer>
    © 2026 LifeDrop Blood Donation System. All Rights Reserved.
</footer>

</body>
</html>
