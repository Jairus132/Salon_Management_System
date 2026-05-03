<?php
session_start();
include('connection.php');

$message = "";

/* ===== ADMIN ACCESS PROTECTION ===== */

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
header("Location: index.php");
exit();
}

/* ===== ADD STAFF ===== */

if(isset($_POST['add_staff'])){

$name = trim($_POST['name']);
$role = $_POST['role'];
$contact = trim($_POST['contact']);
$status = $_POST['status'];

if($name=="" || $role==""){
$message = "Please fill in all required fields!";
}
else{

$name = mysqli_real_escape_string($con,$name);
$role = mysqli_real_escape_string($con,$role);
$contact = mysqli_real_escape_string($con,$contact);
$status = mysqli_real_escape_string($con,$status);

mysqli_query($con,"
INSERT INTO staff(name,role,contact,status)
VALUES('$name','$role','$contact','$status')
");

$message = "Staff added successfully!";
}

}

/* ===== DELETE STAFF ===== */

if(isset($_GET['delete'])){

$id = intval($_GET['delete']);

mysqli_query($con,"DELETE FROM staff WHERE id='$id'");

header("Location: ".$_SERVER['PHP_SELF']);
exit;

}

/* ===== FETCH STAFF ===== */

$staffs = mysqli_query($con,"
SELECT * FROM staff
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<title>Staff Management</title>
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="staff-wrapper">

<div class="container">

<h2 class="text-center mb-4">Staff Management</h2>

<?php if($message!=""){ ?>

<div class="alert alert-danger text-center">
<?php echo $message; ?>
</div>

<?php } ?>

<!-- ADD STAFF FORM -->

<div class="card mb-4">

<div class="card-body">

<form method="POST">

<div class="mb-2">

<label class="form-label">Name</label>

<input
type="text"
name="name"
class="form-control"
placeholder="Enter staff name"
required>

</div>

<div class="mb-3">

<label class="form-label">Role</label>

<select name="role" class="form-select" required>

<option value="">Select Role</option>
<option value="stylist">Stylist</option>
<option value="receptionist">Receptionist</option>
<option value="admin">Admin</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">Contact</label>

<input
type="text"
name="contact"
class="form-control"
placeholder="Contact number">

</div>

<div class="mb-3">

<label class="form-label">Status</label>

<select name="status" class="form-select">

<option value="Active">Active</option>
<option value="Inactive">Inactive</option>

</select>

</div>

<button class="staff-btn  w-100" name="add_staff">
Add Staff
</button>

</form>

</div>

</div>

<h2 class="mb-3">All Staff</h2>

<div class="card">

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover">

<tr>

<th>ID</th>
<th>Name</th>
<th>Role</th>
<th>Contact</th>
<th>Status</th>
<th>Actions</th>

</tr>

<?php while($row=mysqli_fetch_assoc($staffs)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td>
<span class="badge bg-info">
<?php echo htmlspecialchars($row['role']); ?>
</span>
</td>

<td><?php echo htmlspecialchars($row['contact']); ?></td>

<td>

<span class="badge bg-<?php echo $row['status']=="Active" ? "success" : "secondary"; ?>">

<?php echo htmlspecialchars($row['status']); ?>

</span>

</td>

<td>

<a
href="?delete=<?php echo $row['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this staff?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</div>

</div>

</body>
</html>