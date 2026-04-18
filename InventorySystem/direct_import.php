<?php
// Direct import script for Book1.csv
define('BASEPATH', dirname(__FILE__) . '/system/');
require_once('./application/config/database.php');

// Database connection
$db = mysqli_connect($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if (!$db) {
    die("Database connection failed: " . mysqli_connect_error());
}

echo "<h1>Direct CSV Import</h1>";

// Clear existing products
mysqli_query($db, "DELETE FROM products");
mysqli_query($db, "ALTER TABLE products AUTO_INCREMENT = 1");
echo "<p>Cleared existing products</p>";

// Import CSV
$csv_file = 'c:\\Users\\pc\\Downloads\\Book1.csv';
$handle = fopen($csv_file, 'r');
$header = fgetcsv($handle); // skip header

$imported = 0;
$skipped = 0;
$row = 1;

while (($data = fgetcsv($handle)) !== false) {
    $row++;

    if (count($data) != 11) {
        $skipped++;
        continue;
    }

    // Extract data (11 columns)
    $supplier_name = trim($data[0]);
    $brand_name = trim($data[1]);
    $item_code = trim($data[2]);
    $description = trim($data[3]);
    $balance = trim($data[4]);
    $cost_of_goods = trim($data[5]);
    $selling_price = trim($data[6]);
    $actual_inventory = trim($data[7]);
    $qty_actual_inventory = trim($data[8]);
    $units = trim($data[9]);
    $amount_per_item_cog = trim($data[10]);

    // Skip empty rows
    if (empty($supplier_name) && empty($brand_name) && empty($item_code) && empty($description)) {
        $skipped++;
        continue;
    }

    // Use description as item code if empty
    if (empty($item_code) && !empty($description)) {
        $item_code = $description;
    }

    // Skip if still no item code or description
    if (empty($item_code) || empty($description)) {
        $skipped++;
        continue;
    }

    // Default supplier if empty
    if (empty($supplier_name)) {
        $supplier_name = 'Unknown Supplier';
    }

    // Clean numeric values
    function cleanNumeric($value) {
        if (empty($value) || $value === '-' || $value === ' -   ') {
            return '0';
        }
        $clean = str_replace([' ', ',', '(', ')', '$', '€', '£', '-', '"', "'"], '', $value);
        if (strpos($clean, ',') !== false && strpos($clean, '.') !== false) {
            $parts = explode('.', $clean);
            if (count($parts) == 2) {
                $clean = str_replace(',', '', $parts[0]) . '.' . $parts[1];
            }
        }
        return is_numeric($clean) ? (string)(float)$clean : '0';
    }

    $balance = cleanNumeric($balance);
    $cost_of_goods = cleanNumeric($cost_of_goods);
    $selling_price = cleanNumeric($selling_price);
    $actual_inventory = cleanNumeric($actual_inventory);
    $qty_actual_inventory = cleanNumeric($qty_actual_inventory);
    $amount_per_item_cog = cleanNumeric($amount_per_item_cog);

    // Get or create supplier
    $supplier_query = mysqli_query($db, "SELECT id FROM stores WHERE name = '" . mysqli_real_escape_string($db, $supplier_name) . "'");
    if (mysqli_num_rows($supplier_query) > 0) {
        $supplier_row = mysqli_fetch_assoc($supplier_query);
        $store_id = $supplier_row['id'];
    } else {
        mysqli_query($db, "INSERT INTO stores (name) VALUES ('" . mysqli_real_escape_string($db, $supplier_name) . "')");
        $store_id = mysqli_insert_id($db);
    }

    // Get or create brand
    $brand_id = '[]';
    if (!empty($brand_name)) {
        $brand_query = mysqli_query($db, "SELECT id FROM brands WHERE name = '" . mysqli_real_escape_string($db, $brand_name) . "'");
        if (mysqli_num_rows($brand_query) > 0) {
            $brand_row = mysqli_fetch_assoc($brand_query);
            $brand_id = '[' . $brand_row['id'] . ']';
        } else {
            mysqli_query($db, "INSERT INTO brands (name, active) VALUES ('" . mysqli_real_escape_string($db, $brand_name) . "', 1)");
            $new_brand_id = mysqli_insert_id($db);
            $brand_id = '[' . $new_brand_id . ']';
        }
    }

    // Insert product
    $sql = "INSERT INTO products (
        name, sku, cost_price, price, qty, balance, actual_inventory,
        qty_actual_inventory, units, amount_per_item_cog, image, description,
        attribute_value_id, brand_id, category_id, store_id, availability
    ) VALUES (
        '" . mysqli_real_escape_string($db, $description) . "',
        '" . mysqli_real_escape_string($db, $item_code) . "',
        '$cost_of_goods',
        '$selling_price',
        '$balance',
        '$balance',
        '$actual_inventory',
        '$qty_actual_inventory',
        '" . mysqli_real_escape_string($db, $units) . "',
        '$amount_per_item_cog',
        '',
        '" . mysqli_real_escape_string($db, $description) . "',
        '[]',
        '$brand_id',
        '[]',
        '$store_id',
        1
    )";

    if (mysqli_query($db, $sql)) {
        $imported++;
        if ($imported % 50 == 0) {
            echo "<p>Imported $imported products...</p>";
            flush();
        }
    } else {
        echo "<p>Error importing row $row: " . mysqli_error($db) . "</p>";
        $skipped++;
    }
}

fclose($handle);
mysqli_close($db);

echo "<h2>Import Complete!</h2>";
echo "<p>Total rows processed: " . ($row - 1) . "</p>";
echo "<p>Successfully imported: $imported</p>";
echo "<p>Skipped: $skipped</p>";
echo "<p><a href='http://192.168.0.229/InventorySystem/products'>View Products</a></p>";
?>