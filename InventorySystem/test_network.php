<?php
echo "<h1>Final Network Test</h1>";

// Test database connection
$db = mysqli_connect('192.168.0.229', 'root', '', 'stock');
if ($db) {
    echo "✅ Database connection successful<br>";
    $result = mysqli_query($db, "SELECT COUNT(*) as total FROM products");
    $row = mysqli_fetch_assoc($result);
    echo "✅ Products found: " . $row['total'] . "<br>";
    mysqli_close($db);
} else {
    echo "❌ Database connection failed: " . mysqli_connect_error() . "<br>";
}

echo "<br><strong>Access URLs:</strong><br>";
echo "Web App: http://192.168.0.229/InventorySystem<br>";
echo "phpMyAdmin: http://192.168.0.229/phpmyadmin<br>";
?>