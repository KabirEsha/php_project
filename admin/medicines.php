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

// ============================================================
// QUICK ADD MEDICINE FROM CODE
// Uncomment the block below to add a medicine directly
// ============================================================


    // $name = mysqli_real_escape_string($connection, 'Etorix 90mg');
    // $description = mysqli_real_escape_string($connection, 'Pain reliever and fever reducer');
    // $price = 12.99;
    // $stock_quantity = 100;
    // $category_id = 3;  // Make sure this category exists
    // $manufacturer = mysqli_real_escape_string($connection, 'Square Pharmaceuticals');
    // $expiry_date = '2026-12-31';
    // $prescription_required = 0;  // 0 = false, 1 = true
    // $image_url = 'https://via.placeholder.com/300x300?text=Aspirin';
    
    // $insert_query = "INSERT INTO medicines (name, description, price, stock_quantity, category_id, manufacturer, expiry_date, prescription_required, image_url) ";
    // $insert_query .= "VALUES ('$name', '$description', '$price', $stock_quantity, $category_id, '$manufacturer', '$expiry_date', $prescription_required, '$image_url')";
    
    // $insert = mysqli_query($connection, $insert_query);
    
    // if (!$insert) {
    //     die("Not inserted: " . mysqli_error($connection));
    // } else {
    //     echo "<script>alert('Medicine added successfully!');</script>";
    // }

    

    // $delete_query = "DELETE FROM medicines WHERE id = 1";
    // $delete_result = mysqli_query($connection, $delete_query);
    
    // if ($delete_result) {
    //     $success = 'Medicine deleted successfully';
    // } else {
    //     $error = 'Failed to delete medicine: ' . mysqli_error($connection);
    // }
    // $action = 'list';


// ============================================================
// ============================================================

$action = $_GET['action'] ?? 'list';
$medicine_id = $_GET['id'] ?? '';

$error = '';
$success = '';

// Get categories for dropdown
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($connection, $categories_query);
$categories = [];
if ($categories_result) {
    while ($row = mysqli_fetch_assoc($categories_result)) {
        $categories[] = $row;
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add' || $action === 'edit') {
        $name = mysqli_real_escape_string($connection, trim($_POST['name'] ?? ''));
        $description = mysqli_real_escape_string($connection, trim($_POST['description'] ?? ''));
        $price = mysqli_real_escape_string($connection, $_POST['price'] ?? 0);
        $stock_quantity = (int)($_POST['stock_quantity'] ?? 0);
        $category_id = (int)($_POST['category_id'] ?? 0);
        $manufacturer = mysqli_real_escape_string($connection, trim($_POST['manufacturer'] ?? ''));
        $expiry_date = mysqli_real_escape_string($connection, $_POST['expiry_date'] ?? '');
        $prescription_required = isset($_POST['prescription_required']) ? 1 : 0;
        $image_url = mysqli_real_escape_string($connection, trim($_POST['image_url'] ?? ''));
        
        if (empty($name) || empty($description) || $price <= 0) {
            $error = 'Please fill in all required fields with valid values';
        } else {
            if ($action === 'add') {
                // Direct INSERT query
                $insert_query = "INSERT INTO medicines (name, description, price, stock_quantity, category_id, manufacturer, expiry_date, prescription_required, image_url) ";
                $insert_query .= "VALUES ('$name', '$description', '$price', $stock_quantity, $category_id, '$manufacturer', '$expiry_date', $prescription_required, ";
                $insert_query .= empty($image_url) ? "NULL)" : "'$image_url')";
                
                $insert_result = mysqli_query($connection, $insert_query);
                
                if ($insert_result) {
                    $success = 'Medicine added successfully';
                    $action = 'list';
                } else {
                    $error = 'Failed to add medicine: ' . mysqli_error($connection);
                }
            } else {
                // Direct UPDATE query
                $update_query = "UPDATE medicines SET ";
                $update_query .= "name = '$name', ";
                $update_query .= "description = '$description', ";
                $update_query .= "price = '$price', ";
                $update_query .= "stock_quantity = $stock_quantity, ";
                $update_query .= "category_id = $category_id, ";
                $update_query .= "manufacturer = '$manufacturer', ";
                $update_query .= "expiry_date = '$expiry_date', ";
                $update_query .= "prescription_required = $prescription_required, ";
                $update_query .= empty($image_url) ? "image_url = NULL, " : "image_url = '$image_url', ";
                $update_query .= "updated_at = CURRENT_TIMESTAMP ";
                $update_query .= "WHERE id = $medicine_id";
                
                $update_result = mysqli_query($connection, $update_query);
                
                if ($update_result) {
                    $success = 'Medicine updated successfully';
                    $action = 'list';
                } else {
                    $error = 'Failed to update medicine: ' . mysqli_error($connection);
                }
            }
        }
    }
}

if ($action === 'delete') {
    // Direct DELETE query
    $delete_query = "DELETE FROM medicines WHERE id = $medicine_id";
    $delete_result = mysqli_query($connection, $delete_query);
    
    if ($delete_result) {
        $success = 'Medicine deleted successfully';
    } else {
        $error = 'Failed to delete medicine: ' . mysqli_error($connection);
    }
    $action = 'list';
}

// Get medicines for listing - Direct SELECT query
if ($action === 'list') {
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
}

// Get medicine for editing - Direct SELECT query
if ($action === 'edit' && $medicine_id) {
    $edit_query = "SELECT m.*, c.name as category_name 
                   FROM medicines m 
                   LEFT JOIN categories c ON m.category_id = c.id 
                   WHERE m.id = $medicine_id";
    
    $edit_result = mysqli_query($connection, $edit_query);
    
    if ($edit_result && mysqli_num_rows($edit_result) > 0) {
        $medicine_data = mysqli_fetch_assoc($edit_result);
    } else {
        $error = 'Medicine not found';
        $action = 'list';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Medicines - MediShop Admin</title>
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
        .medicines-table {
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
        .prescription-badge {
            background: #e74c3c;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            font-size: 0.8rem;
        }
        .stock-low {
            color: #e74c3c;
            font-weight: 600;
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
                <a href="medicines.php" class="nav-link active">Medicines</a>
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
            <h2>Manage Medicines</h2>
            <p>Add, edit, or remove medicines from your inventory</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="admin-nav">
            <a href="medicines.php">
                <i class="fas fa-list"></i> All Medicines
            </a>
            <a href="medicines.php?action=add">
                <i class="fas fa-plus"></i> Add Medicine
            </a>
            <a href="categories.php">
                <i class="fas fa-tags"></i> Manage Categories
            </a>
        </div>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="form-container">
                <h3><?php echo $action === 'add' ? 'Add New Medicine' : 'Edit Medicine'; ?></h3>
                <form method="POST" data-validate>
                    <div class="form-group">
                        <label for="name">Medicine Name *</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo htmlspecialchars($medicine_data['name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" rows="3" required><?php echo htmlspecialchars($medicine_data['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Price *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required 
                               value="<?php echo $medicine_data['price'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="stock_quantity">Stock Quantity *</label>
                        <input type="number" id="stock_quantity" name="stock_quantity" min="0" required 
                               value="<?php echo $medicine_data['stock_quantity'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select id="category_id" name="category_id">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo ($medicine_data['category_id'] ?? '') == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="manufacturer">Manufacturer</label>
                        <input type="text" id="manufacturer" name="manufacturer" 
                               value="<?php echo htmlspecialchars($medicine_data['manufacturer'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date</label>
                        <input type="date" id="expiry_date" name="expiry_date" 
                               value="<?php echo $medicine_data['expiry_date'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="image_url">Image URL</label>
                        <input type="url" id="image_url" name="image_url" 
                               value="<?php echo htmlspecialchars($medicine_data['image_url'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="prescription_required" 
                                   <?php echo ($medicine_data['prescription_required'] ?? false) ? 'checked' : ''; ?>>
                            Prescription Required
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Add Medicine' : 'Update Medicine'; ?>
                    </button>
                    <a href="medicines.php" class="btn btn-outline">Cancel</a>
                </form>
            </div>
        <?php else: ?>
            <div class="medicines-table">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Manufacturer</th>
                            <th>Prescription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($medicines)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 2rem;">No medicines found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($medicines as $med): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($med['name']); ?></strong>
                                        <br><small style="color: #666;"><?php echo htmlspecialchars(substr($med['description'], 0, 50)) . '...'; ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($med['category_name'] ?? 'N/A'); ?></td>
                                    <td>$<?php echo number_format($med['price'], 2); ?></td>
                                    <td class="<?php echo $med['stock_quantity'] < 10 ? 'stock-low' : ''; ?>">
                                        <?php echo $med['stock_quantity']; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($med['manufacturer'] ?? 'N/A'); ?></td>
                                    <td>
                                        <?php if ($med['prescription_required']): ?>
                                            <span class="prescription-badge">Required</span>
                                        <?php else: ?>
                                            <span style="color: #27ae60;">Not Required</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="medicines.php?action=edit&id=<?php echo $med['id']; ?>" 
                                               class="btn btn-outline btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="medicines.php?action=delete&id=<?php echo $med['id']; ?>" 
                                               class="btn btn-outline btn-sm" 
                                               onclick="return confirm('Are you sure you want to delete this medicine?')"
                                               style="color: #e74c3c;">
                                                <i class="fas fa-trash"></i> Delete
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
// Close the connection at the end
mysqli_close($connection);
?>
