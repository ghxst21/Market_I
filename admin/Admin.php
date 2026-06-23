<?php
session_start();

require_once __DIR__. '/config.php';

if (!isset($_SESSION['user_id']))
{
    header("Location: ../../login.php");
    exit();
}


function hasPermission(
    $conn,
    $role_id,
    $permission
)
{
    $stmt = $conn->prepare(
        "SELECT *
         FROM role_permissions rp
         JOIN permissions p
         ON rp.Permission_id =
            p.Permission_id
         WHERE rp.Role_id = ?
         AND p.Permission_name = ?"
    );

    $stmt->bind_param(
        "is",
        $role_id,
        $permission
    );

    $stmt->execute();

    return $stmt->get_result()
                ->num_rows > 0;
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand"
   href="index.php">

Marty Mart Admin

</a>

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link"
href="index.php">
Dashboard
</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="users.php">
Users
</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="roles.php">
Roles
</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="permissions.php">
Permissions
</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="products.php">
Products
</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="orders.php">
Orders
</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="../logout.php">
Logout
</a>
</li>

</ul>

</div>

</nav>

<footer
class="bg-dark text-white
text-center py-3 mt-5">

<p>
&copy; 2026 Marty Mart
</p>

</footer>

?>