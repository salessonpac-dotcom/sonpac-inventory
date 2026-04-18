<?php
/**
 * Database Schema Verification Tool
 * Checks if products table has all required columns for supplier inventory import
 */

// Database configuration
$config = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'stock',
    'dbdriver' => 'mysqli'
);

// Connect to database
$mysqli = new mysqli($config['hostname'], $config['username'], $config['password'], $config['database']);

if ($mysqli->connect_error) {
    die('Error: Cannot connect to database - ' . $mysqli->connect_error);
}

echo "=== Database Schema Verification ===\n";
echo "Connected to database: " . $config['database'] . "\n\n";

// Get current table structure
$result = $mysqli->query("DESCRIBE products");

if (!$result) {
    die('Error: Could not describe products table - ' . $mysqli->error);
}

$existing_columns = array();
echo "Current columns in products table:\n";
while ($row = $result->fetch_assoc()) {
    $existing_columns[$row['Field']] = $row['Type'];
    echo "  - {$row['Field']} ({$row['Type']})\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "Required columns for supplier inventory format:\n" . str_repeat("=", 50) . "\n\n";

// Define required columns
$required_columns = array(
    'balance' => 'VARCHAR(255) DEFAULT "0"',
    'actual_inventory' => 'VARCHAR(255) DEFAULT "0"',
    'qty_actual_inventory' => 'VARCHAR(255) DEFAULT "0"',
    'units' => 'VARCHAR(255) DEFAULT ""',
    'amount_per_item_cog' => 'VARCHAR(255) DEFAULT "0"'
);

$missing_columns = array();
$existing_required = array();

foreach ($required_columns as $col_name => $col_definition) {
    if (isset($existing_columns[$col_name])) {
        echo "✓ Column EXISTS: $col_name\n";
        $existing_required[$col_name] = true;
    } else {
        echo "✗ Column MISSING: $col_name\n";
        $missing_columns[$col_name] = $col_definition;
    }
}

// Add missing columns
if (!empty($missing_columns)) {
    echo "\n" . str_repeat("=", 50) . "\n";
    echo "Adding missing columns...\n" . str_repeat("=", 50) . "\n\n";
    
    foreach ($missing_columns as $col_name => $col_definition) {
        $alter_query = "ALTER TABLE products ADD COLUMN $col_name $col_definition";
        echo "Executing: ALTER TABLE products ADD COLUMN $col_name\n";
        
        if ($mysqli->query($alter_query)) {
            echo "  ✓ Successfully added column: $col_name\n";
        } else {
            echo "  ✗ Failed to add column $col_name\n";
            echo "  Error: " . $mysqli->error . "\n";
        }
    }
} else {
    echo "\n✓ All required columns already exist!\n";
}

// Verify final state
echo "\n" . str_repeat("=", 50) . "\n";
echo "Final verification:\n" . str_repeat("=", 50) . "\n\n";

$result = $mysqli->query("DESCRIBE products");
$final_columns = array();
while ($row = $result->fetch_assoc()) {
    $final_columns[$row['Field']] = true;
}

$all_ok = true;
foreach ($required_columns as $col_name => $col_definition) {
    if (isset($final_columns[$col_name])) {
        echo "✓ $col_name is present\n";
    } else {
        echo "✗ $col_name is STILL MISSING!\n";
        $all_ok = false;
    }
}

echo "\n";
if ($all_ok) {
    echo "✓ SUCCESS: Database schema is fully updated!\n";
    echo "The products table now supports the 12-column supplier inventory format.\n";
} else {
    echo "⚠ WARNING: Some columns are still missing. Please check the errors above.\n";
}

// Also verify the column data types
echo "\n" . str_repeat("=", 50) . "\n";
echo "Column data types in final state:\n" . str_repeat("=", 50) . "\n\n";

$result = $mysqli->query("DESCRIBE products");
while ($row = $result->fetch_assoc()) {
    if (isset($required_columns[$row['Field']])) {
        echo "{$row['Field']}: {$row['Type']}\n";
    }
}

$mysqli->close();
echo "\nSchema verification complete.\n";
?>
