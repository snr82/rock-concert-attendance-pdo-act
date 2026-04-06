<?php
require 'dbconfig.php';

$stmt = $conn->prepare("SELECT * FROM attendances");
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<body>

<table border="1">
<tr>
    <th>ID</th>
    <th>Concert</th>
    <th>Venue</th>
    <th>Date</th>
    <th>Attendee</th>
    <th>Ticket</th>
    <th>Price</th>
</tr>

<?php foreach($rows as $row): ?>
<tr>
    <td><?php echo $row['attendance_id']; ?></td>
    <td><?php echo $row['concert_name']; ?></td>
    <td><?php echo $row['venue']; ?></td>
    <td><?php echo $row['concert_date']; ?></td>
    <td><?php echo $row['attendee_name']; ?></td>
    <td><?php echo $row['ticket_type']; ?></td>
    <td><?php echo $row['price']; ?></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>