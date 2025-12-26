<?php
session_start();

// Check remember me token
if (isset($_COOKIE['remember_token']) && !isset($_SESSION['logged_in'])) {
    $connection_temp = mysqli_connect('localhost', 'root', ' ', 'medicine_shop');
    if ($connection_temp) {
        $token = mysqli_real_escape_string($connection_temp, $_COOKIE['remember_token']);
        $query = "SELECT id, username, email, full_name, role FROM users WHERE remember_token = '$token'";
        $result = mysqli_query($connection_temp, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['logged_in'] = true;
        }
        mysqli_close($connection_temp);
    }
}

// Create direct mysqli connection
$connection = mysqli_connect('localhost', 'root', '', 'medicine_shop');

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get medicines - Show 12 on homepage
$medicines_query = "SELECT m.*, c.name as category_name 
                    FROM medicines m 
                    LEFT JOIN categories c ON m.category_id = c.id 
                    ORDER BY m.created_at DESC
                    LIMIT 12";

$medicines_result = mysqli_query($connection, $medicines_query);
$medicines = [];
if ($medicines_result) {
    while ($row = mysqli_fetch_assoc($medicines_result)) {
        $medicines[] = $row;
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

// Get cart count
$cart_count = 0;
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    $user_id = (int)$_SESSION['user_id'];
    $cart_count_query = "SELECT SUM(quantity) as count FROM cart WHERE user_id = $user_id";
    $cart_count_result = mysqli_query($connection, $cart_count_query);
    if ($cart_count_result) {
        $cart_row = mysqli_fetch_assoc($cart_count_result);
        $cart_count = $cart_row['count'] ?? 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediShop - Your Online Medicine Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
                <a href="index.php" class="nav-link active">Home</a>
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
                    <span class="cart-count" id="cartCount"><?php echo $cart_count; ?></span>
                </a>
                <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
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
                <?php else: ?>
                    <div class="auth-buttons">
                        <a href="login.php" class="btn btn-outline">Login</a>
                        <a href="register.php" class="btn btn-primary">Register</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h2>Your Health, Our Priority</h2>
                <p>Find the medicines you need at affordable prices with fast delivery</p>
                <a href="shop.php" class="btn btn-primary btn-large">Shop Now</a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories">
        <div class="container">
            <h3>Shop by Category</h3>
            <div class="category-grid">
                <?php foreach ($categories as $category): ?>
                    <div class="category-card">
                        <i class="fas fa-pills"></i>
                        <h4><?php echo htmlspecialchars($category['name']); ?></h4>
                        <p><?php echo htmlspecialchars($category['description']); ?></p>
                        <a href="shop.php?category=<?php echo $category['id']; ?>" class="btn btn-outline">View Products</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products">
        <div class="container">
            <h3>Featured Medicines</h3>
            <div class="product-grid">
                <?php foreach ($medicines as $med): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?php echo $med['image_url'] ?: 'assets/images/medicine-placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($med['name']); ?>">
                            <?php if ($med['prescription_required']): ?>
                                <span class="prescription-badge">Prescription Required</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h4><?php echo htmlspecialchars($med['name']); ?></h4>
                            <p class="category"><?php echo htmlspecialchars($med['category_name']); ?></p>
                            <p class="description"><?php echo htmlspecialchars(substr($med['description'], 0, 100)) . '...'; ?></p>
                            <div class="price">$<?php echo number_format($med['price'], 2); ?></div>
                            <div class="stock">Stock: <?php echo $med['stock_quantity']; ?></div>
                            <button class="btn btn-primary add-to-cart" data-id="<?php echo $med['id']; ?>">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>MediShop</h4>
                    <p>Your trusted online medicine store for all your healthcare needs.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="shop.php">Shop</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <p><i class="fas fa-phone"></i> +8801602345678</p>
                    <p><i class="fas fa-envelope"></i> info@medishop.com</p>
                    <p><i class="fas fa-map-marker-alt"></i>  KUET main gate,KUET Road, Khulna, Bangladesh</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 MediShop. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>

<?php
mysqli_close($connection);
?>



