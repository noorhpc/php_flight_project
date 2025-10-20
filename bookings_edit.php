<?php
include 'dbconnect.php';
include 'auth_check.php';
require_login();

$id = $_GET['id'] ?? '';
if ($id == '') die("Missing booking ID.");

$stmt = $connection->prepare("SELECT * FROM bookings WHERE booking_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) die("Booking not found.");
$book = $result->fetch_assoc();

if (!is_admin() && $book['user_id'] != $_SESSION['user_id']) die("Access denied.");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    $stmt = $connection->prepare("UPDATE bookings SET status=? WHERE booking_id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    echo "<p style='color:green;'>Booking updated.</p>";
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Booking</title></head>
<body>
<h2>Edit Booking</h2>
<form method="post">
    Status: 
    <select name="status">
        <option value="booked" <?=$book['status']=='booked'?'selected':''?>>Booked</option>
        <option value="cancelled" <?=$book['status']=='cancelled'?'selected':''?>>Cancelled</option>
    </select><br>
    <button type="submit">Update</button>
</form>
</body>
</html>
