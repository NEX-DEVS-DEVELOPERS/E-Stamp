<?php
/**
 * Setup script for purposes table
 * Run this script to create the purposes table and populate it with sample data
 */

require_once __DIR__ . '/vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use Estamp\Database\Connection;

try {
    $db = Connection::getInstance();
    
    echo "Creating purposes table...\n";
    
    // Create purposes table
    $sql = "
    CREATE TABLE IF NOT EXISTS purposes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        denomination DECIMAL(10,2) NOT NULL,
        description TEXT,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $db->exec($sql);
    echo "✓ Purposes table created successfully\n";
    
    // Check if data already exists
    $stmt = $db->query("SELECT COUNT(*) FROM purposes");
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
        
        $stmt = $db->prepare("INSERT INTO purposes (name, denomination, description) VALUES (?, ?, ?)");
        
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
    $db->exec("CREATE INDEX IF NOT EXISTS idx_purposes_active ON purposes(is_active)");
    $db->exec("CREATE INDEX IF NOT EXISTS idx_purposes_name ON purposes(name)");
    echo "✓ Indexes created successfully\n";
    
    echo "\n🎉 Purposes table setup completed successfully!\n";
    echo "You can now use the purpose dropdown in the stamp issuance form.\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Make sure your database connection is configured correctly.\n";
    exit(1);
}
