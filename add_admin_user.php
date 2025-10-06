<?php
/**
 * Add Admin User Script for E-Stamp Online
 * This script allows you to add additional admin users
 */

// Load environment variables
if (file_exists('config.env')) {
    $lines = file('config.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

// Database configuration
$host = $_ENV['DB_HOST'] ?? 'localhost';
$port = $_ENV['DB_PORT'] ?? '3306';
$dbname = $_ENV['DB_NAME'] ?? 'estamp_db';
$username = $_ENV['DB_USER'] ?? 'root';
$password = $_ENV['DB_PASS'] ?? '';

echo "<h2>E-Stamp Online - Add Admin User</h2>\n";

// Check if form was submitted
if ($_POST) {
    $newUsername = $_POST['username'] ?? '';
    $newEmail = $_POST['email'] ?? '';
    $newPassword = $_POST['password'] ?? '';
    $newFullname = $_POST['fullname'] ?? '';
    
    if (empty($newUsername) || empty($newEmail) || empty($newPassword) || empty($newFullname)) {
        echo "<p style='color: red;'>❌ All fields are required!</p>\n";
    } else {
        try {
            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
            $pdo = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            
            // Check if user already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$newUsername, $newEmail]);
            $existingUser = $stmt->fetch();
            
            if ($existingUser) {
                echo "<p style='color: red;'>❌ Username or email already exists!</p>\n";
            } else {
                // Create new admin user
                $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, email, password_hash, fullname, email_verified, status) 
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                
                $stmt->execute([
                    $newUsername,
                    $newEmail,
                    $passwordHash,
                    $newFullname,
                    1, // email_verified
                    'active'
                ]);
                
                echo "<p style='color: green;'>✓ Admin user created successfully!</p>\n";
                echo "<p><strong>New User Details:</strong></p>\n";
                echo "<ul>\n";
                echo "<li>Username: {$newUsername}</li>\n";
                echo "<li>Email: {$newEmail}</li>\n";
                echo "<li>Full Name: {$newFullname}</li>\n";
                echo "<li>Password: {$newPassword}</li>\n";
                echo "</ul>\n";
            }
            
        } catch (PDOException $e) {
            echo "<p style='color: red;'>❌ Database Error: " . $e->getMessage() . "</p>\n";
        }
    }
}

// Show form
echo "<form method='POST' style='max-width: 500px; margin: 20px 0;'>\n";
echo "<div style='margin-bottom: 15px;'>\n";
echo "<label for='username' style='display: block; margin-bottom: 5px;'><strong>Username:</strong></label>\n";
echo "<input type='text' id='username' name='username' required style='width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;'>\n";
echo "</div>\n";

echo "<div style='margin-bottom: 15px;'>\n";
echo "<label for='email' style='display: block; margin-bottom: 5px;'><strong>Email:</strong></label>\n";
echo "<input type='email' id='email' name='email' required style='width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;'>\n";
echo "</div>\n";

echo "<div style='margin-bottom: 15px;'>\n";
echo "<label for='fullname' style='display: block; margin-bottom: 5px;'><strong>Full Name:</strong></label>\n";
echo "<input type='text' id='fullname' name='fullname' required style='width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;'>\n";
echo "</div>\n";

echo "<div style='margin-bottom: 15px;'>\n";
echo "<label for='password' style='display: block; margin-bottom: 5px;'><strong>Password:</strong></label>\n";
echo "<input type='password' id='password' name='password' required style='width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;'>\n";
echo "</div>\n";

echo "<button type='submit' style='background-color: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;'>Create Admin User</button>\n";
echo "</form>\n";

// Show existing users
try {
    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    $stmt = $pdo->query("SELECT username, email, fullname, status, created_at FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
    
    if ($users) {
        echo "<h3>Existing Users:</h3>\n";
        echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse; width: 100%;'>\n";
        echo "<tr style='background-color: #f0f0f0;'>\n";
        echo "<th>Username</th><th>Email</th><th>Full Name</th><th>Status</th><th>Created</th>\n";
        echo "</tr>\n";
        
        foreach ($users as $user) {
            echo "<tr>\n";
            echo "<td>{$user['username']}</td>\n";
            echo "<td>{$user['email']}</td>\n";
            echo "<td>{$user['fullname']}</td>\n";
            echo "<td>{$user['status']}</td>\n";
            echo "<td>{$user['created_at']}</td>\n";
            echo "</tr>\n";
        }
        
        echo "</table>\n";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Could not fetch users: " . $e->getMessage() . "</p>\n";
}
?>
