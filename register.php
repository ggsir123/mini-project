<?php
include 'db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $message = '<div class="alert alert-danger">Passwords do not match!</div>';
    } elseif (!isset($_POST['terms'])) {
        $message = '<div class="alert alert-danger">You must agree to the terms!</div>';
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        try {
            $stmt->execute([$username, $email, $hashed]);
            $message = '<div class="alert alert-success">Registration successful! <a href="index.php" class="alert-link">Login now</a>.</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Username or email already taken!</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 420px;
            width: 100%;
        }
        .card-header {
            background: #2575fc;
            color: #fff;
            text-align: center;
            padding: 1.5rem;
        }
        .card-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 1.6rem;
        }
        .form-control {
            border-radius: 0.5rem;
        }
        .btn-primary {
            background: #2575fc;
            border: none;
            border-radius: 0.5rem;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background: #1b5fd4;
        }
        .form-check-label {
            font-size: 0.9rem;
        }
        .toggle-password {
            cursor: pointer;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        .alert {
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h2>Create Account</h2>
        <p class="mb-0 text-white-50">Join us and organize your tasks easily</p>
    </div>
    <div class="card-body p-4">
        <?= $message ?>

        <form method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>

            <div class="mb-3 position-relative">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control password-field" placeholder="Enter password" required>
                <i class="bi bi-eye toggle-password"></i>
            </div>

            <div class="mb-3 position-relative">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control password-field" placeholder="Confirm password" required>
                <i class="bi bi-eye toggle-password"></i>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="terms" class="form-check-input" id="termsCheck" required>
                <label class="form-check-label" for="termsCheck">
                    I agree to the <a href="#">Terms & Conditions</a>
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">Register</button>

            <div class="text-center mt-3">
                <small class="text-muted">Already have an account?
                    <a href="index.php" class="text-decoration-none">Login here</a>
                </small>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.js"></script>
<script>
document.querySelectorAll('.toggle-password').forEach(icon => {
    icon.addEventListener('click', () => {
        const input = icon.previousElementSibling;
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
