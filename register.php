<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Hospital Registration | LifeDrop</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(135deg, #fff0f3, #ffffff, #fce4ec);
    min-height: 100vh;
    padding: 40px 15px;
    color: #292329;
}

.container {
    max-width: 550px;
    margin: auto;
    background: #ffffff;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 12px 40px rgba(114,40,62,0.13);
    border: 1px solid #f5dce3;
}

.logo {
    text-align: center;
    color: #72283e;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: 4px;
    margin-bottom: 25px;
}

.icon {
    width: 75px;
    height: 75px;
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 35px;
    margin: 0 auto 20px;
    box-shadow: 0 8px 20px rgba(114,40,62,0.2);
}

h1 {
    text-align: center;
    color: #72283e;
    font-size: 27px;
    margin-bottom: 10px;
    font-weight: 750;
}

.subtitle {
    text-align: center;
    color: #8b727b;
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 30px;
}

label {
    display: block;
    margin-top: 19px;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #542536;
}

input, select, textarea {
    width: 100%;
    padding: 14px;
    background: #fffafb;
    border: 1px solid #ead5dc;
    border-radius: 9px;
    font-size: 14px;
    color: #292329;
    outline: none;
    transition: 0.3s;
}

input:focus, select:focus, textarea:focus {
    border-color: #bd4967;
    background: white;
    box-shadow: 0 0 0 3px rgba(189,73,103,0.09);
}

textarea {
    min-height: 90px;
    resize: vertical;
}

button {
    width: 100%;
    padding: 15px;
    margin-top: 28px;
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 6px 18px rgba(114,40,62,0.2);
}

button:hover {
    background: linear-gradient(135deg, #5a1d30, #a63856);
    transform: translateY(-2px);
}

.footer-text {
    text-align: center;
    margin-top: 25px;
    font-size: 12px;
    color: #a58b94;
    line-height: 1.7;
}

@media(max-width: 500px) {
    body {
        padding: 20px 12px;
    }

    .container {
        padding: 25px 20px;
    }

    h1 {
        font-size: 23px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="logo">LIFEDROP ❤️</div>

    <div class="icon">🏥</div>

    <h1>Hospital Registration</h1>

    <p class="subtitle">
        Join the LifeDrop Blood Donation Network
        <br>
        Together, We Make Every Drop Count.
    </p>

    <form action="../backend/hospital_register_process.php" method="POST">

        <label>Hospital Name</label>
        <input type="text" name="hospital_name" placeholder="Enter hospital name" required>

        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter email address" required>

        <label>Mobile Number</label>
        <input type="tel" name="mobile" placeholder="Enter 10-digit mobile number" pattern="[0-9]{10}" maxlength="10" required>

        <label>District</label>
        <select name="district" required>
            <option value="">Select District</option>
            <option>Chennai</option>
            <option>Coimbatore</option>
            <option>Madurai</option>
            <option>Thanjavur</option>
            <option>Tiruchirappalli</option>
        </select>

        <label>City</label>
        <input type="text" name="city" placeholder="Enter city name" required>

        <label>Hospital Address</label>
        <textarea name="address" placeholder="Enter complete hospital address" required></textarea>

        <label>Password</label>
        <input type="password" name="password" placeholder="Create password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" placeholder="Confirm password" required>

        <button type="submit">Register Hospital →</button>

    </form>

    <p class="footer-text">
        Secure Registration | LifeDrop Blood Donation Network ❤️
    </p>

</div>

</body>
</html>