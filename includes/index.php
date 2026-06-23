<?php

require_once __DIR__ . '/../config.php';


if (!isset($_SESSION['user_id']) || 
    $_SESSION['role_id'] != 4) {
    header("Location: ../login.php");
    exit();
}

$total_users    = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_orders   = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$pending        = $conn->query("SELECT COUNT(*) as count FROM products WHERE Status='pending'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" 
          content="width=device-width, 
                   initial-scale=1.0">
    <title>Admin | Marty Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
          rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-body">

<!-- ADMIN NAVBAR -->
<nav class="navbar navbar-expand-lg 
            navbar-dark" id="mainNav">
    <div class="container">
        <a class="navbar-brand" 
           href="index.php">
            Marty Mart Admin
        </a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" 
                       href="index.php">
                       Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" 
                       href="users.php">
                       Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" 
                       href="products.php">
                       Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" 
                       href="orders.php">
                       Orders</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" 
                       href="roles.php">
                       Roles</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" 
                       href="../logout.php">
                       Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- DASHBOARD STATS -->
<section class="py-5">
    <div class="container">
        <h2 class="mb-4">Admin Dashboard</h2>
        <div class="row">

            <div class="col-md-3 mb-4">
                <div class="card text-center p-4">
                    <h1 style="color:#FF8C00">
                        <?php echo $total_users; ?>
                    </h1>
                    <p>Total Users</p>
                    <a href="users.php" 
                       class="btn btn-primary btn-sm">
                       Manage
                    </a>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card text-center p-4">
                    <h1 style="color:#FF8C00">
                        <?php echo $total_products; ?>
                    </h1>
                    <p>Total Products</p>
                    <a href="products.php" 
                       class="btn btn-primary btn-sm">
                       Manage
                    </a>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card text-center p-4">
                    <h1 style="color:#FF8C00">
                        <?php echo $total_orders; ?>
                    </h1>
                    <p>Total Orders</p>
                    <a href="orders.php" 
                       class="btn btn-primary btn-sm">
                       Manage
                    </a>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card text-center p-4">
                    <h1 style="color:#FF8C00">
                        <?php echo $pending; ?>
                    </h1>
                    <p>Pending Listings</p>
                    <a href="products.php" 
                       class="btn btn-primary btn-sm">
                       Review
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white 
               text-center py-4">
    <div class="container">
        <p class="mb-0">
            &copy; 2026 Marty Mart Admin. 
            All rights reserved.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
</script>
</body>
</html>

