<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit;
}
include 'php/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Items - Smart Campus Lost Item Tracker</title>



</head>
<body>
       <div class="search-container">
            <div class="search-card">
        <h2>Search Lost / Found Items</h2>
        <form method="get" action="" class="search-form">
            <input type="text" name="keyword" placeholder="Enter item name or category" required>

            <select name="status">
                <option value="">--Select Status--</option>
                <option value="lost">Lost</option>
                <option value="found">Found</option>
            </select>

            <button type="submit">Search</button>
        </form>
    </div>
    <div class="results-section">

    <?php
    if(isset($_GET['keyword']) && isset($_GET['status'])){
        $keyword = $_GET['keyword'];
        $status = $_GET['status'];

        $sql = "SELECT items.*, users.name as reporter 
                FROM items 
                JOIN users ON items.user_id = users.id 
                WHERE (title LIKE '%$keyword%' OR category LIKE '%$keyword%') 
                AND status='$status'";

        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0){
            echo "<table border='1'>
                    <tr>
                        <th>Item Name</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Reported By</th>
                        <th>Mobile Number</th>
                        <th>Image</th>
                    </tr>";

            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>
                        <td>".$row['title']."</td>
                        <td>".$row['description']."</td>
                        <td>".$row['category']."</td>
                        <td>".$row['location']."</td>
                        <td>".$row['date']."</td>
                        <td>".$row['status']."</td>
                        <td>".$row['reporter']."</td>
                        <td>".$row['mobile_number']."</td>
                        <td>" . ($row['image_path'] ? "<img src='".$row['image_path']."' style='width:100px; height:auto; border-radius:5px;'>" : "No Image") . "</td>
                      </tr>";
            }

            echo "</table>";
        } else {
            echo "No items found.";
        }
    }
    ?>

</div>
    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>
<style>
    /* ===== BODY ===== */
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(135deg, #141e30, #243b55);
    margin: 0;
    padding: 40px 0;
    display: flex;
    justify-content: center;
}

/* ===== MAIN CONTAINER ===== */
.search-container {
    width: 95%;
    max-width: 1100px;
    text-align: center;
}

/* ===== SEARCH CARD ===== */
.search-card {
    background: #ffffff;
    padding: 100px;
    border-radius: 15px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
    margin-bottom: 30px;
}

.search-card h2 {
    margin-bottom: 20px;
    color: #243b55;
}

/* ===== FORM ===== */
.search-form {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.search-form input,
.search-form select {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    min-width: 200px;
}

.search-form input:focus,
.search-form select:focus {
    border-color: #243b55;
    outline: none;
}

/* ===== BUTTON ===== */
.search-form button {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    background: #243b55;
    color: white;
    cursor: pointer;
    transition: 0.3s;
}

.search-form button:hover {
    background: #141e30;
}

/* ===== RESULTS TABLE ===== */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

table th {
    background: #243b55;
    color: white;
    padding: 12px;
    text-align: center;
}

table td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

table tr:nth-child(even) {
    background: #f4f6f9;
}

table tr:hover {
    background: #e3f2fd;
}

/* ===== BACK BUTTON ===== */
.back-btn {
    display: inline-block;
    margin-top: 25px;
    padding: 10px 20px;
    background: #243b55;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.3s;
}

.back-btn:hover {
    background: #141e30;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {

    .search-form {
        flex-direction: column;
        align-items: center;
    }

    .search-form input,
    .search-form select,
    .search-form button {
        width: 90%;
    }

    table {
        font-size: 12px;
    }
}

</style>
</body>
</html>
