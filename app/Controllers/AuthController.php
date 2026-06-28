<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\CSRF;
use App\Models\User;
use App\Models\Plan;

class AuthController extends Controller {
    // Show login page
    public function showLogin() {
        if (Session::isLoggedIn()) {
            if (Session::getUserRole() === 'admin') {
                redirect('/admin/dashboard');
            } else {
                redirect('/dashboard');
            }
        }
        $this->view('public/login', ['page_title' => 'Sign In - Apex Gym']);
    }

    // Process login
    public function login() {
        CSRF::verifyPost();

        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            set_flash('error', 'Please fill in all credentials.', 'danger');
            redirect('/login');
        }

        // .env Admin credentials override bypass check
        $envAdminEmail = $_ENV['ADMIN_EMAIL'] ?? 'admin@gym.com';
        $envAdminPassword = $_ENV['ADMIN_PASSWORD'] ?? 'admin123';
        
        if ($email === $envAdminEmail && $password === $envAdminPassword) {
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            if (!$user) {
                $user = [
                    'id' => 1,
                    'name' => 'Admin System',
                    'email' => $envAdminEmail,
                    'role' => 'admin',
                    'status' => 'active'
                ];
            }
            Session::login($user);
            set_flash('success', 'Logged in as Administrator.', 'success');
            redirect('/admin/dashboard');
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] !== 'active') {
                set_flash('error', 'Your account has been deactivated. Contact management.', 'danger');
                redirect('/login');
            }

            // Set login session
            Session::login($user);

            // Redirect based on role
            if ($user['role'] === 'admin') {
                set_flash('success', 'Logged in as Administrator.', 'success');
                redirect('/admin/dashboard');
            } else {
                set_flash('success', 'Welcome back, ' . $user['name'] . '!', 'success');
                redirect('/dashboard');
            }
        } else {
            set_flash('error', 'Invalid email or password combination.', 'danger');
            redirect('/login');
        }
    }

    // Show register page
    public function showRegister() {
        if (Session::isLoggedIn()) {
            redirect('/dashboard');
        }
        
        $planModel = new Plan();
        $this->view('public/register', [
            'plans' => $planModel->getAll(),
            'page_title' => 'Create Account - Apex Gym'
        ]);
    }

    // Process registration
    public function register() {
        CSRF::verifyPost();

        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $planId = intval($_POST['membership_plan_id'] ?? 0);

        if (empty($name) || empty($email) || empty($password)) {
            set_flash('error', 'Please fill in all required fields.', 'danger');
            redirect('/register');
        }

        $userModel = new User();
        $existing = $userModel->findByEmail($email);

        if ($existing) {
            set_flash('error', 'Email is already registered. Please log in.', 'danger');
            redirect('/register');
        }

        // Create member account & profile
        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => $password,
            'membership_plan_id' => $planId ?: null
        ];

        $userId = $userModel->createMember($data);

        if ($userId) {
            // Load new user for login session
            $user = $userModel->findById($userId);
            Session::login($user);

            set_flash('success', 'Account created successfully! Welcome to Apex Gym.', 'success');
            redirect('/dashboard');
        } else {
            set_flash('error', 'Something went wrong. Please try again.', 'danger');
            redirect('/register');
        }
    }

    // Process logout
    public function logout() {
        Session::logout();
        redirect('/login');
    }
}
