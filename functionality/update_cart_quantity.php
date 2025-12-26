<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Please login to manage cart']);
    exit;
}

// Create direct mysqli connection
$connection = mysqli_connect('localhost', 'root', '', 'medicine_shop');

if (!$connection) {
    echo json_encode(['success' => false, 'message' => 'Connection failed: ' . mysqli_connect_error()]);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['medicine_id']) || !isset($input['quantity'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    mysqli_close($connection);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$medicine_id = (int)$input['medicine_id'];
$quantity = (int)$input['quantity'];

if ($quantity < 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
    mysqli_close($connection);
    exit;
}

if ($quantity <= 0) {
    // Remove item if quantity is 0
    $delete_query = "DELETE FROM cart WHERE user_id = $user_id AND medicine_id = $medicine_id";
    $delete_result = mysqli_query($connection, $delete_query);
    
    if (!$delete_result) {
        echo json_encode(['success' => false, 'message' => 'Failed to remove item: ' . mysqli_error($connection)]);
        mysqli_close($connection);
        exit;
    }
    
    mysqli_close($connection);
    echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
} else {
    // Update quantity
    $update_query = "UPDATE cart SET quantity = $quantity WHERE user_id = $user_id AND medicine_id = $medicine_id";
    $update_result = mysqli_query($connection, $update_query);
    
    if (!$update_result) {
        echo json_encode(['success' => false, 'message' => 'Failed to update cart: ' . mysqli_error($connection)]);
        mysqli_close($connection);
        exit;
    }
    
    mysqli_close($connection);
    json_encode(['success' => true, 'message' => 'Cart updated']);
}
?>
