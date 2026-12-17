
<?php
session_start();

if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: ../login.php");
    exit();
}

require_once "../config/db.php";

$sql = "SELECT
            dh.id,
            u.full_name,
            d.blood_group,
            dh.donation_date,
            dh.hospital_name,
            dh.units_donated,
            dh.notes
        FROM donation_history dh
        JOIN donors d ON dh.donor_id = d.id
        JOIN users u ON d.user_id = u.id
        ORDER BY dh.donation_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Donation Records | LifeDrop</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #fff7f9;
    color: #39252d;
}

.header {
    background: linear-gradient(120deg, #35101b, #72283e, #bd4967);
    padding: 28px 7%;
    color: white;
}

.header h1 {
    font-size: 28px;
    font-weight: 800;
}

.header p {
    color: #f8dce4;
    margin-top: 8px;
    font-size: 14px;
}

.container {
    max-width: 1300px;
    margin: 40px auto;
    padding: 0 25px;
}

.back {
    display: inline-block;
    background: #72283e;
    color: white;
    padding: 12px 20px;
    border-radius: 9px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 28px;
    transition: 0.3s;
}

.back:hover {
    background: #bd4967;
}

.page-heading {
    margin-bottom: 25px;
}

.page-heading h2 {
    color: #72283e;
    font-size: 26px;
    font-weight: 800;
}

.page-heading p {
    color: #967d86;
    margin-top: 8px;
    font-size: 14px;
}

.search-box {
    margin-bottom: 22px;
}

.search-box input {
    width: 100%;
    max-width: 420px;
    padding: 14px 18px;
    border: 1px solid #ead5dc;
    border-radius: 10px;
    outline: none;
    background: white;
    font-size: 14px;
}

.search-box input:focus {
    border-color: #bd4967;
    box-shadow: 0 0 0 3px rgba(189,73,103,0.09);
}

.table-box {
    background: white;
    padding: 22px;
    border-radius: 17px;
    overflow-x: auto;
    border: 1px solid #f2dce3;
    box-shadow: 0 8px 30px rgba(114,40,62,0.07);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}

th {
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    padding: 17px 14px;
    text-align: left;
    font-size: 13px;
    white-space: nowrap;
}

td {
    padding: 16px 14px;
    border-bottom: 1px solid #f3e4e9;
    font-size: 13px;
    color: #624b54;
}

tbody tr:hover {
    background: #fff7f9;
}

.blood {
    display: inline-block;
    background: #fff0f3;
    color: #a63856;
    padding: 7px 12px;
    border-radius: 7px;
    font-weight: 800;
}

.units {
    color: #218447;
    font-weight: 800;
}

.empty {
    text-align: center;
    padding: 35px;
    color: #967d86;
}

footer {
    margin-top: 65px;
    background: #35101b;
    color: #f4dce2;
    text-align: center;
    padding: 24px;
    font-size: 13px;
}

@media(max-width: 600px) {

    .header {
        padding: 25px 20px;
    }

    .header h1 {
        font-size: 23px;
    }

    .container {
        padding: 0 14px;
        margin: 25px auto;
    }

    .page-heading h2 {
        font-size: 22px;
    }

    .table-box {
        padding: 12px;
    }

    .search-box input {
        max-width: 100%;
    }
}

</style>

</head>

<body>

<div class="header">

    <h1>❤️ LifeDrop Admin</h1>

    <p>Blood Donation Records Management</p>

</div>

<div class="container">

    <a href="dashboard.php" class="back">
        ← Back to Dashboard
    </a>

    <div class="page-heading">

        <h2>Donation Records 🩸</h2>

        <p>
            View all recorded blood donation activities.
        </p>

    </div>

    <div class="search-box">

        <input
            type="text"
            id="searchDonation"
            placeholder="🔍 Search donor, blood group or hospital..."
        >

    </div>

    <div class="table-box">

        <table id="donationTable">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Donor Name</th>
                    <th>Blood Group</th>
                    <th>Donation Date</th>
                    <th>Hospital</th>
                    <th>Units Donated</th>
                    <th>Notes</th>
                </tr>

            </thead>

            <tbody>

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                <tr>

                    <td>
                        <?php echo (int)$row['id']; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['full_name']); ?>
                    </td>

                    <td>
                        <span class="blood">
                            <?php echo htmlspecialchars($row['blood_group']); ?>
                        </span>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['donation_date']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['hospital_name']); ?>
                    </td>

                    <td>
                        <span class="units">
                            <?php echo (int)$row['units_donated']; ?>
                        </span>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['notes'] ?? '—'); ?>
                    </td>

                </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" class="empty">
                        No donation records found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<footer>
    © 2026 LifeDrop | Blood Donation Management System ❤️
</footer>

<script>

document.getElementById("searchDonation").addEventListener("keyup", function() {

    let searchValue = this.value.toLowerCase();

    let rows = document.querySelectorAll("#donationTable tbody tr");

    rows.forEach(function(row) {

        let rowText = row.innerText.toLowerCase();

        row.style.display = rowText.includes(searchValue) ? "" : "none";

    });

});

</script>

</body>
</html>
