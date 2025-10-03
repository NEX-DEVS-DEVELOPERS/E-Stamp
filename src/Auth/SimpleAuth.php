<?php

namespace Estamp\Auth;

/**
 * Simple File-Based Authentication System
 * This provides authentication without requiring a database
 */
class SimpleAuth
{
    private static $usersFile = __DIR__ . '/../../data/users.json';
    
    public static function init()
    {
        // Create data directory if it doesn't exist
        $dataDir = dirname(self::$usersFile);
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }
        
        // Create default users file if it doesn't exist
        if (!file_exists(self::$usersFile)) {
            $defaultUsers = [
                [
                    'id' => 1,
                    'username' => 'admin',
                    'email' => 'admin@estamp.com',
                    'password_hash' => password_hash('Pass123', PASSWORD_DEFAULT),
                    'first_name' => 'System',
                    'last_name' => 'Administrator',
                    'role' => 'admin',
                    'status' => 'active',
                    'email_verified' => true,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            ];
            
            file_put_contents(self::$usersFile, json_encode($defaultUsers, JSON_PRETTY_PRINT));
        }
    }
    
    public static function authenticate($username, $password)
    {
        self::init();
        
        if (!file_exists(self::$usersFile)) {
            return false;
        }
        
        $users = json_decode(file_get_contents(self::$usersFile), true);
        
        foreach ($users as $user) {
            if (($user['username'] === $username || $user['email'] === $username) && 
                $user['status'] === 'active') {
                
                if (password_verify($password, $user['password_hash'])) {
                    return $user;
                }
            }
        }
        
        return false;
    }
    
    public static function getUserById($id)
    {
        self::init();
        
        if (!file_exists(self::$usersFile)) {
            return null;
        }
        
        $users = json_decode(file_get_contents(self::$usersFile), true);
        
        foreach ($users as $user) {
            if ($user['id'] == $id) {
                return $user;
            }
        }
        
        return null;
    }
    
    public static function getUserByUsername($username)
    {
        self::init();
        
        if (!file_exists(self::$usersFile)) {
            return null;
        }
        
        $users = json_decode(file_get_contents(self::$usersFile), true);
        
        foreach ($users as $user) {
            if ($user['username'] === $username || $user['email'] === $username) {
                return $user;
            }
        }
        
        return null;
    }
    
    public static function getAllUsers()
    {
        self::init();
        
        if (!file_exists(self::$usersFile)) {
            return [];
        }
        
        return json_decode(file_get_contents(self::$usersFile), true);
    }
    
    public static function createUser($userData)
    {
        self::init();
        
        $users = [];
        if (file_exists(self::$usersFile)) {
            $users = json_decode(file_get_contents(self::$usersFile), true);
        }
        
        // Generate new ID
        $maxId = 0;
        foreach ($users as $user) {
            if ($user['id'] > $maxId) {
                $maxId = $user['id'];
            }
        }
        
        $newUser = array_merge([
            'id' => $maxId + 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'status' => 'active',
            'email_verified' => false,
            'role' => 'user'
        ], $userData);
        
        $users[] = $newUser;
        
        file_put_contents(self::$usersFile, json_encode($users, JSON_PRETTY_PRINT));
        
        return $newUser;
    }
}
