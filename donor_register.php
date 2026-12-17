<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Donor Registration | LifeDrop</title>

<link rel="stylesheet" href="../css/registration.css">

<style>
:root {
    --primary: #bd4967;
    --dark: #72283e;
    --light: #fff0f3;
    --white: #ffffff;
}

body {
    background: linear-gradient(135deg, #fff0f3, #ffffff, #fce4ec);
}

.register-container {
    background: linear-gradient(145deg, #ffffff, #fff8fa);
    border: 1px solid #f5d1dc;
    box-shadow: 0 20px 50px rgba(114, 40, 62, 0.15);
}

.register-container h1 {
    color: #72283e;
    text-shadow: 0 3px 10px rgba(189, 73, 103, 0.15);
}

.register-container p {
    color: #79505e;
}

.progress-info {
    color: #72283e;
}

.progress-bar {
    background: #f8dce5;
    box-shadow: inset 0 2px 5px rgba(114,40,62,0.08);
    border-radius: 20px;
    overflow: hidden;
}

.progress-fill {
    background: linear-gradient(90deg, #bd4967, #72283e);
    box-shadow: 0 3px 10px rgba(189,73,103,0.25);
    border-radius: 20px;
}

.form-step {
    background: linear-gradient(135deg, #fff7f9, #ffffff);
    border: 1px solid #f5d1dc;
    box-shadow: 0 12px 30px rgba(114,40,62,0.08);
}

.question-title {
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: #ffffff;
    box-shadow: 0 10px 28px rgba(114,40,62,0.25);
    text-shadow: 0 2px 5px rgba(0,0,0,0.12);
}

.option-card {
    background: linear-gradient(145deg, #ffffff, #fff8fa);
    border: 2px solid #f0d5de;
    color: #72283e;
    box-shadow: 0 6px 16px rgba(114,40,62,0.08);
    transition: 0.3s ease;
}

.option-card:hover {
    border-color: #bd4967;
    background: linear-gradient(135deg, #fff0f3, #fce4ec);
    box-shadow: 0 10px 25px rgba(189,73,103,0.18);
}

.option-card:has(input:checked) {
    background: linear-gradient(135deg, #fff0f3, #fce4ec);
    border-color: #bd4967;
    box-shadow: 0 8px 22px rgba(189,73,103,0.18);
}

input[type="radio"],
input[type="checkbox"] {
    accent-color: #bd4967;
}

.form-group label {
    color: #72283e;
}

.form-group input,
.form-group select {
    background: #ffffff;
    border: 1px solid #e8c6d1;
    color: #4a1929;
    box-shadow: 0 3px 10px rgba(114,40,62,0.05);
    transition: 0.3s ease;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #bd4967;
    outline: none;
    box-shadow: 0 0 0 4px rgba(189,73,103,0.12);
}

.form-step p {
    color: #79505e;
}

.form-buttons button {
    background: linear-gradient(135deg, #bd4967, #72283e);
    color: #ffffff;
    border: none;
    box-shadow: 0 7px 18px rgba(114,40,62,0.22);
    transition: 0.3s ease;
}

.form-buttons button:hover {
    box-shadow: 0 12px 25px rgba(114,40,62,0.30);
}

#prevBtn {
    background: linear-gradient(135deg, #f8dce5, #ffeaf0);
    color: #72283e;
    border: 1px solid #e8b9ca;
    box-shadow: 0 5px 12px rgba(114,40,62,0.08);
}

#submitBtn {
    background: linear-gradient(135deg, #72283e, #bd4967);
    box-shadow: 0 8px 22px rgba(114,40,62,0.25);
}
</style>
</head>

<body>

<div class="register-page">
<div class="register-container">

<h1>Become a Blood Donor ❤️</h1>

<p>Your decision can make a difference. Complete the registration process to join our Tamil Nadu Blood Donor Community.</p>

<div class="progress-info">
    <span id="stepText">Step 1 of 10</span>
    <span id="progressPercent">10%</span>
</div>

<div class="progress-bar">
    <div class="progress-fill" id="progressFill"></div>
</div>

<form id="donorForm" action="../backend/donor_register_process.php" method="POST">

<div class="form-step">
    <h2 class="question-title">
        Is this your first time registering as a blood donor?
    </h2>

    <label class="option-card">
        <input type="radio" name="first_donor" value="yes" required>
        Yes, this is my first time.
    </label>

    <label class="option-card">
        <input type="radio" name="first_donor" value="no">
        No, I have donated blood before.
    </label>
</div>

<div class="form-step" hidden>
    <h2 class="question-title">How would you describe your current health?</h2>

    <label class="option-card">
        <input type="radio" name="health" value="good">
        I feel generally healthy.
    </label>

    <label class="option-card">
        <input type="radio" name="health" value="medical_review">
        I have a health condition that needs medical review.
    </label>

    <p>This is preliminary information, not a medical eligibility decision.</p>
</div>

<div class="form-step" hidden>
    <h2 class="question-title">Your Height and Weight</h2>

    <div class="form-group">
        <label>Height (cm)</label>
        <input type="number" name="height" min="1" max="250" required>
    </div>

    <div class="form-group">
        <label>Weight (kg)</label>
        <input type="number" name="weight" min="1" max="300" required>
    </div>
</div>

<div class="form-step" hidden>
    <h2 class="question-title">What is your Date of Birth?</h2>

    <div class="form-group">
        <label>Date of Birth</label>
        <input type="date" name="dob" required>
    </div>

    <p>Donor registration is available for adults aged 18 and above.</p>
</div>

<div class="form-step" hidden>
    <h2 class="question-title">Contact Information</h2>

    <div class="form-group">
        <label>Mobile Number</label>
        <input type="tel" name="mobile" maxlength="10">
    </div>

    <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email">
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" minlength="8" required>
    </div>

    <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="confirm_password" minlength="8" required>
    </div>
</div>

<div class="form-step" hidden>
    <h2 class="question-title">Personal Information</h2>

    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="full_name">
    </div>

    <div class="form-group">
        <label>Gender</label>
        <select name="gender">
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
            <option>Prefer not to say</option>
        </select>
    </div>
</div>

<div class="form-step" hidden>
    <h2 class="question-title">Your Location</h2>

    <div class="form-group">
        <label>State</label>
        <input type="text" value="Tamil Nadu" readonly>
    </div>

    <div class="form-group">
        <label>District</label>

        <select name="district" required>
            <option value="">Select District</option>

            <?php
            $districts = [
                "Ariyalur","Chengalpattu","Chennai","Coimbatore",
                "Cuddalore","Dharmapuri","Dindigul","Erode",
                "Kallakurichi","Kancheepuram","Kanniyakumari",
                "Karur","Krishnagiri","Madurai","Mayiladuthurai",
                "Nagapattinam","Namakkal","Nilgiris","Perambalur",
                "Pudukkottai","Ramanathapuram","Ranipet","Salem",
                "Sivaganga","Tenkasi","Thanjavur","Theni",
                "Thoothukudi","Tiruchirappalli","Tirunelveli",
                "Tirupathur","Tiruppur","Tiruvallur",
                "Tiruvannamalai","Tiruvarur","Vellore",
                "Viluppuram","Virudhunagar"
            ];

            foreach($districts as $district) {
                echo "<option value='$district'>$district</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label>City / Area</label>
        <input type="text" name="city">
    </div>
</div>

<div class="form-step" hidden>
    <h2 class="question-title">Your Blood Group</h2>

    <div class="form-group">
        <label>Select Blood Group</label>

        <select name="blood_group" required>
            <option value="">Choose Blood Group</option>
            <option>A+</option>
            <option>A-</option>
            <option>B+</option>
            <option>B-</option>
            <option>O+</option>
            <option>O-</option>
            <option>AB+</option>
            <option>AB-</option>
            <option>Unknown</option>
        </select>
    </div>
</div>

<div class="form-step" hidden>
    <h2 class="question-title">Donation Preferences</h2>

    <div class="form-group">
        <label>Are you interested in donating blood voluntarily?</label>

        <select name="donation_interest" required>
            <option value="">Select</option>
            <option value="yes">Yes</option>
            <option value="not_sure">Not sure yet</option>
        </select>
    </div>

    <div class="form-group">
        <label>Availability</label>

        <select name="availability" required>
            <option value="">Select Availability</option>
            <option value="available">Available</option>
            <option value="unavailable">Currently unavailable</option>
        </select>
    </div>
</div>

<div class="form-step" hidden>
    <h2 class="question-title">Review & Consent</h2>

    <p>
        Please confirm that the information you provided is accurate.
        Your registration does not guarantee medical eligibility for blood donation.
    </p>

    <label class="option-card">
        <input type="checkbox" name="consent" required>
        I agree to the privacy policy and consent to the use of my information for blood donation coordination.
    </label>
</div>

<div class="form-buttons">
    <button type="button" id="prevBtn" hidden>Previous</button>
    <button type="button" id="nextBtn">Next</button>
    <button type="submit" id="submitBtn" hidden>Submit Registration</button>
</div>

</form>

</div>
</div>

<script src="../js/registration.js"></script>

</body>
</html>