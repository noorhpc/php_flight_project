<?php
include 'dbconnect.php';
include 'auth_check.php';
require_login();

if (is_admin()) {
    $sql = "SELECT b.*, u.name, f.flight_number FROM bookings b 
            JOIN users u ON b.user_id=u.user_id 
            JOIN flights f ON b.flight_id=f.flight_id ORDER BY b.booking_id DESC";
} else {
    $uid = $_SESSION['user_id'];
    $sql = "SELECT b.*, f.flight_number FROM bookings b 
            JOIN flights f ON b.flight_id=f.flight_id WHERE b.user_id=$uid ORDER BY b.booking_id DESC";
}
$result = $connection->query($sql);
?>
<!DOCTYPE html>
<html>
<head><title>Bookings</title></head>
<body>
<h2>Bookings</h2>
<p><a href="logout.php">Logout</a></p>
<table border="1" cellpadding="6">
<tr>
    <th>ID</th><th>Flight</th><th>Seats</th><th>Status</th><th>Date</th>
    <?php if (is_admin()) echo "<th>User</th>"; ?>
    <th>Action</th>
</tr>
<?php while($b=$result->fetch_assoc()): ?>
<tr>
    <td><?=$b['booking_id']?></td>
    <td><?=$b['flight_number']?></td>
    <td><?=$b['seats_booked']?></td>
    <td><?=$b['status']?></td>
    <td><?=$b['booking_date']?></td>
    <?php if (is_admin()) echo "<td>".$b['name']."</td>"; ?>
    <td>
        <a href="bookings_edit.php?id=<?=$b['booking_id']?>">Edit</a> | 
        <a href="bookings_delete.php?id=<?=$b['booking_id']?>" onclick="return confirm('Cancel booking?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
