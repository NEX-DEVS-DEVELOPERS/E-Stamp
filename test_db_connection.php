<?php
/**
 * Database Connection Test Script
 * Run this to test your database connection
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

echo "<h2>Database Connection Test</h2>";

// Get database configuration
$host = $_ENV['DB_HOST'] ?? 'localhost';
$port = $_ENV['DB_PORT'] ?? '3306';
$dbname = $_ENV['DB_NAME'] ?? 'estamp_db';
$username = $_ENV['DB_USER'] ?? 'root';
$password = $_ENV['DB_PASS'] ?? '';

echo "<p><strong>Configuration:</strong></p>";
echo "<ul>";
echo "<li>Host: " . htmlspecialchars($host) . "</li>";
echo "<li>Port: " . htmlspecialchars($port) . "</li>";
echo "<li>Database: " . htmlspecialchars($dbname) . "</li>";
echo "<li>Username: " . htmlspecialchars($username) . "</li>";
echo "<li>Password: " . (empty($password) ? '(empty)' : '(set)') . "</li>";
echo "</ul>";

// Test connection
try {
    $dsn = "mysql:host={$host};port={$port};charset=utf8mb4";
    echo "<p><strong>Step 1:</strong> Testing MySQL server connection...</p>";
    
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "<p style='color: green;'>✓ MySQL server connection successful!</p>";
    
    // Check if database exists
    echo "<p><strong>Step 2:</strong> Checking if database '{$dbname}' exists...</p>";
    
    $stmt = $pdo->query("SHOW DATABASES LIKE '{$dbname}'");
    $dbExists = $stmt->fetch();
    
    if ($dbExists) {
        echo "<p style='color: green;'>✓ Database '{$dbname}' exists!</p>";
        
        // Test database connection
        echo "<p><strong>Step 3:</strong> Testing database connection...</p>";
        
        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        
        echo "<p style='color: green;'>✓ Database connection successful!</p>";
        
        // Check tables
        echo "<p><strong>Step 4:</strong> Checking tables...</p>";
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (empty($tables)) {
            echo "<p style='color: orange;'>⚠ Database exists but no tables found. You need to run the setup script.</p>";
            echo "<p><strong>Solution:</strong> Run the following command in your MySQL client:</p>";
            echo "<pre>mysql -u {$username} -p < setup_database.sql</pre>";
        } else {
            echo "<p style='color: green;'>✓ Found " . count($tables) . " tables: " . implode(', ', $tables) . "</p>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ Database '{$dbname}' does not exist!</p>";
        echo "<p><strong>Solution:</strong> Create the database by running:</p>";
        echo "<pre>mysql -u {$username} -p -e \"CREATE DATABASE {$dbname} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\"</pre>";
        echo "<p>Then run the setup script:</p>";
        echo "<pre>mysql -u {$username} -p {$dbname} < setup_database.sql</pre>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Connection failed: " . htmlspecialchars($e->getMessage()) . "</p>";
    
    if (strpos($e->getMessage(), 'No connection could be made') !== false) {
        echo "<p><strong>Possible solutions:</strong></p>";
        echo "<ul>";
        echo "<li>Make sure MySQL server is running</li>";
        echo "<li>Check if the host and port are correct</li>";
        echo "<li>Verify MySQL is installed and started</li>";
        echo "</ul>";
    } elseif (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "<p><strong>Possible solutions:</strong></p>";
        echo "<ul>";
        echo "<li>Check username and password</li>";
        echo "<li>Make sure the user has proper permissions</li>";
        echo "</ul>";
    }
}

echo "<hr>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ol>";
echo "<li>If MySQL is not running, start it</li>";
echo "<li>If database doesn't exist, create it</li>";
echo "<li>Run the setup script to create tables</li>";
echo "<li>Test your application again</li>";
echo "</ol>";
?>
