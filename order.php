<?php
require "db.php";

// Show errors (for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fetch suppliers
$suppliers = $conn->query("SELECT * FROM suppliers");

// Fetch products
$products = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Order</title>
</head>
<body>

<h2>Create Order</h2>

<form action="save_order.php" method="POST">

    <!-- Supplier -->
    <label>Supplier:</label>
    <select name="supplier_id" required>
        <option value="">Select Supplier</option>
        <?php while($row = $suppliers->fetch_assoc()): ?>
            <option value="<?= $row['id']; ?>">
                <?= $row['name']; ?>
            </option>
        <?php endwhile; ?>
    </select>

    <br><br>

    <!-- Product -->
    <label>Product:</label>
    <select name="product_id" required>
        <option value="">Select Product</option>
        <?php while($row = $products->fetch_assoc()): ?>
            <option value="<?= $row['id']; ?>">
                <?= $row['name']; ?>
            </option>
        <?php endwhile; ?>
    </select>

    <br><br>

    <input type="number" name="quantity" placeholder="Quantity" required>
    <input type="number" step="0.01" name="unit_price" placeholder="Unit Price" required>

    <br><br>

    <button type="submit">Save Order</button>

</form>

</body>
</html>