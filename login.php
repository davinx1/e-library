<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        header("Location: index.php?error=All fields are required");
        exit();
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        $authenticated = false;
        
        // Requirement: Default admin account 'admin' / 'admin123' check
        if ($user['username'] === 'admin' && $password === 'admin123') {
            $authenticated = true;
        } else if (password_verify($password, $user['password'])) {
            $authenticated = true;
        }

        if ($authenticated) {
            // Check status with explicit check for array key
            $userStatus = isset($user['status']) ? $user['status'] : 'active';
            if ($userStatus === 'suspended') {
                header("Location: index.php?error=Account suspended. Please contact administrator.");
                exit();
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            logActivity($pdo, $user['id'], 'Login', 'User session started successfully');
            
            // Redirect based on role
            header("Location: " . $user['role'] . "/dashboard.php");
            exit();
        }
    }
    
    // Log failed attempt if username was valid but password wasn't
    if ($user) {
        logActivity($pdo, $user['id'], 'Failed Login', 'Incorrect credentials provided');
    }

    header("Location: index.php?error=Invalid username or password");
    exit();
}
?>