<?php
include 'dbconnect.php';
include 'auth_check.php';
require_login();
if (!is_admin()) die("Access denied");

$id = $_GET['id'] ?? '';
if ($id == '') die("Missing ID");

$stmt = $connection->prepare("DELETE FROM flights WHERE flight_id=?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    header("Location: flight_view.php");
} else {
    echo "Error deleting flight.";
}
?>
