<?php
session_start();
include '/config.php';

if (!isset($_SESSION['user_id']) || 
    $_SESSION['role_id'] != 4) {
    header("Location: ../login.php");
    exit();
}

$success = "";
$error   = "";

// Add new role
if ($_SERVER["REQUEST_METHOD"] == "POST" && 
    isset($_POST['action']) && 
    $_POST['action'] == 'add') {
    $role_name = $_POST['role_name'];

    $stmt = $conn->prepare(
        "INSERT INTO user_level (Role_name) 
         VALUES (?)"
    );
    $stmt->bind_param("s", $role_name);

    if ($stmt->execute()) {
        $success = "Role added successfully.";
    } else {
        $error = "Something went wrong.";
    }
}

// Delete role
if (isset($_GET['delete'])) {

    $role_id = (int)$_GET['delete'];

    if($role_id == 4)
    {
        $error =
        "Administrator role cannot be edited, removed or deleted.";
    }
    else
    {
        $del = $conn->prepare(
            "DELETE FROM user_level
             WHERE Role_id = ?"
        );

        $del->bind_param(
            "i",
            $role_id
        );

        $del->execute();

        header("Location: User_role.php");
        exit();
    }
}
/* search for all available roles */

$roles = $conn->query
(
    "SELECT * FROM user_level"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" 
          content="width=device-width, 
                   initial-scale=1.0">
    <title>Roles | Marty Mart Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
          rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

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
                    <a class="nav-link" 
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
                    <a class="nav-link active" 
                       href="User_role.php">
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

<!-- ROLES -->
<section class="py-5">
    <div class="container">
        <h2 class="mb-4">Manage Roles</h2>

        <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="alert alert-danger">
            <?php echo $error; ?>
        </div>
        <?php endif; ?>

        <div class="row">

            <!-- Add Role -->
            <div class="col-md-4">
                <div class="card p-4 mb-4">
                    <h5>Add New Role</h5>
                    <hr>
                    <form method="POST" 
                          action="User_role.php">
                        <input type="hidden" 
                               name="action" 
                               value="add">
                        <div class="mb-3">
                            <label class="form-label">
                                Role Name
                            </label>
                            <input type="text" 
                                   name="role_name" 
                                   class="form-control"
                                   required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" 
                                    class="btn btn-primary">
                                Add Role
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Roles Table -->
            <div class="col-md-8">
                <div class="card p-4">
                    <h5>All Roles</h5>
                    <hr>
                    <table class="table table-bordered">
                        <thead style="background-color:#FF8C00;
                                      color:white;">
                            <tr>
                                <th>ID</th>
                                <th>Role Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($role = $roles->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $role['Role_id']; ?></td>
                                <td><?php echo $role['Role_name']; ?></td>
                                <td>

<a href="edit_role.php?id=<?php echo $role['Role_id']; ?>"
   class="btn btn-warning btn-sm">
   Edit
</a>

<a href="User_role.php?delete=<?php echo $role['Role_id']; ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Would you like to delete this role?')">
   Delete
</a>

</td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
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