<?php
$db = mysqli_connect('192.168.0.229', 'root', '', 'stock');
$result = mysqli_query($db, "SELECT COUNT(*) as total FROM products");
$row = mysqli_fetch_assoc($result);
echo "Total products in database: " . $row['total'] . "\n";

$result = mysqli_query($db, "SELECT COUNT(*) as total FROM stores");
$row = mysqli_fetch_assoc($result);
echo "Total suppliers in database: " . $row['total'] . "\n";

$result = mysqli_query($db, "SELECT COUNT(*) as total FROM brands");
$row = mysqli_fetch_assoc($result);
echo "Total brands in database: " . $row['total'] . "\n";

echo "\nRecent products:\n";
$result = mysqli_query($db, "SELECT p.sku, p.name, s.name as supplier FROM products p LEFT JOIN stores s ON p.store_id = s.id ORDER BY p.id DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($result)) {
    echo "- " . $row['sku'] . ": " . substr($row['name'], 0, 50) . " (Supplier: " . $row['supplier'] . ")\n";
}
mysqli_close($db);
?>