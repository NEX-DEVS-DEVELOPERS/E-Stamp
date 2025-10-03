<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/includes/app.php';

use Estamp\Database\Connection;

try {
    echo "Setting up stamp issuance tables...\n";
    
    // Read the SQL file
    $sql = file_get_contents(__DIR__ . '/database/stamp_issuance.sql');
    
    if (!$sql) {
        throw new Exception("Could not read stamp_issuance.sql file");
    }
    
    // Execute the SQL
    $connection = Connection::getInstance();
    $connection->exec($sql);
    
    echo "✅ Stamp issuance tables created successfully!\n";
    echo "📊 Tables created:\n";
    echo "   - stamp_issuances (main table for stamp issuance records)\n";
    echo "   - stamp_details (individual stamp records)\n";
    echo "\n🎯 You can now save stamp issuance data to the database!\n";
    
} catch (Exception $e) {
    echo "❌ Error setting up tables: " . $e->getMessage() . "\n";
    exit(1);
}
