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

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email       = mysqli_real_escape_string($conn, trim($_POST['email']));
    $experience  = mysqli_real_escape_string($conn, $_POST['experience']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $project     = mysqli_real_escape_string($conn, $_POST['project']);
    $profile_image = $user['profile_image'];

    if (!empty($_FILES['profile']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            if ($profile_image !== 'default.png' && file_exists('uploads/' . $profile_image)) {
                unlink('uploads/' . $profile_image);
            }
            $profile_image = time() . '_' . basename($_FILES['profile']['name']);
            move_uploaded_file($_FILES['profile']['tmp_name'], 'uploads/' . $profile_image);
        } else {
            $error = "Only JPG, JPEG, PNG, GIF files are allowed.";
        }
    }

    if (!$error) {
        $sql = "UPDATE users SET
                    name='$name', email='$email',
                    experience='$experience', description='$description',
                    project='$project', profile_image='$profile_image'
                WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Update failed: " . mysqli_error($conn);
        }
    }

    $user['name'] = $_POST['name'];
    $user['email'] = $_POST['email'];
    $user['experience'] = $_POST['experience'];
    $user['description'] = $_POST['description'];
    $user['project'] = $_POST['project'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User - CRUD Application</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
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

<div class="container">
    <div class="card">
        <h2 class="card-title">Edit User</h2>

        <?php if ($error): ?>
            <p class="alert alert-error"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" id="editForm">

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>

            <div class="form-group">
                <label>Experience</label>
                <div id="experience-editor" class="quill-editor"></div>
                <input type="text" name="experience" id="experience-input">
            </div>

            <div class="form-group">
                <label>Description</label>
                <div id="description-editor" class="quill-editor"></div>
                <input type="text" name="description" id="description-input">
            </div>

            <div class="form-group">
                <label>Project</label>
                <div id="project-editor" class="quill-editor"></div>
                <input type="text" name="project" id="project-input">
            </div>

            <div class="form-group">
                <label>Profile Image (leave empty to keep current)</label>
                <?php
                $img = !empty($user['profile_image']) && file_exists('uploads/' . $user['profile_image'])
                    ? 'uploads/' . $user['profile_image']
                    : 'assets/default.png';
                ?>
                <br><img src="<?= $img ?>" alt="current" class="profile-img" style="margin-bottom:8px;">
                <input type="file" name="profile" accept="image/*">
            </div>

            <button type="submit" class="btn-submit">Update</button>
            <a href="index.php" class="btn-cancel">Cancel</a>
        </form>
    </div>
</div>

<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
    const toolbarOptions = [
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        [{ 'header': [1, 2, 3, false] }],
        ['link', 'image'],
        ['clean']
    ];

    const expEditor  = new Quill('#experience-editor',  { theme: 'snow', modules: { toolbar: toolbarOptions } });
    const descEditor = new Quill('#description-editor', { theme: 'snow', modules: { toolbar: toolbarOptions } });
    const projEditor = new Quill('#project-editor',     { theme: 'snow', modules: { toolbar: toolbarOptions } });

    // Pre-fill existing data
    expEditor.root.innerHTML  = <?= json_encode($user['experience'] ?? '') ?>;
    descEditor.root.innerHTML = <?= json_encode($user['description'] ?? '') ?>;
    projEditor.root.innerHTML = <?= json_encode($user['project'] ?? '') ?>;

    document.getElementById('editForm').addEventListener('submit', function () {
        document.getElementById('experience-input').value  = expEditor.root.innerHTML;
        document.getElementById('description-input').value = descEditor.root.innerHTML;
        document.getElementById('project-input').value     = projEditor.root.innerHTML;
    });
</script>
</body>
</html>
