<?php
session_start();
include('connection.php');

$message = "";

// Handle Add Item
if(isset($_POST['add_item'])){
    $item_name = trim($_POST['item_name']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);
    $status = $_POST['status'];

    if($item_name=="" || $quantity=="" || $price==""){
        $message = "Please fill all required fields!";
    } else {
        mysqli_query($con,"INSERT INTO inventory(item_name, quantity, price, status) VALUES('$item_name','$quantity','$price','$status')");
        $message = "Item added successfully!";
    }
}

// Handle Delete
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($con,"DELETE FROM inventory WHERE id='$id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Fetch Items
$items = mysqli_query($con,"SELECT * FROM inventory ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Inventory Management</title>
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="inventory-wrapper">
    <div class="container">
        <h2>Inventory Management</h2>

        <!-- Display messages -->
        <?php if($message != "") { ?>
            <div class="message"><?php echo $message; ?></div>
        <?php } ?>

        <!-- Add Inventory Form -->
        <form method="POST">
            <input type="text" name="item_name" placeholder="Item Name" required>
            <input type="number" name="quantity" placeholder="Quantity" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <select name="status">
                <option value="Available">Available</option>
                <option value="Out of Stock">Out of Stock</option>
            </select>
            <button type="submit" name="add_item">Add Item</button>
        </form>

        <!-- Inventory Table -->
        <h2>Inventory Items</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($items)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['item_name']; ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo $row['price']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <a class="delete" href="?delete=<?php echo $row['id']; ?>" 
                               onclick="return confirm('Delete this item?')">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>