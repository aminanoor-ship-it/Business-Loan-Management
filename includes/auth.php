<?php
/**
 * Authentication System
 * Business Loan Management System
 */

session_start();

define('REMEMBER_ME_COOKIE', 'blm_remember');
define('REMEMBER_ME_DAYS', 30);

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check user role
function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == $role;
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Redirect if not admin
function requireAdmin() {
    requireLogin();
    if (!hasRole('admin')) {
        header('Location: dashboard.php');
        exit();
    }
}

// Login user
function loginUser($userId, $fullName, $email, $role) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $fullName;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_role'] = $role;
}

function rememberMeSecret() {
    return hash('sha256', DB_HOST . DB_NAME . DB_USER . DB_PASS);
}

function rememberCookieOptions($expires) {
    return [
        'expires' => $expires,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ];
}

function setRememberMeCookie($userId, $passwordHash) {
    $expires = time() + (REMEMBER_ME_DAYS * 24 * 60 * 60);
    $signature = hash_hmac('sha256', $userId . '|' . $expires . '|' . $passwordHash, rememberMeSecret());
    $token = $userId . '.' . $expires . '.' . $signature;

    setcookie(REMEMBER_ME_COOKIE, $token, rememberCookieOptions($expires));
}

function clearRememberMeCookie() {
    setcookie(REMEMBER_ME_COOKIE, '', rememberCookieOptions(time() - 3600));
}

function attemptRememberedLogin() {
    global $pdo;

    if (isLoggedIn() || empty($_COOKIE[REMEMBER_ME_COOKIE])) {
        return;
    }

    $parts = explode('.', $_COOKIE[REMEMBER_ME_COOKIE]);
    if (count($parts) !== 3) {
        clearRememberMeCookie();
        return;
    }

    [$userId, $expires, $signature] = $parts;
    if (!ctype_digit($userId) || !ctype_digit($expires) || (int)$expires < time()) {
        clearRememberMeCookie();
        return;
    }

    $stmt = $pdo->prepare("SELECT id, full_name, email, password, role FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user) {
        clearRememberMeCookie();
        return;
    }

    $expected = hash_hmac('sha256', $userId . '|' . $expires . '|' . $user['password'], rememberMeSecret());
    if (!hash_equals($expected, $signature)) {
        clearRememberMeCookie();
        return;
    }

    loginUser($user['id'], $user['full_name'], $user['email'], $user['role']);
    setRememberMeCookie($user['id'], $user['password']);
}

// Logout user
function logoutUser() {
    clearRememberMeCookie();
    session_destroy();
    header('Location: login.php');
    exit();
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function getPasswordStrengthError($password) {
    if (strlen($password) < 8) {
        return 'Password must be at least 8 characters';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return 'Password must include at least one uppercase letter';
    }
    if (!preg_match('/[a-z]/', $password)) {
        return 'Password must include at least one lowercase letter';
    }
    if (!preg_match('/[0-9]/', $password)) {
        return 'Password must include at least one number';
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        return 'Password must include at least one special character';
    }

    return '';
}

// Get current user info
function getCurrentUser() {
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'full_name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role']
        ];
    }
    return null;
}

// Handle logout if requested
if (isset($_GET['logout'])) {
    logoutUser();
}

attemptRememberedLogin();
