<?php
require 'dbconfig.php';

$sql = "INSERT INTO attendances 
(concert_name, venue, concert_date, attendee_name, ticket_type, price)
VALUES 
('Rock Mania', 'MOA Arena', '2025-09-01', 'Carlos Gomez', 'VIP', 5500)";

$conn->exec($sql);

echo "Record inserted";
?>