<?php
include 'config/database.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email       = mysqli_real_escape_string($conn, trim($_POST['email']));
    $experience  = mysqli_real_escape_string($conn, $_POST['experience']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $project     = mysqli_real_escape_string($conn, $_POST['project']);
    $profile_image = "default.png";

    
    if (!empty($_FILES['profile']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $profile_image = time() . '_' . basename($_FILES['profile']['name']);
            move_uploaded_file($_FILES['profile']['tmp_name'], 'uploads/' . $profile_image);
        } else {
            $error = "Only JPG, JPEG, PNG, GIF files are allowed.";
        }
    }

    if (!$error) {
        $sql = "INSERT INTO users (name, email, experience, description, project, profile_image)
                VALUES ('$name', '$email', '$experience', '$description', '$project', '$profile_image')";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Failed to add user: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add User - CRUD Application</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="brand">CRUD Application</div>
    <div class="nav-links">
        <a href="add_user.php" class="active">Add User</a>
        <a href="index.php">All Users</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2 class="card-title">Add User</h2>

        <?php if ($error): ?>
            <p class="alert alert-error"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" id="userForm">

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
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
                <label>Profile</label>
                <input type="file" name="profile" accept="image/*">
            </div>

            <button type="submit" class="btn-submit">Submit</button>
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

    document.getElementById('userForm').addEventListener('submit', function () {
        document.getElementById('experience-input').value  = expEditor.root.innerHTML;
        document.getElementById('description-input').value = descEditor.root.innerHTML;
        document.getElementById('project-input').value     = projEditor.root.innerHTML;
    });
</script>
</body>
</html>
