<?php
// cart.php - Shopping Cart
require_once 'config.php';

if (!isLoggedIn()) {
    setMessage("Please login to view your cart", "error");
    redirect('login.php');
}

// Update cart quantities
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $qty) {
        $id = (int)$id;
        $qty = (int)$qty;
        
        if ($qty > 0) {
            $_SESSION['cart'][$id] = $qty;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
    setMessage("Cart updated successfully!", "success");
    redirect('cart.php');
}

// Remove item from cart
if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$id]);
    setMessage("Item removed from cart", "success");
    redirect('cart.php');
}

// Clear cart
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    setMessage("Cart cleared", "success");
    redirect('cart.php');
}

$cart_items = [];
$total = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $sql = "SELECT * FROM products WHERE id IN ($ids)";
    $result = mysqli_query($conn, $sql);
    
    while ($product = mysqli_fetch_assoc($result)) {
        $product['quantity'] = $_SESSION['cart'][$product['id']];
        $product['subtotal'] = $product['price'] * $product['quantity'];
        $total += $product['subtotal'];
        $cart_items[] = $product;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - CyberMind Electronics</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 1.5rem;
        }
        
        .page-header {
            background: white;
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .page-header h1 {
            font-size: 2rem;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        
        .breadcrumb {
            color: #718096;
        }
        
        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }
        
        .cart-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .cart-items {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .cart-table {
            width: 100%;
        }
        
        .cart-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .cart-table th {
            background: #f7fafc;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #4a5568;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .cart-table td {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .product-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .product-image {
            width: 80px;
            height: 80px;
            background: #f7fafc;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .product-details h3 {
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
            color: #2d3748;
        }
        
        .product-category {
            font-size: 0.85rem;
            color: #667eea;
            font-weight: 600;
        }
        
        input[type="number"] {
            width: 80px;
            padding: 0.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            font-size: 1rem;
            text-align: center;
        }
        
        .price {
            font-weight: 600;
            color: #2d3748;
            font-size: 1.1rem;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }
        
        .btn-secondary:hover {
            background: #cbd5e0;
        }
        
        .btn-danger {
            background: transparent;
            color: #e53e3e;
            padding: 0.5rem 1rem;
        }
        
        .btn-danger:hover {
            background: #fed7d7;
        }
        
        .cart-summary {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: fit-content;
            position: sticky;
            top: 2rem;
        }
        
        .cart-summary h2 {
            margin-bottom: 1.5rem;
            color: #2d3748;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .summary-row:last-child {
            border-bottom: none;
            font-size: 1.3rem;
            font-weight: bold;
            color: #667eea;
        }
        
        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 10px;
        }
        
        .empty-cart-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }
        
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border-left: 4px solid #48bb78;
        }
        
        .cart-actions {
            padding: 1.5rem;
            background: #f7fafc;
            display: flex;
            justify-content: space-between;
            gap: 1rem;
        }
        
        @media (max-width: 768px) {
            .cart-container {
                grid-template-columns: 1fr;
            }
            
            .cart-table {
                overflow-x: auto;
            }
            
            .cart-summary {
                position: static;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="index.php" class="logo">⚡ CyberMind Electronics</a>
                <div class="nav-links">
                    <a href="index.php">← Continue Shopping</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="page-header">
            <h1>🛒 Shopping Cart</h1>
            <p class="breadcrumb">
                <a href="index.php">Home</a> / Shopping Cart
            </p>
        </div>
        
        <?php 
        $msg = getMessage();
        if ($msg): 
        ?>
            <div class="alert alert-<?php echo $msg['type']; ?>">
                <?php echo htmlspecialchars($msg['message']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h2>Your cart is empty</h2>
                <p style="color: #718096; margin: 1rem 0 2rem;">Start adding some products!</p>
                <a href="index.php" class="btn btn-primary">Browse Products</a>
            </div>
        <?php else: ?>
            <div class="cart-container">
                <div class="cart-items">
                    <form method="POST">
                        <div class="cart-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="product-info">
                                                    <div class="product-image">
                                                        <?php if ($item['image'] && file_exists('uploads/' . $item['image'])): ?>
                                                            <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" 
                                                                 alt="<?php echo htmlspecialchars($item['name']); ?>">
                                                        <?php else: ?>
                                                            📱
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="product-details">
                                                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                                        <span class="product-category"><?php echo htmlspecialchars($item['category']); ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="price"><?php echo formatCurrency($item['price']); ?></td>
                                            <td>
                                                <input type="number" name="quantity[<?php echo $item['id']; ?>]" 
                                                       value="<?php echo $item['quantity']; ?>" 
                                                       min="0" max="<?php echo $item['stock']; ?>">
                                            </td>
                                            <td class="price"><?php echo formatCurrency($item['subtotal']); ?></td>
                                            <td>
                                                <a href="cart.php?remove=<?php echo $item['id']; ?>" 
                                                   class="btn btn-danger"
                                                   onclick="return confirm('Remove this item?')">🗑️ Remove</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="cart-actions">
                            <a href="cart.php?clear=1" 
                               class="btn btn-secondary"
                               onclick="return confirm('Clear entire cart?')">Clear Cart</a>
                            <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                        </div>
                    </form>
                </div>
                
                <div class="cart-summary">
                    <h2>Order Summary</h2>
                    
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span><?php echo formatCurrency($total); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span>Free</span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Total:</span>
                        <span><?php echo formatCurrency($total); ?></span>
                    </div>
                    
                    <a href="checkout.php" class="btn btn-primary" style="width: 100%; text-align: center; margin-top: 1rem;">
                        Proceed to Checkout →
                    </a>
                    
                    <a href="index.php" style="display: block; text-align: center; margin-top: 1rem; color: #667eea; text-decoration: none;">
                        ← Continue Shopping
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>