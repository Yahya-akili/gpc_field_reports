<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_no = trim($_POST['registration_no']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE registration_no = ?");
    $stmt->execute([$reg_no]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_reg'] = $user['registration_no'];
        $_SESSION['user_name'] = $user['full_name'];
        header("Location: index1.php");
        exit;
    } else {
        $error = "Registration number or password incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Field Reports System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fc 0%, #eef2f9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .login-container {
            background: white;
            border-radius: 2rem;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            max-width: 1000px;
            width: 100%;
        }
        .image-side {
            background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%);
            padding: 2rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
        }
        .image-side img {
            max-width: 100%;
            height: auto;
            margin-bottom: 2rem;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.2);
        }
        .image-side h3 {
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .image-side p {
            opacity: 0.9;
            font-size: 0.95rem;
        }
        .form-side {
            padding: 2.5rem;
            background: white;
        }
        .form-side h2 {
            font-weight: 700;
            color: #1e2a47;
            margin-bottom: 0.5rem;
        }
        .form-side .subtitle {
            color: #64748b;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }
        .btn-login {
            background: linear-gradient(90deg, #2c3e66, #3e5a8c);
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(44,62,102,0.3);
            background: linear-gradient(90deg, #3e5a8c, #2c3e66);
        }
        .btn-link {
            color: #2c3e66;
            text-decoration: none;
            font-weight: 500;
        }
        .btn-link:hover {
            text-decoration: underline;
        }
        .form-control {
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            padding: 0.75rem 1rem;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #2c3e66;
            box-shadow: 0 0 0 3px rgba(44,62,102,0.2);
        }
        @media (max-width: 768px) {
            .image-side {
                padding: 2rem 1.5rem;
            }
            .form-side {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="row g-0">
            <!-- Left side: Image and branding -->
            <div class="col-md-6 image-side">
                <!-- Replace the src with your actual image path -->
                <img src="logo.png" alt="Gpc logo">
                <h3>Field Reports Management</h3>
                <p>Record and manage your field work reports, daily logs, and track your progress seamlessly.</p>
            </div>

            <!-- Right side: Login form -->
            <div class="col-md-6 form-side">
                <h2>Welcome</h2>
                <div class="subtitle">Sign in to access your dashboard</div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-4">
                        <label for="registration_no" class="form-label fw-semibold">Registration Number</label>
                        <input type="text" class="form-control" id="registration_no" name="registration_no" placeholder="e.g., NS0391/0539/2010" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <div class="text-end mb-3">
                        <a href="forgot_password.php" class="btn-link small">Forgot Password?</a>
                    </div>
                    <button type="submit" class="btn btn-primary btn-login w-100 mb-3">Login</button>
                    <div class="text-center">
                        <a href="register.php" class="btn-link">Don't have an account? Register</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>