<?php
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../signin.php');
}

$message = '';
$error = '';

// Handle post creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_post'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    // Handle image upload
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $image_name = time() . '_' . preg_replace('/[^a-zA-Z0-9.]/', '_', $filename);
            $upload_path = '../assets/uploads/' . $image_name;
            
            if (!is_dir('../assets/uploads')) {
                mkdir('../assets/uploads', 0777, true);
            }
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Success
            } else {
                $error = "Failed to upload image";
            }
        } else {
            $error = "Invalid image format. Use JPG, PNG, or GIF.";
        }
    }
    
    if (empty($error)) {
        $sql = "INSERT INTO posts (title, content, image, author_id, author_name, category) 
                VALUES ('$title', '$content', '$image_name', {$_SESSION['user_id']}, '{$_SESSION['full_name']}', '$category')";
        
        if (mysqli_query($conn, $sql)) {
            $message = "Post created successfully!";
        } else {
            $error = "Failed to create post: " . mysqli_error($conn);
        }
    }
}

$posts = mysqli_query($conn, "SELECT * FROM posts ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Posts - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">Manage Posts</div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="../index.php">View Site</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 2rem;">
            <!-- Create Post Form -->
            <div class="card" style="padding: 1.5rem;">
                <h3>Create New Post</h3>
                
                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category">
                            <option value="General">General</option>
                            <option value="Technology">Technology</option>
                            <option value="Lifestyle">Lifestyle</option>
                            <option value="Travel">Travel</option>
                            <option value="History">Historic</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Featured Image</label>
                        <input type="file" name="image" accept="image/*">
                    </div>
                    
                    <div class="form-group">
                        <label>Content</label>
                        <textarea name="content" rows="6" required placeholder="Write your blog content here..."></textarea>
                    </div>
                    
                    <button type="submit" name="create_post" class="btn">Publish Post</button>
                </form>
            </div>
            
            <!-- Posts List -->
            <div class="card" style="padding: 1.5rem;">
                <h3>All Posts</h3>
                
                <?php while ($post = mysqli_fetch_assoc($posts)): ?>
                    <div style="border-bottom: 1px solid #eee; padding: 1rem 0;">
                        <h4><?php echo htmlspecialchars($post['title']); ?></h4>
                        <p style="color: #888; font-size: 0.85rem;">
                            <?php echo date('M d, Y', strtotime($post['created_at'])); ?> • 
                            👁️ <?php echo $post['views']; ?> views
                        </p>
                        <div>
                            <a href="edit_post.php?id=<?php echo $post['id']; ?>" style="color: #667ea;">Edit</a> |
                            <a href="delete_post.php?id=<?php echo $post['id']; ?>" style="color: #c00;" onclick="return confirm('Delete this post?')">Delete</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>