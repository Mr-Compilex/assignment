<?php
// checkout.php - Checkout Process
require_once 'config.php';

if (!isLoggedIn()) {
    setMessage("Please login to checkout", "error");
    redirect('login.php');
}

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    setMessage("Your cart is empty", "error");
    redirect('cart.php');
}

// Get user information
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($user_result);

// Get cart items
$cart_items = [];
$total = 0;
$ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
$sql = "SELECT * FROM products WHERE id IN ($ids)";
$result = mysqli_query($conn, $sql);

while ($product = mysqli_fetch_assoc($result)) {
    $product['quantity'] = $_SESSION['cart'][$product['id']];
    $product['subtotal'] = $product['price'] * $product['quantity'];
    $total += $product['subtotal'];
    $cart_items[] = $product;
}

// Process checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shipping_address = clean($_POST['shipping_address']);
    $payment_method = clean($_POST['payment_method']);
    $phone = clean($_POST['phone']);
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Create order
        $sql = "INSERT INTO orders (user_id, total_amount, status, payment_method, shipping_address) 
                VALUES ($user_id, $total, 'pending', '$payment_method', '$shipping_address')";
        
        if (!mysqli_query($conn, $sql)) {
            throw new Exception("Failed to create order");
        }
        
        $order_id = mysqli_insert_id($conn);
        
        // Insert order items and update stock
        foreach ($cart_items as $item) {
            $product_id = $item['id'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            
            // Insert order item
            $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                    VALUES ($order_id, $product_id, $quantity, $price)";
            
            if (!mysqli_query($conn, $sql)) {
                throw new Exception("Failed to insert order item");
            }
            
            // Update product stock
            $sql = "UPDATE products SET stock = stock - $quantity WHERE id = $product_id";
            
            if (!mysqli_query($conn, $sql)) {
                throw new Exception("Failed to update stock");
            }
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        // Clear cart
        unset($_SESSION['cart']);
        
        // Set success message
        setMessage("Order placed successfully! Order ID: #" . $order_id, "success");
        redirect('order_confirmation.php?order_id=' . $order_id);
        
    } catch (Exception $e) {
        // Rollback on error
        mysqli_rollback($conn);
        $error = "Checkout failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - CyberMind Electronics</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
        }
        
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            text-decoration: none;
            color: white;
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
        }
        
        .checkout-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .checkout-form {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .form-section h2 {
            color: #2d3748;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #667eea;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #4a5568;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            font-size: 1rem;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .payment-methods {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .payment-option {
            border: 2px solid #e2e8f0;
            padding: 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .payment-option:hover {
            border-color: #667eea;
        }
        
        .payment-option input[type="radio"] {
            margin-right: 0.5rem;
        }
        
        .payment-option label {
            cursor: pointer;
            display: flex;
            align-items: center;
        }
        
        .order-summary {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: fit-content;
            position: sticky;
            top: 2rem;
        }
        
        .order-summary h2 {
            margin-bottom: 1.5rem;
            color: #2d3748;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .summary-item:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 1.2rem;
            color: #667eea;
        }
        
        .cart-preview {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 1rem;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f7fafc;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
            font-weight: 600;
            width: 100%;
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
        
        .alert-error {
            background: #fed7d7;
            color: #742a2a;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #fc8181;
        }
        
        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
            
            .order-summary {
                position: static;
            }
            
            .payment-methods {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <a href="index.php" class="logo">⚡ CyberMind Electronics</a>
        </div>
    </header>

    <div class="container">
        <div class="page-header">
            <h1>🔒 Secure Checkout</h1>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <div class="checkout-container">
            <div class="checkout-form">
                <form method="POST">
                    <div class="form-section">
                        <h2>Shipping Information</h2>
                        
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" value="<?php echo htmlspecialchars($user['full_name']); ?>" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Shipping Address *</label>
                            <textarea name="shipping_address" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h2>Payment Method</h2>
                        
                        <div class="payment-methods">
                            <div class="payment-option">
                                <label>
                                    <input type="radio" name="payment_method" value="M-Pesa" required>
                                    📱 M-Pesa
                                </label>
                            </div>
                            
                            <div class="payment-option">
                                <label>
                                    <input type="radio" name="payment_method" value="Card">
                                    💳 Debit/Credit Card
                                </label>
                            </div>
                            
                            <div class="payment-option">
                                <label>
                                    <input type="radio" name="payment_method" value="Tigo Pesa">
                                    📱 Tigo Pesa
                                </label>
                            </div>
                            
                            <div class="payment-option">
                                <label>
                                    <input type="radio" name="payment_method" value="Airtel Money">
                                    📱 Airtel Money
                                </label>
                            </div>
                        </div>
                        
                        <p style="margin-top: 1rem; color: #718096; font-size: 0.9rem;">
                            ℹ️ Payment will be processed in sandbox/demo mode for testing
                        </p>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        Place Order (<?php echo formatCurrency($total); ?>)
                    </button>
                </form>
            </div>
            
            <div class="order-summary">
                <h2>Order Summary</h2>
                
                <div class="cart-preview">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item">
                            <span><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?></span>
                            <span><?php echo formatCurrency($item['subtotal']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="summary-item">
                    <span>Subtotal:</span>
                    <span><?php echo formatCurrency($total); ?></span>
                </div>
                
                <div class="summary-item">
                    <span>Shipping:</span>
                    <span>Free</span>
                </div>
                
                <div class="summary-item">
                    <span>Total:</span>
                    <span><?php echo formatCurrency($total); ?></span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>