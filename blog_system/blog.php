<?php
require_once 'config/database.php';

$posts = getAllPosts($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Posts - BlogSphere</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title><?php echo $title ?? 'BlogSphere - Modern Blog Platform'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">📝 BlogSphere</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="blog.php">All Posts</a>
            <?php if (isLoggedIn()): ?>
                <?php if (isAdmin()): ?>
                    <a href="admin/dashboard.php">Admin Panel</a>
                <?php else: ?>
                    <a href="user/dashboard.php">Dashboard</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="signin.php">Sign In</a>
            <?php endif; ?>
        </div>
    </nav>
    
    <div class="container">
        <h1 style="color: white; margin-bottom: 2rem;">All Blog Posts</h1>
        
        <div class="posts-grid">
            <?php while ($post = mysqli_fetch_assoc($posts)): ?>
                <div class="card">
                    <img src="<?php echo $post['image'] ? 'assets/uploads/' . $post['image'] : 'https://picsum.photos/400/250?random=' . $post['id']; ?>" 
                         alt="<?php echo $post['title']; ?>" class="card-image">
                    <div class="card-content">
                        <div class="card-meta">
                            By <?php echo $post['author_name']; ?> • 
                            <?php echo date('M d, Y', strtotime($post['created_at'])); ?>
                        </div>
                        <h2 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h2>
                        <p class="card-excerpt">
                            <?php echo substr(htmlspecialchars($post['content']), 0, 100); ?>...
                        </p>
                        <a href="post.php?id=<?php echo $post['id']; ?>" class="btn">Read More</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
</body>
</html>