<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/medicine.php';

class Order {
    private $connection;
    
    public function __construct() {
        $this->connection = getConnection();
    }
    
    // Create order
    public function create($user_id, $shipping_address, $payment_method) {
        // Start transaction
        mysqli_begin_transaction($this->connection);
        
        try {
            // Get cart items
            $cart = new Cart();
            $cart_items = $cart->getCartItems($user_id);
            
            if (empty($cart_items)) {
                throw new Exception('Cart is empty');
            }
            
            // Calculate total
            $total = 0;
            foreach ($cart_items as $item) {
                $total += $item['quantity'] * $item['price'];
            }
            
            // Escape values
            $user_id = mysqli_real_escape_string($this->connection, $user_id);
            $total = mysqli_real_escape_string($this->connection, $total);
            $shipping_address = mysqli_real_escape_string($this->connection, $shipping_address);
            $payment_method = mysqli_real_escape_string($this->connection, $payment_method);
            
            // Create order
            $insert_query = "INSERT INTO orders (user_id, total_amount, shipping_address, payment_method) ";
            $insert_query .= "VALUES ($user_id, $total, '$shipping_address', '$payment_method')";
            
            $insert_result = mysqli_query($this->connection, $insert_query);
            
            if (!$insert_result) {
                throw new Exception('Failed to create order: ' . mysqli_error($this->connection));
            }
            
            $order_id = mysqli_insert_id($this->connection);
            
            // Create order items and update stock
            $medicine = new Medicine();
            
            // Ensure we're using the same database connection for transaction consistency
            $medicine->setConnection($this->connection);
            
            foreach ($cart_items as $item) {
                // Re-check stock availability right before processing
                $current_medicine = $medicine->getById($item['medicine_id']);
                if (!$current_medicine) {
                    throw new Exception("Medicine not found: " . $item['name']);
                }
                
                if ($current_medicine['stock_quantity'] < $item['quantity']) {
                    throw new Exception("Insufficient stock for " . $item['name'] . " (Available: " . $current_medicine['stock_quantity'] . ", Requested: " . $item['quantity'] . ")");
                }
                
                // Add order item
                $medicine_id = mysqli_real_escape_string($this->connection, $item['medicine_id']);
                $quantity = mysqli_real_escape_string($this->connection, $item['quantity']);
                $price = mysqli_real_escape_string($this->connection, $item['price']);
                
                $order_item_query = "INSERT INTO order_items (order_id, medicine_id, quantity, price) ";
                $order_item_query .= "VALUES ($order_id, $medicine_id, $quantity, $price)";
                
                $order_item_result = mysqli_query($this->connection, $order_item_query);
                
                if (!$order_item_result) {
                    throw new Exception('Failed to create order item: ' . mysqli_error($this->connection));
                }
                
                // Update stock
                $stock_update_result = $medicine->updateStock($item['medicine_id'], $item['quantity']);
                if (!$stock_update_result) {
                    // Get current stock for better error message
                    $updated_medicine = $medicine->getById($item['medicine_id']);
                    $current_stock = $updated_medicine ? $updated_medicine['stock_quantity'] : 'unknown';
                    
                    // Log detailed information for debugging
                    error_log("Stock update failed for medicine ID: " . $item['medicine_id'] . 
                             ", Name: " . $item['name'] . 
                             ", Requested quantity: " . $item['quantity'] . 
                             ", Current stock: " . $current_stock);
                    
                    throw new Exception("Failed to update stock for " . $item['name'] . " (Current stock: " . $current_stock . ", Requested: " . $item['quantity'] . ")");
                }
            }
            
            // Clear cart
            $cart->clearCart($user_id);
            
            // Commit transaction
            mysqli_commit($this->connection);
            
            return ['success' => true, 'message' => 'Order placed successfully', 'order_id' => $order_id];
            
        } catch (Exception $e) {
            // Rollback transaction
            mysqli_rollback($this->connection);
            return ['success' => false, 'message' => 'Order failed: ' . $e->getMessage()];
        }
    }
    
    // Get user orders
    public function getUserOrders($user_id) {
        $user_id = mysqli_real_escape_string($this->connection, $user_id);
        
        $query = "SELECT o.*, 
                  GROUP_CONCAT(CONCAT(oi.quantity, 'x ', m.name) SEPARATOR ', ') as items
                  FROM orders o
                  LEFT JOIN order_items oi ON o.id = oi.order_id
                  LEFT JOIN medicines m ON oi.medicine_id = m.id
                  WHERE o.user_id = $user_id
                  GROUP BY o.id
                  ORDER BY o.created_at DESC";
        
        $result = mysqli_query($this->connection, $query);
        
        if (!$result) {
            return ['error' => 'Failed to fetch orders: ' . mysqli_error($this->connection)];
        }
        
        $orders = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $orders[] = $row;
        }
        
        return $orders;
    }
    
    // Get all orders (admin)
    public function getAllOrders() {
        $query = "SELECT o.*, u.full_name, u.email,
                  GROUP_CONCAT(CONCAT(oi.quantity, 'x ', m.name) SEPARATOR ', ') as items
                  FROM orders o
                  LEFT JOIN users u ON o.user_id = u.id
                  LEFT JOIN order_items oi ON o.id = oi.order_id
                  LEFT JOIN medicines m ON oi.medicine_id = m.id
                  GROUP BY o.id
                  ORDER BY o.created_at DESC";
        
        $result = mysqli_query($this->connection, $query);
        
        if (!$result) {
            return ['error' => 'Failed to fetch orders: ' . mysqli_error($this->connection)];
        }
        
        $orders = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $orders[] = $row;
        }
        
        return $orders;
    }
    
    // Update order status
    public function updateStatus($order_id, $status) {
        $order_id = mysqli_real_escape_string($this->connection, $order_id);
        $status = mysqli_real_escape_string($this->connection, $status);
        
        $update_query = "UPDATE orders SET status = '$status' WHERE id = $order_id";
        $update_result = mysqli_query($this->connection, $update_query);
        
        if (!$update_result) {
            return ['success' => false, 'message' => 'Failed to update order status: ' . mysqli_error($this->connection)];
        }
        
        return ['success' => true, 'message' => 'Order status updated'];
    }
    
    // Get order details
    public function getOrderDetails($order_id) {
        $order_id = mysqli_real_escape_string($this->connection, $order_id);
        
        $query = "SELECT o.*, u.full_name, u.email, u.phone
                  FROM orders o
                  LEFT JOIN users u ON o.user_id = u.id
                  WHERE o.id = $order_id";
        
        $result = mysqli_query($this->connection, $query);
        
        if (!$result) {
            return ['error' => 'Failed to fetch order details: ' . mysqli_error($this->connection)];
        }
        
        $order = mysqli_fetch_assoc($result);
        
        if (!$order) {
            return ['error' => 'Order not found'];
        }
        
        // Get order items
        $items_query = "SELECT oi.*, m.name, m.image_url
                        FROM order_items oi
                        LEFT JOIN medicines m ON oi.medicine_id = m.id
                        WHERE oi.order_id = $order_id";
        
        $items_result = mysqli_query($this->connection, $items_query);
        
        if (!$items_result) {
            return ['error' => 'Failed to fetch order items: ' . mysqli_error($this->connection)];
        }
        
        $items = [];
        while ($row = mysqli_fetch_assoc($items_result)) {
            $items[] = $row;
        }
        
        $order['items'] = $items;
        
        return $order;
    }
}
?>
