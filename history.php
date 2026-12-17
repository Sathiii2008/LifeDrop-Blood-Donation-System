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
        dh.donation_date,
        dh.hospital_name,
        dh.units_donated,
        dh.notes
    FROM donation_history dh
    INNER JOIN donors d ON dh.donor_id = d.id
    WHERE d.user_id = ?
    ORDER BY dh.donation_date DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$total_units = 0;
$total_donations = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Donation History | LifeDrop</title>

<link rel="stylesheet" href="../css/style.css">

<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #fff0f3, #ffffff, #ffe4ea);
    color: #3b2430;
}

.history-container {
    max-width: 1050px;
    margin: 45px auto;
    padding: 20px;
}

.history-header {
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    padding: 35px;
    border-radius: 20px;
    text-align: center;
    margin-bottom: 30px;
    box-shadow: 0 10px 25px rgba(114,40,62,0.18);
}

.history-header h1 {
    font-size: 30px;
    margin: 0 0 12px;
}

.history-header p {
    color: #ffe8ee;
    margin: 0;
    line-height: 1.6;
}

.history-summary {
    background: white;
    padding: 28px;
    border-radius: 18px;
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 20px;
    border: 1px solid #f5dce4;
    box-shadow: 0 6px 22px rgba(114,40,62,0.08);
}

.summary-item {
    text-align: center;
    flex: 1;
    min-width: 180px;
    padding: 15px;
    background: #fff7f9;
    border-radius: 14px;
}

.summary-item h2 {
    font-size: 35px;
    color: #bd4967;
    margin: 5px;
}

.summary-item p {
    color: #72283e;
    font-weight: bold;
    margin: 10px 0 0;
}

.history-table-wrapper {
    overflow-x: auto;
    margin-top: 30px;
    background: white;
    border-radius: 18px;
    box-shadow: 0 6px 22px rgba(114,40,62,0.08);
    border: 1px solid #f5dce4;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    padding: 18px;
    text-align: left;
    border-bottom: 1px solid #f3e1e7;
}

th {
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    font-size: 14px;
}

td {
    color: #555;
    font-size: 14px;
}

tbody tr:hover {
    background: #fff7f9;
}

.units-badge {
    display: inline-block;
    padding: 7px 13px;
    border-radius: 20px;
    background: #fff0f3;
    color: #bd4967;
    font-weight: bold;
}

.empty-message {
    background: white;
    padding: 45px 25px;
    text-align: center;
    border-radius: 18px;
    margin-top: 30px;
    border: 1px solid #f5dce4;
    box-shadow: 0 6px 22px rgba(114,40,62,0.08);
}

.empty-message h2 {
    color: #72283e;
    margin-bottom: 12px;
}

.empty-message p {
    color: #777;
}

.back-btn {
    display: inline-block;
    margin-top: 25px;
    padding: 13px 23px;
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: bold;
    transition: 0.3s;
}

.back-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(114,40,62,0.2);
}

@media(max-width: 600px) {
    .history-container {
        margin: 20px auto;
        padding: 12px;
    }

    .history-header {
        padding: 25px 18px;
    }

    .history-header h1 {
        font-size: 24px;
    }

    .history-summary {
        padding: 18px;
    }

    .summary-item h2 {
        font-size: 30px;
    }
}
</style>
</head>

<body>

<div class="history-container">

    <div class="history-header">
        <h1>❤️ My Donation History</h1>
        <p>Your recorded donation history with LifeDrop</p>
        <p>Every contribution is a meaningful act of kindness.</p>
    </div>

    <div class="history-summary">

        <div class="summary-item">
            <h2 id="totalDonations">0</h2>
            <p>📋 Total Donations</p>
        </div>

        <div class="summary-item">
            <h2 id="totalUnits">0</h2>
            <p>🩸 Total Units Donated</p>
        </div>

    </div>

    <?php if ($result->num_rows > 0): ?>

    <div class="history-table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>📅 Donation Date</th>
                    <th>🏥 Hospital</th>
                    <th>🩸 Units</th>
                    <th>📝 Notes</th>
                </tr>
            </thead>

            <tbody>

            <?php while ($row = $result->fetch_assoc()): ?>

            <?php
            $total_donations++;
            $total_units += (int)$row["units_donated"];
            ?>

            <tr>
                <td><?= htmlspecialchars($row["donation_date"]) ?></td>

                <td><?= htmlspecialchars($row["hospital_name"]) ?></td>

                <td>
                    <span class="units-badge">
                        <?= (int)$row["units_donated"] ?>
                    </span>
                </td>

                <td><?= htmlspecialchars($row["notes"] ?? "-") ?></td>
            </tr>

            <?php endwhile; ?>

            </tbody>
        </table>

    </div>

    <script>
    document.getElementById("totalDonations").textContent =
        <?= $total_donations ?>;

    document.getElementById("totalUnits").textContent =
        <?= $total_units ?>;
    </script>

    <?php else: ?>

    <div class="empty-message">
        <h2>🩷 No Donation History Yet</h2>
        <p>Your recorded donation history will appear here.</p>
    </div>

    <?php endif; ?>

    <a href="dashboard.php" class="back-btn">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>