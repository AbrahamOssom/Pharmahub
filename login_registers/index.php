<?php
session_start();

// Redirect already-logged-in users to home
if (isset($_SESSION['user_id'])) {
    header("Location: ../home/index.php");
    exit();
}

$errors = [
    'login'    => $_SESSION['login_error']     ?? '',
    'register' => $_SESSION['register_error']  ?? ''
];
$success    = $_SESSION['register_success'] ?? '';
$activeForm = $_SESSION['active_form']      ?? 'login';

// Clear flash messages after reading
unset(
    $_SESSION['login_error'],
    $_SESSION['register_error'],
    $_SESSION['register_success'],
    $_SESSION['active_form']
);

function showError($msg) {
    return !empty($msg) ? "<p class='error-message'>" . htmlspecialchars($msg) . "</p>" : '';
}
function showSuccess($msg) {
    return !empty($msg) ? "<p class='success-message'>" . htmlspecialchars($msg) . "</p>" : '';
}
function isActive($form, $active) {
    return $form === $active ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register - PharmaHub</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="container">
        <!-- Login Form -->
        <div class="form-box <?= isActive('login', $activeForm) ?>" id="login-form">
            <form action="login_register.php" method="post">
                <h2>Login</h2>
                <?= showError($errors['login']) ?>
                <?= showSuccess($success) ?>
                <input type="email"    name="email"    placeholder="Email"    required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
                <p>Don't Have An Account? <a href="#" onclick="showform('register-form')">Register</a></p>
            </form>
        </div>

        <!-- Register Form -->
        <div class="form-box <?= isActive('register', $activeForm) ?>" id="register-form">
            <form action="login_register.php" method="post">
                <h2>Register</h2>
                <?= showError($errors['register']) ?>
                <input type="text"     name="name"     placeholder="Full Name"       required>
                <input type="email"    name="email"    placeholder="Email"           required>
                <input type="password" name="password" placeholder="Password"        required>
                <input type="text"     name="contact"  placeholder="Contact Number"  required>
                <input type="text"     name="id_card"  placeholder="ID Card Number"  required>
                <button type="submit" name="register">Register</button>
                <p>Already Have An Account? <a href="#" onclick="showform('login-form')">Login</a></p>
            </form>
        </div>
    </div>
    <script>
        function showform(formId) {
            document.querySelectorAll('.form-box').forEach(f => f.classList.remove('active'));
            document.getElementById(formId).classList.add('active');
        }
    </script>
</body>
</html>
