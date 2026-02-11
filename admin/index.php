<?php

// admin/index.php - Admin Dashboard

require_once '../config.php';



if (!isLoggedIn() || !isAdmin()) {

    setMessage("Access denied. Admin only.", "error");

    redirect('../login.php');

}



// Get statistics

$stats = [];



// Total products

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");

$stats['products'] = mysqli_fetch_assoc($result)['count'];



// Total orders

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders");

$stats['orders'] = mysqli_fetch_assoc($result)['count'];



// Total revenue

$result = mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'");

$stats['revenue'] = mysqli_fetch_assoc($result)['total'] ?? 0;



// Total users

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE is_admin = 0");

$stats['users'] = mysqli_fetch_assoc($result)['count'];



// Recent orders

$recent_orders = mysqli_query($conn, "

    SELECT o.*, u.full_name 

    FROM orders o 

    JOIN users u ON o.user_id = u.id 

    ORDER BY o.created_at DESC 

    LIMIT 5

");



// Low stock products

$low_stock = mysqli_query($conn, "

    SELECT * FROM products 

    WHERE stock < 10 

    ORDER BY stock ASC 

    LIMIT 5

");

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - CyberMind Electronics</title>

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

        

        .admin-header {

            background: #2d3748;

            color: white;

            padding: 1rem 0;

            box-shadow: 0 2px 10px rgba(0,0,0,0.1);

        }

        

        .container {

            max-width: 1400px;

            margin: 0 auto;

            padding: 0 20px;

        }

        

        .header-content {

            display: flex;

            justify-content: space-between;

            align-items: center;

        }

        

        .logo {

            font-size: 1.5rem;

            font-weight: bold;

            color: white;

            text-decoration: none;

        }

        

        .nav-links {

            display: flex;

            gap: 2rem;

            list-style: none;

        }

        

        .nav-links a {

            color: white;

            text-decoration: none;

            transition: color 0.3s;

        }

        

        .nav-links a:hover {

            color: #667eea;

        }

        

        .page-title {

            margin: 2rem 0;

        }

        

        .page-title h1 {

            font-size: 2rem;

            color: #2d3748;

            margin-bottom: 0.5rem;

        }

        

        .stats-grid {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));

            gap: 1.5rem;

            margin-bottom: 2rem;

        }

        

        .stat-card {

            background: white;

            padding: 1.5rem;

            border-radius: 10px;

            box-shadow: 0 2px 10px rgba(0,0,0,0.05);

            display: flex;

            align-items: center;

            gap: 1rem;

        }

        

        .stat-icon {

            font-size: 3rem;

            width: 80px;

            height: 80px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 10px;

        }

        

        .stat-icon.products { background: #e3f2fd; }

        .stat-icon.orders { background: #fff3e0; }

        .stat-icon.revenue { background: #e8f5e9; }

        .stat-icon.users { background: #f3e5f5; }

        

        .stat-info h3 {

            color: #718096;

            font-size: 0.9rem;

            font-weight: 500;

        }

        

        .stat-value {

            font-size: 2rem;

            font-weight: bold;

            color: #2d3748;

        }

        

        .content-grid {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 2rem;

            margin-bottom: 2rem;

        }

        

        .card {

            background: white;

            border-radius: 10px;

            box-shadow: 0 2px 10px rgba(0,0,0,0.05);

            overflow: hidden;

        }

        

        .card-header {

            padding: 1.5rem;

            background: #f7fafc;

            border-bottom: 2px solid #e2e8f0;

        }

        

        .card-header h2 {

            color: #2d3748;

            font-size: 1.3rem;

        }

        

        .card-body {

            padding: 1.5rem;

        }

        

        table {

            width: 100%;

            border-collapse: collapse;

        }

        

        table th {

            text-align: left;

            padding: 0.75rem;

            color: #718096;

            font-weight: 600;

            font-size: 0.85rem;

            border-bottom: 2px solid #e2e8f0;

        }

        

        table td {

            padding: 0.75rem;

            border-bottom: 1px solid #e2e8f0;

        }

        

        .status-badge {

            padding: 0.25rem 0.75rem;

            border-radius: 20px;

            font-size: 0.85rem;

            font-weight: 600;

        }

        

        .status-pending { background: #fef5e7; color: #d68910; }

        .status-processing { background: #e3f2fd; color: #1976d2; }

        .status-completed { background: #c6f6d5; color: #22543d; }

        

        .stock-low { color: #e53e3e; font-weight: 600; }

        .stock-ok { color: #48bb78; }

        

        @media (max-width: 1024px) {

            .content-grid {

                grid-template-columns: 1fr;

            }

        }

        

        @media (max-width: 768px) {

            .stats-grid {

                grid-template-columns: 1fr;

            }

        }

    </style>

</head>

<body>

    <header class="admin-header">

        <div class="container">

            <div class="header-content">

                <a href="index.php" class="logo">⚡ CyberMind Admin</a>

                <nav>

                    <ul class="nav-links">

                        <li><a href="index.php">Dashboard</a></li>

                        <li><a href="products.php">Products</a></li>

                        <li><a href="orders.php">Orders</a></li>

                        <li><a href="../index.php">View Site</a></li>

                        <li><a href="../logout.php">Logout</a></li>

                    </ul>

                </nav>

            </div>

        </div>

    </header>



    <div class="container">

        <div class="page-title">

            <h1>Dashboard</h1>

            <p style="color: #718096;">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

        </div>

        

        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-icon products">📦</div>

                <div class="stat-info">

                    <h3>Total Products</h3>

                    <div class="stat-value"><?php echo $stats['products']; ?></div>

                </div>

            </div>

            

            <div class="stat-card">

                <div class="stat-icon orders">🛒</div>

                <div class="stat-info">

                    <h3>Total Orders</h3>

                    <div class="stat-value"><?php echo $stats['orders']; ?></div>

                </div>

            </div>

            

            <div class="stat-card">

                <div class="stat-icon revenue">💰</div>

                <div class="stat-info">

                    <h3>Total Revenue</h3>

                    <div class="stat-value"><?php echo formatCurrency($stats['revenue']); ?></div>

                </div>

            </div>

            

            <div class="stat-card">

                <div class="stat-icon users">👥</div>

                <div class="stat-info">

                    <h3>Total Customers</h3>

                    <div class="stat-value"><?php echo $stats['users']; ?></div>

                </div>

            </div>

        </div>

        

        <div class="content-grid">

            <div class="card">

                <div class="card-header">

                    <h2>Recent Orders</h2>

                </div>

                <div class="card-body">

                    <table>

                        <thead>

                            <tr>

                                <th>Order ID</th>

                                <th>Customer</th>

                                <th>Amount</th>

                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>

                                <tr>

                                    <td>#<?php echo $order['id']; ?></td>

                                    <td><?php echo htmlspecialchars($order['full_name']); ?></td>

                                    <td><?php echo formatCurrency($order['total_amount']); ?></td>

                                    <td>

                                        <span class="status-badge status-<?php echo $order['status']; ?>">

                                            <?php echo ucfirst($order['status']); ?>

                                        </span>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

            

            <div class="card">

                <div class="card-header">

                    <h2>Low Stock Alert</h2>

                </div>

                <div class="card-body">

                    <table>

                        <thead>

                            <tr>

                                <th>Product</th>

                                <th>Category</th>

                                <th>Stock</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($product = mysqli_fetch_assoc($low_stock)): ?>

                                <tr>

                                    <td><?php echo htmlspecialchars($product['name']); ?></td>

                                    <td><?php echo htmlspecialchars($product['category']); ?></td>

                                    <td class="stock-low"><?php echo $product['stock']; ?> units</td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</body>

</html>