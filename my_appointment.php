<?php
session_start();
include("connection.php");

/* ===== SECURITY ===== */
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'client'){
    header("Location: login.php");
    exit();
}

$client_id = $_SESSION['user_id'];

/* ===== CANCEL APPOINTMENT ===== */
if(isset($_GET['cancel'])){
    $appointment_id = $_GET['cancel'];
    $checkQuery = "SELECT * FROM appointments WHERE id='$appointment_id' AND client_id='$client_id'";
    $checkResult = mysqli_query($con, $checkQuery);
    if(mysqli_num_rows($checkResult) > 0){
        mysqli_query($con, "UPDATE appointments SET status='cancelled' WHERE id='$appointment_id'");
        $success = "Appointment cancelled successfully.";
    } else {
        $error = "You cannot cancel this appointment.";
    }
}

/* ===== RESCHEDULE APPOINTMENT ===== */
if(isset($_POST['reschedule'])){
    $appointment_id = $_POST['appointment_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $checkQuery = "SELECT * FROM appointments WHERE id='$appointment_id' AND client_id='$client_id'";
    $checkResult = mysqli_query($con, $checkQuery);
    if(mysqli_num_rows($checkResult) > 0){
        $slot_check = mysqli_query($con, "SELECT * FROM appointments WHERE date='$date' AND time='$time' AND id!='$appointment_id' AND status='booked'");
        if(mysqli_num_rows($slot_check) > 0){
            $error = "This slot is already booked.";
        } else {
            mysqli_query($con, "UPDATE appointments SET date='$date', time='$time', status='rescheduled' WHERE id='$appointment_id'");
            $success = "Appointment rescheduled successfully.";
        }
    } else {
        $error = "You cannot reschedule this appointment.";
    }
}

/* ===== FETCH CLIENT APPOINTMENTS ===== */
$appointmentsQuery = "
SELECT 
appointments.id,
services.name AS service,
stylists.name AS stylist,
appointments.date,
appointments.time,
appointments.status
FROM appointments
JOIN services ON appointments.service_id = services.id
JOIN stylists ON appointments.stylist_id = stylists.id
WHERE appointments.client_id='$client_id'
ORDER BY appointments.date DESC
";
$appointmentsResult = mysqli_query($con, $appointmentsQuery);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Appointments</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script>
function toggleRescheduleForm(id) {
    const form = document.getElementById('reschedule-form-' + id);
    form.style.display = (form.style.display === 'flex') ? 'none' : 'flex';
}
</script>
</head>
<body>

<div class="client-appointments-page">

  <!-- SIDEBAR -->
  <div class="client-appointments-sidebar">
    <h2>Client Panel</h2>
    <a href="client_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="booking.php"><i class="fas fa-calendar-plus"></i> Book Appointment</a>
    <a href="my_appointment.php"><i class="fas fa-calendar-check"></i> My Appointments</a>
  </div>

  <!-- MAIN -->
  <div class="client-appointments-main">

    <!-- TOPBAR -->
    <div class="client-appointments-topbar">
      <h2>My Appointments</h2>
      <a href="client_dashboard.php?logout=1" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- ALERT MESSAGES -->
    <?php if(isset($success)): ?>
    <script>alert("<?= addslashes($success) ?>");</script>
    <?php endif; ?>
    <?php if(isset($error)): ?>
    <script>alert("<?= addslashes($error) ?>");</script>
    <?php endif; ?>

    <!-- APPOINTMENTS TABLE -->
    <div class="client-appointments-table">
      <table>
        <thead>
          <tr>
            <th>Service</th>
            <th>Stylist</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php if(mysqli_num_rows($appointmentsResult) > 0): ?>
          <?php while($row = mysqli_fetch_assoc($appointmentsResult)):
            $status = htmlspecialchars($row['status']);
            $appointment_id = $row['id'];
          ?>
          <tr>
            <td><?= htmlspecialchars($row['service']); ?></td>
            <td><?= htmlspecialchars($row['stylist']); ?></td>
            <td><?= htmlspecialchars($row['date']); ?></td>
            <td><?= htmlspecialchars($row['time']); ?></td>
            <td class="status-<?= $status ?>"><?= $status ?></td>
            <?php if($status == 'booked' || $status == 'rescheduled'): ?>
            <td>
                <div class="action-buttons">
                    <button class="client-appointments-btn client-appointments-cancel-btn"
                        onclick="if(confirm('Are you sure you want to cancel?')) location.href='?cancel=<?= $appointment_id ?>';">
                        Cancel
                    </button>
                    <button class="client-appointments-btn client-appointments-reschedule-btn"
                        onclick="toggleRescheduleForm(<?= $appointment_id ?>)">
                        Reschedule
                    </button>
                </div>
                <form method="POST" id="reschedule-form-<?= $appointment_id ?>" class="client-appointments-reschedule-form">
                    <input type="hidden" name="appointment_id" value="<?= $appointment_id ?>">
                    <input type="date" name="date" required value="<?= htmlspecialchars($row['date']) ?>" min="<?= date('Y-m-d') ?>" class="form-control form-control-sm">
                    <input type="time" name="time" required value="<?= htmlspecialchars($row['time']) ?>" class="form-control form-control-sm">
                    <button type="submit" name="reschedule" class="client-appointments-btn client-appointments-reschedule-btn">Reschedule</button>
                </form>
            </td>
            <?php else: ?>
            <td>-</td>
            <?php endif; ?>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6">No appointments found</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

</body>
</html>