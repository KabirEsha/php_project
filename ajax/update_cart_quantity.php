<?php
require_once '../includes/auth.php';
require_once '../includes/cart.php';

header('Content-Type: application/json');

$auth = new Auth();
$cart = new Cart();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to manage cart']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['medicine_id']) || !isset($input['quantity'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$medicine_id = (int)$input['medicine_id'];
$quantity = (int)$input['quantity'];

if ($quantity < 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
    exit;
}

$result = $cart->updateQuantity($_SESSION['user_id'], $medicine_id, $quantity);
echo json_encode($result);
?>



