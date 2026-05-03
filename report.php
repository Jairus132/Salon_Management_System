<?php
session_start();
include('connection.php');

/* ================= TOTAL REVENUE ================= */
$revenue_query = mysqli_query($con,
"SELECT SUM(s.price) as total
FROM appointments a
JOIN services s ON a.service_id = s.id
WHERE a.status='completed'
");
$total_revenue = mysqli_fetch_assoc($revenue_query)['total'] ?? 0;

/* ================= POPULAR SERVICES ================= */
$popular_services = mysqli_query($con,
"SELECT s.name, COUNT(a.id) as total
FROM appointments a
JOIN services s ON a.service_id = s.id
GROUP BY s.id
ORDER BY total DESC
LIMIT 5
");

/* ================= PEAK HOURS ================= */
$peak_hours = mysqli_query($con,"
SELECT HOUR(time) as hour, COUNT(*) as total
FROM appointments
GROUP BY hour
ORDER BY total DESC
LIMIT 5
");

/* ================= STAFF PERFORMANCE ================= */
$staff_perf = mysqli_query($con,
"SELECT st.name, COUNT(a.id) as total
FROM appointments a
JOIN stylists st ON a.stylist_id = st.id
WHERE a.status='completed'
GROUP BY st.id
ORDER BY total DESC
");

/* ================= LOW INVENTORY ================= */
$low_stock = mysqli_query($con,
"SELECT item_name, quantity
FROM inventory
WHERE quantity < 5
");

/* ================= MONTHLY SALES ================= */
$monthly_sales = mysqli_query($con,
"SELECT MONTH(date) as month,
SUM(s.price) as total
FROM appointments a
JOIN services s ON a.service_id = s.id
WHERE a.status='completed'
GROUP BY month
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Advanced Reports</title>
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="reports-wrapper container">
    <h2>Advanced Business Reports</h2>

    <div class="row">
        <!-- Total Revenue -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card text-center">
                <h3>Total Revenue</h3>
                <h1>Rs <?php echo number_format($total_revenue); ?></h1>
            </div>
        </div>

        <!-- Popular Services -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
                <h3>Popular Services</h3>
                <ul>
                    <?php while($row=mysqli_fetch_assoc($popular_services)){ ?>
                        <li><?php echo $row['name']." (".$row['total']." bookings)"; ?></li>
                    <?php } ?>
                </ul>
            </div>
        </div>

        <!-- Peak Hours -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
                <h3>Peak Booking Hours</h3>
                <ul>
                    <?php while($row=mysqli_fetch_assoc($peak_hours)){ ?>
                        <li><?php echo $row['hour'].":00 (".$row['total']." bookings)"; ?></li>
                    <?php } ?>
                </ul>
            </div>
        </div>

        <!-- Staff Performance -->
        <div class="col-12 col-md-6 col-lg-6">
            <div class="card">
                <h3>Staff Performance</h3>
                <ul>
                    <?php while($row=mysqli_fetch_assoc($staff_perf)){ ?>
                        <li><?php echo $row['name']." - ".$row['total']." completed services"; ?></li>
                    <?php } ?>
                </ul>
            </div>
        </div>

        <!-- Low Inventory -->
        <div class="col-12 col-md-6 col-lg-6">
            <div class="card">
                <h3>Low Inventory Alert</h3>
                <ul>
                    <?php while($row=mysqli_fetch_assoc($low_stock)){ ?>
                        <li class="low-stock"><?php echo $row['item_name']." (".$row['quantity']." left)"; ?></li>
                    <?php } ?>
                </ul>
            </div>
        </div>

        <!-- Monthly Sales Chart -->
        <div class="col-12">
            <div class="card">
                <h3>Monthly Sales Chart</h3>
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [
            <?php
            mysqli_data_seek($monthly_sales, 0);
            while($row=mysqli_fetch_assoc($monthly_sales)){
                echo "'Month ".$row['month']."',";
            }
            ?>
        ],
        datasets: [{
            label: 'Revenue',
            data: [
                <?php
                mysqli_data_seek($monthly_sales, 0);
                while($row=mysqli_fetch_assoc($monthly_sales)){
                    echo $row['total'].",";
                }
                ?>
            ],
            backgroundColor: '#6c5ce7',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>