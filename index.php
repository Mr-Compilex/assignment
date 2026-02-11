<?php

// index.php - Homepage with Product Catalog

require_once 'config.php';



// Get all products from database

$sql = "SELECT * FROM products WHERE stock > 0 ORDER BY created_at DESC";

$products_result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mr compilex Electronics - Premium Electronics Store in Tanzania</title>

    <style>

        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }

        

        body {

            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

            line-height: 1.6;

            color: #333;

            background: #f8f9fa;

        }

        

        .header {

            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

            color: white;

            padding: 1rem 0;

            box-shadow: 0 2px 10px rgba(0,0,0,0.1);

            position: sticky;

            top: 0;

            z-index: 1000;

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

            flex-wrap: wrap;

        }

        

        .logo {

            font-size: 1.8rem;

            font-weight: bold;

            text-decoration: none;

            color: white;

            display: flex;

            align-items: center;

            gap: 0.5rem;

        }

        

        .nav-links {

            display: flex;

            gap: 2rem;

            list-style: none;

            align-items: center;

        }

        

        .nav-links a {

            color: white;

            text-decoration: none;

            transition: opacity 0.3s;

            font-weight: 500;

        }

        

        .nav-links a:hover {

            opacity: 0.8;

        }

        

        .cart-icon {

            position: relative;

        }

        

        .cart-count {

            position: absolute;

            top: -8px;

            right: -8px;

            background: #ff4757;

            color: white;

            border-radius: 50%;

            width: 20px;

            height: 20px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 0.75rem;

            font-weight: bold;

        }

        

        .hero {

            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

            color: white;

            padding: 4rem 0;

            text-align: center;

        }

        

        .hero h1 {

            font-size: 2.8rem;

            margin-bottom: 1rem;

            font-weight: 700;

        }

        

        .hero p {

            font-size: 1.3rem;

            opacity: 0.9;

            max-width: 600px;

            margin: 0 auto;

        }

        

        .products-section {

            padding: 3rem 0;

        }

        

        .section-title {

            text-align: center;

            font-size: 2.2rem;

            margin-bottom: 2.5rem;

            color: #333;

            font-weight: 700;

        }

        

        .products-grid {

            display: grid;

            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));

            gap: 2rem;

            margin-bottom: 3rem;

        }

        

        .product-card {

            background: white;

            border-radius: 12px;

            overflow: hidden;

            box-shadow: 0 4px 15px rgba(0,0,0,0.08);

            transition: transform 0.3s, box-shadow 0.3s;

            cursor: pointer;

        }

        

        .product-card:hover {

            transform: translateY(-8px);

            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.3);

        }

        

        .product-image {

            width: 100%;

            height: 260px;

            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 4rem;

            color: #667eea;

            position: relative;

            overflow: hidden;

        }

        

        .product-image img {

            width: 100%;

            height: 100%;

            object-fit: cover;

        }

        

        .product-info {

            padding: 1.5rem;

        }

        

        .product-category {

            color: #667eea;

            font-size: 0.85rem;

            font-weight: 600;

            text-transform: uppercase;

            margin-bottom: 0.5rem;

            letter-spacing: 0.5px;

        }

        

        .product-name {

            font-size: 1.2rem;

            font-weight: 600;

            margin-bottom: 0.5rem;

            color: #2d3748;

        }

        

        .product-description {

            color: #718096;

            font-size: 0.9rem;

            margin-bottom: 1rem;

            line-height: 1.5;

        }

        

        .product-footer {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-top: 1rem;

        }

        

        .product-price {

            font-size: 1.5rem;

            font-weight: bold;

            color: #667eea;

        }

        

        .stock-badge {

            background: #48bb78;

            color: white;

            padding: 0.25rem 0.75rem;

            border-radius: 20px;

            font-size: 0.8rem;

            font-weight: 600;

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

            font-weight: 500;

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

        

        .alert {

            padding: 1rem 1.5rem;

            border-radius: 8px;

            margin-bottom: 1.5rem;

            display: flex;

            align-items: center;

            gap: 0.75rem;

        }

        

        .alert-success {

            background: #d4edda;

            color: #155724;

            border: 1px solid #c3e6cb;

        }

        

        .alert-error {

            background: #f8d7da;

            color: #721c24;

            border: 1px solid #f5c6cb;

        }

        

        .footer {

            background: #2d3748;

            color: white;

            padding: 3rem 0 1.5rem;

            margin-top: 4rem;

        }

        

        .footer-content {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));

            gap: 2rem;

            margin-bottom: 2rem;

        }

        

        .footer-section h3 {

            margin-bottom: 1rem;

            color: #667eea;

        }

        

        .footer-section a {

            color: #cbd5e0;

            text-decoration: none;

            display: block;

            margin-bottom: 0.5rem;

        }

        

        .footer-section a:hover {

            color: white;

        }

        

        .footer-bottom {

            text-align: center;

            padding-top: 1.5rem;

            border-top: 1px solid #4a5568;

            color: #cbd5e0;

        }

        

        @media (max-width: 768px) {

            .nav {

                display: flex;

                flex-direction: row;

                gap: 1rem;

                font-size: 10px;

            }

            

            .nav-links {

                gap: 1rem;

                flex-wrap: wrap;

                justify-content: center;

            }

            

            .hero h1 {

                font-size: 2rem;

            }

            

            .products-grid {

                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));

                gap: 1.5rem;

            }

        }

    </style>

</head>

<body>

    <header class="header">

        <div class="container">

            <nav class="nav">

                <a href="index.php" class="logo">⚡ Mr compilex Electronics</a>

                <ul class="nav-links">

                    <li><a href="index.php">Home</a></li>

                    <?php if (isLoggedIn()): ?>

                        <?php if (isAdmin()): ?>

                            <li><a href="admin/index.php">Admin Panel</a></li>

                        <?php endif; ?>

                        <li><a href="cart.php" class="cart-icon">

                            🛒 Cart

                            <?php

                            $cart_count = getCartCount();

                            if ($cart_count > 0):

                            ?>

                                <span class="cart-count"><?php echo $cart_count; ?></span>

                            <?php endif; ?>

                        </a></li>

                        <li><a href="orders.php">My Orders</a></li>

                        <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>

                    <?php else: ?>

                        <li><a href="login.php">Login</a></li>

                        <li><a href="register.php">Register</a></li>

                    <?php endif; ?>

                </ul>

            </nav>

        </div>

    </header>



    <section class="hero">

        <div class="container">

            <h1>Welcome to Mr Compilex Electronics</h1>

            <p>Your trusted source for premium electronics in Tanzania. Quality products, competitive prices, fast delivery.</p>

        </div>

    </section>



    <main class="container products-section">

        <?php 

        $msg = getMessage();

        if ($msg): 

        ?>

            <div class="alert alert-<?php echo $msg['type']; ?>">

                <span><?php echo htmlspecialchars($msg['message']); ?></span>

            </div>

        <?php endif; ?>



        <h2 class="section-title">Featured Products</h2>

        

        <div class="products-grid">

            <?php while ($product = mysqli_fetch_assoc($products_result)): ?>

                <div class="product-card">

                    <div class="product-image">

                        <?php if ($product['image'] && file_exists('uploads/' . $product['image'])): ?>

                            <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" 

                                 alt="<?php echo htmlspecialchars($product['name']); ?>">

                        <?php else: ?>

                            📱

                        <?php endif; ?>

                    </div>

                    <div class="product-info">

                        <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>

                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>

                        <p class="product-description">

                            <?php echo htmlspecialchars(substr($product['description'], 0, 80)) . '...'; ?>

                        </p>

                        <div style="margin: 0.5rem 0;">

                            <span class="stock-badge">In Stock: <?php echo $product['stock']; ?></span>

                        </div>

                        <div class="product-footer">

                            <span class="product-price"><?php echo formatCurrency($product['price']); ?></span>

                            <?php if (isLoggedIn()): ?>

                                <form action="add_to_cart.php" method="POST" style="display: inline;">

                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                                    <button type="submit" class="btn btn-primary">Add to Cart</button>

                                </form>

                            <?php else: ?>

                                <a href="login.php" class="btn btn-primary">Login to Buy</a>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    </main>



    <footer class="footer">

        <div class="container">

            <div class="footer-content">

                <div class="footer-section">

                    <h3>About Us</h3>

                    <p>Mr compilex Electronics is Tanzania's leading online electronics store, offering authentic products at competitive prices.</p>

                </div>

                <div class="footer-section">

                    <h3>Quick Links</h3>

                    <a href="index.php">Home</a>

                    <a href="privacy.php">Privacy Policy</a>

                    <a href="terms.php">Terms of Service</a>

                </div>

                <div class="footer-section">

                    <h3>Contact</h3>

                    <p>📧 info@Mr compilex.co.tz</p>

                    <p>📱 +255 696 420 025</p>

                    <p>📍 Dar es Salaam, Tanzania</p>

                </div>

            </div>

            <div class="footer-bottom">

                <p>&copy; 2025 Mr compilex Electronics. All rights reserved.</p>

            </div>

        </div>

    </footer>

</body>

</html>