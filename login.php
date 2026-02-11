<?php

// login.php - User Login

require_once 'config.php';



// Redirect if already logged in

if (isLoggedIn()) {

    redirect('index.php');

}



$error = '';



if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = clean($_POST['username']);

    $password = $_POST['password'];

    

    $sql = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";

    $result = mysqli_query($conn, $sql);

    

    if ($user = mysqli_fetch_assoc($result)) {

        if (password_verify($password, $user['password'])) {

            // Set session variables

            $_SESSION['user_id'] = $user['id'];

            $_SESSION['username'] = $user['username'];

            $_SESSION['full_name'] = $user['full_name'];

            $_SESSION['is_admin'] = $user['is_admin'];

            

            // Redirect based on role

            if ($user['is_admin'] == 1) {

                setMessage("Welcome back, Admin!", "success");

                redirect('admin/index.php');

            } else {

                setMessage("Welcome back, " . $user['full_name'] . "!", "success");

                redirect('index.php');

            }

        } else {

            $error = "Invalid password";

        }

    } else {

        $error = "User not found";

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Mr compilex Electronics</title>

    <style>

        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }

        

        body {

            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 2rem 1rem;

        }

        

        .auth-container {

            max-width: 420px;

            width: 100%;

            background: white;

            border-radius: 12px;

            box-shadow: 0 10px 40px rgba(0,0,0,0.2);

            padding: 2.5rem;

        }

        

        .logo {

            text-align: center;

            margin-bottom: 2rem;

        }

        

        .logo h1 {

            font-size: 2rem;

            color: #667eea;

            margin-bottom: 0.5rem;

        }

        

        .logo p {

            color: #718096;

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

        

        .form-group input {

            width: 100%;

            padding: 0.75rem;

            border: 2px solid #e2e8f0;

            border-radius: 6px;

            font-size: 1rem;

            transition: border-color 0.3s;

        }

        

        .form-group input:focus {

            outline: none;

            border-color: #667eea;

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

            width: 100%;

        }

        

        .btn-primary:hover {

            background: #5568d3;

            transform: translateY(-2px);

            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);

        }

        

        .error {

            background: #fed7d7;

            color: #742a2a;

            padding: 1rem;

            border-radius: 6px;

            margin-bottom: 1.5rem;

            border-left: 4px solid #fc8181;

        }

        

        .success {

            background: #c6f6d5;

            color: #22543d;

            padding: 1rem;

            border-radius: 6px;

            margin-bottom: 1.5rem;

            border-left: 4px solid #48bb78;

        }

        

        .text-center {

            text-align: center;

            margin-top: 1.5rem;

            color: #718096;

        }

        

        .text-center a {

            color: #667eea;

            text-decoration: none;

            font-weight: 600;

        }

        

        .text-center a:hover {

            text-decoration: underline;

        }

        

        .divider {

            margin: 1.5rem 0;

            text-align: center;

            position: relative;

        }

        

        .divider::before {

            content: '';

            position: absolute;

            top: 50%;

            left: 0;

            right: 0;

            height: 1px;

            background: #e2e8f0;

        }

        

        .divider span {

            background: white;

            padding: 0 1rem;

            position: relative;

            color: #a0aec0;

            font-size: 0.9rem;

        }

        

        .demo-info {

            background: #ebf8ff;

            border: 1px solid #90cdf4;

            padding: 1rem;

            border-radius: 6px;

            margin-bottom: 1.5rem;

            font-size: 0.9rem;

            color: #2c5282;

        }

        

        .demo-info strong {

            display: block;

            margin-bottom: 0.5rem;

        }

    </style>

</head>

<body>

    <div class="auth-container">

        <div class="logo">

            <h1>⚡ Mr compilex Electronics</h1>

            <p>Sign in to your account</p>

        </div>

        

        <div class="demo-info">

            <strong>Demo Credentials:</strong>

            Admin: username: <code>admin</code>, password: <code>admin123</code>

        </div>

        

        <?php 

        $msg = getMessage();

        if ($msg): 

        ?>

            <div class="<?php echo $msg['type'] == 'success' ? 'success' : 'error'; ?>">

                <?php echo htmlspecialchars($msg['message']); ?>

            </div>

        <?php endif; ?>

        

        <?php if ($error): ?>

            <div class="error"><?php echo htmlspecialchars($error); ?></div>

        <?php endif; ?>

        

        <form method="POST" action="">

            <div class="form-group">

                <label>Username or Email</label>

                <input type="text" name="username" 

                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 

                       required autofocus>

            </div>

            

            <div class="form-group">

                <label>Password</label>

                <input type="password" name="password" required>

            </div>

            

            <button type="submit" class="btn btn-primary">Sign In</button>

        </form>

        

        <div class="divider">

            <span>OR</span>

        </div>

        

        <p class="text-center">

            Don't have an account? <a href="register.php">Create one here</a>

        </p>

        

        <p class="text-center" style="margin-top: 0.5rem;">

            <a href="index.php">← Back to Home</a>

        </p>

    </div>

</body>

</html>