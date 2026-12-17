<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.html");
    exit;
}

include 'db.php';

// Get form data
$title = mysqli_real_escape_string($conn, $_POST['title']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$category = mysqli_real_escape_string($conn, $_POST['category']);
$location = mysqli_real_escape_string($conn, $_POST['location']);
$date = mysqli_real_escape_string($conn, $_POST['date']);
$status = mysqli_real_escape_string($conn, $_POST['status']);
$user_id = $_SESSION['user_id'];
$mobile_number = mysqli_real_escape_string($conn, $_POST['mobile_number']);

$image_path = "";

// Handle image upload
if(isset($_FILES['item_image']) && $_FILES['item_image']['error'] == 0){
    $target_dir = "../uploads/";
    $file_name = time() . "_" . basename($_FILES["item_image"]["name"]);
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["item_image"]["tmp_name"]);
    if($check !== false) {
        if (move_uploaded_file($_FILES["item_image"]["tmp_name"], $target_file)) {
            $image_path = "uploads/" . $file_name;
        }
    }
}

// Insert into database
$sql = "INSERT INTO items (title, description, category, location, date, status, user_id, mobile_number, image_path) 
        VALUES ('$title', '$description', '$category', '$location', '$date', '$status', '$user_id', '$mobile_number', '$image_path')";

if(mysqli_query($conn, $sql)){
    echo "<div style='text-align:center; margin-top:50px; font-family:Arial;'>";
    echo "<h3>Item reported successfully!</h3>";
    echo "<a href='../dashboard.php' style='text-decoration:none; color:#1d2b64; font-weight:bold;'>Back to Dashboard</a>";
    echo "</div>";
}else{
    echo "Error: " . mysqli_error($conn);
}
?>

