<?php
include 'dbconnect.php';
include 'auth_check.php';
require_login();

$id = $_GET['id'] ?? '';
if ($id == '') die("Missing ID");

$stmt = $connection->prepare("SELECT * FROM bookings WHERE booking_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows == 0) die("Not found.");
$b = $res->fetch_assoc();

if (!is_admin() && $b['user_id'] != $_SESSION['user_id']) die("Access denied.");

$connection->query("UPDATE flights SET available_seats = available_seats + {$b['seats_booked']} WHERE flight_id={$b['flight_id']}");
$connection->query("DELETE FROM bookings WHERE booking_id=$id");

header("Location: bookings_view.php");
exit;
?>
