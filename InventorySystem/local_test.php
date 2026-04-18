<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Testing local database connection...<br>";

$db = new mysqli('localhost', 'root', '', 'stock');
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

echo "Connected successfully to localhost!<br>";

$result = $db->query("SELECT COUNT(*) as total FROM products");
$row = $result->fetch_assoc();
echo "Total products: " . $row['total'] . "<br>";

if ($row['total'] > 0) {
    echo "Recent products:<br>";
    $result2 = $db->query("SELECT sku, name FROM products ORDER BY id DESC LIMIT 3");
    while ($row2 = $result2->fetch_assoc()) {
        echo "- " . $row2['sku'] . ": " . substr($row2['name'], 0, 50) . "<br>";
    }
}

$db->close();
?>