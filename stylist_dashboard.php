<?php
session_start();
include('connection.php');

// ------------------ SECURITY ------------------
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'stylist'){
    header("Location: index.php");  
    exit();
}

// Logged-in stylist's user id
$stylist_id = $_SESSION['user_id'] ?? null;

// Logout
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: index.php");
    exit();
}

// ------------------ Dashboard Stats ------------------

// Today's appointments
$today_appointments = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT COUNT(*) AS total FROM appointments WHERE stylist_id='$stylist_id' AND date=CURDATE() AND status='booked'")
)['total'] ?? 0;

// Completed appointments
$total_completed = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT COUNT(*) AS total FROM appointments WHERE stylist_id='$stylist_id' AND status='completed'")
)['total'] ?? 0;

// Pending appointments
$total_pending = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT COUNT(*) AS total FROM appointments WHERE stylist_id='$stylist_id' AND status='booked'")
)['total'] ?? 0;

// Total clients
$total_clients = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT COUNT(DISTINCT client_id) AS total FROM appointments WHERE stylist_id='$stylist_id'")
)['total'] ?? 0;

// Recent Appointments
$appointments = mysqli_query($con,
    "SELECT a.id, c.name AS client, s.name AS service, a.date, a.time, a.status
     FROM appointments a
     JOIN clients c ON a.client_id=c.id
     JOIN services s ON a.service_id=s.id
     WHERE a.stylist_id='$stylist_id'
     ORDER BY a.date DESC, a.time DESC
     LIMIT 10"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Stylist Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>

</style>
</head>
<body>

<div class="sidebar">
<h2 class="st">Stylist Panel</h2>

<a class="active" href="stylist_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
<a href="schedule.php"><i class="fas fa-clock"></i> My Schedule</a>
</div>

<div class="stylist-dashboard-wrap">
    <div class="top-bar">
        <h3>Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Stylist'); ?></h3>
        <button class="logout-btn" onclick="window.location.href='?logout=1'">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </div>

    <div class="dashboard-cards">
        <div class="card1"><h3>Today's Appointments</h3><p><?php echo $today_appointments; ?></p></div>
        <div class="card1"><h3>Pending</h3><p><?php echo $total_pending; ?></p></div>
        <div class="card1"><h3>Completed</h3><p><?php echo $total_completed; ?></p></div>
        <div class="card1"><h3>Total Clients</h3><p><?php echo $total_clients; ?></p></div>
    </div>

    <div class="recent-appointments">
        <h2>Recent Appointments</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Service</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($appointments)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['client']); ?></td>
                <td><?php echo htmlspecialchars($row['service']); ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['time']; ?></td>
                <td class="status <?php echo strtolower($row['status']); ?>"><?php echo ucfirst($row['status']); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

</body>
</html>