<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Create direct mysqli connection
$connection = mysqli_connect('localhost', 'root', '', 'medicine_shop');

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

$user_id = (int)$_SESSION['user_id'];

// Get cart items
$cart_query = "SELECT c.*, m.name, m.price, m.stock_quantity, m.image_url, m.prescription_required
               FROM cart c 
               JOIN medicines m ON c.medicine_id = m.id 
               WHERE c.user_id = $user_id 
               ORDER BY c.created_at DESC";

$cart_result = mysqli_query($connection, $cart_query);

$cart_items = [];
if ($cart_result) {
    while ($row = mysqli_fetch_assoc($cart_result)) {
        $cart_items[] = $row;
    }
}

// Get cart total
$total_query = "SELECT SUM(c.quantity * m.price) as total
                FROM cart c 
                JOIN medicines m ON c.medicine_id = m.id 
                WHERE c.user_id = $user_id";

$total_result = mysqli_query($connection, $total_query);
$cart_total = 0;
if ($total_result) {
    $total_row = mysqli_fetch_assoc($total_result);
    $cart_total = $total_row['total'] ?? 0;
}

// Redirect if cart is empty
if (empty($cart_items)) {
    mysqli_close($connection);
    header('Location: cart.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = mysqli_real_escape_string($connection, trim($_POST['shipping_address'] ?? ''));
    $payment_method = mysqli_real_escape_string($connection, $_POST['payment_method'] ?? '');
    
    if (empty($shipping_address) || empty($payment_method)) {
        $error = 'Please fill in all required fields';
    } else {
        // Start transaction
        mysqli_begin_transaction($connection);
        
        try {
            // Calculate total
            $total = 0;
            foreach ($cart_items as $item) {
                $total += $item['quantity'] * $item['price'];
            }
            
            // Create order
            $insert_order_query = "INSERT INTO orders (user_id, total_amount, shipping_address, payment_method) ";
            $insert_order_query .= "VALUES ($user_id, $total, '$shipping_address', '$payment_method')";
            
            $order_result = mysqli_query($connection, $insert_order_query);
            
            if (!$order_result) {
                throw new Exception('Failed to create order: ' . mysqli_error($connection));
            }
            
            $order_id = mysqli_insert_id($connection);
            
            // Create order items and update stock
            foreach ($cart_items as $item) {
                $medicine_id = $item['medicine_id'];
                $quantity = $item['quantity'];
                $price = $item['price'];
                
                // Add order item
                $order_item_query = "INSERT INTO order_items (order_id, medicine_id, quantity, price) ";
                $order_item_query .= "VALUES ($order_id, $medicine_id, $quantity, $price)";
                
                $order_item_result = mysqli_query($connection, $order_item_query);
                
                if (!$order_item_result) {
                    throw new Exception('Failed to create order item: ' . mysqli_error($connection));
                }
                
                // Update stock
                $stock_update_query = "UPDATE medicines SET stock_quantity = stock_quantity - $quantity WHERE id = $medicine_id AND stock_quantity >= $quantity";
                $stock_result = mysqli_query($connection, $stock_update_query);
                
                if (!$stock_result || mysqli_affected_rows($connection) == 0) {
                    throw new Exception("Failed to update stock for " . $item['name']);
                }
            }
            
            // Clear cart
            $clear_cart_query = "DELETE FROM cart WHERE user_id = $user_id";
            mysqli_query($connection, $clear_cart_query);
            
            // Commit transaction
            mysqli_commit($connection);
            
            mysqli_close($connection);
            header('Location: order_success.php?order_id=' . $order_id);
            exit;
            
        } catch (Exception $e) {
            // Rollback transaction
            mysqli_rollback($connection);
            $error = 'Order failed: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - MediShop</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .checkout-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 20px;
        }
        .checkout-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }
        .checkout-form {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .order-summary {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            height: fit-content;
        }
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }
        .order-item:last-child {
            border-bottom: none;
        }
        @media (max-width: 768px) {
            .checkout-content {
                grid-template-columns: 1fr;
            }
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
                <a href="cart.php" class="cart-btn">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count"><?php echo count($cart_items); ?></span>
                </a>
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

    <div class="checkout-container">
        <div class="checkout-header">
            <h2><i class="fas fa-credit-card"></i> Checkout</h2>
            <p>Complete your order</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="checkout-content">
            <div class="checkout-form">
                <h3>Shipping Information</h3>
                <form method="POST" data-validate>
                    <div class="form-group">
                        <label for="shipping_address">Shipping Address *</label>
                        <textarea id="shipping_address" name="shipping_address" rows="4" required 
                                  placeholder="Enter your complete shipping address"><?php echo htmlspecialchars($_POST['shipping_address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_method">Payment Method *</label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="">Select Payment Method</option>
                            <option value="cash_on_delivery" <?php echo ($_POST['payment_method'] ?? '') === 'cash_on_delivery' ? 'selected' : ''; ?>>Cash on Delivery</option>
                            <option value="credit_card" <?php echo ($_POST['payment_method'] ?? '') === 'credit_card' ? 'selected' : ''; ?>>Credit Card</option>
                            <option value="debit_card" <?php echo ($_POST['payment_method'] ?? '') === 'debit_card' ? 'selected' : ''; ?>>Debit Card</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">
                        <i class="fas fa-check"></i> Place Order
                    </button>
                </form>
            </div>

            <div class="order-summary">
                <h3>Order Summary</h3>
                <?php foreach ($cart_items as $item): ?>
                    <div class="order-item">
                        <div>
                            <div style="font-weight: 600;"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div style="color: #666; font-size: 0.9rem;">Qty: <?php echo $item['quantity']; ?></div>
                        </div>
                        <div style="font-weight: 600;">$<?php echo number_format($item['quantity'] * $item['price'], 2); ?></div>
                    </div>
                <?php endforeach; ?>
                
                <div class="order-item" style="border-top: 2px solid #eee; margin-top: 1rem; padding-top: 1rem;">
                    <div style="font-weight: 600; font-size: 1.1rem;">Total:</div>
                    <div style="font-weight: 600; font-size: 1.1rem; color: #2c5aa0;">$<?php echo number_format($cart_total, 2); ?></div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>

<?php
mysqli_close($connection);
?>



