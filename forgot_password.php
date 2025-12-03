<?php
include 'db.php';
include 'utils.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $update = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expiry = ? WHERE id = ?");
        $update->execute([$token, $expiry, $user['id']]);
        $link = "http://localhost/todo-app/reset_password.php?token=$token";
        simulate_email($email, "Password Reset", "Click: $link");
        $message = '<div class="alert alert-success mt-3">Check <code>email_log.txt</code> for your reset link!</div>';
    } else {
        $message = '<div class="alert alert-danger mt-3">Email not found!</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --accent: #ffb703;
            --accent-dark: #fb8500;
            --radius: 1rem;
        }

        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, Arial;
        }

        .card {
            border: none;
            border-radius: var(--radius);
            box-shadow: 0 10px 25px rgba(0,0,0,0.18);
            max-width: 420px;
            width: 100%;
            overflow: hidden;
        }

        .card-header {
            background: var(--accent);
            color: #fff;
            text-align: center;
            padding: 1.25rem;
        }

        .card-header h3 {
            margin: 0;
            font-weight: 600;
            font-size: 1.5rem;
        }

        .card-body {
            background: #fff;
            padding: 1.75rem;
        }

        .form-control {
            border-radius: 0.5rem;
            padding-left: 2.5rem;
        }

        .form-group {
            position: relative;
        }

        .form-group i {
            position: absolute;
            top: 50%;
            left: 0.85rem;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 1.1rem;
        }

        .btn-warning {
            background: var(--accent);
            border: none;
            border-radius: 0.5rem;
            color: #fff;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .btn-warning:hover {
            background: var(--accent-dark);
        }

        .alert {
            border-radius: 0.5rem;
        }

        .text-muted a {
            color: #2575fc;
            text-decoration: underline;
        }

        .text-muted a:hover {
            text-decoration: none;
        }

        .card-footer {
            background: #f8f9fa;
            text-align: center;
            padding: 0.75rem;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            <h3><i class="bi bi-envelope-fill me-2"></i>Forgot Password</h3>
            <p class="mb-0 text-white-50" style="font-size:0.95rem;">Enter your email to receive a reset link</p>
        </div>
        <div class="card-body">
            <?= $message ?>

            <form method="POST">
                <div class="form-group mb-3">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
                </div>
                <button type="submit" class="btn btn-warning w-100 py-2">
                    <i class="bi bi-send-fill me-1"></i> Send Reset Link
                </button>
            </form>
        </div>
        <div class="card-footer text-muted">
            <a href="index.php"><i class="bi bi-arrow-left"></i> Back to Login</a>
        </div>
    </div>
</body>
</html>
