<?php
$db = mysqli_connect('localhost', 'root', '', 'stock');
$result = mysqli_query($db, "DESCRIBE stores");
echo "Columns in stores table:\n\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . " (" . $row['Type'] . ")\n";
}
mysqli_close($db);
?>
