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
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px 15px;
    font-family: Arial, sans-serif;
    background: #f4f7fb;
}

.container {
    max-width: 1100px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

h1 {
    color: #c62828;
    text-align: center;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}

th, td {
    padding: 14px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

th {
    background: #c62828;
    color: white;
}

.status {
    font-weight: bold;
    text-transform: capitalize;
}

.pending {
    color: #e69500;
}

.approved {
    color: green;
}

.empty {
    text-align: center;
    padding: 35px;
    color: #777;
}

.back {
    display: inline-block;
    margin-top: 25px;
    color: #c62828;
    text-decoration: none;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="container">

    <h1>🩸 Blood Requests</h1>

    <p style="text-align:center;color:#666;">
        View current blood requirements across hospitals.
    </p>

    <?php if ($requests->num_rows > 0): ?>

    <div class="table-wrapper">

    <table>

        <tr>
            <th>Blood Group</th>
            <th>Units</th>
            <th>Hospital</th>
            <th>District</th>
            <th>Urgency</th>
            <th>Status</th>
            <th>Date</th>
        </tr>

        <?php while ($row = $requests->fetch_assoc()): ?>

        <tr>

            <td>
                <?php echo htmlspecialchars($row["blood_group"]); ?>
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
                <?php echo htmlspecialchars($row["urgency"]); ?>
            </td>

            <td class="status <?php echo htmlspecialchars($row["status"]); ?>">
                <?php echo htmlspecialchars($row["status"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["created_at"]); ?>
            </td>

        </tr>

        <?php endwhile; ?>

    </table>

    </div>

    <?php else: ?>

    <div class="empty">
        <h3>No blood requests found</h3>
        <p>There are no active blood requests right now.</p>
    </div>

    <?php endif; ?>

    <a href="dashboard.php" class="back">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>