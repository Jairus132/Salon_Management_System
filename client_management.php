<?php
session_start();
include('connection.php');

$message = "";
$edit_client = null;

/* ================= ADD CLIENT ================= */

if(isset($_POST['add_client'])){

$name = trim($_POST['name']);
$email = trim($_POST['email']);

if($name == ""){
$message = "Client name is required!";
}
else{

$name_safe = mysqli_real_escape_string($con,$name);
$email_safe = mysqli_real_escape_string($con,$email);

mysqli_query($con,"
INSERT INTO clients(name,email)
VALUES('$name_safe','$email_safe')
");

$message = "Client added successfully!";
}

}

/* ================= SELECT CLIENT FOR EDIT ================= */

if(isset($_GET['edit_id'])){

$id = intval($_GET['edit_id']);

$res = mysqli_query($con,"SELECT * FROM clients WHERE id='$id'");

if($res){
$edit_client = mysqli_fetch_assoc($res);
}

}

/* ================= UPDATE CLIENT ================= */

if(isset($_POST['update_client'])){

$id = intval($_POST['client_id']);
$name = trim($_POST['name']);
$email = trim($_POST['email']);

if($name == ""){
$message = "Client name is required!";
}
else{

$name_safe = mysqli_real_escape_string($con,$name);
$email_safe = mysqli_real_escape_string($con,$email);

mysqli_query($con,"
UPDATE clients
SET name='$name_safe',email='$email_safe'
WHERE id='$id'
");

header("Location: ".$_SERVER['PHP_SELF']);
exit;

}

}

/* ================= DELETE CLIENT ================= */

if(isset($_GET['delete_id'])){

$id = intval($_GET['delete_id']);

mysqli_query($con,"DELETE FROM clients WHERE id='$id'");

header("Location: ".$_SERVER['PHP_SELF']);
exit;

}

/* ================= FETCH CLIENTS ================= */

$clients = mysqli_query($con,"
SELECT * FROM clients
ORDER BY created_at DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Client Management</title>
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


</head>

<body>

<div class="clients-wrapper">

<div class="container">

<h2 class="text-center mb-4">Client Management</h2>

<?php if($message!=""){ ?>

<div class="alert alert-danger text-center">
<?php echo $message; ?>
</div>

<?php } ?>

<!-- FORM CARD -->

<div class="card mb-4">
<div class="card-body">

<?php if($edit_client){ ?>

<form method="POST">

<input type="hidden"
name="client_id"
value="<?php echo $edit_client['id']; ?>">

<div class="mb-3">

<label class="form-label">Client Name</label>

<input type="text"
name="name"
class="form-control"
value="<?php echo htmlspecialchars($edit_client['name']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Email</label>

<input type="email"
name="email"
class="form-control"
value="<?php echo htmlspecialchars($edit_client['email']); ?>">

</div>

<button class="btn btn-warning w-100" name="update_client">
Update Client
</button>

</form>

<?php } else { ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">Client Name</label>

<input type="text"
name="name"
class="form-control"
placeholder="Enter client name"
required>

</div>

<div class="mb-3">

<label class="form-label">Email</label>

<input type="email"
name="email"
class="form-control"
placeholder="Email (optional)">

</div>

<button class="client-btn w-100" name="add_client">
Add Client
</button>

</form>

<?php } ?>

</div>
</div>

<h2 class="mb-3">All Clients</h2>

<div class="card">

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover">

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Created At</th>
<th>Actions</th>

</tr>

<?php
if($clients){
while($row=mysqli_fetch_assoc($clients)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a href="?edit_id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-warning">
Edit
</a>

<a href="?delete_id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this client?')">

Delete

</a>

</td>

</tr>

<?php
}
}
?>

</table>

</div>

</div>

</div>

</div>

</div>

</body>
</html>