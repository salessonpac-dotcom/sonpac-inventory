<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Testing database connection...<br>";

$db = new mysqli('192.168.0.229', 'root', '', 'stock');
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

echo "Connected successfully!<br>";

$result = $db->query("SELECT COUNT(*) as total FROM products");
$row = $result->fetch_assoc();
echo "Total products: " . $row['total'] . "<br>";

$db->close();
?>