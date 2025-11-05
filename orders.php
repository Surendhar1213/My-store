<?php
session_start();
require('config/db.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Get all orders
$ordersQuery = "SELECT * FROM orders ORDER BY order_date DESC";
$ordersResult = mysqli_query($conn, $ordersQuery);

// Get statistics
$totalOrdersQuery = "SELECT COUNT(*) as total FROM orders";
$totalOrdersResult = mysqli_query($conn, $totalOrdersQuery);
$totalOrders = mysqli_fetch_assoc($totalOrdersResult)['total'];

$totalRevenueQuery = "SELECT SUM(total_amount) as revenue FROM orders";
$totalRevenueResult = mysqli_query($conn, $totalRevenueQuery);
$totalRevenue = mysqli_fetch_assoc($totalRevenueResult)['revenue'] ?? 0;

$pendingOrdersQuery = "SELECT COUNT(*) as pending FROM orders WHERE order_status = 'Pending'";
$pendingOrdersResult = mysqli_query($conn, $pendingOrdersQuery);
$pendingOrders = mysqli_fetch_assoc($pendingOrdersResult)['pending'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Management - MyStore Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .container-fluid {
            display: flex;
            padding: 0;
        }

        .sidebar {
            width: 260px;
            background: rgba(13, 110, 253, 0.95);
            backdrop-filter: blur(10px);
            color: #fff;
            min-height: 100vh;
            padding: 30px 20px;
            position: fixed;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .sidebar h2 {
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 15px;
            font-weight: 800;
        }

        .user-welcome {
            text-align: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .sidebar button, .sidebar a {
            width: 100%;
            margin-bottom: 12px;
            padding: 14px;
            border: none;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: left;
            text-decoration: none;
            display: block;
        }

        .sidebar button:hover, .sidebar a:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateX(5px);
        }

        .main {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .stat-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #6c757d;
            font-weight: 600;
        }

        .orders-table-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }

        .orders-table-container h3 {
            margin-bottom: 25px;
            color: #212529;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table {
            margin: 0;
        }

        .table thead {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .table thead th {
            border: none;
            padding: 15px;
            font-weight: 600;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
        }

        .badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge-pending {
            background: #ffc107;
            color: #000;
        }

        .badge-processing {
            background: #0dcaf0;
            color: #000;
        }

        .badge-completed {
            background: #28a745;
            color: white;
        }

        .badge-cancelled {
            background: #dc3545;
            color: white;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
            border-radius: 8px;
            font-weight: 600;
        }

        .view-details-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .view-details-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 35px;
            border-radius: 20px;
            max-width: 700px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }

        .close-modal {
            font-size: 2rem;
            cursor: pointer;
            color: #6c757d;
            transition: all 0.3s ease;
        }

        .close-modal:hover {
            color: #dc3545;
            transform: rotate(90deg);
        }

        .order-detail-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .order-detail-label {
            font-weight: 700;
            color: #495057;
        }

        .order-detail-value {
            color: #212529;
        }

        .order-items-list {
            margin-top: 20px;
        }

        .order-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .status-update-section {
            margin-top: 25px;
            padding: 20px;
            background: #e7f3ff;
            border-radius: 12px;
        }

        .status-select {
            width: 100%;
            padding: 10px;
            border: 2px solid #667eea;
            border-radius: 8px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .update-status-btn {
            width: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .update-status-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>🛍️ Dashboard</h2>
            <div class="user-welcome">
                <p>👋 Welcome</p>
                <p><b><?= htmlspecialchars($_SESSION['username']); ?></b></p>
            </div>
            <a href="home.php">🏠 Home</a>
            <a href="home.php?page=users">👥 Total Users</a>
            <a href="home.php?page=products">🛒 View Products</a>
            <a href="orders.php" style="background: rgba(255, 255, 255, 0.25);">📦 Orders</a>
            <a href="add_product.php">➕ Add Product</a>
            <a href="logout.php">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="main">
            <h2 style="margin-bottom: 30px; font-weight: 800;">📦 Order Management</h2>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-value"><?php echo $totalOrders; ?></div>
                    <div class="stat-label">Total Orders</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-value">₹<?php echo number_format($totalRevenue); ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-value"><?php echo $pendingOrders; ?></div>
                    <div class="stat-label">Pending Orders</div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="orders-table-container">
                <h3>📋 All Orders</h3>

                <?php if (mysqli_num_rows($ordersResult) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Phone</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = mysqli_fetch_assoc($ordersResult)): ?>
                                    <tr>
                                        <td><b><?php echo htmlspecialchars($order['order_number']); ?></b></td>
                                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                        <td><?php echo htmlspecialchars($order['customer_phone']); ?></td>
                                        <td><b>₹<?php echo number_format($order['total_amount']); ?></b></td>
                                        <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                                        <td>
                                            <?php
                                            $status = $order['order_status'];
                                            $badgeClass = 'badge-pending';
                                            if ($status == 'Processing') $badgeClass = 'badge-processing';
                                            if ($status == 'Completed') $badgeClass = 'badge-completed';
                                            if ($status == 'Cancelled') $badgeClass = 'badge-cancelled';
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?>">
                                                <?php echo htmlspecialchars($status); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($order['order_date'])); ?></td>
                                        <td>
                                            <button class="view-details-btn" onclick="viewOrder(<?php echo htmlspecialchars(json_encode($order)); ?>)">
                                                👁️ View
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 60px; color: #6c757d;">
                        <div style="font-size: 4rem; margin-bottom: 20px;">📦</div>
                        <h4>No Orders Yet</h4>
                        <p>Orders will appear here once customers place them.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal-overlay" id="orderModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalOrderNumber">Order Details</h3>
                <span class="close-modal" onclick="closeModal()">×</span>
            </div>

            <div id="orderDetailsContent"></div>

            <div class="status-update-section">
                <h5 style="margin-bottom: 15px; color: #495057;">Update Order Status</h5>
                <select class="status-select" id="statusSelect">
                    <option value="Pending">Pending</option>
                    <option value="Processing">Processing</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
                <button class="update-status-btn" onclick="updateOrderStatus()">Update Status</button>
            </div>
        </div>
    </div>

    <script>
        let currentOrderId = null;

        function viewOrder(order) {
            currentOrderId = order.id;
            
            document.getElementById('modalOrderNumber').textContent = order.order_number;
            document.getElementById('statusSelect').value = order.order_status;
            
            const items = JSON.parse(order.order_items);
            
            let itemsHtml = '';
            items.forEach(item => {
                itemsHtml += `
                    <div class="order-item">
                        <div>
                            <b>${item.name}</b><br>
                            <small>Qty: ${item.quantity} × ₹${item.price.toLocaleString()}</small>
                        </div>
                        <div><b>₹${item.subtotal.toLocaleString()}</b></div>
                    </div>
                `;
            });
            
            const detailsHtml = `
                <div class="order-detail-row">
                    <div class="order-detail-label">Customer Name:</div>
                    <div class="order-detail-value">${order.customer_name}</div>
                </div>
                <div class="order-detail-row">
                    <div class="order-detail-label">Email:</div>
                    <div class="order-detail-value">${order.customer_email}</div>
                </div>
                <div class="order-detail-row">
                    <div class="order-detail-label">Phone:</div>
                    <div class="order-detail-value">${order.customer_phone}</div>
                </div>
                <div class="order-detail-row">
                    <div class="order-detail-label">Address:</div>
                    <div class="order-detail-value">${order.customer_address}</div>
                </div>
                <div class="order-detail-row">
                    <div class="order-detail-label">Payment Method:</div>
                    <div class="order-detail-value">${order.payment_method}</div>
                </div>
                <div class="order-detail-row">
                    <div class="order-detail-label">Total Amount:</div>
                    <div class="order-detail-value"><b style="color: #667eea; font-size: 1.3rem;">₹${parseFloat(order.total_amount).toLocaleString()}</b></div>
                </div>
                <div class="order-detail-row">
                    <div class="order-detail-label">Order Date:</div>
                    <div class="order-detail-value">${new Date(order.order_date).toLocaleString()}</div>
                </div>
                
                <div class="order-items-list">
                    <h5 style="margin-bottom: 15px; color: #495057;">Order Items:</h5>
                    ${itemsHtml}
                </div>
            `;
            
            document.getElementById('orderDetailsContent').innerHTML = detailsHtml;
            document.getElementById('orderModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('orderModal').classList.remove('active');
        }

        function updateOrderStatus() {
            const newStatus = document.getElementById('statusSelect').value;
            
            if (!currentOrderId) return;
            
            fetch('update_order_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `order_id=${currentOrderId}&new_status=${newStatus}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Order status updated successfully!');
                    location.reload();
                } else {
                    alert('❌ Failed to update status: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ An error occurred while updating status');
            });
        }

        // Close modal on outside click
        document.getElementById('orderModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>

</body>
</html>

<?php mysqli_close($conn); ?>