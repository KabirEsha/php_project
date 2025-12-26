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
// QUICK ADD CATEGORY FROM CODE
// Uncomment to add categories directly from here
// ============================================================


    // $name = mysqli_real_escape_string($connection, 'Painkillers');
    // $description = mysqli_real_escape_string($connection, 'Medicines for pain management and relief');
    
    // $insert_query = "INSERT INTO categories (name, description) ";
    // $insert_query .= "VALUES ('$name', '$description')";
    
    // $insert = mysqli_query($connection, $insert_query);
    
    // if (!$insert) {
    //     die("Not inserted: " . mysqli_error($connection));
    // } else {
    //     echo "<script>alert('Category added successfully!');</script>";
    // }


// ============================================================
// QUICK DELETE CATEGORY FROM CODE
// Uncomment to delete a specific category by hardcoded id
// ============================================================

    // $categoryIdToDelete = 2; // <-- set the id you want to delete
    // $categoryIdToDelete = (int) $categoryIdToDelete;
    // $delete_query = "DELETE FROM categories WHERE id = $categoryIdToDelete";
    // $delete_result = mysqli_query($connection, $delete_query);
    
    // if (!$delete_result) {
    //     die("Failed to delete category: " . mysqli_error($connection));
    // } else {
    //     echo "<script>alert('Category deleted successfully!');</script>";
    //     $action = 'list';
    // }





$action = $_GET['action'] ?? 'list';
$category_id = $_GET['id'] ?? '';

$error = '';
$success = '';

// Handle delete action (GET request)
if ($action === 'delete' && $category_id) {
    $category_id = mysqli_real_escape_string($connection, $category_id);
    $delete_query = "DELETE FROM categories WHERE id = $category_id";
    $delete_result = mysqli_query($connection, $delete_query);
    
    if ($delete_result) {
        $success = 'Category deleted successfully';
    } else {
        $error = 'Failed to delete category: ' . mysqli_error($connection);
    }
    $action = 'list';
}

// Handle form submissions (POST requests)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add' || $action === 'edit') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        
        if (empty($name)) {
            $error = 'Category name is required';
        } else {
            $name = mysqli_real_escape_string($connection, $name);
            $description = mysqli_real_escape_string($connection, $description);
            
            if ($action === 'add') {
                $insert_query = "INSERT INTO categories (name, description) VALUES ('$name', '$description')";
                $insert_result = mysqli_query($connection, $insert_query);
                
                if ($insert_result) {
                    $success = 'Category added successfully';
                } else {
                    $error = 'Database error: ' . mysqli_error($connection);
                }
            } else {
                $category_id = mysqli_real_escape_string($connection, $category_id);
                $update_query = "UPDATE categories SET name = '$name', description = '$description' WHERE id = $category_id";
                $update_result = mysqli_query($connection, $update_query);
                
                if ($update_result) {
                    $success = 'Category updated successfully';
                } else {
                    $error = 'Database error: ' . mysqli_error($connection);
                }
            }
            $action = 'list';
        }
    }
}

// Get categories for listing
if ($action === 'list') {
    $query = "SELECT * FROM categories ORDER BY name";
    $result = mysqli_query($connection, $query);
    
    $categories = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row;
        }
    }
}

// Get category for editing
if ($action === 'edit' && $category_id) {
    $category_id_escaped = mysqli_real_escape_string($connection, $category_id);
    $query = "SELECT * FROM categories WHERE id = $category_id_escaped";
    $result = mysqli_query($connection, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $category_data = mysqli_fetch_assoc($result);
    } else {
        $error = 'Category not found';
        $action = 'list';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - MediShop Admin</title>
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
        .categories-table {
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
                <a href="medicines.php" class="nav-link">Medicines</a>
                <a href="orders.php" class="nav-link">Orders</a>
                <a href="categories.php" class="nav-link active">Categories</a>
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
            <h2>Manage Categories</h2>
            <p>Add, edit, or remove medicine categories</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="admin-nav">
            <a href="categories.php">
                <i class="fas fa-list"></i> All Categories
            </a>
            <a href="categories.php?action=add">
                <i class="fas fa-plus"></i> Add Category
            </a>
            <a href="medicines.php">
                <i class="fas fa-pills"></i> Manage Medicines
            </a>
        </div>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="form-container">
                <h3><?php echo $action === 'add' ? 'Add New Category' : 'Edit Category'; ?></h3>
                <form method="POST" data-validate>
                    <div class="form-group">
                        <label for="name">Category Name *</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo htmlspecialchars($category_data['name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars($category_data['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Add Category' : 'Update Category'; ?>
                    </button>
                    <a href="categories.php" class="btn btn-outline">Cancel</a>
                </form>
            </div>
        <?php else: ?>
            <div class="categories-table">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 2rem;">No categories found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($category['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($category['description'] ?? 'No description'); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($category['created_at'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="categories.php?action=edit&id=<?php echo $category['id']; ?>" 
                                               class="btn btn-outline btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="categories.php?action=delete&id=<?php echo $category['id']; ?>" 
                                               class="btn btn-outline btn-sm" 
                                               onclick="return confirm('Are you sure you want to delete this category?')"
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
// Close the connection
mysqli_close($connection);
?>
