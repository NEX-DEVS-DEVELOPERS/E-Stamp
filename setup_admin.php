<?php
/**
 * Admin Setup Script for E-Stamp Online
 * This script will create the database and admin user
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

echo "<h2>E-Stamp Online - Database Setup</h2>\n";
echo "<p>Setting up database and admin user...</p>\n";

try {
    // First connect without database to create it
    $dsn = "mysql:host={$host};port={$port};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "<p>✓ Connected to MySQL server</p>\n";
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$dbname} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p>✓ Database '{$dbname}' created/verified</p>\n";
    
    // Use the database
    $pdo->exec("USE {$dbname}");
    
    // Create users table
    $usersTable = "
    CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        fullname VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
        email_verified BOOLEAN DEFAULT FALSE,
        last_login TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        vendor_name VARCHAR(100),
        vendor_code VARCHAR(50),
        vendor_location VARCHAR(200),
        vendor_phone VARCHAR(20)
    )";
    
    $pdo->exec($usersTable);
    echo "<p>✓ Users table created/verified</p>\n";
    
    // Create estamps table
    $estampsTable = "
    CREATE TABLE IF NOT EXISTS estamps (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        stamp_number VARCHAR(50) UNIQUE NOT NULL,
        title VARCHAR(200) NOT NULL,
        description TEXT,
        amount DECIMAL(10,2) NOT NULL,
        currency VARCHAR(3) DEFAULT 'USD',
        status ENUM('pending', 'approved', 'rejected', 'issued') DEFAULT 'pending',
        document_path VARCHAR(500),
        issued_at TIMESTAMP NULL,
        expires_at TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    $pdo->exec($estampsTable);
    echo "<p>✓ Estamps table created/verified</p>\n";
    
    // Create transactions table
    $transactionsTable = "
    CREATE TABLE IF NOT EXISTS transactions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        estamp_id INT NOT NULL,
        transaction_id VARCHAR(100) UNIQUE NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        currency VARCHAR(3) DEFAULT 'USD',
        payment_method VARCHAR(50),
        status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
        payment_gateway_response TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (estamp_id) REFERENCES estamps(id) ON DELETE CASCADE
    )";
    
    $pdo->exec($transactionsTable);
    echo "<p>✓ Transactions table created/verified</p>\n";
    
    // Create audit_logs table
    $auditLogsTable = "
    CREATE TABLE IF NOT EXISTS audit_logs (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT,
        action VARCHAR(100) NOT NULL,
        table_name VARCHAR(50),
        record_id INT,
        old_values JSON,
        new_values JSON,
        ip_address VARCHAR(45),
        user_agent TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    )";
    
    $pdo->exec($auditLogsTable);
    echo "<p>✓ Audit logs table created/verified</p>\n";
    
    // Create settings table
    $settingsTable = "
    CREATE TABLE IF NOT EXISTS settings (
        id INT PRIMARY KEY AUTO_INCREMENT,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($settingsTable);
    echo "<p>✓ Settings table created/verified</p>\n";
    
    // Check if admin user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'admin'");
    $stmt->execute();
    $adminExists = $stmt->fetch();
    
    if (!$adminExists) {
        // Create admin user
        $adminPassword = 'admin123'; // Default password
        $passwordHash = password_hash($adminPassword, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password_hash, fullname, email_verified, status) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            'admin',
            'admin@estamp.com',
            $passwordHash,
            'System Administrator',
            1,
            'active'
        ]);
        
        echo "<p>✓ Admin user created successfully!</p>\n";
        echo "<p><strong>Login Credentials:</strong></p>\n";
        echo "<ul>\n";
        echo "<li>Username: admin</li>\n";
        echo "<li>Password: admin123</li>\n";
        echo "<li>Email: admin@estamp.com</li>\n";
        echo "</ul>\n";
    } else {
        echo "<p>✓ Admin user already exists</p>\n";
    }
    
    // Insert default settings
    $defaultSettings = [
        ['site_name', 'E-Stamp Online', 'Website name'],
        ['site_description', 'Digital Stamp Issuing System', 'Website description'],
        ['stamp_fee', '5.00', 'Default stamp processing fee'],
        ['max_file_size', '5242880', 'Maximum file upload size in bytes'],
        ['allowed_file_types', 'jpg,jpeg,png,pdf,doc,docx', 'Allowed file types for upload']
    ];
    
    foreach ($defaultSettings as $setting) {
        $stmt = $pdo->prepare("
            INSERT INTO settings (setting_key, setting_value, description) 
            VALUES (?, ?, ?) 
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");
        $stmt->execute($setting);
    }
    
    echo "<p>✓ Default settings inserted</p>\n";
    
    echo "<h3>Setup Complete!</h3>\n";
    echo "<p>You can now access the application at: <a href='http://localhost:8000/login'>http://localhost:8000/login</a></p>\n";
    echo "<p>Use the admin credentials above to login.</p>\n";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Database Error: " . $e->getMessage() . "</p>\n";
    echo "<p>Please check your XAMPP MySQL configuration and make sure MySQL is running.</p>\n";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>\n";
}
?>
