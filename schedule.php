<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('connection.php');

/* ================= GET APPOINTMENTS ================= */
$events = [];

$result = mysqli_query($con,
    "SELECT a.id, a.date, a.time, a.status,
           s.name AS stylist,
           sv.name AS service
    FROM appointments a
    LEFT JOIN stylists s ON a.stylist_id = s.id
    LEFT JOIN services sv ON a.service_id = sv.id
    ORDER BY a.date ASC, a.time ASC
");

if(!$result){
    die("Appointment Query Failed: " . mysqli_error($con));
}

while($row = mysqli_fetch_assoc($result)){
    $time = strlen($row['time']) == 5 ? $row['time'].":00" : $row['time'];
    $title = ($row['service'] ?? "Service") . " - " . ($row['stylist'] ?? "Stylist");

    $color = "#0984e3"; // booked
    if($row['status'] == 'completed') $color = "#00b894";
    if($row['status'] == 'cancelled') $color = "#d63031";

    $events[] = [
        'id'    => $row['id'],
        'title' => $title,
        'start' => $row['date'].'T'.$time,
        'color' => $color
    ];
}

/* ================= GET STAFF SHIFTS ================= */
$shift_result = mysqli_query($con,
    "SELECT sh.*, st.name AS stylist_name
    FROM staff_shifts sh
    LEFT JOIN stylists st ON sh.stylist_id = st.id
");

if($shift_result){
    while($row = mysqli_fetch_assoc($shift_result)){
        $start_time = strlen($row['start_time']) == 5 ? $row['start_time'].":00" : $row['start_time'];
        $end_time   = strlen($row['end_time']) == 5 ? $row['end_time'].":00" : $row['end_time'];

        $events[] = [
            'title'   => ($row['stylist_name'] ?? "Staff").' Shift',
            'start'   => $row['shift_date'].'T'.$start_time,
            'end'     => $row['shift_date'].'T'.$end_time,
            'display' => 'background',
            'color'   => '#dfe6e9'
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Salon Scheduling Calendar</title>
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
</head>
<body>
<div class="calendar-wrapper container">
    <h2>Salon Scheduling Calendar</h2>
    <div class="calendar-container">
        <div id="calendar"></div>
    </div>
</div>

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        editable: true,
        selectable: true,
        slotMinTime: "08:00:00",
        slotMaxTime: "22:00:00",
        events: <?php echo json_encode($events); ?>,
        windowResize: function(view) {
            // On small screens, switch to list view
            if(window.innerWidth < 480){
                calendar.changeView('listWeek');
            } else if(window.innerWidth < 768){
                calendar.changeView('timeGridDay');
            } else {
                calendar.changeView('timeGridWeek');
            }
        }
    });

    calendar.render();
});
</script>
</body>
</html>