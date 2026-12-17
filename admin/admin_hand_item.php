<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['admin_id'])){
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

include '../php/db.php';

$item_id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if($item_id <= 0){
    echo json_encode(['success' => false, 'message' => 'Invalid item ID']);
    exit;
}

$sql = "UPDATE items SET handed = 1, handed_at = NOW() WHERE id = $item_id";
if(mysqli_query($conn, $sql)){
    echo json_encode(['success' => true, 'message' => 'Item marked as handed over']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}
?>
