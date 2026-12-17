<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../php/db.php";

$result = mysqli_query($conn, "SELECT * FROM helpdesk_tickets ORDER BY id DESC");
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin - Helpdesk Tickets</title>

</head>
<body>

<div class="container" style="width:90%;">
    <h2>All Helpdesk Tickets</h2>

    <table>
        <tr>
            <th>Ticket No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Issue</th>
            <th>Description</th>
            <th>Date</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['ticket_no']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['issue_type']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php } ?>

    </table>
    <center><h3><b><a href="../admin_home.php">Back To Home</a></b></h3></center>
</div>
<style>
    /* ===== BODY ===== */
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    margin: 0;
    padding: 40px 0;
}

/* ===== CONTAINER ===== */
.container {
    width: 90%;
    max-width: 1200px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* ===== TITLE ===== */
.container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #1e3c72;
    font-size: 28px;
}

.container h3 {
    text-align: center;
    margin-bottom: 25px;
    color: #0f5be7ff;
    font-size: 20px;
}

/* ===== TABLE ===== */
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

/* ===== TABLE HEADER ===== */
table th {
    background: #2a5298;
    color: white;
    padding: 12px;
    text-align: center;
}

/* ===== TABLE CELLS ===== */
table td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

/* ===== ZEBRA STRIPES ===== */
table tr:nth-child(even) {
    background: #f2f6fc;
}

/* ===== HOVER EFFECT ===== */
table tr:hover {
    background: #dbe9ff;
    transition: 0.3s;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {

    table {
        font-size: 12px;
    }

    .container {
        padding: 20px;
    }
}

</style>

</body>
</html>
