<?php
session_start();
include('connection.php');

/* ========= ADMIN ACCESS PROTECTION ========= */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

/* ====================== PRODUCTS ====================== */
if(isset($_POST['add_product'])){
    $name  = mysqli_real_escape_string($con,$_POST['name']);
    $price = mysqli_real_escape_string($con,$_POST['price']);
    $quantity = mysqli_real_escape_string($con,$_POST['quantity']);
    mysqli_query($con,"INSERT INTO products (name,price,quantity) VALUES ('$name','$price','$quantity')");
}

if(isset($_POST['update_product'])){
    $id       = intval($_POST['id']);
    $name     = mysqli_real_escape_string($con,$_POST['name']);
    $price    = mysqli_real_escape_string($con,$_POST['price']);
    $quantity = mysqli_real_escape_string($con,$_POST['quantity']);
    mysqli_query($con,"UPDATE products SET name='$name', price='$price', quantity='$quantity' WHERE id='$id'");
}

if(isset($_GET['delete_product'])){
    $id = intval($_GET['delete_product']);
    mysqli_query($con,"DELETE FROM products WHERE id='$id'");
}

/* ====================== USERS ====================== */
if(isset($_POST['add_user'])){
    $username = mysqli_real_escape_string($con,$_POST['username']);
    $password = mysqli_real_escape_string($con,$_POST['password']); // plain password
    $role     = mysqli_real_escape_string($con,$_POST['role']);
    mysqli_query($con,"INSERT INTO users (username,password,role) VALUES ('$username','$password','$role')");
}

if(isset($_POST['update_user'])){
    $id       = intval($_POST['id']);
    $username = mysqli_real_escape_string($con,$_POST['username']);
    $role     = mysqli_real_escape_string($con,$_POST['role']);
    $password = mysqli_real_escape_string($con,$_POST['password']);
    if(!empty($password)){
        mysqli_query($con,"UPDATE users SET username='$username', role='$role', password='$password' WHERE id='$id'");
    } else {
        mysqli_query($con,"UPDATE users SET username='$username', role='$role' WHERE id='$id'");
    }
}

if(isset($_GET['delete_user'])){
    $id = intval($_GET['delete_user']);
    mysqli_query($con,"DELETE FROM users WHERE id='$id'");
}

/* ====================== FETCH DATA ====================== */
$products = mysqli_query($con,"SELECT * FROM products ORDER BY id DESC");
$users    = mysqli_query($con,"SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Luxe Salon</title>
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
</style>
</head>
<body>
<div class="admin_panel_container">
<h1>Admin Panel</h1>

<!-- ================= PRODUCTS ================= -->
<section>
<h2>Products / Inventory</h2>
<form class="add-form" method="POST">
<input type="text" name="name" placeholder="Product Name" required>
<input type="number" step="0.01" name="price" placeholder="Price" required>
<input type="number" name="quantity" placeholder="Quantity" required>
<button type="submit" name="add_product">Add Product</button>
</form>

<table>
<tr><th>ID</th><th>Name</th><th>Price</th><th>Quantity</th><th>Actions</th></tr>
<?php while($p=mysqli_fetch_assoc($products)): ?>
<tr>
<td><?= $p['id'] ?></td>
<td colspan="4">
<form class="edit-form-inline" method="POST">
<input type="hidden" name="id" value="<?= $p['id'] ?>">
<input type="text" name="name" value="<?= htmlspecialchars($p['name']) ?>" required>
<input type="number" step="0.01" name="price" value="<?= $p['price'] ?>" required>
<input type="number" name="quantity" value="<?= $p['quantity'] ?>" required>
<button type="submit" name="update_product">Update</button>
<a href="?delete_product=<?= $p['id'] ?>" class="delete">Delete</a>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
</section>

<!-- ================= USERS ================= -->
<section>
<h2>Users</h2>
<form class="add-form" method="POST">
<input type="text" name="username" placeholder="Username" required>
<div class="password-field">
<input type="password" name="password" placeholder="Password">
<span class="toggle-pass">👁</span>
</div>
<select name="role" required>
<option value="">Select Role</option>
<option value="admin">Admin</option>
<option value="stylist">Stylist</option>
<option value="receptionist">Receptionist</option>
<option value="client">Client</option>
</select>
<button type="submit" name="add_user">Add User</button>
</form>

<table>
<tr><th>ID</th><th>Username</th><th>Role</th><th>Password</th><th>Actions</th></tr>
<?php while($u=mysqli_fetch_assoc($users)): ?>
<tr>
<td><?= $u['id'] ?></td>
<td colspan="4">
<form class="edit-form-inline" method="POST">
<input type="hidden" name="id" value="<?= $u['id'] ?>">
<input type="text" name="username" value="<?= htmlspecialchars($u['username']) ?>" required>
<select name="role" required>
<option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
<option value="stylist" <?= $u['role']=='stylist'?'selected':'' ?>>Stylist</option>
<option value="receptionist" <?= $u['role']=='receptionist'?'selected':'' ?>>Receptionist</option>
<option value="client" <?= $u['role']=='client'?'selected':'' ?>>Client</option>
</select>
<div class="password-field">
<input type="password" name="password" placeholder="New password">
<span class="toggle-pass">👁</span>
</div>
<button type="submit" name="update_user">Update</button>
<a href="?delete_user=<?= $u['id'] ?>" class="delete">Delete</a>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
</section>
</div>

<script>
document.querySelectorAll('.toggle-pass').forEach(icon=>{
    icon.addEventListener('click',()=>{
        const input = icon.previousElementSibling;
        input.type = (input.type==='password')?'text':'password';
    });
});
</script>
</body>
</html>