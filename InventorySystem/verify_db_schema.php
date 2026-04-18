<?php
// Test database connection and verify schema
define('BASEPATH', dirname(__FILE__) . '/system/');

$config['base_url'] = 'http://localhost/InventorySystem/';
$config['index_page'] = '';
$config['hostname'] = 'localhost';
$config['username'] = 'root';
$config['password'] = '';
$config['database'] = 'stock';
$config['dbdriver'] = 'mysqli';

$mysqli = new mysqli($config['hostname'], $config['username'], $config['password'], $config['database']);

if ($mysqli->connect_error) {
    die('Database connection failed: ' . $mysqli->connect_error);
}

echo "Database connected successfully.\n\n";

// Check if columns exist
$result = $mysqli->query("DESCRIBE products");
$columns = array();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $columns[$row['Field']] = $row['Type'];
    }
    
    echo "Current columns in 'products' table:\n";
    foreach ($columns as $col => $type) {
        echo "  - $col ($type)\n";
    }
    
    echo "\n\nChecking for new required columns:\n";
    $required = array(
        'balance' => 'VARCHAR(255)',
        'actual_inventory' => 'VARCHAR(255)',
        'qty_actual_inventory' => 'VARCHAR(255)',
        'units' => 'VARCHAR(255)',
        'amount_per_item_cog' => 'VARCHAR(255)'
    );
    
    $missing = array();
    foreach ($required as $col => $type) {
        if (array_key_exists($col, $columns)) {
            echo "  ✓ $col exists\n";
        } else {
            echo "  ✗ MISSING: $col\n";
            $missing[] = $col;
        }
    }
    
    // If missing, create them
    if (!empty($missing)) {
        echo "\nAdding missing columns...\n";
        foreach ($missing as $col) {
            $alter_query = "ALTER TABLE products ADD COLUMN $col VARCHAR(255)";
            if ($mysqli->query($alter_query)) {
                echo "  ✓ Added column: $col\n";
            } else {
                echo "  ✗ Failed to add column $col: " . $mysqli->error . "\n";
            }
        }
    } else {
        echo "\n✓ All required columns exist!\n";
    }
} else {
    echo "Failed to describe table: " . $mysqli->error . "\n";
}

$mysqli->close();
echo "\nSchema verification complete.\n";
?>
