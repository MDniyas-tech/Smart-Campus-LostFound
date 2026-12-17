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
    <title>Admin Dashboard - Smart Campus Lost Item Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="admin-container">

    <center>
    <h1>Welcome, <?php echo $_SESSION['admin_name']; ?>😎</h1>

    <div class="top-nav">
        <a href="admin_handed_items.php" class="nav-btn handed-btn">📋 View Handed Items</a>
        <a href="../admin_home.php" class="nav-btn home-btn">🏠 Back To Home</a>
    </div>

    <h2>All Reported Items</h2>
    <h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Description</th>
            <th>Category</th>
            <th>Location</th>
            <th>Date</th>
            <th>Status</th>
            <th>Reported By</th>
            <th>Mobile Number</th>
            <th>Image</th>
            <th>Hand Over</th>
            <th>Action</th>
        </tr>

        <?php
        $sql = "SELECT items.*, users.name AS reporter FROM items 
                JOIN users ON items.user_id = users.id
                WHERE items.handed = 0
                ORDER BY date DESC";
        $result = mysqli_query($conn, $sql);

        if($result && mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                $color = ($row['status'] == 'lost') ? '#ffcccc' : '#ccffcc';

                echo "<tr id='row-".$row['id']."' style='background-color: $color;'>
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
                        <td>
                            <button class='hand-btn' onclick='handOverItem(".$row['id'].")' title='Mark as handed over to user'>✅</button>
                        </td>
                        <td>
                            <a href='admin_delete_item.php?id=". $row['id']."'>Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='12' style='padding:20px; color:#888;'>No pending items found.</td></tr>";
        }
        ?>
    </table>
</h3>
   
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

.handed-btn {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
}

.handed-btn:hover {
    background: linear-gradient(135deg, #218838, #1baa80);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40,167,69,0.3);
}

.home-btn {
    background: linear-gradient(135deg, #2a5298, #1e3c72);
    color: white;
}

.home-btn:hover {
    background: linear-gradient(135deg, #1e3c72, #152a50);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(42,82,152,0.3);
}

/* ===== WELCOME TITLE ===== */
.admin-container h1 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 10px;
}

.admin-container h2 {
    text-align: center;
    color: #555;
    margin-bottom: 25px;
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

/* ===== TABLE DATA ===== */
table td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

/* ===== ZEBRA EFFECT ===== */
table tr:nth-child(even) {
    background: #f4f6f9;
}

/* ===== ROW HOVER ===== */
table tr:hover {
    background: #e3f2fd;
    transition: 0.3s;
}

/* ===== HAND OVER BUTTON ===== */
.hand-btn {
    padding: 8px 16px;
    background: linear-gradient(135deg, #f6fff8ff, #ffffffff);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    white-space: nowrap;
}

.hand-btn:hover {
    background: linear-gradient(135deg, #218838, #1baa80);
    transform: scale(1.05);
    box-shadow: 0 3px 10px rgba(40,167,69,0.3);
}

.hand-btn:active {
    transform: scale(0.95);
}

/* ===== DELETE BUTTON ===== */
table a {
    padding: 6px 12px;
    background: #dc3545;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 13px;
    transition: 0.3s;
}

table a:hover {
    background: #b02a37;
}

/* ===== ROW FADE OUT ===== */
.row-fade-out {
    animation: fadeOut 0.5s ease forwards;
}

@keyframes fadeOut {
    from { opacity: 1; transform: translateX(0); }
    to { opacity: 0; transform: translateX(50px); }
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
    text-decoration: none;
}

/* ===== TOAST NOTIFICATION ===== */
.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 14px 24px;
    border-radius: 10px;
    color: white;
    font-family: 'Segoe UI', sans-serif;
    font-weight: 600;
    font-size: 14px;
    z-index: 9999;
    animation: slideIn 0.4s ease;
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}

.toast.success { background: linear-gradient(135deg, #28a745, #20c997); }
.toast.error { background: linear-gradient(135deg, #dc3545, #e74c3c); }

@keyframes slideIn {
    from { opacity: 0; transform: translateX(100px); }
    to { opacity: 1; transform: translateX(0); }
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

// Close on 'Esc' key
document.addEventListener('keydown', function(event) {
    if (event.key === "Escape") {
        closeModal();
    }
});

// Hand over item via AJAX
function handOverItem(itemId) {
    if(!confirm('Are you sure you want to mark this item as handed over?')) return;

    var formData = new FormData();
    formData.append('id', itemId);

    fetch('admin_hand_item.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showToast('✅ Item handed over successfully!', 'success');
            var row = document.getElementById('row-' + itemId);
            if(row) {
                row.classList.add('row-fade-out');
                setTimeout(function() {
                    row.remove();
                }, 500);
            }
        } else {
            showToast('❌ Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        showToast('❌ Network error. Please try again.', 'error');
    });
}

// Toast notification
function showToast(message, type) {
    var toast = document.createElement('div');
    toast.className = 'toast ' + type;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(function() {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.4s';
        setTimeout(function() { toast.remove(); }, 400);
    }, 3000);
}
</script>
</body>
</html>
