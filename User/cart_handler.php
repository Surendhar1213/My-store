<?php
session_start();
header('Content-Type: application/json');

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

    switch ($action) {
        case 'add':
            if ($product_id > 0) {
                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id]++;
                } else {
                    $_SESSION['cart'][$product_id] = 1;
                }
                $response['success'] = true;
                $response['message'] = 'Product added to cart!';
                $response['cart_count'] = array_sum($_SESSION['cart']);
            } else {
                $response['message'] = 'Invalid product ID';
            }
            break;

        case 'update':
            $change = isset($_POST['change']) ? intval($_POST['change']) : 0;

            if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id] += $change;

                // Remove if quantity becomes 0 or negative
                if ($_SESSION['cart'][$product_id] <= 0) {
                    unset($_SESSION['cart'][$product_id]);
                    $response['message'] = 'Item removed from cart';
                } else {
                    $response['message'] = 'Quantity updated';
                }

                $response['success'] = true;
                $response['cart_count'] = array_sum($_SESSION['cart']);
            } else {
                $response['message'] = 'Product not found in cart';
            }
            break;

        case 'remove':
            if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {
                unset($_SESSION['cart'][$product_id]);
                $response['success'] = true;
                $response['message'] = 'Product removed from cart';
                $response['cart_count'] = array_sum($_SESSION['cart']);
            } else {
                $response['message'] = 'Product not found in cart';
            }
            break;

        case 'clear':
            $_SESSION['cart'] = [];
            $response['success'] = true;
            $response['message'] = 'Cart cleared';
            $response['cart_count'] = 0;
            break;

        case 'get_count':
            $response['success'] = true;
            $response['cart_count'] = array_sum($_SESSION['cart']);
            break;

        default:
            $response['message'] = 'Invalid action';
    }
} else {
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
