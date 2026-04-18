<?php
echo "<h1>Network Access Diagnostic</h1>";

// Check MySQL config
echo "<h2>MySQL Configuration</h2>";
$my_ini = 'C:/xampp/mysql/bin/my.ini';
if (file_exists($my_ini)) {
    $content = file_get_contents($my_ini);
    if (strpos($content, 'bind-address = 0.0.0.0') !== false) {
        echo "✅ MySQL bind-address is set to 0.0.0.0<br>";
    } else {
        echo "❌ MySQL bind-address is NOT set to 0.0.0.0<br>";
    }
} else {
    echo "❌ my.ini file not found<br>";
}

// Check database connection
echo "<h2>Database Connection Test</h2>";
$db = mysqli_connect('192.168.0.229', 'root', '', 'stock');
if ($db) {
    echo "✅ Can connect to MySQL on 192.168.0.229<br>";
    $result = mysqli_query($db, "SELECT COUNT(*) as total FROM products");
    $row = mysqli_fetch_assoc($result);
    echo "✅ Products in database: " . $row['total'] . "<br>";
    mysqli_close($db);
} else {
    echo "❌ Cannot connect to MySQL on 192.168.0.229: " . mysqli_connect_error() . "<br>";
}

// Check local connection
$db_local = mysqli_connect('localhost', 'root', '', 'stock');
if ($db_local) {
    echo "✅ Can connect to MySQL on localhost<br>";
    mysqli_close($db_local);
} else {
    echo "❌ Cannot connect to MySQL on localhost<br>";
}

// Check Windows Firewall
echo "<h2>Windows Firewall Check</h2>";
exec('netsh advfirewall firewall show rule name="MySQL"', $output);
if (strpos(implode("\n", $output), "MySQL") !== false) {
    echo "✅ MySQL firewall rule exists<br>";
} else {
    echo "❌ MySQL firewall rule NOT found<br>";
}

// Check Apache
echo "<h2>Apache Status</h2>";
$apache_pid = 'C:/xampp/apache/logs/httpd.pid';
if (file_exists($apache_pid)) {
    echo "✅ Apache appears to be running<br>";
} else {
    echo "❌ Apache does not appear to be running<br>";
}

// Network info
echo "<h2>Network Information</h2>";
$ip = gethostbyname(gethostname());
echo "Server IP: " . $ip . "<br>";
echo "Expected access URL: http://" . $ip . "/InventorySystem<br>";
?>
