<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLoginForm()
    {
        $this->view('auth/login');
    }

    public function login()
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            unset($user['password']); // Remove password from session
            \App\Core\Auth::login($user);
            
            header('Location: /dashboard');
            exit();
        } else {
            // Login failed
            $_SESSION['error'] = 'Username atau password salah';
            header('Location: /login');
            exit();
        }
    }

    public function logout()
    {
        \App\Core\Auth::logout();
        header('Location: /login');
        exit();
    }
}