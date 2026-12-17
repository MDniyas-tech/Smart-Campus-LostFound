<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: ../admin_login.html");
    exit;
}

include '../php/db.php';

$item_id = $_GET['id'];

mysqli_query($conn, "DELETE FROM items WHERE id='$item_id'");

header("Location: admin_dashboard.php");
?>
