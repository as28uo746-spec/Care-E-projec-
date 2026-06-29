<?php
require_once __DIR__ . '/db.php';

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_role($role) {
    $u = current_user();
    if (!$u || $u['role'] !== $role) {
        redirect('../login.php');
    }
}

function login_user($username, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if (!$user) return false;

    $ok = false;
    // Try bcrypt
    if (password_verify($password, $user['password'])) {
        $ok = true;
    } else {
        // Fallback: allow seeded plain defaults, then upgrade hash
        $defaults = ['admin'=>'admin123','dr.sharma'=>'doctor123','patient1'=>'patient123'];
        if (isset($defaults[$user['username']]) && $defaults[$user['username']] === $password) {
            $ok = true;
            $new = password_hash($password, PASSWORD_BCRYPT);
            $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$new, $user['id']]);
        }
    }
    if (!$ok) return false;

    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'role' => $user['role'],
    ];
    return true;
}

function logout_user() {
    $_SESSION = [];
    session_destroy();
}
