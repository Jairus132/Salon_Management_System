<?php
session_start();
include("connection.php");

/* ===== SECURITY ===== */
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'client'){
    header("Location: index.php");
    exit();
}

/* ===== LOGOUT ===== */
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: index.php");
    exit();
}

$client_id = $_SESSION['user_id'];

/* ===== DASHBOARD COUNTS ===== */
$totalAppointments = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) AS total FROM appointments WHERE client_id='$client_id'"))['total'];
$bookedAppointments = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) AS total FROM appointments WHERE client_id='$client_id' AND status='booked'"))['total'];
$completedAppointments = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) AS total FROM appointments WHERE client_id='$client_id' AND status='completed'"))['total'];

/* ===== UPCOMING APPOINTMENTS ===== */
$appointmentsResult = mysqli_query($con,"
SELECT appointments.id, services.name AS service, stylists.name AS stylist, appointments.date, appointments.time, appointments.status
FROM appointments
JOIN services ON appointments.service_id = services.id
JOIN stylists ON appointments.stylist_id = stylists.id
WHERE appointments.client_id='$client_id'
ORDER BY appointments.date ASC
LIMIT 5
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Client Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="client-wrap">

  <!-- SIDEBAR -->
  <div class="sidebar">
    <h2>Client Panel</h2>
<a href="client_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
<a href="booking.php"><i class="fas fa-calendar-plus"></i> Book Appointment</a>
<a href="my_appointment.php"><i class="fas fa-calendar-check"></i> My Appointments</a>
  </div>

  <!-- MAIN DASHBOARD -->
  <div class="dashboard-container">

    <!-- TOPBAR -->
    <div class="top-bar d-flex justify-content-between align-items-center mb-4">
      <h3>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h3>
    <a href="?logout=1" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- DASHBOARD CARDS -->
    <div class="dashboard-cards">
      <div class="dashboard-card">
        <h3><?php echo $totalAppointments; ?></h3>
        <p>Total Appointments</p>
      </div>
      <div class="dashboard-card">
        <h3><?php echo $bookedAppointments; ?></h3>
        <p>Booked</p>
      </div>
      <div class="dashboard-card">
        <h3><?php echo $completedAppointments; ?></h3>
        <p>Completed</p>
      </div>
    </div>

    <!-- UPCOMING APPOINTMENTS TABLE -->
    <div class="recent-appointments table-responsive">
      <table class="table table-bordered align-middle">
        <thead>
          <tr>
            <th>Service</th>
            <th>Stylist</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if(mysqli_num_rows($appointmentsResult) > 0){
            while($row = mysqli_fetch_assoc($appointmentsResult)){
              $status = htmlspecialchars($row['status']);
              echo "<tr>
                <td>".htmlspecialchars($row['service'])."</td>
                <td>".htmlspecialchars($row['stylist'])."</td>
                <td>".htmlspecialchars($row['date'])."</td>
                <td>".htmlspecialchars($row['time'])."</td>
                <td class='status $status'>$status</td>
              </tr>";
            }
          } else {
            echo "<tr><td colspan='5'>No appointments found</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

</body>
</html>