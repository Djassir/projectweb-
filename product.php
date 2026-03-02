<?php
require "db.php";
$message="";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $product=$_POST['product_name'];
    $stmt=$conn->prepare("INSERT INTO products(product_name) VALUES(?)");
    $stmt->bind_param("s",$product);
    $stmt->execute();
    $stmt->close();
    $message="Product Added!";
}

$products=$conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<h2>Add Product</h2>
<?= $message ?>

<form method="POST">
<input type="text" name="product_name" placeholder="Product Name" required>
<button type="submit">Save</button>
</form>

<h3>Products</h3>
<table border="1">
<tr><th>ID</th><th>Name</th></tr>
<?php while($row=$products->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['product_name'] ?></td>
</tr>
<?php endwhile; ?>
</table>

<br><a href="index.php">Back</a>