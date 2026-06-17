<?php
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../signin.php');
}

if (!isset($_GET['id'])) {
    redirect('posts.php');
}

$post_id = $_GET['id'];
$post = getPostById($conn, $post_id);

if (!$post) {
    redirect('posts.php');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    $image_name = $post['image'];
    
    // Handle new image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            // Delete old image
            if ($image_name && file_exists("../assets/uploads/$image_name")) {
                unlink("../assets/uploads/$image_name");
            }
            
            $image_name = time() . '_' . preg_replace('/[^a-zA-Z0-9.]/', '_', $filename);
            move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/$image_name");
        }
    }
    
    $sql = "UPDATE posts SET 
            title = '$title', 
            content = '$content', 
            image = '$image_name',
            category = '$category'
            WHERE id = $post_id";
    
    if (mysqli_query($conn, $sql)) {
        $message = "Post updated successfully!";
        $post = getPostById($conn, $post_id);
    } else {
        $error = "Failed to update post";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">✏️ Edit Post</div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="posts.php">All Posts</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <div class="form-container" style="max-width: 800px;">
            <h2>Edit Post</h2>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Category</label>
                    <select name="category">
                        <option value="General" <?php echo $post['category'] == 'General' ? 'selected' : ''; ?>>General</option>
                        <option value="Technology" <?php echo $post['category'] == 'Technology' ? 'selected' : ''; ?>>Technology</option>
                        <option value="Lifestyle" <?php echo $post['category'] == 'Lifestyle' ? 'selected' : ''; ?>>Lifestyle</option>
                        <option value="Travel" <?php echo $post['category'] == 'Travel' ? 'selected' : ''; ?>>Travel</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Current Image</label>
                    <?php if ($post['image']): ?>
                        <img src="../assets/uploads/<?php echo $post['image']; ?>" style="max-width: 200px; display: block; margin-bottom: 10px;">
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*">
                    <small>Leave empty to keep current image</small>
                </div>
                
                <div class="form-group">
                    <label>Content</label>
                    <textarea name="content" rows="10" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                </div>
                
                <button type="submit" class="btn">Update Post</button>
                <a href="posts.php" class="btn btn-outline">Cancel</a>
            </form>
        </div>
    </div>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>