<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('connection.php');

if(!$con){
die("Database connection failed: ".mysqli_connect_error());
}

$today = date('Y-m-d');

/* ================= QUERIES ================= */

$appointments_query = "
SELECT a.id AS appointment_id,a.date,a.time,
s.name AS service_name,s.price,
c.name AS client_name
FROM appointments a
LEFT JOIN services s ON a.service_id=s.id
LEFT JOIN clients c ON a.client_id=c.id
WHERE a.date>='$today'
ORDER BY a.date ASC,a.time ASC
";

$inventory_query = "
SELECT id,name,quantity
FROM products
WHERE quantity<=5
ORDER BY quantity ASC
";

$users_query = "
SELECT id,username,role
FROM users
ORDER BY role ASC
";

/* ================= EXECUTE ================= */

$appointments_result=mysqli_query($con,$appointments_query);
$inventory_result=mysqli_query($con,$inventory_query);
$users_result=mysqli_query($con,$users_query);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Salon Admin Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>

</style>

</head>

<body>

<div class="dashboard-wrapper">

<div class="container">

<h1 class="text-center mb-5">Salon Admin Dashboard</h1>

<div class="row g-4">

<!-- ================= APPOINTMENTS ================= -->

<?php
if(mysqli_num_rows($appointments_result)>0){

while($row=mysqli_fetch_assoc($appointments_result)){

$is_today = ($row['date']==$today) ?
"<span class='badge bg-success float-end'>NEW</span>" : "";

?>

<div class="col-md-4">

<div class="card appointment">

<div class="card-body">

<div class="fw-bold mb-2">

<i class="fas fa-calendar-check text-primary icon"></i>

<?php echo htmlspecialchars($row['client_name']); ?>

<?php echo $is_today; ?>

</div>

<div>Service: <?php echo htmlspecialchars($row['service_name']); ?></div>

<div>Date: <?php echo htmlspecialchars($row['date']); ?></div>

<div>Time: <?php echo htmlspecialchars($row['time']); ?></div>

<div class="fw-bold mt-2">
Price: $<?php echo htmlspecialchars($row['price']); ?>
</div>

</div>

</div>

</div>

<?php
}
}
else{
?>

<div class="col-12">

<div class="card appointment">

<div class="card-body">

<i class="fas fa-calendar-check text-primary icon"></i>

No upcoming appointments

</div>

</div>

</div>

<?php } ?>


<!-- ================= INVENTORY ================= -->

<?php
if(mysqli_num_rows($inventory_result)>0){

while($row=mysqli_fetch_assoc($inventory_result)){
?>

<div class="col-md-4">

<div class="card inventory">

<div class="card-body">

<div class="fw-bold mb-2">

<i class="fas fa-box-open text-danger icon"></i>

<?php echo htmlspecialchars($row['name']); ?>

</div>

<div class="text-danger fw-bold">
Low Stock: <?php echo htmlspecialchars($row['quantity']); ?>
</div>

</div>

</div>

</div>

<?php
}
}
else{
?>

<div class="col-12">

<div class="card inventory">

<div class="card-body">

<i class="fas fa-box-open text-danger icon"></i>

All products are stocked

</div>

</div>

</div>

<?php } ?>


<!-- ================= USERS ================= -->

<?php
if(mysqli_num_rows($users_result)>0){

while($row=mysqli_fetch_assoc($users_result)){
?>

<div class="col-md-4">

<div class="card user">

<div class="card-body">

<div class="fw-bold mb-2">

<i class="fas fa-user text-info icon"></i>

<?php echo htmlspecialchars($row['username']); ?>

</div>

<div>
Role: <?php echo htmlspecialchars($row['role']); ?>
</div>

</div>

</div>

</div>

<?php
}
}
else{
?>

<div class="col-12">

<div class="card user">

<div class="card-body">

<i class="fas fa-user text-info icon"></i>

No users found

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</div>

</body>
</html>