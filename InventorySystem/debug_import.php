<!DOCTYPE html>
<html>
<head>
    <title>Import Debug</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f0f0f0; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>Import Debug Tool</h1>
    
    <?php
    // Database connection
    $db_conn = mysqli_connect(
        'localhost',
        'root',
        '',
        'stock'
    );
    
    if (!$db_conn) {
        die("<div class='error'>Database connection failed!</div>");
    }
    
    echo "<h2>Suppliers/Stores in System:</h2>";
    $result = mysqli_query($db_conn, "SELECT id, name FROM stores LIMIT 20");
    if ($result && mysqli_num_rows($result) > 0) {
        echo "<table><tr><th>ID</th><th>Name</th></tr>";
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<div class='error'>No stores found in database!</div>";
    }
    
    echo "<h2>Product Count & Recent Products:</h2>";
    $count_result = mysqli_query($db_conn, "SELECT COUNT(*) as total FROM products");
    $count_row = mysqli_fetch_assoc($count_result);
    echo "<p>Total products: <strong>{$count_row['total']}</strong></p>";
    
    if ($count_row['total'] > 0) {
        echo "<p>Recent 10 products:</p>";
        $result = mysqli_query($db_conn, "
            SELECT p.id, p.sku, p.name, p.store_id, s.name as supplier, p.availability 
            FROM products p 
            LEFT JOIN stores s ON p.store_id = s.id 
            ORDER BY p.id DESC 
            LIMIT 10
        ");
        echo "<table>";
        echo "<tr><th>ID</th><th>SKU</th><th>Name</th><th>Store ID</th><th>Supplier</th><th>Active</th></tr>";
        while($row = mysqli_fetch_assoc($result)) {
            $active = $row['availability'] == 1 ? '✓' : '✗';
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['sku']}</td>";
            echo "<td>{$row['name']}</td>";
            echo "<td>{$row['store_id']}</td>";
            echo "<td>{$row['supplier']}</td>";
            echo "<td>{$active}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<h2>Import Debug Log (Last 30 lines):</h2>";
    $log_files = glob('./application/logs/import_debug*.log');
    if (!empty($log_files)) {
        $latest_log = end($log_files);
        $lines = file($latest_log);
        $lines = array_slice($lines, -30);
        echo "<pre style='background: #f5f5f5; padding: 10px; border: 1px solid #ddd; overflow-x: auto;'>";
        foreach ($lines as $line) {
            echo htmlspecialchars($line);
        }
        echo "</pre>";
    } else {
        echo "<p class='error'>No import debug log found</p>";
    }
    
    mysqli_close($db_conn);
    ?>
    
    <hr>
    <p><small>Debug script - This page shows database state and import logs</small></p>
</body>
</html>
