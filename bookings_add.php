<?php
include 'dbconnect.php';
include 'auth_check.php';
require_login();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $flight_id = $_POST['flight_id'];
    $seats = $_POST['seats'];

    if ($flight_id == '' || $seats == '') {
        $errors[] = "All fields required.";
    } elseif ($seats <= 0) {
        $errors[] = "Invalid number of seats.";
    }

    if (empty($errors)) {
        $flight = $connection->query("SELECT available_seats FROM flights WHERE flight_id=$flight_id")->fetch_assoc();
        if ($flight['available_seats'] < $seats) {
            $errors[] = "Not enough seats available.";
        } else {
            $user_id = $_SESSION['user_id'];
            $stmt = $connection->prepare("INSERT INTO bookings(user_id,flight_id,seats_booked) VALUES(?,?,?)");
            $stmt->bind_param("iii", $user_id, $flight_id, $seats);
            if ($stmt->execute()) {
                $connection->query("UPDATE flights SET available_seats = available_seats - $seats WHERE flight_id=$flight_id");
                echo "<p style='color:green;'>Booking successful!</p>";
            } else {
                $errors[] = "Booking failed.";
            }
        }
    }
}

$flights = $connection->query("SELECT * FROM flights WHERE available_seats > 0");
?>
<!DOCTYPE html>
<html>
<head><title>Book Flight</title></head>
<body>
<h2>Book a Flight</h2>
<?php foreach ($errors as $e) echo "<p style='color:red;'>$e</p>"; ?>
<form method="post">
    Flight:
    <select name="flight_id">
        <?php while($f = $flights->fetch_assoc()): ?>
        <option value="<?=$f['flight_id']?>"><?=$f['flight_number']?> (<?=$f['departure_city']?> → <?=$f['arrival_city']?>)</option>
        <?php endwhile; ?>
    </select><br>
    Seats: <input type="number" name="seats"><br>
    <button type="submit">Book</button>
</form>
</body>
</html>
