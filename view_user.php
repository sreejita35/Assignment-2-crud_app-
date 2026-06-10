<?php
include 'config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: index.php");
    exit;
}

$img = !empty($user['profile_image']) && file_exists('uploads/' . $user['profile_image'])
    ? 'uploads/' . $user['profile_image']
    : 'assets/default.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View User - <?= htmlspecialchars($user['name']) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="brand"></div>
    <div class="nav-links">
        <a href="add_user.php">Add User</a>
        <a href="index.php">All User</a>
    </div>
</nav>

<div class="container">

    <!-- Profile Card -->
    <div class="card profile-card">
        <p class="profile-label">User Profile</p>
        <div class="profile-header">
            <img src="<?= $img ?>" alt="profile" class="profile-img-large">
            <div class="profile-info">
                <h3><?= htmlspecialchars($user['name']) ?></h3>
                <a href="mailto:<?= htmlspecialchars($user['email']) ?>" class="profile-email">
                    <?= htmlspecialchars($user['email']) ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Tabs Card -->
    <div class="card tab-card">
        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('description', this)">Description</button>
            <button class="tab-btn" onclick="showTab('experience', this)">Experience</button>
            <button class="tab-btn" onclick="showTab('project', this)">Project</button>
        </div>

        <div id="tab-description" class="tab-content active">
            <ul><?= !empty($user['description']) ? $user['description'] : '<p class="empty-text">No description added.</p>' ?></ul>
        </div>
        <div id="tab-experience" class="tab-content">
            <?= !empty($user['experience']) ? $user['experience'] : '<p class="empty-text">No experience added.</p>' ?>
        </div>
        <div id="tab-project" class="tab-content">
            <?= !empty($user['project']) ? $user['project'] : '<p class="empty-text">No project added.</p>' ?>
        </div>
    </div>

</div>

<script>
function showTab(name, btn) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
}
</script>
</body>
</html>
