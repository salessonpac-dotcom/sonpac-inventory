<?php
echo "Testing database connection...\n";

$db = mysqli_connect('192.168.0.229', 'root', '', 'stock');
if (!$db) {
    echo "Connection failed: " . mysqli_connect_error() . "\n";
    exit;
}

echo "Connected successfully!\n";

$result = mysqli_query($db, "SELECT COUNT(*) as total FROM products");
if (!$result) {
    echo "Query failed: " . mysqli_error($db) . "\n";
    exit;
}

$row = mysqli_fetch_assoc($result);
echo "Total products: " . $row['total'] . "\n";

if ($row['total'] > 0) {
    echo "Recent products:\n";
    $result2 = mysqli_query($db, "SELECT sku, name FROM products ORDER BY id DESC LIMIT 3");
    while ($row2 = mysqli_fetch_assoc($result2)) {
        echo "- " . $row2['sku'] . ": " . substr($row2['name'], 0, 30) . "\n";
    }
}

mysqli_close($db);
?>