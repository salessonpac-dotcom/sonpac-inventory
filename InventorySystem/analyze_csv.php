<!-- CSV Analysis Page -->
<!DOCTYPE html>
<html>
<head>
    <title>CSV Analysis</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .good { color: green; }
        .bad { color: red; }
        .missing { color: orange; font-weight: bold; }
    </style>
</head>
<body>
    <h1>CSV Analysis & Database Check</h1>
    
    <?php
    $csv_file = 'c:\\Users\\pc\\Downloads\\Book1.csv';
    
    // Parse CSV
    $handle = fopen($csv_file, 'r');
    $header = fgetcsv($handle);
    
    echo "<h2>CSV Header (" . count($header) . " columns):</h2>";
    echo "<p>" . implode(" | ", $header) . "</p>";
    
    // Get sample data rows
    $sample_rows = [];
    for ($i = 0; $i < 10; $i++) {
        $data = fgetcsv($handle);
        if ($data === false) break;
        $sample_rows[] = $data;
    }
    fclose($handle);
    
    echo "<h2>Sample Data (first 10 rows):</h2>";
    echo "<table>";
    echo "<tr><th>Row</th>";
    for ($i = 0; $i < count($header); $i++) {
        echo "<th>" . htmlspecialchars($header[$i]) . "</th>";
    }
    echo "</tr>";
    
    foreach ($sample_rows as $idx => $row) {
        echo "<tr><td>" . ($idx + 2) . "</td>";
        foreach ($row as $val) {
            $display = empty(trim($val)) ? '<span class="bad">(empty)</span>' : htmlspecialchars($val);
            echo "<td>$display</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
    
    // Now check database for supplier names
    $db = mysqli_connect('localhost', 'root', '', 'stock');
    if (!$db) {
        die("Database connection failed!");
    }
    
    echo "<h2>Suppliers/Stores in Database:</h2>";
    $result = mysqli_query($db, "SELECT id, name FROM stores ORDER BY name");
    $suppliers = [];
    if ($result && mysqli_num_rows($result) > 0) {
        echo "<table><tr><th>ID</th><th>Name</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            $suppliers[$row['name']] = $row['id'];
            echo "<tr><td>{$row['id']}</td><td>" . htmlspecialchars($row['name']) . "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='bad'><strong>NO SUPPLIERS IN DATABASE!</strong></p>";
    }
    
    echo "<h2>CSV Supplier Names vs Database:</h2>";
    echo "<table><tr><th>Supplier Name (from CSV)</th><th>Exists?</th></tr>";
    
    // Extract unique suppliers from CSV
    $handle = fopen($csv_file, 'r');
    fgetcsv($handle); // skip header
    $csv_suppliers = [];
    while (($data = fgetcsv($handle)) !== false) {
        if (!empty($data[0])) {
            $supplier = trim($data[0]);
            if (!in_array($supplier, $csv_suppliers)) {
                $csv_suppliers[] = $supplier;
            }
        }
    }
    fclose($handle);
    
    foreach ($csv_suppliers as $supplier) {
        $exists = isset($suppliers[$supplier]) ? "<span class='good'>✓ YES (ID: {$suppliers[$supplier]})</span>" : "<span class='missing'>✗ MISSING - NEEDS TO BE CREATED</span>";
        echo "<tr><td>" . htmlspecialchars($supplier) . "</td><td>$exists</td></tr>";
    }
    echo "</table>";
    
    mysqli_close($db);
    ?>
</body>
</html>
