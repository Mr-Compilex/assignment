<?php
// orders.php - User Order History
require_once 'config.php';

if (!isLoggedIn()) {
    setMessage("Please login to view orders", "error");
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get all orders for the user
$sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
$orders_result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - CyberMind Electronics</title>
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
            max-width: 1200px;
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
        }
        
        .orders-list {
            margin-bottom: 3rem;
        }
        
        .order-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }
        
        .order-header {
            background: #f7fafc;
            padding: 1.5rem;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .order-number {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2d3748;
        }
        
        .order-date {
            color: #718096;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .status-pending {
            background: #fef5e7;
            color: #d68910;
        }
        
        .status-processing {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .status-completed {
            background: #c6f6d5;
            color: #22543d;
        }
        
        .status-cancelled {
            background: #fed7d7;
            color: #742a2a;
        }
        
        .order-body {
            padding: 1.5rem;
        }
        
        .order-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
        }
        
        .info-label {
            font-size: 0.85rem;
            color: #718096;
            margin-bottom: 0.25rem;
        }
        
        .info-value {
            font-weight: 600;
            color: #2d3748;
        }
        
        .view-details-btn {
            padding: 0.5rem 1.5rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .view-details-btn:hover {
            background: #5568d3;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 10px;
        }
        
        .empty-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }
        
        .btn-primary {
            padding: 0.75rem 1.5rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .order-header {
                flex-direction: column;
                align-items: flex-start;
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
                    <a href="index.php">Home</a>
                    <a href="cart.php">Cart</a>
                    <a href="logout.php">Logout</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="page-header">
            <h1>📦 My Orders</h1>
            <p style="color: #718096; margin-top: 0.5rem;">View and track your orders</p>
        </div>
        
        <div class="orders-list">
            <?php if (mysqli_num_rows($orders_result) == 0): ?>
                <div class="empty-state">
                    <div class="empty-icon">📦</div>
                    <h2>No orders yet</h2>
                    <p style="color: #718096; margin: 1rem 0 2rem;">Start shopping to see your orders here</p>
                    <a href="index.php" class="btn-primary">Browse Products</a>
                </div>
            <?php else: ?>
                <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                    <?php
                    // Get order items count
                    $order_id = $order['id'];
                    $items_sql = "SELECT COUNT(*) as item_count FROM order_items WHERE order_id = $order_id";
                    $items_result = mysqli_query($conn, $items_sql);
                    $items_data = mysqli_fetch_assoc($items_result);
                    ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-number">Order #<?php echo $order['id']; ?></div>
                                <div class="order-date">
                                    Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?>
                                </div>
                            </div>
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                        
                        <div class="order-body">
                            <div class="order-info">
                                <div class="info-item">
                                    <span class="info-label">Total Amount</span>
                                    <span class="info-value"><?php echo formatCurrency($order['total_amount']); ?></span>
                                </div>
                                
                                <div class="info-item">
                                    <span class="info-label">Payment Method</span>
                                    <span class="info-value"><?php echo htmlspecialchars($order['payment_method']); ?></span>
                                </div>
                                
                                <div class="info-item">
                                    <span class="info-label">Items</span>
                                    <span class="info-value"><?php echo $items_data['item_count']; ?> item(s)</span>
                                </div>
                                
                                <div class="info-item">
                                    <a href="order_confirmation.php?order_id=<?php echo $order['id']; ?>" 
                                       class="view-details-btn">View Details →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>