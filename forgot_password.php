<?php
session_start();
require_once 'db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier']); // registration number or email

    // Check if user exists (by registration_no or email)
    $stmt = $pdo->prepare("SELECT id, registration_no, full_name, email FROM users WHERE registration_no = ? OR email = ?");
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Generate a secure token
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Store token in database (you need to add these columns to users table)
        $updateStmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
        $updateStmt->execute([$token, $expires, $user['id']]);

        // Send email
        $resetLink = "http://" . $_SERVER['HTTP_HOST'] . "/reset_password.php?token=" . $token;
        $subject = "Password Reset Request";
        $body = "Hello " . $user['full_name'] . ",\n\nClick the link below to reset your password:\n" . $resetLink . "\n\nThis link expires in 1 hour.\n\nIf you did not request this, ignore this email.";

        // Use mail() or PHPMailer – here a simple mail() example
        $headers = "From: no-reply@yourdomain.com\r\n";
        if (mail($user['email'], $subject, $body, $headers)) {
            $message = "A password reset link has been sent to your email address.";
        } else {
            $error = "Failed to send email. Please try again later.";
        }
    } else {
        $error = "No account found with that registration number or email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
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
        .reset-container {
            background: white;
            border-radius: 2rem;
            padding: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            max-width: 450px;
            width: 100%;
        }
        .btn-primary {
            background: linear-gradient(90deg, #2c3e66, #3e5a8c);
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(44,62,102,0.3);
        }
        .form-control {
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            padding: 0.75rem 1rem;
        }
        .form-control:focus {
            border-color: #2c3e66;
            box-shadow: 0 0 0 3px rgba(44,62,102,0.2);
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <h2 class="mb-3">Forgot Password</h2>
        <p class="text-muted mb-4">Enter your registration number or email address and we'll send you a link to reset your password.</p>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-4">
                <label for="identifier" class="form-label fw-semibold">Registration Number or Email</label>
                <input type="text" class="form-control" id="identifier" name="identifier" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
            <div class="text-center mt-3">
                <a href="login.php" class="btn-link">Back to Login</a>
            </div>
        </form>
    </div>
</body>
</html>