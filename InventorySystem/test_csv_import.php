<?php
// Test CSV parsing and import logic
$csv_file = 'c:\\Users\\pc\\Downloads\\Book1.csv';

echo "<h1>CSV Import Test</h1>";

// Parse CSV
$handle = fopen($csv_file, 'r');
$header = fgetcsv($handle);
echo "<h2>Headers: " . implode(' | ', $header) . "</h2>";
echo "<p>Column count: " . count($header) . "</p>";

// Test first 10 data rows
echo "<h2>Testing first 10 rows:</h2>";
$test_rows = [];
for ($i = 0; $i < 10; $i++) {
    $data = fgetcsv($handle);
    if ($data === false) break;
    $test_rows[] = $data;
}
fclose($handle);

// Simulate import logic
echo "<table border='1'>";
echo "<tr><th>Row</th><th>Supplier</th><th>Brand</th><th>Item Code</th><th>Description</th><th>COG</th><th>Price</th><th>Valid?</th></tr>";

foreach ($test_rows as $idx => $data) {
    $row_num = $idx + 2; // +2 because row 1 is header, and array is 0-indexed

    if (count($data) == 11) {
        $supplier_name = isset($data[0]) ? trim($data[0]) : '';
        $brand_name = isset($data[1]) ? trim($data[1]) : '';
        $item_code = isset($data[2]) ? trim($data[2]) : '';
        $description = isset($data[3]) ? trim($data[3]) : '';
        $cost_of_goods = isset($data[5]) ? trim($data[5]) : '0';
        $selling_price = isset($data[6]) ? trim($data[6]) : '0';
    }

    // Check if row should be processed
    $is_empty = empty($supplier_name) && empty($brand_name) && empty($item_code) && empty($description);
    $has_minimal_data = !empty($item_code) && !empty($description);

    $valid = !$is_empty && $has_minimal_data;

    echo "<tr>";
    echo "<td>$row_num</td>";
    echo "<td>" . htmlspecialchars($supplier_name) . "</td>";
    echo "<td>" . htmlspecialchars($brand_name) . "</td>";
    echo "<td>" . htmlspecialchars($item_code) . "</td>";
    echo "<td>" . htmlspecialchars(substr($description, 0, 50)) . "</td>";
    echo "<td>" . htmlspecialchars($cost_of_goods) . "</td>";
    echo "<td>" . htmlspecialchars($selling_price) . "</td>";
    echo "<td style='color: " . ($valid ? 'green' : 'red') . "'>" . ($valid ? 'YES' : 'NO') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Count total rows
$handle = fopen($csv_file, 'r');
fgetcsv($handle); // skip header
$row_count = 0;
$valid_count = 0;
while (($data = fgetcsv($handle)) !== false) {
    $row_count++;
    $supplier_name = isset($data[0]) ? trim($data[0]) : '';
    $brand_name = isset($data[1]) ? trim($data[1]) : '';
    $item_code = isset($data[2]) ? trim($data[2]) : '';
    $description = isset($data[3]) ? trim($data[3]) : '';

    $is_empty = empty($supplier_name) && empty($brand_name) && empty($item_code) && empty($description);
    $has_minimal_data = !empty($item_code) && !empty($description);

    if (!$is_empty && $has_minimal_data) {
        $valid_count++;
    }
}
fclose($handle);

echo "<h2>Summary:</h2>";
echo "<p>Total rows in CSV: $row_count</p>";
echo "<p>Valid rows for import: $valid_count</p>";
echo "<p>Rows that will be skipped: " . ($row_count - $valid_count) . "</p>";
?>