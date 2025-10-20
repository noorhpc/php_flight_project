<?php
include 'dbconnect.php';
include 'auth_check.php';
require_login();

$result = $connection->query("SELECT * FROM flights ORDER BY flight_id DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Flights List</title></head>
<body>
<h2>Flights List</h2>
<p><a href="logout.php">Logout</a></p>

<?php if (is_admin()): ?>
<p><a href="flight_add.php">➕ Add Flight</a></p>
<?php endif; ?>

<table border="1" cellpadding="6">
<tr>
  <th>ID</th><th>Number</th><th>From</th><th>To</th>
  <th>Depart</th><th>Arrive</th><th>Price</th><th>Seats</th><th>Available</th>
  <?php if (is_admin()) echo "<th>Action</th>"; ?>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
  <td><?=$row['flight_id']?></td>
  <td><?=$row['flight_number']?></td>
  <td><?=$row['departure_city']?></td>
  <td><?=$row['arrival_city']?></td>
  <td><?=$row['departure_time']?></td>
  <td><?=$row['arrival_time']?></td>
  <td><?=$row['price']?></td>
  <td><?=$row['total_seats']?></td>
  <td><?=$row['available_seats']?></td>
  <?php if (is_admin()): ?>
  <td>
    <a href="flight_edit.php?id=<?=$row['flight_id']?>">Edit</a> | 
<a href="flight_delete.php?id=<?=$row['flight_id']?>" onclick="return confirm('Delete flight?');">Delete</a>

  </td>
  <?php endif; ?>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
