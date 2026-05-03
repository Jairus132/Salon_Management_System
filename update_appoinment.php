<?php
include('connection.php');

// Get POST data safely
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';

// Validate input
if(!$id || !$date || !$time){
    echo "Invalid request!";
    exit;
}

// Ensure time format HH:MM:SS
if(strlen($time) == 5) $time .= ":00";

// ------------------- CHECK DOUBLE BOOKING -------------------
$check_sql =
"SELECT * FROM appointments
WHERE date='$date' 
AND time='$time' 
AND id != '$id'
";
$check = mysqli_query($con, $check_sql);

if(!$check){
    echo "Database error: " . mysqli_error($con);
    exit;
}

if(mysqli_num_rows($check) > 0){
    echo "Time slot already booked!";
    exit;
}

// ------------------- UPDATE APPOINTMENT -------------------
$update_sql =
"UPDATE appointments
SET date='$date',
    time='$time',
    status='rescheduled'
WHERE id='$id'
";

if(mysqli_query($con, $update_sql)){
    echo "success";
} else {
    echo "Database error: " . mysqli_error($con);
}
?>