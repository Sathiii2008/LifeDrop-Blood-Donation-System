
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "user") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/db.php";

$sql = "SELECT blood_group, units_required, hospital_name,
               district, urgency, status, created_at
        FROM blood_requests
        WHERE status IN ('pending', 'approved')
        ORDER BY created_at DESC";

$requests = $conn->query($sql);

if (!$requests) {
    die("Unable to load blood requests.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Blood Requests | LifeDrop</title>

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

/* Container */

.container {
    max-width: 1200px;
    margin: auto;
    background: white;
    padding: 35px;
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
    font-size: 29px;
    margin-bottom: 15px;
}

.subtitle {
    text-align: center;
    color: #80616c;
    line-height: 1.8;
    margin-bottom: 25px;
}

/* Table */

.table-wrapper {
    overflow-x: auto;
    border-radius: 12px;
    border: 1px solid #f1dce3;
}

table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

th, td {
    padding: 16px 14px;
    text-align: center;
    border-bottom: 1px solid #f3e3e8;
    font-size: 14px;
}

th {
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    font-size: 14px;
    font-weight: bold;
}

td {
    color: #55434a;
}

tbody tr:nth-child(even) {
    background: #fff7f9;
}

tbody tr:hover {
    background: #fff0f3;
}

/* Blood Group */

.blood {
    display: inline-block;
    background: #fff0f3;
    color: #72283e;
    padding: 7px 12px;
    border-radius: 7px;
    font-weight: bold;
    border: 1px solid #efcbd7;
}

/* Status */

.status {
    display: inline-block;
    padding: 7px 12px;
    border-radius: 20px;
    font-weight: bold;
    text-transform: capitalize;
    font-size: 12px;
}

.pending {
    background: #fff5dc;
    color: #a66b00;
}

.approved {
    background: #e7f7ed;
    color: #247a45;
}

/* Empty */

.empty {
    text-align: center;
    padding: 45px 20px;
    background: #fff7f9;
    border-radius: 12px;
    margin-top: 25px;
    border: 1px dashed #e8bdcc;
}

.empty h3 {
    color: #72283e;
    margin-bottom: 12px;
}

.empty p {
    color: #80616c;
    line-height: 1.7;
}

/* Back Button */

.back {
    display: inline-block;
    margin-top: 28px;
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    padding: 12px 22px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;
    transition: 0.3s;
}

.back:hover {
    background: #72283e;
    transform: translateY(-2px);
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
        padding: 25px 18px;
    }

    h1 {
        font-size: 24px;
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

    <h1>🩸 Blood Requests</h1>

    <p class="subtitle">
        View current blood requirements across hospitals.
    </p>

    <?php if ($requests->num_rows > 0): ?>

    <div class="table-wrapper">

    <table>

        <thead>
        <tr>
            <th>Blood Group</th>
            <th>Units</th>
            <th>Hospital</th>
            <th>District</th>
            <th>Urgency</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        </thead>

        <tbody>

        <?php while ($row = $requests->fetch_assoc()): ?>

        <tr>

            <td>
                <span class="blood">
                    <?php echo htmlspecialchars($row["blood_group"]); ?>
                </span>
            </td>

            <td>
                <?php echo (int)$row["units_required"]; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["hospital_name"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["district"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars(ucfirst($row["urgency"])); ?>
            </td>

            <td>
                <span class="status <?php echo htmlspecialchars($row["status"]); ?>">
                    <?php echo htmlspecialchars(ucfirst($row["status"])); ?>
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
        <h3>No Blood Requests Found</h3>
        <p>There are no active blood requests right now.</p>
    </div>

    <?php endif; ?>

    <a href="dashboard.php" class="back">
        ← Back to Dashboard
    </a>

</div>

<footer>
    © 2026 LifeDrop Blood Donation System. All Rights Reserved.
</footer>

</body>
</html>
