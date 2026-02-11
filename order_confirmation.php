<?php
// order_confirmation.php - Order Confirmation Page
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$user_id = $_SESSION['user_id'];

// Get order details
$sql = "SELECT o.*, u.full_name, u.email, u.phone 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.id = $order_id AND o.user_id = $user_id";
$order_result = mysqli_query($conn, $sql);

if (!$order = mysqli_fetch_assoc($order_result)) {
    setMessage("Order not found", "error");
    redirect('orders.php');
}

// Get order items
$sql = "SELECT oi.*, p.name, p.category 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = $order_id";
$items_result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - CyberMind Electronics</title>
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
        
        .container {
            max-width: 800px;
            margin: 3rem auto;
            padding: 0 20px;
        }
        
        .success-message {
            background: white;
            padding: 3rem 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .success-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
        }
        
        .success-message h1 {
            color: #48bb78;
            margin-bottom: 0.5rem;
            font-size: 2rem;
        }
        
        .order-number {
            font-size: 1.5rem;
            color: #667eea;
            font-weight: bold;
            margin: 1rem 0;
        }
        
        .order-details {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }
        
        .order-details h2 {
            color: #2d3748;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #667eea;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .detail-label {
            font-weight: 600;
            color: #4a5568;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        .items-table th {
            background: #f7fafc;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #4a5568;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .items-table td {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .total-row {
            font-weight: bold;
            font-size: 1.2rem;
            color: #667eea;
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
        }
        
        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }
        
        .actions {
            text-align: center;
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            background: #fef5e7;
            color: #d68910;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-message">
            <div class="success-icon">✅</div>
            <h1>Order Placed Successfully!</h1>
            <p style="color: #718096; margin-top: 0.5rem;">Thank you for your purchase</p>
            <div class="order-number">Order #<?php echo $order_id; ?></div>
            <p style="color: #718096;">A confirmation has been sent to your email</p>
        </div>
        
        <div class="order-details">
            <h2>Order Details</h2>
            
            <div class="detail-row">
                <span class="detail-label">Order Date:</span>
                <span><?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="status-badge"><?php echo ucfirst($order['status']); ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Payment Method:</span>
                <span><?php echo htmlspecialchars($order['payment_method']); ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Shipping Address:</span>
                <span><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></span>
            </div>
        </div>
        
        <div class="order-details">
            <h2>Order Items</h2>
            
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo htmlspecialchars($item['category']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo formatCurrency($item['price']); ?></td>
                            <td><?php echo formatCurrency($item['price'] * $item['quantity']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                    <tr class="total-row">
                        <td colspan="4" style="text-align: right;">Total:</td>
                        <td><?php echo formatCurrency($order['total_amount']); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="actions">
            <a href="orders.php" class="btn btn-primary">View All Orders</a>
            <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
        </div>
    </div>
</body>
</html>