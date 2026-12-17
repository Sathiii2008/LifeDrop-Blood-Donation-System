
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
            d.id,
            u.full_name,
            u.email,
            u.mobile,
            d.gender,
            d.blood_group,
            d.district,
            d.city,
            d.verification_status
        FROM donors d
        JOIN users u ON d.user_id = u.id
        ORDER BY d.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Donors | LifeDrop</title>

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

/* HEADER */

.header {
    background: linear-gradient(120deg, #35101b, #72283e, #bd4967);
    padding: 28px 7%;
    color: white;
    box-shadow: 0 5px 20px rgba(114,40,62,0.15);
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

/* MAIN CONTAINER */

.container {
    max-width: 1300px;
    margin: 40px auto;
    padding: 0 25px;
}

/* BACK BUTTON */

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
    transform: translateY(-2px);
}

/* TITLE */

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

/* SEARCH */

.search-box {
    margin-bottom: 22px;
}

.search-box input {
    width: 100%;
    max-width: 400px;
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

/* TABLE BOX */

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
    min-width: 1000px;
}

th {
    background: linear-gradient(135deg, #72283e, #bd4967);
    color: white;
    padding: 17px 14px;
    text-align: left;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
}

th:first-child {
    border-radius: 9px 0 0 0;
}

th:last-child {
    border-radius: 0 9px 0 0;
}

td {
    padding: 16px 14px;
    border-bottom: 1px solid #f3e4e9;
    font-size: 13px;
    color: #624b54;
}

tbody tr {
    transition: 0.2s;
}

tbody tr:hover {
    background: #fff7f9;
}

/* BLOOD GROUP */

.blood {
    display: inline-block;
    background: #fff0f3;
    color: #a63856;
    padding: 7px 12px;
    border-radius: 7px;
    font-weight: 800;
}

/* STATUS BADGES */

.status {
    display: inline-block;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
    text-transform: capitalize;
}

.pending {
    background: #fff4d9;
    color: #a36b00;
}

.verified {
    background: #e3f7e9;
    color: #218447;
}

.rejected {
    background: #ffe5e8;
    color: #c62845;
}

/* ACTION BUTTONS */

.action-form {
    display: flex;
    gap: 7px;
}

.action-form button {
    padding: 9px 12px;
    border: none;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
}

.verify-btn {
    background: #e3f7e9;
    color: #218447;
}

.verify-btn:hover {
    background: #218447;
    color: white;
}

.reject-btn {
    background: #ffe5e8;
    color: #c62845;
}

.reject-btn:hover {
    background: #c62845;
    color: white;
}

.completed-text {
    color: #967d86;
    font-size: 12px;
    font-weight: 700;
}

/* EMPTY MESSAGE */

.empty {
    text-align: center;
    padding: 35px;
    color: #967d86;
    font-size: 14px;
}

/* FOOTER */

footer {
    margin-top: 65px;
    background: #35101b;
    color: #f4dce2;
    text-align: center;
    padding: 24px;
    font-size: 13px;
}

/* MOBILE */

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

    <p>Donor Management & Verification Portal</p>

</div>


<div class="container">

    <a href="dashboard.php" class="back">
        ← Back to Dashboard
    </a>

    <div class="page-heading">

        <h2>Manage Donors 🩸</h2>

        <p>
            View donor information and manage verification requests.
        </p>

    </div>


    <div class="search-box">

        <input
            type="text"
            id="searchDonor"
            placeholder="🔍 Search by name, email, blood group or district..."
        >

    </div>


    <div class="table-box">

        <table id="donorTable">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Blood Group</th>
                    <th>District</th>
                    <th>Status</th>
                    <th>Action</th>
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
                        <?php echo htmlspecialchars($row['email']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['mobile']); ?>
                    </td>

                    <td>
                        <span class="blood">
                            <?php echo htmlspecialchars($row['blood_group']); ?>
                        </span>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['district']); ?>
                    </td>

                    <td>

                        <span class="status <?php echo htmlspecialchars($row['verification_status']); ?>">

                            <?php echo htmlspecialchars($row['verification_status']); ?>

                        </span>

                    </td>

                    <td>

                        <?php if ($row['verification_status'] === 'pending'): ?>

                            <form
                                action="verify_donor.php"
                                method="POST"
                                class="action-form"
                            >

                                <input
                                    type="hidden"
                                    name="donor_id"
                                    value="<?php echo (int)$row['id']; ?>"
                                >

                                <button
                                    type="submit"
                                    name="status"
                                    value="verified"
                                    class="verify-btn"
                                >
                                    ✓ Verify
                                </button>

                                <button
                                    type="submit"
                                    name="status"
                                    value="rejected"
                                    class="reject-btn"
                                >
                                    ✕ Reject
                                </button>

                            </form>

                        <?php else: ?>

                            <span class="completed-text">
                                Completed
                            </span>

                        <?php endif; ?>

                    </td>

                </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="empty">
                        No donors registered yet.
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

document.getElementById("searchDonor").addEventListener("keyup", function() {

    let searchValue = this.value.toLowerCase();

    let rows = document.querySelectorAll("#donorTable tbody tr");

    rows.forEach(function(row) {

        let rowText = row.innerText.toLowerCase();

        row.style.display = rowText.includes(searchValue) ? "" : "none";

    });

});

</script>

</body>
</html>
