<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Please login to add items to cart']);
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

if (!$input || !isset($input['medicine_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    mysqli_close($connection);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$medicine_id = (int)$input['medicine_id'];
$quantity = (int)($input['quantity'] ?? 1);

if ($quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
    mysqli_close($connection);
    exit;
}

// Check if item already exists in cart
$check_query = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND medicine_id = $medicine_id";
$check_result = mysqli_query($connection, $check_query);

if (!$check_result) {
    echo json_encode(['success' => false, 'message' => 'Failed to add item to cart: ' . mysqli_error($connection)]);
    mysqli_close($connection);
    exit;
}

if (mysqli_num_rows($check_result) > 0) {
    // Update quantity
    $existing_item = mysqli_fetch_assoc($check_result);
    $new_quantity = $existing_item['quantity'] + $quantity;
    $cart_id = $existing_item['id'];
    
    $update_query = "UPDATE cart SET quantity = $new_quantity WHERE id = $cart_id";
    $update_result = mysqli_query($connection, $update_query);
    
    if (!$update_result) {
        echo json_encode(['success' => false, 'message' => 'Failed to add item to cart: ' . mysqli_error($connection)]);
        mysqli_close($connection);
        exit;
    }
} else {
    // Add new item
    $insert_query = "INSERT INTO cart (user_id, medicine_id, quantity) VALUES ($user_id, $medicine_id, $quantity)";
    $insert_result = mysqli_query($connection, $insert_query);
    
    if (!$insert_result) {
        echo json_encode(['success' => false, 'message' => 'Failed to add item to cart: ' . mysqli_error($connection)]);
        mysqli_close($connection);
        exit;
    }
}

mysqli_close($connection);
echo json_encode(['success' => true, 'message' => 'Item added to cart']);
?>
