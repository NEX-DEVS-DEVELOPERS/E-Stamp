<?php

namespace Estamp\Auth;

use Estamp\Database\Connection;

/**
 * Database-Based Authentication System
 * This provides authentication using the database
 */
class DatabaseAuth
{
    private $db;
    
    public function __construct()
    {
        $this->db = Connection::getInstance();
    }
    
    public function authenticate($username, $password)
    {
        try {
            $user = $this->db->fetch(
                "SELECT id, username, email, password_hash, fullname, status, email_verified, last_login, created_at 
                 FROM users 
                 WHERE (username = ? OR email = ?) AND status = 'active'",
                [$username, $username]
            );
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // Update last login
                $this->db->query(
                    "UPDATE users SET last_login = NOW() WHERE id = ?",
                    [$user['id']]
                );
                
                return $user;
            }
            
            return false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function getUserById($id)
    {
        try {
            return $this->db->fetch(
                "SELECT id, username, email, fullname, status, email_verified, last_login, created_at, 
                        vendor_name, vendor_code, vendor_location, vendor_phone 
                 FROM users 
                 WHERE id = ?",
                [$id]
            );
        } catch (Exception $e) {
            return null;
        }
    }
    
    public function getUserByUsername($username)
    {
        try {
            return $this->db->fetch(
                "SELECT id, username, email, fullname, status, email_verified, last_login, created_at, 
                        vendor_name, vendor_code, vendor_location, vendor_phone 
                 FROM users 
                 WHERE username = ? OR email = ?",
                [$username, $username]
            );
        } catch (Exception $e) {
            return null;
        }
    }
    
    public function getAllUsers()
    {
        try {
            return $this->db->fetchAll(
                "SELECT id, username, email, fullname, status, email_verified, last_login, created_at, 
                        vendor_name, vendor_code, vendor_location, vendor_phone 
                 FROM users 
                 ORDER BY created_at DESC"
            );
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function createUser($userData)
    {
        try {
            // Check if username or email already exists
            $existing = $this->db->fetch(
                "SELECT id FROM users WHERE username = ? OR email = ?",
                [$userData['username'], $userData['email']]
            );
            
            if ($existing) {
                throw new Exception('Username or email already exists');
            }
            
            // Hash password if provided
            if (isset($userData['password'])) {
                $userData['password_hash'] = password_hash($userData['password'], PASSWORD_DEFAULT);
                unset($userData['password']);
            }
            
            // Prepare insert data
            $fields = [];
            $values = [];
            $placeholders = [];
            
            // Define required fields
            $requiredFields = ['username', 'email', 'password_hash', 'fullname'];
            $optionalFields = ['status', 'email_verified'];
            
            // Add required fields
            foreach ($requiredFields as $field) {
                if (isset($userData[$field])) {
                    $fields[] = $field;
                    $values[] = $userData[$field];
                    $placeholders[] = '?';
                }
            }
            
            // Add optional fields with defaults
            foreach ($optionalFields as $field) {
                $fields[] = $field;
                if (isset($userData[$field])) {
                    if ($field === 'email_verified') {
                        $values[] = (bool)$userData[$field] ? 1 : 0;
                    } else {
                        $values[] = $userData[$field];
                    }
                } else {
                    // Set default values
                    if ($field === 'email_verified') {
                        $values[] = 0; // false
                    } elseif ($field === 'status') {
                        $values[] = 'active';
                    }
                }
                $placeholders[] = '?';
            }
            
            $sql = "INSERT INTO users (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
            $this->db->query($sql, $values);
            
            $userId = $this->db->lastInsertId();
            return $this->getUserById($userId);
            
        } catch (Exception $e) {
            throw $e;
        }
    }
    
    public function updateUser($id, $userData)
    {
        try {
            // Check if username or email already exists for other users
            if (isset($userData['username']) || isset($userData['email'])) {
                $existing = $this->db->fetch(
                    "SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?",
                    [$userData['username'] ?? '', $userData['email'] ?? '', $id]
                );
                
                if ($existing) {
                    throw new Exception('Username or email already exists');
                }
            }
            
            // Hash password if provided
            if (isset($userData['password']) && !empty($userData['password'])) {
                $userData['password_hash'] = password_hash($userData['password'], PASSWORD_DEFAULT);
                unset($userData['password']);
            }
            
            // Prepare update data
            $updateFields = [];
            $values = [];
            
            $allowedFields = ['username', 'email', 'password_hash', 'fullname', 'status', 'email_verified'];
            foreach ($allowedFields as $field) {
                if (isset($userData[$field])) {
                    $updateFields[] = "$field = ?";
                    $values[] = $userData[$field];
                }
            }
            
            if (empty($updateFields)) {
                return $this->getUserById($id);
            }
            
            $values[] = $id; // Add ID for WHERE clause
            $sql = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = ?";
            $this->db->query($sql, $values);
            
            return $this->getUserById($id);
            
        } catch (Exception $e) {
            throw $e;
        }
    }
    
    public function deleteUser($id)
    {
        try {
            $this->db->query("DELETE FROM users WHERE id = ?", [$id]);
            return true;
        } catch (Exception $e) {
            throw $e;
        }
    }
}
