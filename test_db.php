<?php
require_once 'includes/db.php';

$conn = getDB();
$sql = 'SELECT * FROM shop_user.products';
$stmt = oci_parse($conn, $sql);
oci_execute($stmt);

while ($row = oci_fetch_assoc($stmt)) {
    echo $row['NAME'] . ' - ' . $row['PRICE'] . ' lei<br>';
}