<?php
/**
 * Login Page
 * Business Loan Management System
 */
$pageTitle = 'Login';
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$email = '';
$remember_me = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember_me = isset($_POST['remember_me']);

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email or password';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && verifyPassword($password, $user['password'])) {
                loginUser($user['id'], $user['full_name'], $user['email'], $user['role']);
                if ($remember_me) {
                    setRememberMeCookie($user['id'], $user['password']);
                } else {
                    clearRememberMeCookie();
                }
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Invalid email or password';
            }
        } catch (PDOException $e) {
            $error = 'Login failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> - Business Loan Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            margin: 0;
            overflow-x: hidden;
            font-family: 'Inter', sans-serif;
        }

        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #f0fdf4 0%, #dbeafe 100%);
            position: relative;
            overflow: hidden;
        }

        /* Abstract Floating Background Shapes */
        .bg-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            animation: float 12s infinite ease-in-out alternate;
        }
        
        .shape-1 {
            width: 500px;
            height: 500px;
            background: rgba(16, 185, 129, 0.4); /* Green */
            top: -150px;
            left: -150px;
        }

        .shape-2 {
            width: 400px;
            height: 400px;
            background: rgba(59, 130, 246, 0.4); /* Blue */
            bottom: -100px;
            right: -100px;
            animation-delay: -6s;
            animation-duration: 15s;
        }

        .shape-3 {
            width: 300px;
            height: 300px;
            background: rgba(245, 158, 11, 0.3); /* Orange/Yellow */
            top: 20%;
            right: 15%;
            animation-delay: -3s;
            animation-duration: 10s;
        }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -50px) scale(1.1); }
            100% { transform: translate(-40px, 20px) scale(0.9); }
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 24px;
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.05);
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(40px);
            z-index: 1;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
            animation: fadeIn 0.6s ease forwards;
            animation-delay: 0.2s;
            opacity: 0;
        }
        
        .auth-header i {
            font-size: 3.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
            display: inline-block;
            transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .auth-card:hover .auth-header i {
            transform: scale(1.2) rotate(10deg);
        }

        .auth-header h2 {
            color: var(--ink);
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .form-group {
            position: relative;
            animation: fadeIn 0.6s ease forwards;
            opacity: 0;
        }

        .form-group:nth-child(1) { animation-delay: 0.3s; }
        .form-group:nth-child(2) { animation-delay: 0.4s; }
        .form-group:nth-child(3) { animation-delay: 0.5s; }

        .form-control {
            transition: all 0.3s ease;
            border: 2px solid transparent;
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(4px);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            font-size: 1rem;
        }

        .form-control:focus {
            background: #ffffff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
            transform: translateY(-2px);
        }

        button[type="submit"] {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            padding: 1rem;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 12px;
            animation: fadeIn 0.6s ease forwards;
            animation-delay: 0.6s;
            opacity: 0;
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
            color: white;
        }

        button[type="submit"]::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: all 0.6s ease;
        }

        button[type="submit"]:hover::after {
            left: 100%;
        }

        button[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(16, 185, 129, 0.3);
        }

        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            animation: fadeIn 0.6s ease forwards;
            animation-delay: 0.7s;
            opacity: 0;
            font-weight: 500;
        }

        .auth-footer a {
            color: var(--primary-color);
            text-decoration: none;
            position: relative;
        }

        .auth-footer a::after {
            content: '';
            position: absolute;
            width: 100%;
            transform: scaleX(0);
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: var(--primary-color);
            transform-origin: bottom right;
            transition: transform 0.25s ease-out;
        }

        .auth-footer a:hover::after {
            transform: scaleX(1);
            transform-origin: bottom left;
        }

        .demo-credentials {
            margin-top: 1.5rem;
            padding: 1rem;
            background: rgba(241, 245, 249, 0.7);
            border-radius: 12px;
            font-size: 0.875rem;
            animation: fadeIn 0.6s ease forwards;
            animation-delay: 0.8s;
            opacity: 0;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        .demo-credentials:hover {
            background: rgba(241, 245, 249, 0.95);
            transform: translateY(-2px);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Abstract Glassmorphism Background Shapes -->
        <div class="bg-shape shape-1"></div>
        <div class="bg-shape shape-2"></div>
        <div class="bg-shape shape-3"></div>

        <div class="auth-card">
            <div class="auth-header">
                <i class="fas fa-store" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h2>Welcome Back</h2>
                <p>Login to your account</p>
            </div>

            <?php if ($error): ?>
            <div class="alert alert-danger" style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-control" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($email); ?>" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                </div>
                <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                    <input type="checkbox" id="rememberMe" name="remember_me" <?php echo $remember_me ? 'checked' : ''; ?>>
                    <label for="rememberMe" class="form-label" style="margin-bottom: 0;">Remember me</label>
                </div>
                <button type="submit" class="btn btn-primary w-full">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
            </div>

            <div class="demo-credentials">
                <p><strong>Demo Credentials:</strong></p>
                <p>Admin: admin@businessloan.com</p>
                <p>Staff: staff@businessloan.com</p>
                <p>Password: password</p>
            </div>
        </div>
    </div>
</body>
</html>
