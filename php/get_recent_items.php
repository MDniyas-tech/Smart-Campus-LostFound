<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include 'db.php';

// Fetch recent lost items (latest 10)
$lost_sql = "SELECT id, title, description, category, location, date, status, image_path 
             FROM items WHERE status='lost' ORDER BY date DESC, id DESC LIMIT 10";
$lost_result = mysqli_query($conn, $lost_sql);

$lost_items = [];
if ($lost_result && mysqli_num_rows($lost_result) > 0) {
    while ($row = mysqli_fetch_assoc($lost_result)) {
        $lost_items[] = $row;
    }
}

// Fetch recent found items (latest 10)
$found_sql = "SELECT id, title, description, category, location, date, status, image_path 
              FROM items WHERE status='found' ORDER BY date DESC, id DESC LIMIT 10";
$found_result = mysqli_query($conn, $found_sql);

$found_items = [];
if ($found_result && mysqli_num_rows($found_result) > 0) {
    while ($row = mysqli_fetch_assoc($found_result)) {
        $found_items[] = $row;
    }
}

echo json_encode([
    'lost' => $lost_items,
    'found' => $found_items
]);

mysqli_close($conn);
?>
