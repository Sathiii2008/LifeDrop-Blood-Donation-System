<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "hospital") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/db.php";

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT id, blood_group, units_required, urgency, status, created_at
     FROM blood_requests
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$requests = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Blood Requests | LifeDrop</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #fff7f9, #fff0f3);
    color: #38232b;
    min-height: 100vh;
}

/* HEADER */

header {
    background: linear-gradient(120deg, #72283e, #bd4967);
    color: white;
    padding: 22px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    box-shadow: 0 4px 15px rgba(114,40,62,0.15);
}

.logo {
    font-size: 25px;
    font-weight: bold;
}

.logo span {
    color: #ffd9e3;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.panel-label {
    font-size: 14px;
    color: #ffe5ec;
}

.back-btn {
    background: white;
    color: #72283e;
    padding: 11px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.back-btn:hover {
    background: #ffe5ec;
}

/* MAIN */

.container {
    max-width: 1200px;
    margin: auto;
    padding: 40px 25px;
}

/* TITLE */

.page-heading {
    margin-bottom: 30px;
}

.page-heading .tag {
    display: inline-block;
    background: #ffe1e9;
    color: #9d3454;
    padding: 7px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 15px;
}

.page-heading h1 {
    font-size: 30px;
    color: #72283e;
    margin-bottom: 12px;
}

.page-heading p {
    color: #92717d;
    line-height: 1.7;
}

/* SUCCESS */

.success {
    background: #e9f9ef;
    color: #237a46;
    padding: 16px 20px;
    border: 1px solid #b9e8c9;
    border-radius: 10px;
    margin-bottom: 25px;
    font-weight: bold;
}

/* CONTENT CARD */

.content-card {
    background: white;
    border: 1px solid #f0dce3;
    border-radius: 18px;
    padding: 28px;
    box-shadow: 0 5px 20px rgba(114,40,62,0.05);
}

.card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 22px;
}

.card-heading h2 {
    color: #72283e;
    font-size: 22px;
}

.request-label {
    background: #fff0f3;
    color: #bd4967;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

/* TABLE */

.table-wrapper {
    overflow-x: auto;
    border-radius: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th {
    background: #72283e;
    color: white;
    padding: 17px 14px;
    text-align: center;
    font-size: 13px;
    white-space: nowrap;
}

td {
    padding: 17px 14px;
    border-bottom: 1px solid #f0dce3;
    text-align: center;
    font-size: 14px;
    color: #60434e;
}

tbody tr:hover {
    background: #fff7f9;
}

tbody tr:last-child td {
    border-bottom: none;
}

/* BLOOD GROUP */

.blood-group {
    display: inline-block;
    background: #fff0f3;
    color: #bd4967;
    padding: 8px 13px;
    border-radius: 8px;
    font-weight: bold;
}

/* URGENCY */

.urgency {
    text-transform: capitalize;
    font-weight: bold;
}

.urgency.normal {
    color: #43815a;
}

.urgency.urgent {
    color: #c17a17;
}

.urgency.emergency {
    color: #bd304b;
}

/* STATUS */

.status {
    display: inline-block;
    padding: 8px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    text-transform: capitalize;
    white-space: nowrap;
}

.status.pending {
    background: #fff3d6;
    color: #a56b00;
}

.status.approved {
    background: #e5f8eb;
    color: #237a46;
}

.status.rejected {
    background: #ffe5e8;
    color: #b4233b;
}

.status.completed {
    background: #e5f0ff;
    color: #245a9b;
}

/* EMPTY */

.empty {
    text-align: center;
    padding: 55px 20px;
}

.empty-icon {
    width: 75px;
    height: 75px;
    background: #fff0f3;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 35px;
    margin: 0 auto 20px;
}

.empty h3 {
    color: #72283e;
    margin-bottom: 12px;
    font-size: 22px;
}

.empty p {
    color: #92717d;
    line-height: 1.7;
}

.create-btn {
    display: inline-block;
    margin-top: 22px;
    background: #bd4967;
    color: white;
    padding: 12px 22px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.create-btn:hover {
    background: #72283e;
}

/* FOOTER */

footer {
    text-align: center;
    padding: 25px 15px;
    color: #92717d;
    font-size: 13px;
    margin-top: 25px;
}

footer span {
    color: #bd4967;
    font-weight: bold;
}

/* MOBILE */

@media (max-width: 600px) {

    header {
        padding: 20px;
    }

    .logo {
        font-size: 22px;
    }

    .header-right {
        width: 100%;
        justify-content: space-between;
    }

    .container {
        padding: 25px 15px;
    }

    .page-heading h1 {
        font-size: 25px;
    }

    .content-card {
        padding: 20px 15px;
    }

    .card-heading h2 {
        font-size: 20px;
    }
}

</style>

</head>

<body>

<header>

    <div class="logo">
        🩸 Life<span>Drop</span>
    </div>

    <div class="header-right">

        <div class="panel-label">
            🏥 Hospital Panel
        </div>

        <a href="dashboard.php" class="back-btn">
            ← Dashboard
        </a>

    </div>

</header>

<div class="container">

    <div class="page-heading">

        <div class="tag">
            HOSPITAL REQUEST MANAGEMENT
        </div>

        <h1>📋 My Blood Requests</h1>

        <p>
            Track your submitted blood requests and monitor
            their current status.
        </p>

    </div>

    <?php if (isset($_GET["submitted"])): ?>

        <div class="success">
            ✓ Blood request submitted successfully!
        </div>

    <?php endif; ?>

    <div class="content-card">

        <div class="card-heading">

            <h2>Request History</h2>

            <div class="request-label">
                YOUR REQUESTS
            </div>

        </div>

        <?php if ($requests->num_rows > 0): ?>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Blood Group</th>
                        <th>Units</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Request Date</th>
                    </tr>
                </thead>

                <tbody>

                <?php while ($row = $requests->fetch_assoc()): ?>

                <tr>

                    <td>
                        #<?php echo (int)$row["id"]; ?>
                    </td>

                    <td>
                        <span class="blood-group">
                            <?php echo htmlspecialchars($row["blood_group"]); ?>
                        </span>
                    </td>

                    <td>
                        <?php echo (int)$row["units_required"]; ?>
                    </td>

                    <td>
                        <span class="urgency <?php echo htmlspecialchars($row["urgency"]); ?>">
                            <?php echo htmlspecialchars($row["urgency"]); ?>
                        </span>
                    </td>

                    <td>
                        <span class="status <?php echo htmlspecialchars($row["status"]); ?>">
                            <?php echo htmlspecialchars($row["status"]); ?>
                        </span>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["created_at"]); ?>
                    </td>

                </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

        <?php else: ?>

        <div class="empty">

            <div class="empty-icon">
                📋
            </div>

            <h3>No Blood Requests Found</h3>

            <p>
                You haven't submitted any blood requests yet.<br>
                Create a new request to get started.
            </p>

            <a href="create_request.php" class="create-btn">
                + Create Blood Request
            </a>

        </div>

        <?php endif; ?>

    </div>

</div>

<footer>
    © 2026 <span>LifeDrop</span> Blood Donation Management System |
    Saving Lives Together ❤️
</footer>

</body>
</html>