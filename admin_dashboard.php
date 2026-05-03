<?php
session_start();
include('connection.php');

/* ================= ADMIN PROTECTION ================= */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit();
}

/* ================= LOGOUT ================= */
if(isset($_GET['logout'])){
    session_destroy();
    header("Location:index.php");
    exit;
}

/* ================= HELPER FUNCTION ================= */
function fetch_total($con, $query){
    $res = mysqli_query($con, $query);
    if(!$res){
        die("Query failed: " . mysqli_error($con));
    }
    $row = mysqli_fetch_assoc($res);
    return $row['total'] ?? 0;
}

/* ================= DASHBOARD STATS ================= */
$total_bookings   = fetch_total($con, "SELECT COUNT(*) as total FROM appointments");
$total_clients    = fetch_total($con, "SELECT COUNT(*) as total FROM clients");
$total_services   = fetch_total($con, "SELECT COUNT(*) as total FROM services");
$low_inventory    = fetch_total($con, "SELECT COUNT(*) as total FROM inventory WHERE quantity<=5");
$feedback_count   = fetch_total($con, "SELECT COUNT(*) as total FROM feedback");
$total_revenue    = fetch_total($con, 
    "SELECT SUM(s.price) as total
    FROM appointments a
    JOIN services s ON a.service_id=s.id
    WHERE a.status='completed'
");

/* ================= STYLISTS ================= */
$stylists_res = mysqli_query($con,
    "SELECT id, name, role, status, photo
    FROM staff
    WHERE role='stylist'
    LIMIT 6
");
if(!$stylists_res) die("Query failed: ".mysqli_error($con));

$stylists = [];
while($row = mysqli_fetch_assoc($stylists_res)){
    $stylists[] = $row;
}

/* ================= UPCOMING APPOINTMENTS ================= */
$upcoming_res = mysqli_query($con,
    "SELECT a.id, a.stylist_id, c.name client, s.name service, a.date, a.time
    FROM appointments a
    JOIN clients c ON a.client_id = c.id
    JOIN services s ON a.service_id = s.id
    WHERE a.date >= CURDATE()
    ORDER BY a.date ASC
    LIMIT 20
");
if(!$upcoming_res) die("Query failed: ".mysqli_error($con));

$upcoming_by_stylist = [];
$upcoming_all = [];
while($row = mysqli_fetch_assoc($upcoming_res)){
    $upcoming_all[] = $row;
    $upcoming_by_stylist[$row['stylist_id']][] = $row;
}

/* ================= RECENT APPOINTMENTS ================= */
$recent_res = mysqli_query($con, "
    SELECT a.id, c.name client, s.name service, a.date, a.time, a.status
    FROM appointments a
    JOIN clients c ON a.client_id = c.id
    JOIN services s ON a.service_id = s.id
    ORDER BY a.date DESC
    LIMIT 10
");
if(!$recent_res) die("Query failed: ".mysqli_error($con));

$recent = [];
while($row = mysqli_fetch_assoc($recent_res)){
    $recent[] = $row;
}

/* ================= RECENT FEEDBACK ================= */
$feedback_res = mysqli_query($con, "
    SELECT id, name, email, message, submitted_at
    FROM feedback
    ORDER BY submitted_at DESC
    LIMIT 10
");
if(!$feedback_res) die("Query failed: " . mysqli_error($con));

$feedback = [];
while($row = mysqli_fetch_assoc($feedback_res)){
    $feedback[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Salon Admin Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
<div class="admin-dashboard">

<!-- SIDEBAR -->
<div class="sidebar">

<h2>Salon Admin</h2>

<a class="active" href="admin_panel.php">
<i class="fas fa-tachometer-alt"></i> Dashboard
</a>

<a href="appointment.php">
<i class="fas fa-calendar-check"></i> Appointments
</a>

<a href="client_management.php">
<i class="fas fa-users"></i> Clients
</a>

<a href="staff_management.php">
<i class="fas fa-user-tie"></i> Staff
</a>

<a href="schedule.php">
<i class="fas fa-clock"></i> Schedule
</a>

<a href="report.php">
<i class="fas fa-chart-bar"></i> Reports
</a>

<a href="notification.php">
<i class="fas fa-bell"></i> Notifications
</a>

<a href="inventory.php">
<i class="fas fa-box"></i> Inventory
</a>

<a href="admin_panel.php">
<i class="fas fa-cogs"></i> Admin Panel
</a>

</div>

<!-- MAIN -->
<div class="main">

<div class="top-bar">
<h3>Welcome <?php echo $_SESSION['username']; ?></h3>
<a class="logout-btn" href="?logout=1">
<i class="fas fa-sign-out-alt"></i> Logout
</a>
</div>

<!-- STATISTICS CARDS -->
<div class="cards">
<div class="card"><h4><i class="fas fa-calendar-check" style="color:#E86A6A;"></i> Total Bookings</h4><p><?php echo $total_bookings ?></p></div>
<div class="card"><h4><i class="fas fa-users" style="color:#E86A6A;"></i> Total Clients</h4><p><?php echo $total_clients ?></p></div>
<div class="card"><h4><i class="fas fa-scissors" style="color:#E86A6A;"></i> Total Services</h4><p><?php echo $total_services ?></p></div>
<div class="card"><h4><i class="fas fa-dollar-sign" style="color:#E86A6A;"></i> Total Revenue</h4><p>$<?php echo $total_revenue ?></p></div>
<div class="card"><h4><i class="fas fa-box-open" style="color:#E86A6A;"></i> Low Inventory</h4><p><?php echo $low_inventory ?></p></div>
<div class="card"><h4><i class="fas fa-comment-dots" style="color:#E86A6A;"></i> Feedback</h4><p><?php echo $feedback_count ?></p></div>
</div>

<!-- GRID -->
<div class="grid">

<div class="box">
<h3>Appointments Overview</h3>
<canvas id="chart"></canvas>
</div>

<div class="box">
<h3>Stylists</h3>

<div class="stylists">

<?php foreach($stylists as $s){ ?>

<div class="stylist-card">

<div class="stylist-top">

<?php
$photo = "assets/images/default.jpg";
if(!empty($s['photo']) && file_exists("assets/images/".$s['photo'])){
$photo = "assets/images/".$s['photo'];
}
?>

<img src="<?php echo $photo; ?>" alt="<?php echo htmlspecialchars($s['name']); ?>">

<div class="stylist-info">
<strong><?php echo htmlspecialchars($s['name']); ?></strong>

<small>
<?php 
if($s['role']=='admin') echo '<i class="fas fa-user-shield"></i> Admin';
elseif($s['role']=='stylist') echo '<i class="fas fa-cut"></i> Stylist';
elseif($s['role']=='receptionist') echo '<i class="fas fa-user-clock"></i> Receptionist';
?>
</small>

</div>

<span class="status <?php echo $s['status']; ?>"><?php echo $s['status']; ?></span>

</div>

<?php if(isset($upcoming_by_stylist[$s['id']])): ?>

<div class="upcoming-list">

<strong>Upcoming:</strong>

<?php foreach($upcoming_by_stylist[$s['id']] as $u){ ?>

<div><?php echo $u['date']." ".$u['time']." - ".$u['client']." (".$u['service'].")"; ?></div>

<?php } ?>

</div>

<?php endif; ?>

</div>

<?php } ?>

</div>
</div>
</div>

<!-- UPCOMING APPOINTMENTS -->
<div class="box">

<h3>Upcoming Appointments</h3>

<div class="upcoming-container">

<?php foreach($upcoming_all as $u){ ?>

<div class="appointment-card">

<div class="appointment-info">

<strong><?php echo $u['client']; ?></strong><br>
<small><?php echo $u['service']; ?></small>

</div>

<span class="appointment-time"><?php echo $u['date']." ".$u['time']; ?></span>

</div>

<?php } ?>

</div>

</div>

<!-- RECENT APPOINTMENTS -->
<div class="box">

<h3>Recent Appointments</h3>

<table class="recent-table">

<tr>
<th>ID</th>
<th>Client</th>
<th>Service</th>
<th>Date</th>
<th>Time</th>
</tr>

<?php foreach($recent as $r){ ?>

<tr>

<td><?php echo $r['id']; ?></td>
<td><?php echo $r['client']; ?></td>
<td><?php echo $r['service']; ?></td>
<td><?php echo $r['date']; ?></td>
<td><?php echo $r['time']; ?></td>

</tr>

<?php } ?>

</table>

</div>

<!-- RECENT FEEDBACK -->

<div class="box">

<h3>Recent Feedback</h3>

<table class="recent-table">

<tr>
<th>Name</th>
<th>Email</th>
<th>Message</th>
<th>Submitted At</th>
</tr>

<?php foreach($feedback as $f){ ?>

<tr>

<td><?php echo htmlspecialchars($f['name']); ?></td>
<td><?php echo htmlspecialchars($f['email']); ?></td>
<td><?php echo htmlspecialchars($f['message']); ?></td>
<td><?php echo date('d-m-Y H:i', strtotime($f['submitted_at'])); ?></td>

</tr>

<?php } ?>

</table>

</div>

<script>

new Chart(document.getElementById('chart'),{

type:'bar',

data:{

labels:['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],

datasets:[{

label:'Appointments',

data:[5,7,4,6,8,3,5],

backgroundColor:'#E86A6A'

}]

}

});

</script>

</body>
</html>