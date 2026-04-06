<?php
require 'dbconfig.php';

$stmt = $conn->prepare("SELECT * FROM attendances");
$stmt->execute();

while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    echo "<pre>";
    print_r($row);
    echo "</pre>";
}
?>