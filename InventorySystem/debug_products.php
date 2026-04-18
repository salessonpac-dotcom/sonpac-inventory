<?php
// Quick debug - check database state
define('BASEPATH', dirname(__FILE__) . '/system/');

// Load CodeIgniter
require_once('./application/config/database.php');
require_once('./system/core/Common.php');

// Create connection
$db = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

echo "=== DATABASE DEBUG ===\n\n";

// Check total products
$result = $db->query("SELECT COUNT(*) as total FROM products");
$row = $result->fetch_assoc();
echo "Total products in database: " . $row['total'] . "\n\n";

// Check recent products
echo "Recent products (last 5):\n";
$result = $db->query("
    SELECT p.id, p.name, p.sku, s.name as supplier, p.store_id, p.created_at 
    FROM products p 
    LEFT JOIN stores s ON p.store_id = s.id 
    ORDER BY p.id DESC 
    LIMIT 5
");

while($row = $result->fetch_assoc()) {
    echo "- ID: {$row['id']}, SKU: {$row['sku']}, Name: {$row['name']}, Supplier ID: {$row['store_id']}, Supplier: {$row['supplier']}\n";
}

echo "\n=== CHECKING FOR LOGS ===\n";

// Check for error/debug logs
$log_file = './application/logs/import_debug.log';
if (file_exists($log_file)) {
    echo "\nImport debug log found. Last 20 lines:\n";
    $lines = file($log_file);
    $lines = array_slice($lines, -20);
    foreach($lines as $line) {
        echo $line;
    }
} else {
    echo "No import_debug.log found\n";
}

// Check system logs
$system_log = './application/logs/log-*.php';
$logs = glob($system_log);
if (!empty($logs)) {
    $latest_log = end($logs);
    echo "\n\nSystem log: " . basename($latest_log) . " (last 30 lines)\n";
    $lines = file($latest_log);
    $lines = array_slice($lines, -30);
    foreach($lines as $line) {
        echo $line;
    }
}

$db->close();
?>
