<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LifeDrop | Save Lives</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

<style>

/* PREMIUM COLORS AND SHADOWS ONLY */

:root {
    --primary: #bd4967;
    --dark: #72283e;
    --light: #fff0f3;
    --white: #ffffff;
}

/* Navbar */
.navbar {
    background: linear-gradient(135deg, #72283e, #bd4967);
    box-shadow: 0 5px 20px rgba(114, 40, 62, 0.18);
}

.logo {
    color: #ffffff;
}

.nav-links a {
    color: #ffffff;
    transition: 0.3s;
}

.nav-links a:hover {
    color: #ffe0e8;
    text-shadow: 0 0 10px rgba(255,255,255,0.4);
}

.nav-btn {
    background: #ffffff;
    color: #72283e !important;
    box-shadow: 0 5px 15px rgba(0,0,0,0.12);
}

/* Hero */
.hero {
    background: linear-gradient(135deg, #fff0f3, #ffffff, #fce4ec);
}

.hero-tag {
    color: #bd4967;
    background: #ffe0e8;
    box-shadow: 0 4px 12px rgba(189,73,103,0.10);
}

.hero h1 span {
    color: #bd4967;
    text-shadow: 0 4px 12px rgba(189,73,103,0.12);
}

.btn-primary {
    background: linear-gradient(135deg, #bd4967, #72283e);
    color: #ffffff;
    box-shadow: 0 8px 20px rgba(114,40,62,0.25);
}

.btn-primary:hover {
    box-shadow: 0 12px 28px rgba(114,40,62,0.35);
}

.btn-outline {
    border: 2px solid #bd4967;
    color: #72283e;
    box-shadow: 0 5px 15px rgba(189,73,103,0.10);
}

.btn-outline:hover {
    background: #fff0f3;
}

.hero-note {
    color: #72283e;
}

.blood-circle {
    background: radial-gradient(circle, #ffffff, #ffe0e8, #bd4967);
    box-shadow:
        0 0 30px rgba(189,73,103,0.25),
        0 20px 45px rgba(114,40,62,0.20);
}

.blood-circle h2 {
    color: #72283e;
}

.blood-circle p {
    color: #72283e;
}

/* Section headings */
.section-label {
    color: #bd4967;
}

.section h2 span {
    color: #bd4967;
}

/* About */
.about {
    background: #ffffff;
}

.about-card {
    background: linear-gradient(145deg, #ffffff, #fff0f3);
    border: 1px solid #f8d5df;
    box-shadow: 0 8px 25px rgba(114,40,62,0.08);
    transition: 0.3s;
}

.about-card:hover {
    box-shadow: 0 15px 35px rgba(114,40,62,0.16);
}

/* Blood groups */
.blood-section {
    background: linear-gradient(135deg, #fff0f3, #ffffff);
}

.blood-card {
    background: linear-gradient(145deg, #ffffff, #ffe0e8);
    border: 1px solid #f5c4d2;
    box-shadow: 0 7px 20px rgba(114,40,62,0.10);
    transition: 0.3s;
}

.blood-card h3 {
    color: #bd4967;
}

.blood-card:hover {
    background: linear-gradient(135deg, #bd4967, #72283e);
    box-shadow: 0 12px 25px rgba(114,40,62,0.25);
}

.blood-card:hover h3,
.blood-card:hover p {
    color: #ffffff;
}

/* How it works */
.how-section {
    background: #ffffff;
}

.step-card {
    background: linear-gradient(145deg, #ffffff, #fff0f3);
    border: 1px solid #f8d5df;
    box-shadow: 0 8px 25px rgba(114,40,62,0.08);
    transition: 0.3s;
}

.step-card:hover {
    box-shadow: 0 15px 35px rgba(114,40,62,0.16);
}

.step-number {
    color: #ffffff;
    background: linear-gradient(135deg, #bd4967, #72283e);
    box-shadow: 0 5px 15px rgba(114,40,62,0.20);
}

/* CTA */
.cta {
    background: linear-gradient(135deg, #72283e, #bd4967);
    box-shadow: 0 10px 30px rgba(114,40,62,0.18);
}

.btn-light {
    background: #ffffff;
    color: #72283e;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.btn-light:hover {
    box-shadow: 0 12px 28px rgba(0,0,0,0.22);
}

/* Footer */
footer {
    background: linear-gradient(135deg, #4a1929, #72283e);
    color: #ffffff;
    box-shadow: 0 -5px 20px rgba(114,40,62,0.10);
}

.footer-logo {
    color: #ffe0e8;
}

.copyright {
    color: #eecbd5;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <div class="logo">❤️ LifeDrop</div>

    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#blood">Blood Groups</a></li>
        <li><a href="#how">How It Works</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php" class="nav-btn">Register</a></li>
    </ul>

</nav>

<!-- HERO -->
<section class="hero">

    <div class="hero-content">

        <span class="hero-tag">❤️ SAVE LIVES • DONATE BLOOD</span>

        <h1>
            Give Blood.<br>
            <span>Share Life.</span>
        </h1>

        <p>
            A single donation can make a meaningful difference.
            LifeDrop connects voluntary blood donors,
            hospitals and people who need blood across Tamil Nadu.
        </p>

        <div class="hero-buttons">

            <a href="donor/donor_register.php" class="btn btn-primary">
                Become a Donor →
            </a>

            <a href="login.php" class="btn btn-outline">
                Find Blood
            </a>

        </div>

        <div class="hero-note">
            🩸 Every Drop Matters. Every Donor Counts.
        </div>

    </div>

    <div class="hero-visual">

        <div class="blood-circle">
            <span>🩸</span>
            <h2>LifeDrop</h2>
            <p>Donate Blood<br>Save Lives</p>
        </div>

    </div>

</section>

<!-- ABOUT -->
<section class="section about" id="about">

    <span class="section-label">ABOUT LIFEDROP</span>

    <h2>Every Drop Can <span>Save a Life</span></h2>

    <p class="section-desc">
        LifeDrop is a blood donation management platform
        designed to connect voluntary donors, hospitals
        and people in need through a simple digital system.
    </p>

    <div class="about-cards">

        <div class="about-card">
            <span>❤️</span>
            <h3>For Donors</h3>
            <p>Register as a voluntary donor and manage your donor profile.</p>
        </div>

        <div class="about-card">
            <span>🏥</span>
            <h3>For Hospitals</h3>
            <p>Submit blood requests and manage request information.</p>
        </div>

        <div class="about-card">
            <span>🤝</span>
            <h3>For Users</h3>
            <p>Create blood requests and track their approval status.</p>
        </div>

    </div>

</section>

<!-- BLOOD GROUPS -->
<section class="section blood-section" id="blood">

    <span class="section-label">BLOOD TYPES</span>

    <h2>Explore Blood Groups</h2>

    <p class="section-desc">
        LifeDrop supports all eight major blood groups.
    </p>

    <div class="blood-grid">

        <div class="blood-card"><h3>A+</h3><p>Blood Group</p></div>
        <div class="blood-card"><h3>A-</h3><p>Blood Group</p></div>
        <div class="blood-card"><h3>B+</h3><p>Blood Group</p></div>
        <div class="blood-card"><h3>B-</h3><p>Blood Group</p></div>
        <div class="blood-card"><h3>O+</h3><p>Blood Group</p></div>
        <div class="blood-card"><h3>O-</h3><p>Blood Group</p></div>
        <div class="blood-card"><h3>AB+</h3><p>Blood Group</p></div>
        <div class="blood-card"><h3>AB-</h3><p>Blood Group</p></div>

    </div>

</section>

<!-- HOW IT WORKS -->
<section class="section how-section" id="how">

    <span class="section-label">SIMPLE PROCESS</span>

    <h2>How LifeDrop Works</h2>

    <p class="section-desc">
        A simple process to manage blood donation requests.
    </p>

    <div class="steps">

        <div class="step-card">
            <div class="step-number">01</div>
            <h3>Register</h3>
            <p>Create an account and complete your profile.</p>
        </div>

        <div class="step-card">
            <div class="step-number">02</div>
            <h3>Connect</h3>
            <p>Hospitals and users can submit blood requests.</p>
        </div>

        <div class="step-card">
            <div class="step-number">03</div>
            <h3>Manage</h3>
            <p>Track request status through the platform.</p>
        </div>

    </div>

</section>

<!-- CTA -->
<section class="cta">

    <div class="cta-content">

        <h2>Be Part of Something Meaningful ❤️</h2>

        <p>
            Join the LifeDrop community and support
            voluntary blood donation.
        </p>

        <a href="hospital/register.php" class="btn btn-light">
            Register as Hospital →
        </a>

    </div>

</section>

<!-- FOOTER -->
<footer>

    <div class="footer-logo">❤️ LifeDrop</div>

    <p>
        Blood Donation Management System
    </p>

    <p class="copyright">
        © 2026 LifeDrop. All Rights Reserved.
    </p>

</footer>

</body>
</html>