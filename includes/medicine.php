<?php
require_once __DIR__ . '/../config/database.php';

class Medicine {
    private $connection;
    
    public function __construct() {
        $this->connection = getConnection();
    }
    
    // Get database connection (for debugging)
    public function getConnection() {
        return $this->connection;
    }
    
    // Set database connection (for transaction consistency)
    public function setConnection($connection) {
        $this->connection = $connection;
    }
    
    // Get all medicines with optional limit and offset
    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT m.*, c.name as category_name 
                FROM medicines m 
                LEFT JOIN categories c ON m.category_id = c.id 
                ORDER BY m.created_at DESC";
        
        if ($limit) {
            $limit = (int)$limit;
            $offset = (int)$offset;
            $sql .= " LIMIT $limit OFFSET $offset";
        }
        
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error getting medicines: " . mysqli_error($this->connection));
            return [];
        }
        
        $medicines = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $medicines[] = $row;
        }
        
        return $medicines;
    }
    
    // Get medicine by ID
    public function getById($id) {
        $id = mysqli_real_escape_string($this->connection, $id);
        
        $sql = "SELECT m.*, c.name as category_name 
                FROM medicines m 
                LEFT JOIN categories c ON m.category_id = c.id 
                WHERE m.id = $id";
        
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error getting medicine by ID: " . mysqli_error($this->connection));
            return false;
        }
        
        return mysqli_fetch_assoc($result);
    }
    
    // Search medicines
    public function search($search_term, $category_id = null) {
        $search_term = mysqli_real_escape_string($this->connection, $search_term);
        
        $sql = "SELECT m.*, c.name as category_name 
                FROM medicines m 
                LEFT JOIN categories c ON m.category_id = c.id 
                WHERE m.name LIKE '%$search_term%' OR m.description LIKE '%$search_term%'";
        
        if ($category_id) {
            $category_id = mysqli_real_escape_string($this->connection, $category_id);
            $sql .= " AND m.category_id = $category_id";
        }
        
        $sql .= " ORDER BY m.created_at DESC";
        
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error searching medicines: " . mysqli_error($this->connection));
            return [];
        }
        
        $medicines = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $medicines[] = $row;
        }
        
        return $medicines;
    }
    
    // Get medicines by category
    public function getByCategory($category_id, $limit = null, $offset = 0) {
        $category_id = mysqli_real_escape_string($this->connection, $category_id);
        
        $sql = "SELECT m.*, c.name as category_name 
                FROM medicines m 
                LEFT JOIN categories c ON m.category_id = c.id 
                WHERE m.category_id = $category_id 
                ORDER BY m.created_at DESC";
        
        if ($limit) {
            $limit = (int)$limit;
            $offset = (int)$offset;
            $sql .= " LIMIT $limit OFFSET $offset";
        }
        
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error getting medicines by category: " . mysqli_error($this->connection));
            return [];
        }
        
        $medicines = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $medicines[] = $row;
        }
        
        return $medicines;
    }
    
    // Create new medicine
    public function create($name, $description, $price, $stock_quantity, $category_id, $manufacturer, $expiry_date, $prescription_required, $image_url = null) {
        $name = mysqli_real_escape_string($this->connection, $name);
        $description = mysqli_real_escape_string($this->connection, $description);
        $price = mysqli_real_escape_string($this->connection, $price);
        $stock_quantity = (int)$stock_quantity;
        $category_id = (int)$category_id;
        $manufacturer = mysqli_real_escape_string($this->connection, $manufacturer);
        $expiry_date = mysqli_real_escape_string($this->connection, $expiry_date);
        $prescription_required = $prescription_required ? 1 : 0;
        $image_url = $image_url ? "'" . mysqli_real_escape_string($this->connection, $image_url) . "'" : "NULL";
        
        $sql = "INSERT INTO medicines (name, description, price, stock_quantity, category_id, manufacturer, expiry_date, prescription_required, image_url) 
                VALUES ('$name', '$description', '$price', $stock_quantity, $category_id, '$manufacturer', '$expiry_date', $prescription_required, $image_url)";
        
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error creating medicine: " . mysqli_error($this->connection));
            return false;
        }
        
        return true;
    }
    
    // Update medicine
    public function update($id, $name, $description, $price, $stock_quantity, $category_id, $manufacturer, $expiry_date, $prescription_required, $image_url = null) {
        $id = (int)$id;
        $name = mysqli_real_escape_string($this->connection, $name);
        $description = mysqli_real_escape_string($this->connection, $description);
        $price = mysqli_real_escape_string($this->connection, $price);
        $stock_quantity = (int)$stock_quantity;
        $category_id = (int)$category_id;
        $manufacturer = mysqli_real_escape_string($this->connection, $manufacturer);
        $expiry_date = mysqli_real_escape_string($this->connection, $expiry_date);
        $prescription_required = $prescription_required ? 1 : 0;
        $image_url = $image_url ? "'" . mysqli_real_escape_string($this->connection, $image_url) . "'" : "NULL";
        
        $sql = "UPDATE medicines SET 
                name = '$name', 
                description = '$description', 
                price = '$price', 
                stock_quantity = $stock_quantity, 
                category_id = $category_id, 
                manufacturer = '$manufacturer', 
                expiry_date = '$expiry_date', 
                prescription_required = $prescription_required, 
                image_url = $image_url,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = $id";
        
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error updating medicine: " . mysqli_error($this->connection));
            return false;
        }
        
        return true;
    }
    
    // Delete medicine
    public function delete($id) {
        $id = (int)$id;
        
        $sql = "DELETE FROM medicines WHERE id = $id";
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error deleting medicine: " . mysqli_error($this->connection));
            return false;
        }
        
        return true;
    }
    
    // Update stock quantity
    public function updateStock($medicine_id, $quantity_to_reduce) {
        $medicine_id = (int)$medicine_id;
        $quantity_to_reduce = (int)$quantity_to_reduce;
        
        $sql = "UPDATE medicines SET stock_quantity = stock_quantity - $quantity_to_reduce 
                WHERE id = $medicine_id AND stock_quantity >= $quantity_to_reduce";
        
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error updating stock: " . mysqli_error($this->connection));
            return false;
        }
        
        $row_count = mysqli_affected_rows($this->connection);
        $success = $row_count > 0;
        
        // Log debugging information
        error_log("Stock update attempt - Medicine ID: $medicine_id, Quantity: $quantity_to_reduce, Rows affected: $row_count, Success: " . ($success ? 'YES' : 'NO'));
        
        return $success;
    }
    
    // Get all categories
    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY name";
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error getting categories: " . mysqli_error($this->connection));
            return [];
        }
        
        $categories = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row;
        }
        
        return $categories;
    }
    
    // Get category by ID
    public function getCategoryById($id) {
        $id = mysqli_real_escape_string($this->connection, $id);
        
        $sql = "SELECT * FROM categories WHERE id = $id";
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error getting category by ID: " . mysqli_error($this->connection));
            return false;
        }
        
        return mysqli_fetch_assoc($result);
    }
    
    // Create category
    public function createCategory($name, $description) {
        $name = mysqli_real_escape_string($this->connection, $name);
        $description = mysqli_real_escape_string($this->connection, $description);
        
        $sql = "INSERT INTO categories (name, description) VALUES ('$name', '$description')";
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error creating category: " . mysqli_error($this->connection));
            return false;
        }
        
        return true;
    }
    
    // Update category
    public function updateCategory($id, $name, $description) {
        $id = (int)$id;
        $name = mysqli_real_escape_string($this->connection, $name);
        $description = mysqli_real_escape_string($this->connection, $description);
        
        $sql = "UPDATE categories SET name = '$name', description = '$description' WHERE id = $id";
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error updating category: " . mysqli_error($this->connection));
            return false;
        }
        
        return true;
    }
    
    // Delete category
    public function deleteCategory($id) {
        $id = (int)$id;
        
        $sql = "DELETE FROM categories WHERE id = $id";
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error deleting category: " . mysqli_error($this->connection));
            return false;
        }
        
        return true;
    }
    
    // Get total count of medicines
    public function getTotalCount($category_id = null) {
        $sql = "SELECT COUNT(*) as total FROM medicines";
        
        if ($category_id) {
            $category_id = mysqli_real_escape_string($this->connection, $category_id);
            $sql .= " WHERE category_id = $category_id";
        }
        
        $result = mysqli_query($this->connection, $sql);
        
        if (!$result) {
            error_log("Error getting medicine count: " . mysqli_error($this->connection));
            return 0;
        }
        
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
}
?>
