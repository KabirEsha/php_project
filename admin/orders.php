<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Create direct mysqli connection
$connection = mysqli_connect('localhost', 'root', '', 'medicine_shop');

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

$action = $_GET['action'] ?? 'list';
$order_id = (int)($_GET['id'] ?? 0);

$error = '';
$success = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update_status') {
    $status = mysqli_real_escape_string($connection, $_POST['status'] ?? '');
    if (!empty($status) && !empty($order_id)) {
        $update_query = "UPDATE orders SET status = '$status' WHERE id = $order_id";
        $update_result = mysqli_query($connection, $update_query);
        
        if ($update_result) {
            $success = 'Order status updated';
        } else {
            $error = 'Failed to update order status: ' . mysqli_error($connection);
        }
    }
    $action = 'list';
}

// Get orders
if ($action === 'list') {
    $orders_query = "SELECT o.*, u.full_name, u.email,
                     GROUP_CONCAT(CONCAT(oi.quantity, 'x ', m.name) SEPARATOR ', ') as items
                     FROM orders o
                     LEFT JOIN users u ON o.user_id = u.id
                     LEFT JOIN order_items oi ON o.id = oi.order_id
                     LEFT JOIN medicines m ON oi.medicine_id = m.id
                     GROUP BY o.id
                     ORDER BY o.created_at DESC";
    $orders_result = mysqli_query($connection, $orders_query);
    $orders = [];
    if ($orders_result) {
        while ($row = mysqli_fetch_assoc($orders_result)) {
            $orders[] = $row;
        }
    }
}

// Get order details
if ($action === 'view' && $order_id) {
    $order_query = "SELECT o.*, u.full_name, u.email, u.phone
                    FROM orders o
                    LEFT JOIN users u ON o.user_id = u.id
                    WHERE o.id = $order_id";
    $order_result = mysqli_query($connection, $order_query);
    
    if ($order_result && mysqli_num_rows($order_result) > 0) {
        $order_details = mysqli_fetch_assoc($order_result);
        
        // Get order items
        $items_query = "SELECT oi.*, m.name, m.image_url
                        FROM order_items oi
                        LEFT JOIN medicines m ON oi.medicine_id = m.id
                        WHERE oi.order_id = $order_id";
        $items_result = mysqli_query($connection, $items_query);
        
        $order_details['items'] = [];
        if ($items_result) {
            while ($row = mysqli_fetch_assoc($items_result)) {
                $order_details['items'][] = $row;
            }
        }
    } else {
        $error = 'Order not found';
        $action = 'list';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - MediShop Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 20px;
        }
        .admin-header {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .admin-nav {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        .admin-nav a {
            padding: 0.75rem 1.5rem;
            background: white;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .admin-nav a:hover {
            background: #2c5aa0;
            color: white;
        }
        .orders-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #f8f9fa;
            font-weight: 600;
        }
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }
        .order-status {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.9rem;
            text-transform: capitalize;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #cce5ff; color: #004085; }
        .status-shipped { background: #d1ecf1; color: #0c5460; }
        .status-delivered { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .order-details {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .detail-section {
            margin-bottom: 2rem;
        }
        .detail-section h4 {
            margin-bottom: 1rem;
            color: #2c5aa0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .order-items {
            display: grid;
            gap: 1rem;
        }
        .order-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 1rem;
        }
        .item-details {
            flex: 1;
        }
        .item-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        .item-quantity {
            color: #666;
            font-size: 0.9rem;
        }
        .item-price {
            font-weight: 600;
            color: #2c5aa0;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="index.php">
                    <h1><i class="fas fa-pills"></i> MediShop Admin</h1>
                </a>
            </div>
            <nav class="nav">
                <a href="../index.php" class="nav-link">View Site</a>
                <a href="index.php" class="nav-link">Dashboard</a>
                <a href="medicines.php" class="nav-link">Medicines</a>
                <a href="orders.php" class="nav-link active">Orders</a>
                <a href="categories.php" class="nav-link">Categories</a>
            </nav>
            <div class="header-actions">
                <div class="user-menu">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="dropdown">
                        <a href="../profile.php">Profile</a>
                        <a href="../logout.php">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="admin-container">
        <div class="admin-header">
            <h2>Manage Orders</h2>
            <p>View and manage customer orders</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="admin-nav">
            <a href="orders.php">
                <i class="fas fa-list"></i> All Orders
            </a>
            <a href="medicines.php">
                <i class="fas fa-pills"></i> Manage Medicines
            </a>
        </div>

        <?php if ($action === 'view' && isset($order_details)): ?>
            <div class="order-details">
                <h3>Order Details #<?php echo $order_details['id']; ?></h3>
                
                <div class="detail-section">
                    <h4>Customer Information</h4>
                    <div class="detail-row">
                        <span><strong>Name:</strong></span>
                        <span><?php echo htmlspecialchars($order_details['full_name']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span><strong>Email:</strong></span>
                        <span><?php echo htmlspecialchars($order_details['email']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span><strong>Phone:</strong></span>
                        <span><?php echo htmlspecialchars($order_details['phone'] ?? 'N/A'); ?></span>
                    </div>
                </div>

                <div class="detail-section">
                    <h4>Order Information</h4>
                    <div class="detail-row">
                        <span><strong>Order Date:</strong></span>
                        <span><?php echo date('M d, Y H:i', strtotime($order_details['created_at'])); ?></span>
                    </div>
                    <div class="detail-row">
                        <span><strong>Status:</strong></span>
                        <span class="order-status status-<?php echo $order_details['status']; ?>">
                            <?php echo $order_details['status']; ?>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span><strong>Total Amount:</strong></span>
                        <span style="font-weight: 600; color: #2c5aa0;">$<?php echo number_format($order_details['total_amount'], 2); ?></span>
                    </div>
                    <div class="detail-row">
                        <span><strong>Payment Method:</strong></span>
                        <span><?php echo ucwords(str_replace('_', ' ', $order_details['payment_method'])); ?></span>
                    </div>
                </div>

                <div class="detail-section">
                    <h4>Shipping Address</h4>
                    <p><?php echo nl2br(htmlspecialchars($order_details['shipping_address'])); ?></p>
                </div>

                <div class="detail-section">
                    <h4>Order Items</h4>
                    <div class="order-items">
                        <?php foreach ($order_details['items'] as $item): ?>
                            <div class="order-item">
                                <img src="<?php echo $item['image_url'] ?: '../assets/images/medicine-placeholder.jpg'; ?>" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>" class="item-image">
                                <div class="item-details">
                                    <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                    <div class="item-quantity">Quantity: <?php echo $item['quantity']; ?></div>
                                </div>
                                <div class="item-price">$<?php echo number_format($item['quantity'] * $item['price'], 2); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="detail-section">
                    <h4>Update Status</h4>
                    <form method="POST" style="display: flex; gap: 1rem; align-items: center;">
                        <select name="status" required>
                            <option value="pending" <?php echo $order_details['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?php echo $order_details['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                            <option value="shipped" <?php echo $order_details['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo $order_details['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo $order_details['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                        <input type="hidden" name="action" value="update_status">
                    </form>
                </div>

                <div style="margin-top: 2rem;">
                    <a href="orders.php" class="btn btn-outline">Back to Orders</a>
                </div>
            </div>
        <?php else: ?>
            <div class="orders-table">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 2rem;">No orders found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                                    <td>
                                        <?php echo htmlspecialchars($order['full_name']); ?>
                                        <br><small style="color: #666;"><?php echo htmlspecialchars($order['email']); ?></small>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                    <td style="font-weight: 600; color: #2c5aa0;">$<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="order-status status-<?php echo $order['status']; ?>">
                                            <?php echo $order['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="orders.php?action=view&id=<?php echo $order['id']; ?>" 
                                               class="btn btn-outline btn-sm">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>

<?php
mysqli_close($connection);
?>



