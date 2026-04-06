<?php
require 'dbconfig.php';

$sql = "UPDATE attendances 
        SET price = 6000 
        WHERE attendance_id = 2";

$conn->exec($sql);

echo "Record updated";
?>