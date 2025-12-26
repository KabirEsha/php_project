<?php
session_start();

// Check remember me token
if (isset($_COOKIE['remember_token']) && !isset($_SESSION['logged_in'])) {
    $connection_temp = mysqli_connect('localhost', 'root', 'Mahi@1234', 'medicine_shop');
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

// Get search and filter parameters
$search = mysqli_real_escape_string($connection, $_GET['search'] ?? '');
$category_id = (int)($_GET['category'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;

// Get medicines based on search/filter
$medicines = [];
if (!empty($search)) {
    $medicines_query = "SELECT m.*, c.name as category_name 
                        FROM medicines m 
                        LEFT JOIN categories c ON m.category_id = c.id 
                        WHERE m.name LIKE '%$search%' OR m.description LIKE '%$search%'";
    
    if ($category_id > 0) {
        $medicines_query .= " AND m.category_id = $category_id";
    }
    
    $medicines_query .= " ORDER BY m.created_at DESC";
} elseif ($category_id > 0) {
    $medicines_query = "SELECT m.*, c.name as category_name 
                        FROM medicines m 
                        LEFT JOIN categories c ON m.category_id = c.id 
                        WHERE m.category_id = $category_id 
                        ORDER BY m.created_at DESC
                        LIMIT $limit OFFSET $offset";
} else {
    $medicines_query = "SELECT m.*, c.name as category_name 
                        FROM medicines m 
                        LEFT JOIN categories c ON m.category_id = c.id 
                        ORDER BY m.created_at DESC
                        LIMIT $limit OFFSET $offset";
}

$medicines_result = mysqli_query($connection, $medicines_query);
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
    <title>Shop - MediShop</title>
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
                <a href="index.php" class="nav-link">Home</a>
                <a href="shop.php" class="nav-link active">Shop</a>
                <a href="about.php" class="nav-link">About</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
            <div class="header-actions">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search medicines..." value="<?php echo htmlspecialchars($search); ?>">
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

    <!-- Shop Section -->
    <section class="shop-section">
        <div class="container">
            <div class="shop-header">
                <h2>Our Medicine Collection</h2>
                <p>Find the medicines you need for your health and wellness</p>
            </div>
            
            <div class="shop-content">
                <!-- Filters -->
                <div class="filters">
                    <h3>Filter by Category</h3>
                    <div class="category-filters">
                        <a href="shop.php<?php echo !empty($search) ? '?search=' . urlencode($search) : ''; ?>" 
                           class="filter-btn <?php echo empty($category_id) ? 'active' : ''; ?>">All</a>
                        <?php foreach ($categories as $category): ?>
                            <a href="shop.php?category=<?php echo $category['id']; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                               class="filter-btn <?php echo $category_id == $category['id'] ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <?php if (!empty($category_id)): ?>
                        <?php 
                        $selected_category = null;
                        foreach ($categories as $cat) {
                            if ($cat['id'] == $category_id) {
                                $selected_category = $cat;
                                break;
                            }
                        }
                        ?>
                        <?php if ($selected_category): ?>
                            <div class="active-filter">
                                <span>Filtering by: <strong><?php echo htmlspecialchars($selected_category['name']); ?></strong></span>
                                <a href="shop.php<?php echo !empty($search) ? '?search=' . urlencode($search) : ''; ?>" class="clear-filter">
                                    <i class="fas fa-times"></i> Clear Filter
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Products -->
                <div class="products-section">
                    <?php if (!empty($search)): ?>
                        <div class="search-results">
                            <h3>Search Results for "<?php echo htmlspecialchars($search); ?>"</h3>
                            <p><?php echo count($medicines); ?> medicine(s) found</p>
                        </div>
                    <?php endif; ?>
                    
                    <div class="product-grid">
                        <?php if (empty($medicines)): ?>
                            <div class="no-products">
                                <i class="fas fa-search"></i>
                                <h3>No medicines found</h3>
                                <p>Try adjusting your search or filter criteria</p>
                                <a href="shop.php" class="btn btn-primary">View All Medicines</a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($medicines as $med): ?>
                                <div class="product-card">
                                    <div class="product-image">
                                        <?php 
                                        $image_url = $med['image_url'];
                                        // For external URLs (CDN), we can't use file_exists(), so just use the URL
                                        // For local files, check if they exist
                                        if (empty($image_url)) {
                                            $image_url = 'assets/images/medicine-placeholder.jpg';
                                        } elseif (!filter_var($image_url, FILTER_VALIDATE_URL) && !file_exists($image_url)) {
                                            $image_url = 'assets/images/medicine-placeholder.jpg';
                                        }
                                        ?>
                                        <img src="<?php echo $image_url; ?>" 
                                             alt="<?php echo htmlspecialchars($med['name']); ?>"
                                             onerror="this.src='assets/images/medicine-placeholder.jpg'"
                                             loading="lazy">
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
                                        <?php if ($med['stock_quantity'] > 0): ?>
                                            <button class="btn btn-primary add-to-cart" data-id="<?php echo $med['id']; ?>">
                                                <i class="fas fa-cart-plus"></i> Add to Cart    
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-outline" disabled>Out of Stock</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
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
                    <p><i class="fas fa-map-marker-alt"></i> KUET main gate,KUET Road, Khulna, Bangladesh</p>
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



