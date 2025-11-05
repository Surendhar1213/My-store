<?php
session_start();
require('../config/db.php');

if (!isset($_SESSION['last_order'])) {
    header('Location: products.php');
    exit();
}

$order_number = $_SESSION['last_order'];
unset($_SESSION['last_order']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful - MyStore</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .success-container {
            background: white;
            padding: 60px 50px;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
            max-width: 600px;
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #28a745, #20c997);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 4rem;
            animation: bounce 1s ease;
        }

        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        h1 {
            font-size: 2.5rem;
            color: #28a745;
            margin-bottom: 15px;
            font-weight: 800;
        }

        .order-number {
            font-size: 1.3rem;
            color: #495057;
            margin-bottom: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            font-weight: 600;
        }

        .order-number span {
            color: #667eea;
            font-weight: 800;
        }

        .success-message {
            color: #6c757d;
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 35px;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 35px;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.6);
        }

        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #667eea;
            color: white;
        }

        .order-info {
            margin-top: 30px;
            padding: 20px;
            background: #e7f3ff;
            border-radius: 12px;
            border-left: 4px solid #0d6efd;
        }

        .order-info p {
            margin: 8px 0;
            color: #495057;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

    <div class="success-container">
        <div class="success-icon">✅</div>
        
        <h1>Order Placed Successfully!</h1>
        
        <div class="order-number">
            Order Number: <span><?php echo htmlspecialchars($order_number); ?></span>
        </div>

        <p class="success-message">
            Thank you for your purchase! Your order has been received and is being processed. 
            We'll send you a confirmation email shortly with order details.
        </p>

        <div class="order-info">
            <p>📧 <b>Check your email</b> for order confirmation</p>
            <p>📦 <b>Track your order</b> using the order number</p>
            <p>🚚 <b>Estimated delivery:</b> 3-5 business days</p>
        </div>

        <div class="action-buttons">
            <a href="products.php" class="btn btn-primary">Continue Shopping</a>
            <a href="index.php" class="btn btn-secondary">Go to Home</a>
        </div>
    </div>

</body>
</html>