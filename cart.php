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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - MediShop</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .cart-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 20px;
        }
        .cart-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .cart-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }
        .cart-items {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .cart-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }
        .cart-item:last-child {
            border-bottom: none;
        }
        .item-image {
            width: 80px;
            height: 80px;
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
        .item-price {
            color: #2c5aa0;
            font-weight: 600;
        }
        .item-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 3px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .quantity-input {
            width: 50px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 3px;
            padding: 0.25rem;
        }
        .remove-btn {
            color: #e74c3c;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.5rem;
        }
        .cart-summary {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            height: fit-content;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
        }
        .summary-total {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c5aa0;
            border-top: 1px solid #eee;
            padding-top: 1rem;
        }
        .empty-cart {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .empty-cart i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 1rem;
        }
        @media (max-width: 768px) {
            .cart-content {
                grid-template-columns: 1fr;
            }
            .cart-item {
                flex-direction: column;
                align-items: flex-start;
            }
            .item-image {
                margin-bottom: 1rem;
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
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search medicines...">
                    <button id="searchBtn"><i class="fas fa-search"></i></button>
                </div>
                <a href="cart.php" class="cart-btn">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" id="cartCount"><?php echo count($cart_items); ?></span>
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

    <div class="cart-container">
        <div class="cart-header">
            <h2><i class="fas fa-shopping-cart"></i> Shopping Cart</h2>
            <p>Review your items before checkout</p>
        </div>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Your cart is empty</h3>
                <p>Add some medicines to get started</p>
                <a href="shop.php" class="btn btn-primary">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-content">
                <div class="cart-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item">
                            <img src="<?php echo $item['image_url'] ?: 'assets/images/medicine-placeholder.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($item['name']); ?>" class="item-image">
                            <div class="item-details">
                                <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                <div class="item-price">$<?php echo number_format($item['price'], 2); ?></div>
                                <?php if ($item['prescription_required']): ?>
                                    <small style="color: #e74c3c;">Prescription Required</small>
                                <?php endif; ?>
                            </div>
                            <div class="item-controls">
                                <div class="quantity-controls">
                                    <button class="quantity-btn" onclick="updateQuantity(<?php echo $item['medicine_id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                    <input type="number" class="quantity-input" value="<?php echo $item['quantity']; ?>" 
                                           onchange="updateQuantity(<?php echo $item['medicine_id']; ?>, this.value)">
                                    <button class="quantity-btn" onclick="updateQuantity(<?php echo $item['medicine_id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                </div>
                                <button class="remove-btn" onclick="removeItem(<?php echo $item['medicine_id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>$<?php echo number_format($cart_total, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span>Free</span>
                    </div>
                    <div class="summary-row">
                        <span>Tax:</span>
                        <span>$0.00</span>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Total:</span>
                        <span>$<?php echo number_format($cart_total, 2); ?></span>
                    </div>
                    <a href="checkout.php" class="btn btn-primary btn-large" style="width: 100%; margin-top: 1rem;">
                        <i class="fas fa-credit-card"></i> Proceed to Checkout
                    </a>
                    <a href="shop.php" class="btn btn-outline" style="width: 100%; margin-top: 0.5rem;">
                        Continue Shopping
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="assets/js/script.js"></script>
    <script>
        function updateQuantity(medicineId, quantity) {
            if (quantity < 0) quantity = 0;
            updateCartQuantity(medicineId, quantity);
        }

        function removeItem(medicineId) {
            if (confirm('Are you sure you want to remove this item from your cart?')) {
                removeFromCart(medicineId);
            }
        }
    </script>
</body>
</html>

<?php
mysqli_close($connection);
?>



