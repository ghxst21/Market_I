<?php
die("VERSION 2 -NEW FILE");
session_start();
require_once __DIR__ . '/config.php';

if (!isset($_GET['id'])) {
    die("Product not found.");
}

$product_id = $_GET['id'];

$stmt = $conn->prepare(
    "SELECT p.*, u.Full_name, c.Category_name
     FROM products p
     JOIN users u ON p.Seller_id = u.User_id
     JOIN categories c ON p.Category_id = c.Category_id
     WHERE p.Product_id = ?"
);

$stmt->bind_param("i", $product_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['Title']; ?> | Marty Mart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            Marty Mart
        </a>
    </div>
</nav>

<div class="container py-5">

    <a href="products.php"
       class="btn btn-secondary mb-4">
       Back to Products
    </a>

    <div class="card">
        <div class="card-body">

            <span class="badge bg-warning text-dark mb-3">
                <?php echo $product['Category_name']; ?>
            </span>

            <h2>
                <?php echo $product['Title']; ?>
            </h2>

            <h3 class="text-success">
                R<?php echo number_format($product['Price'], 2); ?>
            </h3>

            <hr>

            <p>
                <strong>Description:</strong><br>
                <?php echo nl2br($product['Description']); ?>
            </p>

            <p>
                <strong>Condition:</strong>
                <?php echo ucfirst($product['Condition_type']); ?>
            </p>

            <p>
                <strong>Stock Available:</strong>
                <?php echo $product['Stock']; ?>
            </p>

            <p>
                <strong>Seller:</strong>
                <?php echo $product['Full_name']; ?>
            </p>

            <p>
                <strong>Date Listed:</strong>
                <?php echo $product['Created_at']; ?>
            </p>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="cart.php?add=<?php echo $product['Product_id']; ?>"
                   class="btn btn-primary">
                   Add To Cart
                </a>
            <?php else: ?>
                <a href="login.php"
                   class="btn btn-primary">
                   Login To Purchase
                </a>
            <?php endif; ?>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>