<?php
ob_start();
session_start();
require('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit();
}

// Get form data safely
$customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
$customer_email = mysqli_real_escape_string($conn, $_POST['customer_email']);
$customer_phone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
$customer_address = mysqli_real_escape_string($conn, $_POST['customer_address']);
$payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

// Calculate totals
$total_amount = 0;
$cart_items = [];

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $ids_string = implode(',', array_map('intval', $ids));

    $query = "SELECT * FROM products WHERE id IN ($ids_string)";
    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $quantity = $_SESSION['cart'][$row['id']];
            $subtotal = $row['price'] * $quantity;
            $total_amount += $subtotal;
            $cart_items[] = [
                'name' => $row['name'],
                'price' => $row['price'],
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }
    }
}

// Add tax
$tax_amount = $total_amount * 0.18;
$final_amount = $total_amount + $tax_amount;

// Generate order number
$order_number = 'ORD' . strtoupper(uniqid());

// Convert cart items to JSON
$order_items_json = json_encode($cart_items);

// Insert order
$insert_query = "INSERT INTO orders 
(order_number, customer_name, customer_email, customer_phone, customer_address, 
 payment_method, total_amount, order_items, order_status) 
VALUES 
('$order_number', '$customer_name', '$customer_email', '$customer_phone', '$customer_address', 
 '$payment_method', '$final_amount', '$order_items_json', 'Pending')";

if (mysqli_query($conn, $insert_query)) {
    // ✅ Set session before clearing cart
    $_SESSION['last_order'] = $order_number;
    $_SESSION['cart'] = [];

    // ✅ Redirect safely
    header('Location: order_success.php');
    exit();
} else {
    echo "Database Error: " . mysqli_error($conn);
    exit();
}

mysqli_close($conn);
ob_end_flush();
?>
