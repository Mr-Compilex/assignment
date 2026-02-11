<?php

// admin/add_product.php - Add New Product with Image Upload

require_once '../config.php';



if (!isLoggedIn() || !isAdmin()) {

    setMessage("Access denied. Admin only.", "error");

    redirect('../login.php');

}



$errors = [];



if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = clean($_POST['name']);

    $description = clean($_POST['description']);

    $price = (float)$_POST['price'];

    $stock = (int)$_POST['stock'];

    $category = clean($_POST['category']);

    

    // Validation

    if (strlen($name) < 3) {

        $errors[] = "Product name must be at least 3 characters";

    }

    

    if ($price <= 0) {

        $errors[] = "Price must be greater than 0";

    }

    

    if ($stock < 0) {

        $errors[] = "Stock cannot be negative";

    }

    

    // Handle image upload

    $image_name = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];

        $file_type = $_FILES['image']['type'];

        $file_size = $_FILES['image']['size'];

        

        // Validate file type

        if (!in_array($file_type, $allowed_types)) {

            $errors[] = "Only JPG, PNG, and GIF images are allowed";

        }

        

        // Validate file size (max 5MB)

        if ($file_size > 5 * 1024 * 1024) {

            $errors[] = "Image size must not exceed 5MB";

        }

        

        if (empty($errors)) {

            // Generate unique filename

            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

            $image_name = uniqid('product_') . '.' . $file_extension;

            $upload_path = '../uploads/' . $image_name;

            

            // Create uploads directory if it doesn't exist

            if (!file_exists('../uploads')) {

                mkdir('../uploads', 0777, true);

            }

            

            // Move uploaded file

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {

                $errors[] = "Failed to upload image";

            }

        }

    }

    

    // If no errors, insert product

    if (empty($errors)) {

        $sql = "INSERT INTO products (name, description, price, stock, category, image) 

                VALUES ('$name', '$description', $price, $stock, '$category', '$image_name')";

        

        if (mysqli_query($conn, $sql)) {

            setMessage("Product added successfully!", "success");

            redirect('products.php');

        } else {

            $errors[] = "Failed to add product. Please try again.";

        }

    }

}



// Categories for dropdown

$categories = [

    'Mobile Phones',

    'Smart Watches',

    'Power Banks',

    'Bluetooth Speakers',

    'Wireless Earphones',

    'Fast Chargers',

    'USB Cables',

    'Accessories'

];

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product - CyberMind Admin</title>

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

        }

        

        .container {

            max-width: 800px;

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

        }

        

        .page-header {

            margin: 2rem 0;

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

        

        .form-container {

            background: white;

            padding: 2.5rem;

            border-radius: 10px;

            box-shadow: 0 2px 10px rgba(0,0,0,0.05);

            margin-bottom: 3rem;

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

            transition: border-color 0.3s;

        }

        

        .form-group input:focus,

        .form-group textarea:focus,

        .form-group select:focus {

            outline: none;

            border-color: #667eea;

        }

        

        .form-group textarea {

            resize: vertical;

            min-height: 120px;

        }

        

        .form-row {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 1rem;

        }

        

        .file-input-wrapper {

            position: relative;

            overflow: hidden;

            display: inline-block;

            cursor: pointer;

            background: #667eea;

            color: white;

            padding: 0.75rem 1.5rem;

            border-radius: 6px;

            font-weight: 600;

            transition: background 0.3s;

        }

        

        .file-input-wrapper:hover {

            background: #5568d3;

        }

        

        .file-input-wrapper input[type=file] {

            font-size: 100px;

            position: absolute;

            left: 0;

            top: 0;

            opacity: 0;

            cursor: pointer;

        }

        

        .file-name {

            margin-top: 0.5rem;

            color: #718096;

            font-size: 0.9rem;

        }

        

        .image-preview {

            margin-top: 1rem;

            max-width: 300px;

            border-radius: 8px;

            display: none;

        }

        

        .btn {

            padding: 0.75rem 1.5rem;

            border: none;

            border-radius: 6px;

            cursor: pointer;

            font-size: 1rem;

            transition: all 0.3s;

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

            text-decoration: none;

            display: inline-block;

            margin-left: 1rem;

        }

        

        .error-box {

            background: #fed7d7;

            color: #742a2a;

            padding: 1rem;

            border-radius: 6px;

            margin-bottom: 1.5rem;

            border-left: 4px solid #fc8181;

        }

        

        .error-box ul {

            margin-left: 1.5rem;

        }

        

        .required {

            color: #e53e3e;

        }

        

        @media (max-width: 768px) {

            .form-row {

                grid-template-columns: 1fr;

            }

            

            .form-container {

                padding: 1.5rem;

            }

        }

    </style>

</head>

<body>

    <header class="admin-header">

        <div class="container">

            <div class="header-content">

                <a href="index.php" class="logo">⚡ Mr compilex Admin</a><li>

                <nav>

                    <ul class="nav-links">

                        <li><a href="index.php">Dashboard</a></li>

                        <li><a href="products.php">Products</a></li>

                        <li><a href="orders.php">Orders</a></li>

                    </ul>

                </nav>

            </div>

        </div>

    </header>



    <div class="container">

        <div class="page-header">

            <h1>Add New Product</h1>

            <p class="breadcrumb">

                <a href="products.php">Products</a> / Add New

            </p>

        </div>

        

        <div class="form-container">

            <?php if (!empty($errors)): ?>

                <div class="error-box">

                    <strong>Please fix the following errors:</strong>

                    <ul>

                        <?php foreach ($errors as $error): ?>

                            <li><?php echo htmlspecialchars($error); ?></li>

                        <?php endforeach; ?>

                    </ul>

                </div>

            <?php endif; ?>

            

            <form method="POST" enctype="multipart/form-data">

                <div class="form-group">

                    <label>Product Name <span class="required">*</span></label>

                    <input type="text" name="name" 

                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 

                           required placeholder="e.g., Samsung Galaxy S24">

                </div>

                

                <div class="form-group">

                    <label>Description <span class="required">*</span></label>

                    <textarea name="description" required placeholder="Detailed product description..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>

                </div>

                

                <div class="form-row">

                    <div class="form-group">

                        <label>Price (TSh) <span class="required">*</span></label>

                        <input type="number" name="price" 

                               value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>" 

                               required min="0" step="0.01" placeholder="e.g., 1299000">

                    </div>

                    

                    <div class="form-group">

                        <label>Stock Quantity <span class="required">*</span></label>

                        <input type="number" name="stock" 

                               value="<?php echo isset($_POST['stock']) ? htmlspecialchars($_POST['stock']) : ''; ?>" 

                               required min="0" placeholder="e.g., 50">

                    </div>

                </div>

                

                <div class="form-group">

                    <label>Category <span class="required">*</span></label>

                    <select name="category" required>

                        <option value="">Select Category</option>

                        <?php foreach ($categories as $cat): ?>

                            <option value="<?php echo $cat; ?>" 

                                    <?php echo (isset($_POST['category']) && $_POST['category'] == $cat) ? 'selected' : ''; ?>>

                                <?php echo $cat; ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                

                <div class="form-group">

                    <label>Product Image</label>

                    <div class="file-input-wrapper">

                        <span>📷 Choose Image</span>

                        <input type="file" name="image" accept="image/*" id="imageInput" onchange="previewImage(event)">

                    </div>

                    <div class="file-name" id="fileName">No file chosen</div>

                    <img id="imagePreview" class="image-preview" alt="Preview">

                    <p style="color: #718096; font-size: 0.85rem; margin-top: 0.5rem;">

                        Supported formats: JPG, PNG, GIF (Max: 5MB)

                    </p>

                </div>

                

                <div style="margin-top: 2rem;">

                    <button type="submit" class="btn btn-primary">Add Product</button>

                    <a href="products.php" class="btn btn-secondary">Cancel</a>

                </div>

            </form>

        </div>

    </div>

    

    <script>

        function previewImage(event) {

            const file = event.target.files[0];

            const fileName = document.getElementById('fileName');

            const preview = document.getElementById('imagePreview');

            

            if (file) {

                fileName.textContent = file.name;

                

                const reader = new FileReader();

                reader.onload = function(e) {

                    preview.src = e.target.result;

                    preview.style.display = 'block';

                }

                reader.readAsDataURL(file);

            } else {

                fileName.textContent = 'No file chosen';

                preview.style.display = 'none';

            }

        }

    </script>

</body>

</html>