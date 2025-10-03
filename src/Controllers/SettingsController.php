<?php

namespace Estamp\Controllers;

use Estamp\Auth\DatabaseAuth;
use Estamp\Database\Connection;

class SettingsController
{
    private $auth;
    private $db;

    public function __construct()
    {
        $this->auth = new DatabaseAuth();
        $this->db = Connection::getInstance();
    }

    public function index()
    {
        // Check if user is logged in
        if (!isLoggedIn()) {
            redirect('/login');
            return;
        }

        // Check if user is admin (only username 'admin' is admin)
        $user = getCurrentUser();
        $isAdmin = $user && $user['username'] === 'admin';
        
        if (!$isAdmin) {
            // Redirect non-admin users to dashboard
            redirect('/dashboard');
            return;
        }

        // Set page variables
        $title = 'Settings - E-Stamp Online';
        $page_title = 'Settings';
        $description = 'Admin settings and user management';

        // Get current user data
        $currentUser = getCurrentUser();

        // Include header
        include __DIR__ . '/../../templates/header.php';
        
        // Include settings page
        include __DIR__ . '/../../templates/settings.php';
        
        // Include footer
        include __DIR__ . '/../../templates/footer.php';
    }

    public function createUser()
    {
        // Check if user is admin
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $user = getCurrentUser();
        $isAdmin = $user && $user['username'] === 'admin';
        
        if (!$isAdmin) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }

        // Handle POST request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = sanitize($_POST['username'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $fullname = sanitize($_POST['fullname'] ?? '');
            $status = sanitize($_POST['status'] ?? 'active');

            // Basic validation
            if (empty($username) || empty($email) || empty($password) || empty($fullname)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
                return;
            }

            try {
                $userData = [
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                    'fullname' => $fullname,
                    'status' => $status,
                    'email_verified' => false
                ];

                $newUser = $this->auth->createUser($userData);

                echo json_encode([
                    'success' => true, 
                    'message' => 'User created successfully',
                    'user' => [
                        'id' => $newUser['id'],
                        'username' => $newUser['username'],
                        'email' => $newUser['email'],
                        'fullname' => $newUser['fullname'],
                        'status' => $newUser['status']
                    ]
                ]);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Error creating user: ' . $e->getMessage()]);
            }
        } else {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        }
    }

    public function updateUser()
    {
        // Check if user is admin
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $user = getCurrentUser();
        $isAdmin = $user && $user['username'] === 'admin';
        
        if (!$isAdmin) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }

        // Handle POST request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = sanitize($_POST['user_id'] ?? '');
            $username = sanitize($_POST['username'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $fullname = sanitize($_POST['fullname'] ?? '');
            $status = sanitize($_POST['status'] ?? 'active');

            // Basic validation
            if (empty($userId) || empty($username) || empty($email) || empty($fullname)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
                return;
            }

            try {
                // Check if username or email already exists for other users
                $existingUser = $this->db->fetch(
                    "SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?",
                    [$username, $email, $userId]
                );
                
                if ($existingUser) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Username or email already exists']);
                    return;
                }

                // Prepare update query
                $updateFields = ['username = ?', 'email = ?', 'fullname = ?', 'status = ?'];
                $updateValues = [$username, $email, $fullname, $status];

                // Add password update if provided
                if (!empty($password)) {
                    $updateFields[] = 'password_hash = ?';
                    $updateValues[] = password_hash($password, PASSWORD_DEFAULT);
                }

                $updateValues[] = $userId; // Add user ID for WHERE clause

                // Update user
                $sql = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = ?";
                $this->db->query($sql, $updateValues);

                echo json_encode([
                    'success' => true, 
                    'message' => 'User updated successfully',
                    'user' => [
                        'id' => $userId,
                        'username' => $username,
                        'email' => $email,
                        'fullname' => $fullname,
                        'status' => $status
                    ]
                ]);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Error updating user: ' . $e->getMessage()]);
            }
        } else {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        }
    }

    public function deleteUser()
    {
        // Check if user is admin
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $user = getCurrentUser();
        $isAdmin = $user && $user['username'] === 'admin';
        
        if (!$isAdmin) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }

        // Handle POST request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = sanitize($_POST['user_id'] ?? '');

            if (empty($userId)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'User ID is required']);
                return;
            }

            try {
                // Prevent admin from deleting themselves
                $currentUser = getCurrentUser();
                if ($currentUser && $currentUser['id'] == $userId) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Cannot delete your own account']);
                    return;
                }

                // Check if user exists
                $user = $this->db->fetch("SELECT id, username FROM users WHERE id = ?", [$userId]);
                if (!$user) {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'User not found']);
                    return;
                }

                // Delete user
                $this->db->query("DELETE FROM users WHERE id = ?", [$userId]);

                echo json_encode([
                    'success' => true, 
                    'message' => 'User deleted successfully'
                ]);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Error deleting user: ' . $e->getMessage()]);
            }
        } else {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        }
    }

    public function getUsers()
    {
        // Check if user is admin
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $user = getCurrentUser();
        $isAdmin = $user && $user['username'] === 'admin';
        
        if (!$isAdmin) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }

        try {
            // Fetch users from database using DatabaseAuth
            $users = $this->auth->getAllUsers();

            // Format the data
            $formattedUsers = array_map(function($user) {
                return [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'fullname' => $user['fullname'],
                    'status' => $user['status'],
                    'last_login' => $user['last_login'] ? date('Y-m-d H:i', strtotime($user['last_login'])) : 'Never',
                    'created_at' => date('Y-m-d', strtotime($user['created_at']))
                ];
            }, $users);

            echo json_encode([
                'success' => true,
                'users' => $formattedUsers,
                'total' => count($formattedUsers)
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error fetching users: ' . $e->getMessage()]);
        }
    }

    public function getUserById()
    {
        // Check if user is admin
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $user = getCurrentUser();
        $isAdmin = $user && $user['username'] === 'admin';
        
        if (!$isAdmin) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }

        // Get user ID from query parameter
        $userId = sanitize($_GET['id'] ?? '');

        if (empty($userId)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'User ID is required']);
            return;
        }

        try {
            // Fetch user from database
            $userData = $this->auth->getUserById($userId);

            if (!$userData) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'User not found']);
                return;
            }

            // Format the data (exclude sensitive information)
            $formattedUser = [
                'id' => $userData['id'],
                'username' => $userData['username'],
                'email' => $userData['email'],
                'fullname' => $userData['fullname'],
                'status' => $userData['status'],
                'last_login' => $userData['last_login'] ? date('Y-m-d H:i', strtotime($userData['last_login'])) : 'Never',
                'created_at' => date('Y-m-d', strtotime($userData['created_at']))
            ];

            echo json_encode([
                'success' => true,
                'user' => $formattedUser
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error fetching user: ' . $e->getMessage()]);
        }
    }

    public function saveSystemSettings()
    {
        // Check if user is admin
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $user = getCurrentUser();
        $isAdmin = $user && $user['username'] === 'admin';
        
        if (!$isAdmin) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }

        // Handle POST request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // In a real application, you would save system settings here
                echo json_encode([
                    'success' => true, 
                    'message' => 'System settings saved successfully'
                ]);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Error saving settings: ' . $e->getMessage()]);
            }
        } else {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        }
    }

    public function saveSecuritySettings()
    {
        // Check if user is admin
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $user = getCurrentUser();
        $isAdmin = $user && $user['username'] === 'admin';
        
        if (!$isAdmin) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }

        // Handle POST request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // In a real application, you would save security settings here
                echo json_encode([
                    'success' => true, 
                    'message' => 'Security settings saved successfully'
                ]);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Error saving settings: ' . $e->getMessage()]);
            }
        } else {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        }
    }
}
