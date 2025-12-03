<?php
include 'db.php';

$message = '';
$token = $_GET['token'] ?? '';

if (empty($token)) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_expiry > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    $message = '<div class="alert alert-danger mt-3">Invalid or expired token!</div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm || strlen($password) < 8) {
        $message = '<div class="alert alert-danger mt-3">Passwords must match and be at least 8 characters!</div>';
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expiry = NULL WHERE id = ?");
        $update->execute([$hashed, $user['id']]);
        $message = '<div class="alert alert-success mt-3">Password successfully reset! <a href="index.php">Login</a></div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password | Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --accent: #2575fc;
            --radius: 1rem;
        }

        body {
            background: linear-gradient(135deg, #6a11cb 0%, var(--accent) 100%);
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
            padding: 1.75rem;
            background: #fff;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon input {
            padding-right: 3rem;
        }

        .toggle-password {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            font-size: 1.1rem;
        }

        .btn-primary {
            background: var(--accent);
            border: none;
            border-radius: 0.5rem;
        }

        .alert {
            border-radius: 0.5rem;
        }

        a {
            text-decoration: underline;
            color: var(--accent);
        }

        a:hover {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            <h3>Reset Password</h3>
            <p class="mb-0 text-white-50" style="font-size:0.95rem;">Enter your new password below</p>
        </div>
        <div class="card-body">
            <?= $message ?>

            <?php if ($user): ?>
                <form method="POST" novalidate>
                    <div class="mb-3 input-with-icon">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control password-field" placeholder="Enter new password" required>
                        <span class="toggle-password"><i class="bi bi-eye"></i></span>
                    </div>
                    <div class="mb-3 input-with-icon">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control confirm-field" placeholder="Confirm new password" required>
                        <span class="toggle-password"><i class="bi bi-eye"></i></span>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Reset Password</button>
                    <div class="text-center mt-3">
                        <a href="index.php">Back to Login</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.querySelectorAll('.toggle-password').forEach(icon => {
        icon.addEventListener('click', () => {
            const input = icon.parentElement.querySelector('input');
            const i = icon.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                i.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                i.classList.replace('bi-eye-slash', 'bi-eye');
            }
            input.focus();
        });
    });
    </script>
</body>
</html>
