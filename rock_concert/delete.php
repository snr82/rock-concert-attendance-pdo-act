<?php
require 'dbconfig.php';

$sql = "DELETE FROM attendances WHERE attendance_id = 1";
$conn->exec($sql);

echo "Record deleted";
?>