<?php
// config.php - Database Configuration and Helper Functions
session_start();

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cybermind_electronics');

// Create database connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper function to check if user is admin
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

// Helper function to format currency (Tanzanian Shillings)
function formatCurrency($amount) {
    return 'TSh ' . number_format($amount, 0, '.', ',');
}

// Helper function to sanitize input
function clean($string) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($string));
}

// Helper function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper function to set flash message
function setMessage($message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

// Helper function to display flash message
function getMessage() {
    if (isset($_SESSION['message'])) {
        $type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'success';
        $message = $_SESSION['message'];
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

// Helper function to get cart count
function getCartCount() {
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        return array_sum($_SESSION['cart']);
    }
    return 0;
}

// Helper function to get cart total
function getCartTotal() {
    global $conn;
    $total = 0;
    
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
        $sql = "SELECT id, price FROM products WHERE id IN ($ids)";
        $result = mysqli_query($conn, $sql);
        
        while ($product = mysqli_fetch_assoc($result)) {
            $quantity = $_SESSION['cart'][$product['id']];
            $total += $product['price'] * $quantity;
        }
    }
    
    return $total;
}
?>