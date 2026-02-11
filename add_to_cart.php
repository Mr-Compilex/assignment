<?php
// add_to_cart.php - Add Product to Cart Handler
require_once 'config.php';

if (!isLoggedIn()) {
    setMessage("Please login to add items to cart", "error");
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    
    // Verify product exists and is in stock
    $sql = "SELECT * FROM products WHERE id = $product_id AND stock > 0";
    $result = mysqli_query($conn, $sql);
    
    if ($product = mysqli_fetch_assoc($result)) {
        // Initialize cart if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        // Check current quantity in cart
        $current_qty = isset($_SESSION['cart'][$product_id]) ? $_SESSION['cart'][$product_id] : 0;
        
        // Check if adding would exceed stock
        if ($current_qty + 1 <= $product['stock']) {
            // Add or increment quantity
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]++;
            } else {
                $_SESSION['cart'][$product_id] = 1;
            }
            
            setMessage("Product added to cart successfully!", "success");
        } else {
            setMessage("Sorry, not enough stock available", "error");
        }
    } else {
        setMessage("Product not available", "error");
    }
}

// Redirect back to previous page or home
$redirect_url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
redirect($redirect_url);
?>