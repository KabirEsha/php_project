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
$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get user data
$user_id_escaped = mysqli_real_escape_string($connection, $user_id);
$query = "SELECT * FROM users WHERE id = $user_id_escaped";
$result = mysqli_query($connection, $query);

if (!$result) {
    die("Database error: " . mysqli_error($connection));
}

$user = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($full_name) || empty($email)) {
        $error = 'Name and email are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        // Check if email is already taken by another user
        $email_escaped = mysqli_real_escape_string($connection, $email);
        $user_id_escaped = mysqli_real_escape_string($connection, $user_id);
        
        $check_query = "SELECT id FROM users WHERE email = '$email_escaped' AND id != $user_id_escaped";
        $check_result = mysqli_query($connection, $check_query);
        
        if (!$check_result) {
            $error = 'Database error: ' . mysqli_error($connection);
        } elseif (mysqli_num_rows($check_result) > 0) {
            $error = 'Email is already taken by another user';
        } else {
            // Update basic info
            $full_name_escaped = mysqli_real_escape_string($connection, $full_name);
            $phone_escaped = mysqli_real_escape_string($connection, $phone);
            $address_escaped = mysqli_real_escape_string($connection, $address);
            
            $update_query = "UPDATE users SET full_name = '$full_name_escaped', email = '$email_escaped', phone = '$phone_escaped', address = '$address_escaped' WHERE id = $user_id_escaped";
            $update_result = mysqli_query($connection, $update_query);
            
            if (!$update_result) {
                $error = 'Database error: ' . mysqli_error($connection);
            } else {
                // Update password if provided
                if (!empty($new_password)) {
                    if (empty($current_password)) {
                        $error = 'Current password is required to change password';
                    } elseif (!password_verify($current_password, $user['password'])) {
                        $error = 'Current password is incorrect';
                    } elseif ($new_password !== $confirm_password) {
                        $error = 'New passwords do not match';
                    } elseif (strlen($new_password) < 6) {
                        $error = 'New password must be at least 6 characters long';
                    } else {
                        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                        $password_query = "UPDATE users SET password = '$hashed_password' WHERE id = $user_id_escaped";
                        $password_result = mysqli_query($connection, $password_query);
                        
                        if (!$password_result) {
                            $error = 'Database error: ' . mysqli_error($connection);
                        } else {
                            $success = 'Profile updated successfully';
                        }
                    }
                } else {
                    $success = 'Profile updated successfully';
                }
                
                // Update session data
                $_SESSION['full_name'] = $full_name;
                $_SESSION['email'] = $email;
                
                // Refresh user data
                $refresh_query = "SELECT * FROM users WHERE id = $user_id_escaped";
                $refresh_result = mysqli_query($connection, $refresh_query);
                if ($refresh_result) {
                    $user = mysqli_fetch_assoc($refresh_result);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - MediShop</title>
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
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
            <div class="header-actions">
                <a href="cart.php" class="cart-btn">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count">0</span>
                </a>
                <div class="user-menu">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="dropdown">
                        <a href="profile.php" class="active">Profile</a>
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

    <div class="container">
        <div class="form-container">
            <h2><i class="fas fa-user"></i> My Profile</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" data-validate>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                    <small style="color: #666;">Username cannot be changed</small>
                </div>
                
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" required 
                           value="<?php echo htmlspecialchars($user['full_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo htmlspecialchars($user['email']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" 
                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                </div>
                
                <h3 style="margin: 2rem 0 1rem 0; color: #2c5aa0;">Change Password</h3>
                <p style="color: #666; margin-bottom: 1rem;">Leave password fields empty to keep current password</p>
                
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password">
                </div>
                
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password">
                </div>
                
                <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">
                    <i class="fas fa-save"></i> Update Profile
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 1rem;">
                <a href="index.php">← Back to Home</a>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>

<?php
mysqli_close($connection);
?>
