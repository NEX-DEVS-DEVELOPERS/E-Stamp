<?php
/**
 * Setup script for purposes table using SQLite
 * This works without needing MySQL server setup
 */

require_once __DIR__ . '/vendor/autoload.php';

try {
    // Create SQLite database if it doesn't exist
    $dbPath = __DIR__ . '/data/purposes.db';
    $dbDir = dirname($dbPath);
    
    if (!is_dir($dbDir)) {
        mkdir($dbDir, 0755, true);
    }
    
    echo "Setting up SQLite database for purposes...\n";
    
    $pdo = new PDO("sqlite:{$dbPath}");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Creating purposes table...\n";
    
    // Create purposes table
    $sql = "
    CREATE TABLE IF NOT EXISTS purposes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        denomination REAL NOT NULL,
        description TEXT,
        is_active INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    echo "✓ Purposes table created successfully\n";
    
    // Check if data already exists
    $stmt = $pdo->query("SELECT COUNT(*) FROM purposes");
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        echo "Inserting sample purposes...\n";
        
        // Insert sample purposes
        $purposes = [
            ['Property Registration', 200.00, 'Registration of property documents'],
            ['Vehicle Registration', 500.00, 'Vehicle registration and transfer'],
            ['Business License', 1000.00, 'Business registration and licensing'],
            ['Legal Document', 150.00, 'Legal document attestation'],
            ['Educational Certificate', 100.00, 'Educational certificate attestation'],
            ['Marriage Certificate', 250.00, 'Marriage certificate attestation'],
            ['Birth Certificate', 100.00, 'Birth certificate attestation'],
            ['Death Certificate', 100.00, 'Death certificate attestation'],
            ['Power of Attorney', 300.00, 'Power of attorney document'],
            ['Affidavit', 50.00, 'Affidavit and sworn statements'],
            ['Contract Agreement', 400.00, 'Contract and agreement documents'],
            ['Insurance Policy', 200.00, 'Insurance policy documents'],
            ['Bank Guarantee', 1000.00, 'Bank guarantee documents'],
            ['Lease Agreement', 300.00, 'Lease and rental agreements'],
            ['Other', 100.00, 'Other miscellaneous documents']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO purposes (name, denomination, description) VALUES (?, ?, ?)");
        
        foreach ($purposes as $purpose) {
            $stmt->execute($purpose);
            echo "✓ Inserted: {$purpose[0]} - Rs. {$purpose[1]}\n";
        }
        
        echo "✓ Sample purposes inserted successfully\n";
    } else {
        echo "✓ Purposes table already contains {$count} records\n";
    }
    
    // Create indexes
    echo "Creating indexes...\n";
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_purposes_active ON purposes(is_active)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_purposes_name ON purposes(name)");
    echo "✓ Indexes created successfully\n";
    
    echo "\n🎉 SQLite purposes database setup completed successfully!\n";
    echo "Database location: {$dbPath}\n";
    echo "You can now use the purpose dropdown in the stamp issuance form.\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
