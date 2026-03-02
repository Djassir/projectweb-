<?php
require "db.php";
$message = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    if(!empty($name) && !empty($phone)){
        $stmt = $conn->prepare("INSERT INTO suppliers(name,phone) VALUES(?,?)");
        $stmt->bind_param("ss",$name,$phone);
        $stmt->execute();
        $stmt->close();
        $message = "Supplier Added Successfully!";
    }
}

$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY id DESC");
?>

<h2>Add Supplier</h2>
<?= isset($message) ? "<p>$message</p>" : "" ?>

<form method="POST">
    <input type="text" name="name" placeholder="Supplier Name" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <button type="submit">Save Supplier</button>
</form>

<h3>Supplier List</h3>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Phone</th></tr>
<?php while($row=$suppliers->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['phone']) ?></td>
</tr>
<?php endwhile; ?>
</table>