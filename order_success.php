<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$order_id = (int)($_GET['order_id'] ?? 0);
if (empty($order_id)) {
    header('Location: orders.php');
    exit;
}

// Create direct mysqli connection
$connection = mysqli_connect('localhost', 'root', '', 'medicine_shop');

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get order details
$order_query = "SELECT o.*, u.full_name, u.email, u.phone
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                WHERE o.id = $order_id";

$order_result = mysqli_query($connection, $order_query);

if (!$order_result || mysqli_num_rows($order_result) == 0) {
    mysqli_close($connection);
    header('Location: orders.php');
    exit;
}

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - MediShop</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .success-container {
            max-width: 600px;
            margin: 4rem auto;
            padding: 0 20px;
            text-align: center;
        }
        .success-icon {
            font-size: 4rem;
            color: #27ae60;
            margin-bottom: 1rem;
        }
        .order-details {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin: 2rem 0;
            text-align: left;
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
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="index.php">
                    <h1><i class="fas fa-pills"></i> MediShop</h1>
                </a>
            </div>
            <nav class="nav">
                <a href="index.php" class="nav-link">Home</a>
                <a href="shop.php" class="nav-link">Shop</a>
                <a href="about.php" class="nav-link">About</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
            <div class="header-actions">
                <div class="user-menu">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="dropdown">
                        <a href="profile.php">Profile</a>
                        <a href="orders.php">My Orders</a>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <a href="admin/">Admin Panel</a>
                        <?php endif; ?>
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h2>Order Placed Successfully!</h2>
        <p>Thank you for your order. We'll process it and send you a confirmation email shortly.</p>
        
        <div class="order-details">
            <h3>Order Details</h3>
            <div class="detail-row">
                <span><strong>Order ID:</strong></span>
                <span>#<?php echo $order_details['id']; ?></span>
            </div>
            <div class="detail-row">
                <span><strong>Order Date:</strong></span>
                <span><?php echo date('M d, Y H:i', strtotime($order_details['created_at'])); ?></span>
            </div>
            <div class="detail-row">
                <span><strong>Status:</strong></span>
                <span style="text-transform: capitalize; color: #2c5aa0;"><?php echo $order_details['status']; ?></span>
            </div>
            <div class="detail-row">
                <span><strong>Total Amount:</strong></span>
                <span style="font-weight: 600; color: #2c5aa0;">$<?php echo number_format($order_details['total_amount'], 2); ?></span>
            </div>
            <div class="detail-row">
                <span><strong>Payment Method:</strong></span>
                <span style="text-transform: capitalize;"><?php echo str_replace('_', ' ', $order_details['payment_method']); ?></span>
            </div>
        </div>
        
        <div style="margin-top: 2rem;">
            <a href="orders.php" class="btn btn-primary">
                <i class="fas fa-list"></i> View All Orders
            </a>
            <a href="shop.php" class="btn btn-outline" style="margin-left: 1rem;">
                <i class="fas fa-shopping-bag"></i> Continue Shopping
            </a>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>

<?php
mysqli_close($connection);
?>



