<?php
session_start();
require('../config/db.php');

// Cart empty ah check pannu
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

// Cart items get pannu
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

$tax_amount = $total_amount * 0.10;
$final_amount = $total_amount + $tax_amount;
$cart_count = array_sum($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - MyStore</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .checkout-container {
            max-width: 1200px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 30px;
        }

        .checkout-section {
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 50px rgba(0,0,0,0.2);
        }

        .section-title {
            font-size: 1.8rem;
            color: #212529;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 15px;
        }

        .payment-option {
            position: relative;
        }

        .payment-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .payment-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            border: 3px solid #e9ecef;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .payment-option input[type="radio"]:checked + .payment-label {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea15, #764ba215);
            transform: scale(1.05);
        }

        .payment-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .payment-name {
            font-weight: 600;
            color: #495057;
        }

        .order-summary-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .order-summary-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 8px;
            background: #f8f9fa;
            padding: 5px;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: #212529;
            margin-bottom: 5px;
        }

        .item-quantity {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .item-price {
            font-weight: 700;
            color: #667eea;
            font-size: 1.1rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            font-size: 1rem;
        }

        .summary-row.total {
            border-top: 3px solid #667eea;
            margin-top: 15px;
            padding-top: 20px;
            font-size: 1.4rem;
            font-weight: 800;
            color: #667eea;
        }

        .place-order-btn {
            width: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 15px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 25px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .place-order-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
        }

        .place-order-btn:active {
            transform: translateY(0);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            background: rgba(255,255,255,0.3);
            transform: translateX(-5px);
        }

        @media (max-width: 968px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
        }

        /* Loading Spinner */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid rgba(255,255,255,0.3);
            border-top: 5px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .loading-text {
            color: white;
            font-size: 1.2rem;
            margin-top: 20px;
            font-weight: 600;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
        <div class="loading-text">Processing your order...</div>
    </div>

    <a href="cart.php" class="back-link">← Back to Cart</a>

    <div class="checkout-container">
        <!-- Billing Details -->
        <div class="checkout-section">
            <h2 class="section-title">📋 Billing Details</h2>
            
            <form id="checkoutForm" method="POST" action="process_order.php">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="customer_name" required placeholder="Enter your full name">
                </div>

                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="customer_email" required placeholder="your.email@example.com">
                </div>

                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="customer_phone" required placeholder="10-digit mobile number" pattern="[0-9]{10}">
                </div>

                <div class="form-group">
                    <label>Complete Address *</label>
                    <textarea name="customer_address" rows="4" required placeholder="House/Flat No, Street, Landmark, City, State, PIN Code"></textarea>
                </div>

                <h3 class="section-title" style="margin-top: 30px;">💳 Payment Method</h3>
                
                <div class="payment-methods">
                    <div class="payment-option">
                        <input type="radio" name="payment_method" id="card" value="Credit/Debit Card" required>
                        <label for="card" class="payment-label">
                            <span class="payment-icon">💳</span>
                            <span class="payment-name">Card</span>
                        </label>
                    </div>

                    <div class="payment-option">
                        <input type="radio" name="payment_method" id="upi" value="UPI" required>
                        <label for="upi" class="payment-label">
                            <span class="payment-icon">📱</span>
                            <span class="payment-name">UPI</span>
                        </label>
                    </div>

                    <div class="payment-option">
                        <input type="radio" name="payment_method" id="netbanking" value="Net Banking" required>
                        <label for="netbanking" class="payment-label">
                            <span class="payment-icon">🏦</span>
                            <span class="payment-name">Net Banking</span>
                        </label>
                    </div>

                    <div class="payment-option">
                        <input type="radio" name="payment_method" id="cod" value="Cash on Delivery" required>
                        <label for="cod" class="payment-label">
                            <span class="payment-icon">💰</span>
                            <span class="payment-name">COD</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="place-order-btn">
                    🔒 Place Order - ₹<?php echo number_format($final_amount); ?>
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="checkout-section">
            <h2 class="section-title">📦 Order Summary</h2>
            
            <div style="max-height: 400px; overflow-y: auto; margin-bottom: 20px;">
                <?php foreach ($cart_items as $item): ?>
                    <div class="order-summary-item">
                        <img src="../uploads/<?php echo htmlspecialchars($item['image']); ?>" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                             class="item-image">
                        <div class="item-info">
                            <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="item-quantity">Qty: <?php echo $item['quantity']; ?></div>
                        </div>
                        <div class="item-price">₹<?php echo number_format($item['subtotal']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="summary-row">
                <span>Subtotal (<?php echo $cart_count; ?> items)</span>
                <span>₹<?php echo number_format($total_amount); ?></span>
            </div>

            <div class="summary-row">
                <span>Tax (GST 10%)</span>
                <span>₹<?php echo number_format($tax_amount); ?></span>
            </div>

            <div class="summary-row">
                <span>Shipping</span>
                <span style="color: #28a745; font-weight: 600;">FREE</span>
            </div>

            <div class="summary-row total">
                <span>Total Amount</span>
                <span>₹<?php echo number_format($final_amount); ?></span>
            </div>

            <div style="margin-top: 20px; padding: 15px; background: #e7f3ff; border-radius: 10px; border-left: 4px solid #0d6efd;">
                <p style="margin: 0; font-size: 0.9rem; color: #495057;">
                    🔒 <b>Secure Checkout</b><br>
                    Your payment information is encrypted and secure.
                </p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            document.getElementById('loadingOverlay').classList.add('active');
            
            // Submit form after 2 seconds
            setTimeout(() => {
                this.submit();
            }, 2000);
        });
    </script>

</body>
</html>

<?php mysqli_close($conn); ?>