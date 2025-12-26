<?php
require_once '../includes/auth.php';
require_once '../includes/cart.php';

header('Content-Type: application/json');

$auth = new Auth();
$cart = new Cart();

$count = 0;
if ($auth->isLoggedIn()) {
    $count = $cart->getCartCount($_SESSION['user_id']);
}

echo json_encode(['count' => $count]);
?>



