<?php
namespace App\Core;

class Session {
    // Check if user is logged in
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Get current logged-in user ID
    public static function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    // Get current logged-in user role
    public static function getUserRole() {
        return $_SESSION['user_role'] ?? null;
    }

    // Get current logged-in user name
    public static function getUserName() {
        return $_SESSION['user_name'] ?? 'User';
    }

    // Force authentication check, redirect to login if not authenticated
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            set_flash('error', 'You must log in to access this page.', 'danger');
            redirect('/login');
        }
    }

    // Force role check (e.g. check if user is admin)
    public static function requireRole($role) {
        self::requireLogin();
        
        $roles = is_array($role) ? $role : [$role];
        if (!in_array(self::getUserRole(), $roles)) {
            set_flash('error', 'Access Denied: You do not have permissions to view this resource.', 'danger');
            redirect('/dashboard'); // or standard public landing page
        }
    }

    // Set user login credentials on session
    public static function login($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
    }

    // Destroy session
    public static function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_role']);
        session_destroy();
    }
}
