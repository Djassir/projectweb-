<?php
// Dynamic features data
$features = [
    [
        "icon" => "📦",
        "title" => "Manage Suppliers",
        "description" => "Register, update, and manage potato suppliers easily."
    ],
    [
        "icon" => "🧾",
        "title" => "Generate Receipts",
        "description" => "Automatically calculate totals and print professional receipts."
    ],
    [
        "icon" => "📊",
        "title" => "Dashboard Reports",
        "description" => "Track total orders, supplier performance, and revenue in real time."
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Musanze Market Order System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="hero">
    <div class="hero-content">
        <h1>Musanze Market Order System</h1>
        <p>Manage potato suppliers, orders, and receipts easily & professionally.</p>
    </div>
</header>

<nav class="main-nav">
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="supplier.php">Suppliers</a></li>
        <li><a href="order.php">Orders</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
    </ul>
</nav>

<main>
    <section class="features">

        <?php foreach($features as $feature): ?>
            <article class="feature-card">
                <h3><?= $feature['icon'] . " " . $feature['title']; ?></h3>
                <p><?= $feature['description']; ?></p>
            </article>
        <?php endforeach; ?>

    </section>
</main>

<footer class="footer">
    <p>© 2026 Musanze Market System | Advanced Web Development</p>
</footer>

</body>
</html>