<?php
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../signin.php');
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get image name to delete file
    $post = getPostById($conn, $id);
    if ($post && $post['image']) {
        $image_path = "../assets/uploads/" . $post['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    mysqli_query($conn, "DELETE FROM posts WHERE id = $id");
}

redirect('posts.php');
?>