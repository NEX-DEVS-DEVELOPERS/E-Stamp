<?php
/**
 * Database Setup Script
 * This script will help you set up the database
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

echo "<h2>Database Setup Script</h2>";

$host = $_ENV['DB_HOST'] ?? 'localhost';
$port = $_ENV['DB_PORT'] ?? '3306';
$dbname = $_ENV['DB_NAME'] ?? 'estamp_db';
$username = $_ENV['DB_USER'] ?? 'root';
$password = $_ENV['DB_PASS'] ?? '';

try {
    // First, connect without database to create it
    $dsn = "mysql:host={$host};port={$port};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    
    echo "<p style='color: green;'>✓ Connected to MySQL server</p>";
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$dbname} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color: green;'>✓ Database '{$dbname}' created/verified</p>";
    
    // Now connect to the specific database
    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    
    echo "<p style='color: green;'>✓ Connected to database '{$dbname}'</p>";
    
    // Read and execute the SQL setup file
    if (file_exists('setup_database.sql')) {
        $sql = file_get_contents('setup_database.sql');
        
        // Split by semicolon and execute each statement
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($statements as $statement) {
            if (!empty($statement) && !preg_match('/^(--|\#)/', $statement)) {
                try {
                    $pdo->exec($statement);
                } catch (PDOException $e) {
                    // Ignore errors for statements that might already exist
                    if (strpos($e->getMessage(), 'already exists') === false) {
                        echo "<p style='color: orange;'>⚠ Warning: " . htmlspecialchars($e->getMessage()) . "</p>";
                    }
                }
            }
        }
        
        echo "<p style='color: green;'>✓ Database tables created successfully</p>";
        
        // Verify tables were created
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<p><strong>Created tables:</strong> " . implode(', ', $tables) . "</p>";
        
        // Check if admin user exists
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE username = 'admin'");
        $adminExists = $stmt->fetch()['count'] > 0;
        
        if ($adminExists) {
            echo "<p style='color: green;'>✓ Admin user created successfully</p>";
            echo "<p><strong>Admin credentials:</strong></p>";
            echo "<ul>";
            echo "<li>Username: admin</li>";
            echo "<li>Password: Pass123</li>";
            echo "</ul>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ setup_database.sql file not found!</p>";
    }
    
    echo "<hr>";
    echo "<p style='color: green;'><strong>✓ Database setup completed successfully!</strong></p>";
    echo "<p>You can now test your application.</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Setup failed: " . htmlspecialchars($e->getMessage()) . "</p>";
    
    if (strpos($e->getMessage(), 'No connection could be made') !== false) {
        echo "<p><strong>MySQL server is not running. Please:</strong></p>";
        echo "<ol>";
        echo "<li>Start MySQL server</li>";
        echo "<li>Make sure it's running on {$host}:{$port}</li>";
        echo "<li>Try again</li>";
        echo "</ol>";
    }
}
?>
