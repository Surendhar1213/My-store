<?php
session_start();
require('config/db.php');

header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
$new_status = mysqli_real_escape_string($conn, $_POST['new_status']);

if ($order_id <= 0 || empty($new_status)) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    exit();
}

$allowed_statuses = ['Pending', 'Processing', 'Completed', 'Cancelled'];
if (!in_array($new_status, $allowed_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit();
}

$query = "UPDATE orders SET order_status = '$new_status' WHERE id = $order_id";

if (mysqli_query($conn, $query)) {
    echo json_encode([
        'success' => true, 
        'message' => 'Status updated successfully'
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>