<?php
session_start();
require('../config/db.php');

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get cart items with product details
$cart_items = [];
$total_amount = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $ids_string = implode(',', array_map('intval', $ids));

    $query = "SELECT * FROM products WHERE id IN ($ids_string)";
    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['quantity'] = $_SESSION['cart'][$row['id']];
            $row['subtotal'] = $row['price'] * $row['quantity'];
            $total_amount += $row['subtotal'];
            $cart_items[] = $row;
        }
    }
}

$cart_count = array_sum($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - MyStore</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .cart-icon {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: linear-gradient(135deg, #ff6b6b, #ff5252);
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(255, 107, 107, 0.4);
        }

        .cart-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
        }

        .page-header {
            grid-column: 1 / -1;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .page-header h1 {
            font-size: 2rem;
            background: linear-gradient(135deg, #0d6efd, #667eea);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .continue-shopping {
            background: linear-gradient(135deg, #0d6efd, #667eea);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
        }

        .continue-shopping:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(13, 110, 253, 0.5);
        }

        .cart-items-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
        }

        .cart-item {
            display: grid;
            grid-template-columns: 120px 1fr auto;
            gap: 20px;
            padding: 25px;
            border-bottom: 2px solid #f0f0f0;
            transition: all 0.3s ease;
            position: relative;
        }

        .cart-item:hover {
            background: #f8f9fa;
            transform: translateX(5px);
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 120px;
            height: 120px;
            object-fit: contain;
            border-radius: 12px;
            background: #f8f9fa;
            padding: 10px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
        }

        .item-details {
            display: flex;
            flex-direction: column;
            gap: 10px;
            justify-content: center;
        }

        .item-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: #212529;
        }

        .item-category {
            display: inline-block;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            width: fit-content;
        }

        .item-price {
            font-size: 1.3rem;
            color: #0d6efd;
            font-weight: 700;
        }

        .item-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: space-between;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #f8f9fa;
            padding: 8px 15px;
            border-radius: 25px;
            border: 2px solid #e9ecef;
        }

        .qty-btn {
            background: linear-gradient(135deg, #0d6efd, #667eea);
            color: white;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qty-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.4);
        }

        .qty-display {
            font-size: 1.1rem;
            font-weight: 700;
            min-width: 30px;
            text-align: center;
        }

        .remove-btn {
            background: linear-gradient(135deg, #ff6b6b, #ff5252);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .remove-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
        }

        .item-subtotal {
            font-size: 1.4rem;
            font-weight: 800;
            color: #212529;
            margin-top: 10px;
        }

        .cart-summary {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .summary-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            font-size: 1rem;
        }

        .summary-row.total {
            border-top: 2px solid #f0f0f0;
            margin-top: 15px;
            padding-top: 20px;
            font-size: 1.3rem;
            font-weight: 800;
        }

        .summary-row.total .amount {
            color: #0d6efd;
            font-size: 1.8rem;
        }

        .checkout-btn {
            width: 100%;
            background: linear-gradient(135deg, #0d6efd, #667eea);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 25px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(13, 110, 253, 0.4);
        }

        .checkout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(13, 110, 253, 0.6);
        }

        .payment-methods {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .payment-title {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
        }

        .payment-icons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .payment-icon {
            background: #f8f9fa;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #495057;
            border: 2px solid #e9ecef;
        }

        .empty-cart {
            grid-column: 1 / -1;
            background: white;
            padding: 80px 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
        }

        .empty-cart-icon {
            font-size: 6rem;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-cart h2 {
            font-size: 2rem;
            color: #495057;
            margin-bottom: 15px;
        }

        .empty-cart p {
            color: #6c757d;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        @media (max-width: 1200px) {
            .cart-container {
                grid-template-columns: 1fr;
            }

            .cart-summary {
                position: static;
            }
        }

        @media (max-width: 768px) {
            .cart-item {
                grid-template-columns: 80px 1fr;
                gap: 15px;
            }

            .item-actions {
                grid-column: 1 / -1;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                margin-top: 15px;
            }

            .item-image {
                width: 80px;
                height: 80px;
            }
        }

        /* Loading Overlay */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #0d6efd;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <nav class="us-nav">
        <div class="us-nav-left">
            <a class="brand" href="index.php">MyStore</a>
            <div class="us-links">
                <a href="index.php">Home</a>
                <a href="aboutus.php">About Us</a>
                <a href="products.php">Products</a>
                <a href="contactus.php">Contact</a>
                <a href="cart.php" class="cart-icon">
                    🛒 Cart
                    <?php if ($cart_count > 0): ?>
                        <span class="cart-badge"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>

    <div class="cart-container">
        <div class="page-header">
            <h1>🛒 Shopping Cart (<?php echo count($cart_items); ?> Items)</h1>
            <a href="products.php" class="continue-shopping">← Continue Shopping</a>
        </div>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h2>Your Cart is Empty</h2>
                <p>Looks like you haven't added anything to your cart yet.</p>
                <a href="products.php" class="continue-shopping">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-items-section">
                <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item" data-product-id="<?php echo $item['id']; ?>">
                        <img src="../uploads/<?php echo htmlspecialchars($item['image']); ?>"
                            alt="<?php echo htmlspecialchars($item['name']); ?>"
                            class="item-image">

                        <div class="item-details">
                            <h3 class="item-name"><?php echo htmlspecialchars($item['name']); ?></h3>
                            <span class="item-category"><?php echo ucfirst(htmlspecialchars($item['category'])); ?></span>
                            <div class="item-price">₹<?php echo number_format($item['price']); ?></div>
                        </div>

                        <div class="item-actions">
                            <div class="quantity-controls">
                                <button class="qty-btn" onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">−</button>
                                <span class="qty-display" id="qty-<?php echo $item['id']; ?>"><?php echo $item['quantity']; ?></span>
                                <button class="qty-btn" onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">+</button>
                            </div>
                            <div class="item-subtotal" id="subtotal-<?php echo $item['id']; ?>">
                                ₹<?php echo number_format($item['subtotal']); ?>
                            </div>
                            <button class="remove-btn" onclick="removeFromCart(<?php echo $item['id']; ?>)">🗑️ Remove</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <h2 class="summary-title">Order Summary</h2>

                <div class="summary-row">
                    <span>Subtotal (<?php echo $cart_count; ?> items)</span>
                    <span id="subtotal-amount">₹<?php echo number_format($total_amount); ?></span>
                </div>

                <div class="summary-row">
                    <span>Shipping</span>
                    <span class="amount" style="color: #28a745;">FREE</span>
                </div>

                <div class="summary-row">
                    <span>Tax (GST 18%)</span>
                    <span id="tax-amount">₹<?php echo number_format($total_amount * 0.18); ?></span>
                </div>

                <div class="summary-row total">
                    <span>Total Amount</span>
                    <span class="amount" id="total-amount">₹<?php echo number_format($total_amount * 1.18); ?></span>
                </div>

                <button class="checkout-btn" onclick="proceedToCheckout()">
                    🔒 Proceed to Checkout
                </button>

                <div class="payment-methods">
                    <div class="payment-title">We Accept:</div>
                    <div class="payment-icons">
                        <span class="payment-icon">💳 Card</span>
                        <span class="payment-icon">📱 UPI</span>
                        <span class="payment-icon">💰 COD</span>
                        <span class="payment-icon">🏦 Net Banking</span>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <footer class="us-footer">
        © <span id="year"></span> MyStore. All Rights Reserved.
    </footer>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();

        function showLoading() {
            document.getElementById('loadingOverlay').classList.add('active');
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').classList.remove('active');
        }

        function updateQuantity(productId, change) {
            showLoading();

            fetch('cart_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=update&product_id=${productId}&change=${change}`
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to update quantity');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    alert('An error occurred');
                });
        }

        function removeFromCart(productId) {
            if (!confirm('Remove this item from cart?')) return;

            showLoading();

            fetch('cart_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=remove&product_id=${productId}`
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to remove item');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    alert('An error occurred');
                });
        }

        function proceedToCheckout() {
            window.location.href = 'checkout.php';
        }
    </script>

</body>

</html>

<?php mysqli_close($conn); ?>