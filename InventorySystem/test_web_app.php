<!DOCTYPE html>
<html>
<head>
    <title>Web App Test</title>
</head>
<body>
    <h1>Testing Web App Access</h1>

    <h2>Direct Database Test:</h2>
    <?php
    $db = mysqli_connect('192.168.0.229', 'root', '', 'stock');
    if ($db) {
        echo "<p style='color:green'>✅ Database connected</p>";
        $result = mysqli_query($db, "SELECT COUNT(*) as total FROM products");
        $row = mysqli_fetch_assoc($result);
        echo "<p>Products in database: <strong>" . $row['total'] . "</strong></p>";

        if ($row['total'] > 0) {
            echo "<p style='color:green'>✅ Products exist in database</p>";
        } else {
            echo "<p style='color:red'>❌ No products in database - need to import CSV</p>";
        }
        mysqli_close($db);
    } else {
        echo "<p style='color:red'>❌ Database connection failed</p>";
    }
    ?>

    <h2>Web App Access Test:</h2>
    <p>Try accessing: <a href="http://192.168.0.229/InventorySystem/products" target="_blank">http://192.168.0.229/InventorySystem/products</a></p>

    <h2>If products don't show:</h2>
    <ol>
        <li>Go to: <a href="http://192.168.0.229/InventorySystem/products/import" target="_blank">Import Page</a></li>
        <li>Upload your Book1.csv file</li>
        <li>Click Import</li>
        <li>Check products page again</li>
    </ol>

    <p><strong>Expected result:</strong> 704 products should appear after import</p>
</body>
</html>