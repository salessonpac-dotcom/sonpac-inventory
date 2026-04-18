<?php
$file = 'C:\\xampp\\htdocs\\InventorySystem\\Book1.xlsx';

$zip = new ZipArchive();
if ($zip->open($file) !== TRUE) {
    file_put_contents('C:\\xampp\\htdocs\\InventorySystem\\excel_debug.txt', 'Error opening zip file');
    exit;
}

$output = "=== SHEET1.xml ===\n";
$sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
$output .= $sheetXml;

$output .= "\n\n=== SHARED STRINGS.xml ===\n";
$strings = $zip->getFromName('xl/sharedStrings.xml');
if ($strings) {
    $output .= $strings;
} else {
    $output .= 'No shared strings file';
}

$zip->close();

file_put_contents('C:\\xampp\\htdocs\\InventorySystem\\excel_debug.txt', $output);
echo "Debug file written to excel_debug.txt";
?>
