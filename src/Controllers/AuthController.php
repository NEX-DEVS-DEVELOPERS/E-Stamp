<?php

namespace Estamp\Controllers;

/**
 * Authentication Controller
 * Handles login, logout, and registration
 */
class AuthController
{
    public function login()
    {
        if (isLoggedIn()) {
            redirect('/dashboard');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = sanitize($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            
            if (empty($username) || empty($password)) {
                $error = 'Please fill in all fields';
            } else {
                try {
                    $auth = new \Estamp\Auth\DatabaseAuth();
                    $user = $auth->authenticate($username, $password);
                    
                    if ($user) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['fullname'] = $user['fullname'];
                        $_SESSION['email'] = $user['email'];
                        
                        redirect('/dashboard');
                        return;
                    } else {
                        $error = 'Invalid username or password';
                    }
                } catch (Exception $e) {
                    $error = 'Login failed. Please try again.';
                }
            }
        }
        
        $data = [
            'title' => 'Login - E-Stamp Online',
            'page_title' => 'Login',
            'error' => $error ?? null
        ];
        
        $this->render('login', $data);
    }
    
    
    public function logout()
    {
        session_destroy();
        redirect('/');
    }
    
    private function render($view, $data = [])
    {
        extract($data);
        include __DIR__ . "/../../templates/header.php";
        include __DIR__ . "/../../templates/{$view}.php";
        include __DIR__ . "/../../templates/footer.php";
    }
}
