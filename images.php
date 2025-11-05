<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "mystore_db");

if ($conn->connect_error) {
  echo json_encode([]);
  exit;
}

$sql = "SELECT id, name, price, category, image FROM products";
$result = $conn->query($sql);
$data = [];

while ($row = $result->fetch_assoc()) {
  // Correct path with base URL
  $row['image'] = 'http://localhost/Login/' . $row['image'];
  $data[] = $row;
}

echo json_encode($data);
$conn->close();
?>
