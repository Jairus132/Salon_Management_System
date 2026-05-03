<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('connection.php');

/* ================= CREATE INVOICE ================= */
if(isset($_POST['create_invoice'])){
    $appointment_id = $_POST['appointment_id'];
    $app_query = mysqli_query($con,
        "SELECT a.*, s.price, s.name as service_name, c.name as client_name
        FROM appointments a
        LEFT JOIN services s ON a.service_id = s.id
        LEFT JOIN clients c ON a.client_id = c.id
        WHERE a.id='$appointment_id'"
    );
    $app = mysqli_fetch_assoc($app_query);
    if(!$app){ die("Appointment not found"); }

    $invoice_no = "INV".time();
    $total = $app['price'];

    mysqli_query($con,"
        INSERT INTO invoices (invoice_no, client_id, appointment_id, total_amount)
        VALUES ('$invoice_no','".$app['client_id']."','$appointment_id','$total')"
    );

    $invoice_id = mysqli_insert_id($con);

    mysqli_query($con,"
        INSERT INTO invoice_items (invoice_id,item_type,item_id,quantity,price,subtotal)
        VALUES ('$invoice_id','service','".$app['service_id']."',1,'".$app['price']."','".$app['price']."')"
    );

    header("Location: ".$_SERVER['PHP_SELF']."?id=".$invoice_id);
    exit;
}

/* ================= ADD PRODUCT ================= */
if(isset($_POST['add_product'])){
    $invoice_id = $_POST['invoice_id'];
    $product_id = $_POST['product_id'];
    $qty = $_POST['qty'];

    $product_query = mysqli_query($con,"SELECT * FROM products WHERE id='$product_id'");
    $product = mysqli_fetch_assoc($product_query);
    if(!$product){ die("Product not found"); }
    if($product['quantity'] < $qty){ die("Not enough stock! Available: ".$product['quantity']); }

    $subtotal = $product['price'] * $qty;

    mysqli_query($con,
        "INSERT INTO invoice_items (invoice_id,item_type,item_id,quantity,price,subtotal)
        VALUES ('$invoice_id','product','$product_id','$qty','".$product['price']."','$subtotal')"
    );

    mysqli_query($con,
        "UPDATE invoices SET total_amount = total_amount + '$subtotal' WHERE id='$invoice_id'"
    );

    mysqli_query($con,
        "UPDATE products SET quantity = quantity - $qty WHERE id='$product_id'"
    );

    header("Location: ".$_SERVER['PHP_SELF']."?id=".$invoice_id);
    exit;
}

/* ================= MARK AS PAID ================= */
if(isset($_POST['pay_invoice'])){
    $invoice_id = $_POST['invoice_id'];
    $method = $_POST['payment_method'];

    mysqli_query($con,
        "UPDATE invoices SET payment_status='paid', payment_method='$method'
        WHERE id='$invoice_id'"
    );

    header("Location: ".$_SERVER['PHP_SELF']."?id=".$invoice_id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice Management</title>
<link rel="stylesheet" href="assets/css/style.css">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Fully Scoped Custom CSS -->
<style>
</style>

</head>
<body>

<div class="invoice-page-wrapper">
<div class="card">

<div class="salon-header">
    <h1>✨ Elegance Salon ✨</h1>
    <p>123 Main Street</p>
    <p>Phone: 0123-456789</p>
</div>

<?php
if(!isset($_GET['id'])){ ?>

<h3 class="text-center">Create Invoice</h3>

<form method="POST">
<select name="appointment_id" required class="form-select">
<option value="">-- Choose Appointment --</option>
<?php
$apps = mysqli_query($con,"
SELECT a.id,c.name as client_name 
FROM appointments a 
LEFT JOIN clients c ON a.client_id=c.id
");
while($a=mysqli_fetch_assoc($apps)){
    echo "<option value='{$a['id']}'>Appointment #{$a['id']} - {$a['client_name']}</option>";
}
?>
</select>
<button name="create_invoice">Create Invoice</button>
</form>

<?php } else {
$id = $_GET['id'];

$invoice_query = mysqli_query($con,"
SELECT i.*,c.name as client_name 
FROM invoices i
LEFT JOIN clients c ON i.client_id=c.id
WHERE i.id='$id'
");
$invoice = mysqli_fetch_assoc($invoice_query);
if(!$invoice){ die("Invoice not found"); }

$items = mysqli_query($con,"
SELECT * FROM invoice_items
WHERE invoice_id='$id'
");
?>

<h3 class="text-center">Invoice Receipt</h3>
<p><strong>Invoice No:</strong> <span class="invoice-date"><?= $invoice['invoice_no'] ?></span></p>
<p><strong>Client:</strong> <span class="invoice-date"><?= $invoice['client_name'] ?></span></p>
<p><strong>Status:</strong> <span class="invoice-date"><?= ucfirst($invoice['payment_status'])?></span></p>
<p><strong>Date:</strong> <span class="invoice-date"><?= date('d-m-Y H:i') ?><span></p>

<?php if($invoice['payment_status']=='paid'){ ?>
<p><strong>Payment Method:</strong> <?= ucfirst($invoice['payment_method']) ?></p>
<?php } ?>

<table class="table table-striped table-bordered">
<tr>
<th>Item</th>
<th>Price</th>
<th>Qty</th>
<th>Subtotal</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($items)){
    if($row['item_type']=='service'){
        $q = mysqli_query($con,"SELECT name FROM services WHERE id='".$row['item_id']."'");
        $d = mysqli_fetch_assoc($q);
        $name = $d['name'];
    } else {
        $q = mysqli_query($con,"SELECT name FROM products WHERE id='".$row['item_id']."'");
        $d = mysqli_fetch_assoc($q);
        $name = $d['name'];
    }
?>
<tr>
<td><?= ucfirst($row['item_type']).": ".$name ?></td>
<td><?= $row['price'] ?></td>
<td><?= $row['quantity'] ?></td>
<td><?= $row['subtotal'] ?></td>
</tr>
<?php } ?>
</table>

<h3>Total: Rs <?= $invoice['total_amount'] ?></h3>

<?php if($invoice['payment_status']=='unpaid'){ ?>

<form method="POST">
<input type="hidden" name="invoice_id" value="<?= $id ?>">
<select name="product_id" required class="form-select">
<option value="">Select Product</option>
<?php
$pro = mysqli_query($con,"
SELECT * FROM products
WHERE quantity>0
ORDER BY name ASC
");
while($p=mysqli_fetch_assoc($pro)){
    echo "<option value='{$p['id']}'>{$p['name']} - Rs {$p['price']} (Qty {$p['quantity']})</option>";
}
?>
</select>
<input type="number" name="qty" placeholder="Qty" min="1" required class="form-control">
<button name="add_product">Add Product</button>
</form>

<form method="POST">
<input type="hidden" name="invoice_id" value="<?= $id ?>">
<select name="payment_method" required class="form-select">
<option value="cash">Cash</option>
<option value="card">Card</option>
<option value="online">Online</option>
</select>
<button name="pay_invoice">Mark as Paid</button>
</form>

<?php } ?>

<br>
<button onclick="window.print()">Print / Save Receipt</button>

<?php } ?>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>