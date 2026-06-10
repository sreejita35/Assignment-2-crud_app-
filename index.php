<?php
include 'config/database.php';
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CRUD Application</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="brand">CRUD Application</div>
    <div class="nav-links">
        <a href="add_user.php">Add User</a>
        <a href="index.php" class="active">All Users</a>
    </div>
</nav>

<!-- ALL USERS TABLE -->
<div class="container">
    <div class="card">
        <h2 class="card-title">All User</h2>
        <table>
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sl = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $img = !empty($row['profile_image']) && file_exists('uploads/' . $row['profile_image'])
                        ? 'uploads/' . $row['profile_image']
                        : 'assets/default.png';
                ?>
                <tr>
                    <td><?= $sl++ ?></td>
                    <td><img src="<?= $img ?>" alt="profile" class="profile-img"></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td class="actions">
                        <a href="view_user.php?id=<?= $row['id'] ?>" class="btn btn-view">View</a>
                        <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="delete_user.php?id=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
                <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="5" style="text-align:center; color:#888;">No users found. <a href="add_user.php">Add one!</a></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
