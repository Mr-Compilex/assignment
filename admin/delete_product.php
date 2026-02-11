<?php
// admin/delete_product.php - Delete Product
require_once '../config.php';

if (!isLoggedIn() || !isAdmin()) {
    setMessage("Access denied. Admin only.", "error");
    redirect('../login.php');
}

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get product details
$sql = "SELECT * FROM products WHERE id = $product_id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if ($product) {
    // Delete product image if exists
    if ($product['image'] && file_exists('../uploads/' . $product['image'])) {
        unlink('../uploads/' . $product['image']);
    }
    
    // Delete product from database
    $sql = "DELETE FROM products WHERE id = $product_id";
    
    if (mysqli_query($conn, $sql)) {
        setMessage("Product deleted successfully!", "success");
    } else {
        setMessage("Failed to delete product", "error");
    }
} else {
    setMessage("Product not found", "error");
}

redirect('products.php');
?>