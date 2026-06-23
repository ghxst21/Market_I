<?php
session_start();
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['user_id']) || 
    $_SESSION['role_id'] != 4) {
    header("Location: ../login.php");
    exit();
}

$success = "";
$error   = "";

// Delete user
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    $del = $conn->prepare(
        "DELETE FROM users WHERE User_id = ?"
    );
    $del->bind_param("i", $user_id);
    $del->execute();
    header("Location: users.php");
    exit();
}

// Update user role
if ($_SERVER["REQUEST_METHOD"] == "POST" && 
    isset($_POST['action']) && 
    $_POST['action'] == 'update_role') {
    $user_id = $_POST['user_id'];
    $role_id = $_POST['role_id'];

    $stmt = $conn->prepare(
        "UPDATE users SET Role_id = ? 
         WHERE User_id = ?"
    );
    $stmt->bind_param("ii", $role_id, $user_id);

    if ($stmt->execute()) {
        $success = "User role updated successfully.";
    } else {
        $error = "Something went wrong.";
    }
}

// Get all users
$users = $conn->query(
    "SELECT u.*, r.Role_name 
     FROM users u
     JOIN user_level r ON u.Role_id = r.Role_id
     ORDER BY u.Created_at DESC"
);

// Get all roles
$roles = $conn->query(
    "SELECT * FROM user_level"
);
$roles_array = $roles->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" 
          content="width=device-width, 
                   initial-scale=1.0">
    <title>Users | Marty Mart Admin</title>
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
                    <a class="nav-link active" 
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

<!-- USERS TABLE -->
<section class="py-5">
    <div class="container">
        <h2 class="mb-4">Manage Users</h2>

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

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead style="background-color:#FF8C00;
                              color:white;">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $user['User_id']; ?></td>
                        <td><?php echo $user['Full_name']; ?></td>
                        <td><?php echo $user['Email']; ?></td>
                        <td><?php echo $user['Phone']; ?></td>
                        <td>
                            <!-- Update Role Form -->
                            <form method="POST" 
                                  action="users.php">
                                <input type="hidden" 
                                       name="action" 
                                       value="update_role">
                                <input type="hidden" 
                                       name="user_id" 
                                       value="<?php echo $user['User_id']; ?>">
                                <div class="d-flex gap-2">
                                    <select name="role_id" 
                                            class="form-control form-control-sm">
                                        <?php foreach ($roles_array as $role): ?>
                                        <option value="<?php echo $role['Role_id']; ?>"
                                            <?php echo ($role['Role_id'] == $user['Role_id']) ? 'selected' : ''; ?>>
                                            <?php echo $role['Role_name']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" 
                                            class="btn btn-primary btn-sm">
                                        Save
                                    </button>
                                </div>
                            </form>
                        </td>
                        <td><?php echo $user['Created_at']; ?></td>
                        <td>
                            <a href="users.php?delete=<?php echo $user['User_id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this user?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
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
