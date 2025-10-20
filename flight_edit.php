<?php
include 'dbconnect.php';

// Step 1: Get flight data by ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM flights WHERE flight_id = $id";
    $result = mysqli_query($conn, $query);
    $flight = mysqli_fetch_assoc($result);
    if (!$flight) {
        die("Flight not found!");
    }
} else {
    die("No flight ID provided!");
}

// Step 2: Update flight when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $flight_number = $_POST['flight_number'];
    $departure_city = $_POST['departure_city'];
    $arrival_city = $_POST['arrival_city'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $price = $_POST['price'];
    $total_seats = $_POST['total_seats'];
    $available_seats = $_POST['available_seats'];

    // Handle image upload
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (!empty($_FILES["flight_image"]["name"])) {
        $image_name = time() . "_" . basename($_FILES["flight_image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["flight_image"]["tmp_name"], $target_file);
    } else {
        $image_name = $flight['image']; // keep old image
    }

    // Update query
    $update = "UPDATE flights SET 
        flight_number = '$flight_number',
        departure_city = '$departure_city',
        arrival_city = '$arrival_city',
        departure_time = '$departure_time',
        arrival_time = '$arrival_time',
        price = '$price',
        total_seats = '$total_seats',
        available_seats = '$available_seats',
        image = '$image_name'
        WHERE flight_id = $id";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Flight updated successfully!'); window.location='flight_view.php';</script>";
    } else {
        echo "Error updating flight: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Flight</title>
</head>
<body>
    <h2>Edit Flight</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Flight Number:</label>
        <input type="text" name="flight_number" value="<?php echo $flight['flight_number']; ?>"><br><br>

        <label>Departure City:</label>
        <input type="text" name="departure_city" value="<?php echo $flight['departure_city']; ?>"><br><br>

        <label>Arrival City:</label>
        <input type="text" name="arrival_city" value="<?php echo $flight['arrival_city']; ?>"><br><br>

        <label>Departure Time:</label>
        <input type="datetime-local" name="departure_time" value="<?php echo date('Y-m-d\TH:i', strtotime($flight['departure_time'])); ?>"><br><br>

        <label>Arrival Time:</label>
        <input type="datetime-local" name="arrival_time" value="<?php echo date('Y-m-d\TH:i', strtotime($flight['arrival_time'])); ?>"><br><br>

        <label>Price:</label>
        <input type="number" name="price" value="<?php echo $flight['price']; ?>"><br><br>

        <label>Total Seats:</label>
        <input type="number" name="total_seats" value="<?php echo $flight['total_seats']; ?>"><br><br>

        <label>Available Seats:</label>
        <input type="number" name="available_seats" value="<?php echo $flight['available_seats']; ?>"><br><br>

        <label>Flight Image:</label>
        <input type="file" name="flight_image"><br><br>
        <img src="uploads/<?php echo $flight['image']; ?>" width="100"><br><br>

        <input type="submit" value="Update Flight">
    </form>
</body>
</html>

