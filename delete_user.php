<?php
include 'config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];


$result = mysqli_query($conn, "SELECT profile_image FROM users WHERE id = $id");
$user = mysqli_fetch_assoc($result);

if ($user) {
    // Delete the profile image from uploads folder (if not default)
    if (!empty($user['profile_image']) && $user['profile_image'] !== 'default.png') {
        $imgPath = 'uploads/' . $user['profile_image'];
        if (file_exists($imgPath)) {
            unlink($imgPath);
        }
    }
    // Delete from database
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
}

header("Location: index.php");
exit;
?>
