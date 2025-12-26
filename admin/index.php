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

// Get all medicines
$medicines_query = "SELECT m.*, c.name as category_name 
                    FROM medicines m 
                    LEFT JOIN categories c ON m.category_id = c.id 
                    ORDER BY m.created_at DESC";
$medicines_result = mysqli_query($connection, $medicines_query);
$medicines = [];
if ($medicines_result) {
    while ($row = mysqli_fetch_assoc($medicines_result)) {
        $medicines[] = $row;
    }
}

// Get all orders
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

// Get categories
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($connection, $categories_query);
$categories = [];
if ($categories_result) {
    while ($row = mysqli_fetch_assoc($categories_result)) {
        $categories[] = $row;
    }
}

// Calculate statistics
$total_medicines = count($medicines);
$total_orders = count($orders);
$total_revenue = array_sum(array_column($orders, 'total_amount'));
$pending_orders = count(array_filter($orders, function($order) {
    return $order['status'] === 'pending';
}));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - MediShop</title>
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
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #2c5aa0;
            margin-bottom: 0.5rem;
        }
        .stat-label {
            color: #666;
            font-size: 0.9rem;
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
        .recent-orders {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }
        .order-item:last-child {
            border-bottom: none;
        }
        .order-info h4 {
            margin-bottom: 0.25rem;
        }
        .order-info p {
            color: #666;
            font-size: 0.9rem;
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
                <a href="index.php" class="nav-link active">Dashboard</a>
                <a href="medicines.php" class="nav-link">Medicines</a>
                <a href="orders.php" class="nav-link">Orders</a>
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
            <h2>Admin Dashboard</h2>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>! Here's an overview of your medicine shop.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="color: #2c5aa0;">
                    <i class="fas fa-pills"></i>
                </div>
                <div class="stat-number"><?php echo $total_medicines; ?></div>
                <div class="stat-label">Total Medicines</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="color: #27ae60;">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-number"><?php echo $total_orders; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="color: #f39c12;">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-number">$<?php echo number_format($total_revenue, 2); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="color: #e74c3c;">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number"><?php echo $pending_orders; ?></div>
                <div class="stat-label">Pending Orders</div>
            </div>
        </div>

        <div class="admin-nav">
            <a href="medicines.php">
                <i class="fas fa-pills"></i> Manage Medicines
            </a>
            <a href="medicines.php?action=add">
                <i class="fas fa-plus"></i> Add Medicine
            </a>
            <a href="orders.php">
                <i class="fas fa-shopping-cart"></i> View Orders
            </a>
            <a href="categories.php">
                <i class="fas fa-tags"></i> Manage Categories
            </a>
            <a href="categories.php?action=add">
                <i class="fas fa-plus"></i> Add Category
            </a>
        </div>

        <div class="recent-orders">
            <h3>Recent Orders</h3>
            <?php if (empty($orders)): ?>
                <p>No orders yet.</p>
            <?php else: ?>
                <?php foreach (array_slice($orders, 0, 5) as $order): ?>
                    <div class="order-item">
                        <div class="order-info">
                            <h4>Order #<?php echo $order['id']; ?></h4>
                            <p><?php echo htmlspecialchars($order['full_name']); ?> - $<?php echo number_format($order['total_amount'], 2); ?></p>
                            <p style="font-size: 0.8rem; color: #999;"><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></p>
                        </div>
                        <div class="order-status status-<?php echo $order['status']; ?>">
                            <?php echo $order['status']; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div style="text-align: center; margin-top: 1rem;">
                    <a href="orders.php" class="btn btn-outline">View All Orders</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>

<?php
mysqli_close($connection);
?>



