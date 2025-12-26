<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - MediShop</title>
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
                <a href="about.php" class="nav-link">About</a>
                <a href="contact.php" class="nav-link active">Contact</a>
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

    <div class="container" style="max-width: 1000px; margin: 2rem auto; padding: 0 20px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <!-- Contact Form -->
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <h2 style="margin-bottom: 1.5rem; color: #2c5aa0;">Send us a Message</h2>
                <form id="contactForm" data-validate>
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Information -->
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <h2 style="margin-bottom: 1.5rem; color: #2c5aa0;">Get in Touch</h2>
                
                <div style="margin-bottom: 2rem;">
                    <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Contact Information</h3>
                    <div style="margin-bottom: 1rem;">
                        <i class="fas fa-map-marker-alt" style="color: #2c5aa0; margin-right: 0.5rem;"></i>
                        <strong>Address:</strong><br>
                        <span style="color: #666; ">KUET main gate,KUET Road<br>Khulna, Bangladesh</span>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <i class="fas fa-phone" style="color: #2c5aa0; margin-right: 0.5rem;"></i>
                        <strong>Phone:</strong><br>
                        <span style="color: #666;">+8801602345678</span>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <i class="fas fa-envelope" style="color: #2c5aa0; margin-right: 0.5rem;"></i>
                        <strong>Email:</strong><br>
                        <span style="color: #666;">info@medishop.com</span>
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Business Hours</h3>
                    <div style="color: #666;">
                        <div style="margin-bottom: 0.5rem;"><strong>Monday - Friday:</strong> 9:00 AM - 8:00 PM</div>
                        <div style="margin-bottom: 0.5rem;"><strong>Saturday:</strong> 10:00 AM - 6:00 PM</div>
                        <div style="margin-bottom: 0.5rem;"><strong>Sunday:</strong> 12:00 PM - 5:00 PM</div>
                    </div>
                </div>

                <div>
                    <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Emergency Support</h3>
                    <p style="color: #666; margin-bottom: 1rem;">For urgent medical needs, please contact our 24/7 emergency line:</p>
                    <div style="background: #f8f9fa; padding: 1rem; border-radius: 5px; text-align: center;">
                        <i class="fas fa-phone" style="color: #e74c3c; font-size: 1.5rem; margin-bottom: 0.5rem;"></i><br>
                        <strong style="color: #e74c3c; font-size: 1.2rem;">+8801602444222</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h2 style="text-align: center; margin-bottom: 2rem; color: #2c5aa0;">Frequently Asked Questions</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                <div>
                    <h4 style="color: #2c5aa0; margin-bottom: 0.5rem;">How do I place an order?</h4>
                    <p style="color: #666;">Simply browse our medicine catalog, add items to your cart, and proceed to checkout. You'll need to create an account first.</p>
                </div>
                
                <div>
                    <h4 style="color: #2c5aa0; margin-bottom: 0.5rem;">Do you require a prescription?</h4>
                    <p style="color: #666;">Some medicines require a valid prescription. These are clearly marked on our website. We verify all prescriptions before processing orders.</p>
                </div>
                
                <div>
                    <h4 style="color: #2c5aa0; margin-bottom: 0.5rem;">What are your delivery times?</h4>
                    <p style="color: #666;">We offer same-day delivery for orders placed before 2 PM, and next-day delivery for all other orders within our service area.</p>
                </div>
                
                <div>
                    <h4 style="color: #2c5aa0; margin-bottom: 0.5rem;">Is my information secure?</h4>
                    <p style="color: #666;">Yes, we use industry-standard encryption to protect your personal and payment information. Your privacy is our priority.</p>
                </div>
                
                <div>
                    <h4 style="color: #2c5aa0; margin-bottom: 0.5rem;">Can I return medicines?</h4>
                    <p style="color: #666;">Due to health and safety regulations, we cannot accept returns on prescription medicines. Contact us for specific return policies.</p>
                </div>
                
                <div>
                    <h4 style="color: #2c5aa0; margin-bottom: 0.5rem;">Do you offer discounts?</h4>
                    <p style="color: #666;">Yes, we offer regular discounts, bulk purchase benefits, and loyalty rewards for our registered customers.</p>
                </div>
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
    <script>
        // Contact form handling
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            // Simple validation
            if (!data.name || !data.email || !data.subject || !data.message) {
                showAlert('Please fill in all required fields', 'error');
                return;
            }
            
            // Simulate form submission
            showAlert('Thank you for your message! We will get back to you soon.', 'success');
            this.reset();
        });
    </script>
</body>
</html>



