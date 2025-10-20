<?php
include 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $flight_number   = $_POST['flight_number'];
    $departure_city  = $_POST['departure_city'];
    $arrival_city    = $_POST['arrival_city'];
    $departure_time  = $_POST['departure_time'];
    $arrival_time    = $_POST['arrival_time'];
    $price           = $_POST['price'];
    $total_seats     = $_POST['total_seats'];
    $available_seats = $_POST['available_seats'];

    // 🔹 Image upload ka code
    $fileName = NULL;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "uploads/";
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath);
    }

    // 🔹 Database insert query
    $sql = "INSERT INTO flights (flight_number, departure_city, arrival_city, departure_time, arrival_time, price, total_seats, available_seats, image)
            VALUES ('$flight_number', '$departure_city', '$arrival_city', '$departure_time', '$arrival_time', '$price', '$total_seats', '$available_seats', '$fileName')";

    if ($connection->query($sql) === TRUE) {
        echo "<p style='color:green;'>Flight added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $connection->error . "</p>";
    }
}
?>

<h2>Add Flight</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Flight Number:</label><br>
    <input type="text" name="flight_number" required><br><br>

    <label>Departure City:</label><br>
    <input type="text" name="departure_city" required><br><br>

    <label>Arrival City:</label><br>
    <input type="text" name="arrival_city" required><br><br>

    <label>Departure Time:</label><br>
    <input type="datetime-local" name="departure_time" required><br><br>

    <label>Arrival Time:</label><br>
    <input type="datetime-local" name="arrival_time" required><br><br>

    <label>Price:</label><br>
    <input type="number" name="price" step="0.01" required><br><br>

    <label>Total Seats:</label><br>
    <input type="number" name="total_seats" required><br><br>

    <label>Available Seats:</label><br>
    <input type="number" name="available_seats" required><br><br>

    <label>Flight Image:</label><br>
    <input type="file" name="image"><br><br>

    <button type="submit">Add Flight</button>
</form>
