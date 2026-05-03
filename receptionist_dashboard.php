<?php
// receptionist_dashboard.php
include('connection.php');
session_start();

// SECURITY CHECK
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'receptionist'){
    header("Location: index.php");
    exit();
}

// Handle Logout
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: index.php");
    exit();
}

// Handle Complete
if(isset($_GET['complete'])){
    $id = $_GET['complete'];
    mysqli_query($con,"UPDATE appointments SET status='completed' WHERE id='$id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Handle Cancel
if(isset($_GET['cancel'])){
    $id = $_GET['cancel'];
    mysqli_query($con,"UPDATE appointments SET status='cancelled' WHERE id='$id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Dashboard Stats
$today_appointments = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM appointments WHERE date=CURDATE() AND status='booked'"))['total'];
$pending_appointments = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM appointments WHERE status='booked'"))['total'];
$total_completed = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM appointments WHERE status='completed'"))['total'];
$total_clients = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(DISTINCT client_id) AS total FROM appointments"))['total'];

// Recent Appointments
$appointments = mysqli_query($con,
    "SELECT a.id, c.name AS client, s.name AS service, st.name AS stylist, a.date, a.time, a.status
    FROM appointments a
    JOIN clients c ON a.client_id=c.id
    JOIN services s ON a.service_id=s.id
    LEFT JOIN stylists st ON a.stylist_id=st.id
    ORDER BY a.date DESC, a.time DESC
    LIMIT 10"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Receptionist Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<div class="receptionist-wrap">

    <div class="sidebar">
        <h2 id="rep">Receptionist Panel</h2>
        <a class="active" href="receptionist_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="appointment.php"><i class="fas fa-calendar-check"></i> Appointments</a>
        <a href="client_management.php"><i class="fas fa-users"></i> Clients</a>
        <a href="pays.php"><i class="fas fa-money-bill-wave"></i> Payments</a>
        <a href="schedule.php"><i class="fas fa-clock"></i> Schedule</a>
    </div>

    <div class="dashboard-container">
        <div class="top-bar">
            <h3>Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Receptionist'); ?></h3>
            <button class="logout-btn" onclick="window.location.href='?logout=1'"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </div>

        <div class="dashboard-cards">
            <div class="dashboard-card"><h3>Today's Appointments</h3><p><?php echo $today_appointments; ?></p></div>
            <div class="dashboard-card"><h3>Pending</h3><p><?php echo $pending_appointments; ?></p></div>
            <div class="dashboard-card"><h3>Completed</h3><p><?php echo $total_completed; ?></p></div>
            <div class="dashboard-card"><h3>Total Clients</h3><p><?php echo $total_clients; ?></p></div>
        </div>

        <div class="recent-appointments">
            <h2>Recent Appointments</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Service</th>
                    <th>Stylist</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($appointments)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['client']); ?></td>
                    <td><?php echo htmlspecialchars($row['service']); ?></td>
                    <td><?php echo htmlspecialchars($row['stylist'] ?? 'Not Assigned'); ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['time']; ?></td>
                    <td class="status <?php echo strtolower($row['status']); ?>"><?php echo ucfirst($row['status']); ?></td>
                    <td>
                        <a class="complete" 
                           href="<?php echo $row['status'] != 'completed' ? '?complete='.$row['id'] : '#'; ?>" 
                           <?php echo $row['status'] == 'completed' ? 'style="background:gray; cursor:not-allowed;" onclick="return false;"' : 'onclick="return confirm(\'Mark as completed?\')"'; ?>>
                           Complete
                        </a>
                        <a class="cancel" href="?cancel=<?php echo $row['id']; ?>" onclick="return confirm('Cancel this appointment?')">Cancel</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>

</body>
</html>