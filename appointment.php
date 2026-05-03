<?php
include('connection.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = "";
$selected_appointment = null;
$selected_time = "";

/* ================= CANCEL APPOINTMENT ================= */

if(isset($_GET['cancel_id'])){
    $id = intval($_GET['cancel_id']);
    mysqli_query($con,"UPDATE appointments SET status='cancelled' WHERE id='$id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* ================= BOOK APPOINTMENT ================= */

if(isset($_POST['book'])){

    $client_name = trim($_POST['client_name']);
    $service_id = intval($_POST['service_id']);
    $date = $_POST['date'];
    $time = $_POST['time'];

    if(empty($client_name) || empty($service_id) || empty($date) || empty($time)){
        $message = "Please fill in all fields!";
    }
    else{

        $client_name_safe = mysqli_real_escape_string($con,$client_name);

        $client_res = mysqli_query($con,"SELECT id FROM clients WHERE name='$client_name_safe' LIMIT 1");

        if(mysqli_num_rows($client_res)>0){
            $client_id = mysqli_fetch_assoc($client_res)['id'];
        }
        else{
            mysqli_query($con,"INSERT INTO clients(name) VALUES('$client_name_safe')");
            $client_id = mysqli_insert_id($con);
        }

        $check = mysqli_query($con,"SELECT * FROM appointments 
                                    WHERE date='$date' AND time='$time' AND status='booked'");

        if(mysqli_num_rows($check)>0){
            $message = "This slot is already booked.";
        }
        else{
            mysqli_query($con,"INSERT INTO appointments(client_id,service_id,date,time,status)
                               VALUES('$client_id','$service_id','$date','$time','booked')");
            header("Location: ".$_SERVER['PHP_SELF']);
            exit;
        }
    }
}

/* ================= RESCHEDULE ================= */

if(isset($_POST['reschedule'])){

    $appointment_id = intval($_POST['appointment_id']);
    $date = $_POST['date'];
    $time = $_POST['time'];

    $check = mysqli_query($con,"SELECT * FROM appointments
                                WHERE date='$date' AND time='$time'
                                AND status='booked' AND id!='$appointment_id'");

    if(mysqli_num_rows($check)>0){
        $message = "This slot is already booked.";
    }
    else{
        mysqli_query($con,"UPDATE appointments 
                           SET date='$date',time='$time',status='booked'
                           WHERE id='$appointment_id'");

        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}

/* ================= SELECT FOR EDIT ================= */

if(isset($_GET['edit'])){

    $id = intval($_GET['edit']);

    $result = mysqli_query($con,"SELECT a.*,c.name as client_name
                                 FROM appointments a
                                 JOIN clients c ON a.client_id=c.id
                                 WHERE a.id='$id'");

    $selected_appointment = mysqli_fetch_assoc($result);
    $selected_time = $selected_appointment['time'];
}

/* ================= FETCH DATA ================= */

$services = mysqli_query($con,"SELECT * FROM services");

$appointments = mysqli_query($con,"
SELECT a.id,c.name as client,s.name as service,a.date,a.time,a.status
FROM appointments a
JOIN clients c ON a.client_id=c.id
JOIN services s ON a.service_id=s.id
ORDER BY a.date ASC,a.time ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Appointment Management</title>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


</head>

<body>

<div class="appointment-wrapper">

<div class="container">

<h1 class="text-center mb-4">Appointment Management</h1>

<?php if($message!=""){ ?>

<div class="alert alert-danger text-center">
<?php echo $message; ?>
</div>

<?php } ?>

<div class="card mb-4">

<div class="card-body">

<form method="POST">

<input type="hidden" name="appointment_id"
value="<?php echo $selected_appointment ? $selected_appointment['id'] : ''; ?>">

<div class="mb-3">

<label class="form-label">Client Name</label>

<input type="text"
name="client_name"
class="form-control"
placeholder="Enter client name"
required
value="<?php echo $selected_appointment ? $selected_appointment['client_name'] : ''; ?>">

</div>

<div class="mb-3">

<label class="form-label">Service</label>

<select name="service_id" class="form-select" required>

<option value="">Select Service</option>

<?php
while($row=mysqli_fetch_assoc($services)){

$selected = ($selected_appointment && $selected_appointment['service_id']==$row['id'])?"selected":"";

echo "<option value='{$row['id']}' $selected>{$row['name']}</option>";

}
?>

</select>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">Date</label>

<input type="date"
name="date"
class="form-control"
required
value="<?php echo $selected_appointment ? $selected_appointment['date'] : ''; ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Time</label>

<select name="time" class="form-select" required>

<option value="">Select Time</option>

<?php

$slots=["09:00","10:00","11:00","12:00","13:00","14:00","15:00","16:00","17:00"];

foreach($slots as $slot){

$selected = ($slot==$selected_time) ? "selected" : "";

echo "<option value='$slot' $selected>$slot</option>";

}

?>

</select>

</div>

</div>

<button class="appoint-btn  w-100"
name="<?php echo $selected_appointment ? 'reschedule' : 'book'; ?>">

<?php echo $selected_appointment ? 'Update Appointment' : 'Book Appointment'; ?>

</button>

</form>

</div>
</div>

<h2 class="mb-3">All Appointments</h2>

<div class="card">

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover">

<tr>

<th>ID</th>
<th>Client</th>
<th>Service</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th>Actions</th>

</tr>

<?php while($row=mysqli_fetch_assoc($appointments)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['client']; ?></td>

<td><?php echo $row['service']; ?></td>

<td><?php echo $row['date']; ?></td>

<td><?php echo $row['time']; ?></td>

<td>
<span class="badge bg-<?php echo $row['status']=='booked'?'success':'danger'; ?>">
<?php echo $row['status']; ?>
</span>
</td>

<td>

<a href="?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">
Edit
</a>

<a href="?cancel_id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Cancel this appointment?')">

Cancel

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</div>

</div>

</body>
</html>