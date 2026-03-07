<?php
session_start();
require_once 'config.php';

// ── REGISTRATION ──────────────────────────────────────────────────────────────
if (isset($_POST['register'])) {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $contact  = trim($_POST['contact']  ?? '');
    $id_card  = trim($_POST['id_card']  ?? '');

    // Check if email already exists (prepared statement)
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['register_error'] = 'Email is already registered!';
        $_SESSION['active_form']    = 'register';
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $ins = $conn->prepare(
            "INSERT INTO users (name, email, password, contact, id_card) VALUES (?, ?, ?, ?, ?)"
        );
        $ins->bind_param("sssss", $name, $email, $hashed, $contact, $id_card);
        if ($ins->execute()) {
            $_SESSION['register_success'] = 'Account created! Please log in.';
            $_SESSION['active_form']      = 'login';
        } else {
            $_SESSION['register_error'] = 'Registration failed. Please try again.';
            $_SESSION['active_form']    = 'register';
        }
        $ins->close();
    }
    $stmt->close();
    header("Location: index.php");
    exit();
}

// ── LOGIN ─────────────────────────────────────────────────────────────────────
if (isset($_POST['login'])) {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Regenerate session to prevent session fixation
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email']= $user['email'];
            $_SESSION['user_role'] = $user['role'] ?? 'user';
            $stmt->close();
            header("Location: ../home/index.php");
            exit();
        }
    }
    $stmt->close();
    $_SESSION['login_error'] = 'Incorrect email or password.';
    $_SESSION['active_form'] = 'login';
    header("Location: index.php");
    exit();
}

// ── LOGOUT ────────────────────────────────────────────────────────────────────
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
