<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: ../admin_home.html");
    exit;
}

include '../php/db.php';

// Auto-migrate: add handed columns if they don't exist
$check = mysqli_query($conn, "SHOW COLUMNS FROM items LIKE 'handed'");
if(mysqli_num_rows($check) == 0){
    mysqli_query($conn, "ALTER TABLE items ADD COLUMN handed TINYINT(1) DEFAULT 0");
}
$check2 = mysqli_query($conn, "SHOW COLUMNS FROM items LIKE 'handed_at'");
if(mysqli_num_rows($check2) == 0){
    mysqli_query($conn, "ALTER TABLE items ADD COLUMN handed_at DATETIME DEFAULT NULL");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Handed Items - Lost and Found</title>
</head>
<body>
    <div class="admin-container">

    <center>
    <h1>📋 Handed Over Items</h1>
    <p class="subtitle">Items that have been returned to their owners</p>

    <div class="top-nav">
        <a href="admin_dashboard.php" class="nav-btn dash-btn">📊 Back to Dashboard</a>
        <a href="../admin_home.php" class="nav-btn home-btn">🏠 Back To Home</a>
    </div>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Description</th>
            <th>Category</th>
            <th>Location</th>
            <th>Date Reported</th>
            <th>Status</th>
            <th>Reported By</th>
            <th>Mobile Number</th>
            <th>Image</th>
            <th>Handed Over On</th>
        </tr>

        <?php
        $sql = "SELECT items.*, users.name AS reporter FROM items 
                JOIN users ON items.user_id = users.id
                WHERE items.handed = 1
                ORDER BY items.handed_at DESC";
        $result = mysqli_query($conn, $sql);

        if($result && mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                $handed_date = $row['handed_at'] ? date('M d, Y h:i A', strtotime($row['handed_at'])) : 'N/A';

                echo "<tr>
                        <td>". $row['id']."</td>
                        <td>".$row['title']."</td>
                        <td>".$row['description']."</td>
                        <td>".$row['category']."</td>
                        <td>".$row['location']."</td>
                        <td>".$row['date']."</td>
                        <td>".$row['status']."</td>
                        <td>".$row['reporter']."</td>
                        <td>".$row['mobile_number']."</td>
                        <td>" . ($row['image_path'] ? "<img src='../".$row['image_path']."' style='width:80px; height:auto; border-radius:5px; cursor:pointer;' title='Double click to enlarge' ondblclick='openModal(this.src)'>" : "No Image") . "</td>
                        <td><span class='handed-badge'>✅ ".$handed_date."</span></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='11' style='padding:30px; color:#888; font-size:16px;'>No handed over items yet.</td></tr>";
        }
        ?>
    </table>
   
</center>
</div>
<style>
/* ===== BODY ===== */
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    margin: 0;
    padding: 40px 0;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
}

/* ===== MAIN CONTAINER ===== */
.admin-container {
    width: 95%;
    max-width: 1400px;
    margin: auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
}

/* ===== TITLE ===== */
.admin-container h1 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 5px;
    font-size: 28px;
}

.subtitle {
    color: #888;
    font-size: 15px;
    margin-bottom: 20px;
}

/* ===== TOP NAVIGATION ===== */
.top-nav {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin: 15px 0 25px 0;
}

.nav-btn {
    display: inline-block;
    padding: 10px 22px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s;
}

.dash-btn {
    background: linear-gradient(135deg, #2a5298, #1e3c72);
    color: white;
}

.dash-btn:hover {
    background: linear-gradient(135deg, #1e3c72, #152a50);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(42,82,152,0.3);
}

.home-btn {
    background: linear-gradient(135deg, #6c757d, #495057);
    color: white;
}

.home-btn:hover {
    background: linear-gradient(135deg, #495057, #343a40);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108,117,125,0.3);
}

/* ===== TABLE ===== */
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

table th {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    padding: 12px;
    text-align: center;
}

table td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

table tr:nth-child(even) {
    background: #f0fdf4;
}

table tr:hover {
    background: #dcfce7;
    transition: 0.3s;
}

/* ===== HANDED BADGE ===== */
.handed-badge {
    display: inline-block;
    padding: 5px 12px;
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    table {
        font-size: 12px;
    }

    .admin-container {
        padding: 20px;
    }

    .top-nav {
        flex-direction: column;
        align-items: center;
    }
}

/* ===== IMAGE MODAL ===== */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    padding-top: 50px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.9);
    backdrop-filter: blur(5px);
    transition: 0.3s;
}

.modal-content {
    margin: auto;
    display: block;
    max-width: 85%;
    max-height: 85vh;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(255,255,255,0.2);
    animation: zoom 0.5s;
}

@keyframes zoom {
    from {transform:scale(0)} 
    to {transform:scale(1)}
}

.close-modal {
    position: absolute;
    top: 20px;
    right: 35px;
    color: #f1f1f1;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.close-modal:hover {
    color: #bbb;
}

</style>

<!-- Modal for Fullscreen Image -->
<div id="imageModal" class="modal" onclick="closeModal()">
    <span class="close-modal">&times;</span>
    <img class="modal-content" id="img01">
</div>

<script>
function openModal(src) {
    var modal = document.getElementById("imageModal");
    var modalImg = document.getElementById("img01");
    modal.style.display = "block";
    modalImg.src = src;
}

function closeModal() {
    var modal = document.getElementById("imageModal");
    modal.style.display = "none";
}

document.addEventListener('keydown', function(event) {
    if (event.key === "Escape") {
        closeModal();
    }
});
</script>
</body>
</html>
