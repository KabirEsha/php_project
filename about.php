<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - MediShop</title>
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
                <a href="shop.php" class="nav-link">Shop</a>
                <a href="about.php" class="nav-link active">About</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
            <div class="header-actions">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search medicines...">
                    <button id="searchBtn"><i class="fas fa-search"></i></button>
                </div>
                <a href="cart.php" class="cart-btn">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count">0</span>
                </a>
                <div class="auth-buttons">
                    <a href="login.php" class="btn btn-outline">Login</a>
                    <a href="register.php" class="btn btn-primary">Register</a>
                </div>
            </div>
        </div>
    </header>

    <div class="container" style="max-width: 800px; margin: 4rem auto; padding: 0 20px;">
        <div style="background: white; padding: 3rem; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h2 style="text-align: center; margin-bottom: 2rem; color: #2c5aa0;">About MediShop</h2>
            
            <div style="text-align: center; margin-bottom: 3rem;">
                <i class="fas fa-pills" style="font-size: 4rem; color: #2c5aa0; margin-bottom: 1rem;"></i>
                <h3>Your Trusted Online Medicine Store</h3>
                <p style="color: #666; font-size: 1.1rem;">Providing quality healthcare solutions with convenience and reliability</p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Our Mission</h3>
                <p>At MediShop, we are committed to making healthcare accessible to everyone. Our mission is to provide high-quality medicines and healthcare products at affordable prices, delivered right to your doorstep with the highest standards of safety and reliability.</p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Why Choose MediShop?</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                    <div style="text-align: center; padding: 1rem;">
                        <i class="fas fa-shield-alt" style="font-size: 2rem; color: #27ae60; margin-bottom: 1rem;"></i>
                        <h4>Authentic Medicines</h4>
                        <p style="color: #666;">All our medicines are sourced from licensed manufacturers and verified for authenticity.</p>
                    </div>
                    <div style="text-align: center; padding: 1rem;">
                        <i class="fas fa-truck" style="font-size: 2rem; color: #2c5aa0; margin-bottom: 1rem;"></i>
                        <h4>Fast Delivery</h4>
                        <p style="color: #666;">Quick and secure delivery to your doorstep within 24-48 hours.</p>
                    </div>
                    <div style="text-align: center; padding: 1rem;">
                        <i class="fas fa-dollar-sign" style="font-size: 2rem; color: #f39c12; margin-bottom: 1rem;"></i>
                        <h4>Best Prices</h4>
                        <p style="color: #666;">Competitive pricing with regular discounts and offers.</p>
                    </div>
                    <div style="text-align: center; padding: 1rem;">
                        <i class="fas fa-user-md" style="font-size: 2rem; color: #e74c3c; margin-bottom: 1rem;"></i>
                        <h4>Expert Support</h4>
                        <p style="color: #666;">Professional healthcare support and guidance from our team.</p>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Our Services</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 0.5rem;"><i class="fas fa-check" style="color: #27ae60; margin-right: 0.5rem;"></i> Wide range of prescription and over-the-counter medicines</li>
                    <li style="margin-bottom: 0.5rem;"><i class="fas fa-check" style="color: #27ae60; margin-right: 0.5rem;"></i> Health supplements and vitamins</li>
                    <li style="margin-bottom: 0.5rem;"><i class="fas fa-check" style="color: #27ae60; margin-right: 0.5rem;"></i> Medical devices and equipment</li>
                    <li style="margin-bottom: 0.5rem;"><i class="fas fa-check" style="color: #27ae60; margin-right: 0.5rem;"></i> Online prescription management</li>
                    <li style="margin-bottom: 0.5rem;"><i class="fas fa-check" style="color: #27ae60; margin-right: 0.5rem;"></i> 24/7 customer support</li>
                </ul>
            </div>

            <div style="text-align: center; margin-top: 3rem;">
                <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Get Started Today</h3>
                <p style="margin-bottom: 2rem;">Join thousands of satisfied customers who trust MediShop for their healthcare needs.</p>
                <a href="register.php" class="btn btn-primary btn-large">Create Account</a>
                <a href="shop.php" class="btn btn-outline btn-large" style="margin-left: 1rem;">Browse Medicines</a>
            </div>
        </div>
    </div>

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



