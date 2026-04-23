<?php
include "db.php";

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="inventory_export.csv"');

$output = fopen("php://output", "w");
fputcsv($output, ['Name', 'Category', 'Quantity', 'Expiry Date']);

$result = mysqli_query($conn, "SELECT name, category, quantity, expiry_date FROM medicines");

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, $row);
}

fclose($output);
exit();
?>
