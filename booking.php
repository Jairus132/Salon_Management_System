<?php
session_start();
include('connection.php'); // DB connection

// Determine client ID if logged in
$client_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// Fetch services
$services_result = mysqli_query($con, "SELECT id, name FROM services ORDER BY name ASC");

// Handle booking
if(isset($_POST['book'])){

    $fullname = mysqli_real_escape_string($con, $_POST['fullname']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);

    $service_id = intval($_POST['service']);
    $date = $_POST['date'];
    $time = $_POST['time'];

    // If guest user → create new client
    if($client_id == 0){

        $insert_client = "INSERT INTO clients(name,email,phone)
                          VALUES('$fullname','$email','$phone')";

        if(mysqli_query($con,$insert_client)){
            $client_id = mysqli_insert_id($con); // get new client id
        }else{
            die("Client Insert Error: ".mysqli_error($con));
        }
    }

    // Check service exists
    $service_check = mysqli_query($con,"SELECT id FROM services WHERE id='$service_id'");
    if(mysqli_num_rows($service_check) == 0){
        echo "<script>alert('Selected service does not exist');window.location='booking.php';</script>";
        exit;
    }

    // Check slot availability
    $slot_check = mysqli_query($con,"SELECT id FROM appointments 
                                     WHERE date='$date' 
                                     AND time='$time' 
                                     AND status='booked'");

    if(mysqli_num_rows($slot_check) > 0){
        echo "<script>alert('This slot is already booked');window.location='booking.php';</script>";
        exit;
    }

    // Insert appointment
    $default_stylist_id = 1;

    $insert = "INSERT INTO appointments
               (client_id, service_id, stylist_id, date, time, status)
               VALUES
               ('$client_id','$service_id','$default_stylist_id','$date','$time','booked')";

    if(mysqli_query($con,$insert)){
        echo "<script>alert('Appointment booked successfully!');window.location='index.php';</script>";
        exit;
    }else{
        echo "Appointment Error: ".mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Appointment</title>

<link rel="stylesheet" href="assets/css/style.css">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="booking-wrapper">
<div class="booking-container">

<h2>Book Your Appointment</h2>

<form method="POST">

<div class="input-group">
<input type="text" name="fullname" required>
<label>Full Name</label>
</div>

<div class="input-group">
<input type="email" name="email" required>
<label>Email Address</label>
</div>

<div class="input-group">
<input type="text" name="phone" required>
<label>Phone Number</label>
</div>

<div class="input-group">
<select name="service" required>

<option value="">Select Service</option>

<?php
while($service = mysqli_fetch_assoc($services_result)){
?>

<option value="<?php echo $service['id']; ?>">
<?php echo htmlspecialchars($service['name']); ?>
</option>

<?php } ?>

</select>
<label>Select Service</label>
</div>

<div class="input-group">
<input type="date" name="date" required>
<label>Date</label>
</div>

<div class="input-group">
<input type="time" name="time" required>
<label>Time</label>
</div>

<div class="input-group">
<button type="submit" class="book-btn" name="book">
Confirm Booking
</button>
</div>

</form>

</div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>