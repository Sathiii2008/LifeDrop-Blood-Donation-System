
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "user") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/db.php";

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT full_name, email FROM users WHERE id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Dashboard | LifeDrop</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #fff7f8;
    color: #292329;
}

/* Header */

header {
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    padding: 22px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    box-shadow: 0 4px 15px rgba(114,40,62,0.2);
}

header h2 {
    font-size: 25px;
    font-weight: 800;
}

.logout {
    background: white;
    color: #72283e;
    padding: 11px 22px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.logout:hover {
    background: #fff0f3;
    transform: translateY(-2px);
}

/* Main Container */

.container {
    max-width: 1250px;
    margin: auto;
    padding: 45px 7%;
}

/* Welcome Section */

.welcome {
    background: linear-gradient(135deg, #ffffff, #fff0f3);
    padding: 35px;
    border-radius: 18px;
    margin-bottom: 35px;
    border-left: 6px solid #bd4967;
    box-shadow: 0 5px 20px rgba(114,40,62,0.08);
}

.welcome h1 {
    color: #72283e;
    font-size: 30px;
    margin-bottom: 15px;
}

.welcome p {
    color: #68545b;
    font-size: 15px;
    line-height: 1.9;
}

/* Dashboard Cards */

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 25px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 16px;
    border: 1px solid #f5dce3;
    box-shadow: 0 5px 20px rgba(114,40,62,0.07);
    transition: 0.3s;
    position: relative;
    overflow: hidden;
}

.card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, #72283e, #bd4967);
}

.card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 28px rgba(114,40,62,0.15);
}

.card h3 {
    color: #72283e;
    font-size: 19px;
    margin-bottom: 15px;
}

.card p {
    color: #77666c;
    font-size: 14px;
    line-height: 1.8;
    min-height: 50px;
}

.card a {
    display: inline-block;
    margin-top: 20px;
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
}

.card a:hover {
    background: #72283e;
    transform: translateY(-2px);
}

/* Footer */

footer {
    background: linear-gradient(135deg, #35101b, #641c32, #8e263f);
    color: #f4dce2;
    text-align: center;
    padding: 25px 15px;
    margin-top: 40px;
    font-size: 14px;
}

/* Responsive */

@media(max-width: 600px) {

    header {
        padding: 20px;
    }

    header h2 {
        font-size: 21px;
    }

    .container {
        padding: 25px 18px;
    }

    .welcome {
        padding: 25px 20px;
    }

    .welcome h1 {
        font-size: 24px;
    }

    .cards {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<header>
    <h2>❤️ LifeDrop | User Panel</h2>
    <a href="../logout.php" class="logout">Logout</a>
</header>

<div class="container">

    <div class="welcome">

        <h1>
            Welcome,
            <?php echo htmlspecialchars($user["full_name"]); ?>!
        </h1>

        <p>Welcome to the LifeDrop Blood Donation Network.</p>

        <p>
            Your Email:
            <?php echo htmlspecialchars($user["email"]); ?>
        </p>

    </div>

    <div class="cards">

        <div class="card">
            <h3>🩸 Create Blood Request</h3>
            <p>Submit a new blood request and get the support you need.</p>
            <a href="create_request.php">Create Request →</a>
        </div>

        <div class="card">
            <h3>📋 My Blood Requests</h3>
            <p>View your submitted blood requests and check their status.</p>
            <a href="requests.php">My Requests →</a>
        </div>

        <div class="card">
            <h3>👤 My Profile</h3>
            <p>View your personal account information and profile details.</p>
            <a href="profile.php">View Profile →</a>
        </div>

    </div>

</div>

<footer>
    © 2026 LifeDrop Blood Donation System. All Rights Reserved.
</footer>

</body>
</html>