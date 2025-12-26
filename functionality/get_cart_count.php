<?php
session_start();
header('Content-Type: application/json');

$count = 0;

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    // Create direct mysqli connection
    $connection = mysqli_connect('localhost', 'root', '', 'medicine_shop');
    
    if ($connection) {
        $user_id = (int)$_SESSION['user_id'];
        
        $query = "SELECT SUM(quantity) as count FROM cart WHERE user_id = $user_id";
        $result = mysqli_query($connection, $query);
        
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            $count = $row['count'] ?? 0;
        }
        
        mysqli_close($connection);
    }
}

echo json_encode(['count' => $count]);
?>
