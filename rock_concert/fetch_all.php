<?php
require 'dbconfig.php';

$stmt = $conn->prepare("SELECT * FROM attendances");
$stmt->execute();

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($rows);
echo "</pre>";
?>