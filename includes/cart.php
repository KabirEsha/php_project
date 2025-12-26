<?php
require_once __DIR__ . '/../config/database.php';

class Cart {
    private $connection;
    
    public function __construct() {
        $this->connection = getConnection();
    }
    
    // Add item to cart
    public function addItem($user_id, $medicine_id, $quantity = 1) {
        $user_id = mysqli_real_escape_string($this->connection, $user_id);
        $medicine_id = mysqli_real_escape_string($this->connection, $medicine_id);
        $quantity = mysqli_real_escape_string($this->connection, $quantity);
        
        // Check if item already exists in cart
        $check_query = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND medicine_id = $medicine_id";
        $check_result = mysqli_query($this->connection, $check_query);
        
        if (!$check_result) {
            return ['success' => false, 'message' => 'Failed to add item to cart: ' . mysqli_error($this->connection)];
        }
        
        if (mysqli_num_rows($check_result) > 0) {
            // Update quantity
            $existing_item = mysqli_fetch_assoc($check_result);
            $new_quantity = $existing_item['quantity'] + $quantity;
            $cart_id = $existing_item['id'];
            
            $update_query = "UPDATE cart SET quantity = $new_quantity WHERE id = $cart_id";
            $update_result = mysqli_query($this->connection, $update_query);
            
            if (!$update_result) {
                return ['success' => false, 'message' => 'Failed to add item to cart: ' . mysqli_error($this->connection)];
            }
        } else {
            // Add new item
            $insert_query = "INSERT INTO cart (user_id, medicine_id, quantity) VALUES ($user_id, $medicine_id, $quantity)";
            $insert_result = mysqli_query($this->connection, $insert_query);
            
            if (!$insert_result) {
                return ['success' => false, 'message' => 'Failed to add item to cart: ' . mysqli_error($this->connection)];
            }
        }
        
        return ['success' => true, 'message' => 'Item added to cart'];
    }
    
    // Get cart items
    public function getCartItems($user_id) {
        $user_id = mysqli_real_escape_string($this->connection, $user_id);
        
        $query = "SELECT c.*, m.name, m.price, m.stock_quantity, m.image_url, m.prescription_required
                  FROM cart c 
                  JOIN medicines m ON c.medicine_id = m.id 
                  WHERE c.user_id = $user_id 
                  ORDER BY c.created_at DESC";
        
        $result = mysqli_query($this->connection, $query);
        
        if (!$result) {
            return ['error' => 'Failed to fetch cart items: ' . mysqli_error($this->connection)];
        }
        
        $items = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $items[] = $row;
        }
        
        return $items;
    }
    
    // Update cart item quantity
    public function updateQuantity($user_id, $medicine_id, $quantity) {
        if ($quantity <= 0) {
            return $this->removeItem($user_id, $medicine_id);
        }
        
        $user_id = mysqli_real_escape_string($this->connection, $user_id);
        $medicine_id = mysqli_real_escape_string($this->connection, $medicine_id);
        $quantity = mysqli_real_escape_string($this->connection, $quantity);
        
        $update_query = "UPDATE cart SET quantity = $quantity WHERE user_id = $user_id AND medicine_id = $medicine_id";
        $update_result = mysqli_query($this->connection, $update_query);
        
        if (!$update_result) {
            return ['success' => false, 'message' => 'Failed to update cart: ' . mysqli_error($this->connection)];
        }
        
        return ['success' => true, 'message' => 'Cart updated'];
    }
    
    // Remove item from cart
    public function removeItem($user_id, $medicine_id) {
        $user_id = mysqli_real_escape_string($this->connection, $user_id);
        $medicine_id = mysqli_real_escape_string($this->connection, $medicine_id);
        
        $delete_query = "DELETE FROM cart WHERE user_id = $user_id AND medicine_id = $medicine_id";
        $delete_result = mysqli_query($this->connection, $delete_query);
        
        if (!$delete_result) {
            return ['success' => false, 'message' => 'Failed to remove item: ' . mysqli_error($this->connection)];
        }
        
        return ['success' => true, 'message' => 'Item removed from cart'];
    }
    
    // Clear cart
    public function clearCart($user_id) {
        $user_id = mysqli_real_escape_string($this->connection, $user_id);
        
        $delete_query = "DELETE FROM cart WHERE user_id = $user_id";
        $delete_result = mysqli_query($this->connection, $delete_query);
        
        if (!$delete_result) {
            return ['success' => false, 'message' => 'Failed to clear cart: ' . mysqli_error($this->connection)];
        }
        
        return ['success' => true, 'message' => 'Cart cleared'];
    }
    
    // Get cart total
    public function getCartTotal($user_id) {
        $user_id = mysqli_real_escape_string($this->connection, $user_id);
        
        $query = "SELECT SUM(c.quantity * m.price) as total
                  FROM cart c 
                  JOIN medicines m ON c.medicine_id = m.id 
                  WHERE c.user_id = $user_id";
        
        $result = mysqli_query($this->connection, $query);
        
        if (!$result) {
            return 0;
        }
        
        $row = mysqli_fetch_assoc($result);
        return $row['total'] ?? 0;
    }
    
    // Get cart count
    public function getCartCount($user_id) {
        $user_id = mysqli_real_escape_string($this->connection, $user_id);
        
        $query = "SELECT SUM(quantity) as count FROM cart WHERE user_id = $user_id";
        $result = mysqli_query($this->connection, $query);
        
        if (!$result) {
            return 0;
        }
        
        $row = mysqli_fetch_assoc($result);
        return $row['count'] ?? 0;
    }
}
?>
